<?php

namespace App\Services\Client;

use App\Mail\ClientInvoiceMail;
use App\Models\Client\Client;
use App\Models\Client\Invoice;
use App\Models\Client\InvoiceItem;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class InvoiceService
{
    /**
     * Create invoice with line items; auto-compute subtotal, tax, total.
     */
    public function createInvoice(Client $client, array $data, int $actorId): Invoice
    {
        $items = $data['items'] ?? [];

        $subtotal  = '0.000000';
        $taxAmount = '0.000000';

        $preparedItems = [];
        $sortOrder = 0;

        foreach ($items as $item) {
            $qty       = (string) $item['quantity'];
            $unitPrice = (string) $item['unit_price'];
            $taxRate   = (string) ($item['tax_rate'] ?? '0');

            // line_total = quantity * unit_price (before tax)
            $lineTotal = bcmul($qty, $unitPrice, 6);

            // tax for this item = line_total * tax_rate / 100
            $itemTax = bcmul($lineTotal, bcdiv($taxRate, '100', 10), 6);

            $subtotal  = bcadd($subtotal, $lineTotal, 6);
            $taxAmount = bcadd($taxAmount, $itemTax, 6);

            $preparedItems[] = [
                'description' => $item['description'],
                'quantity'    => $qty,
                'unit_price'  => $unitPrice,
                'tax_rate'    => $taxRate,
                'line_total'  => $lineTotal,
                'sort_order'  => $sortOrder++,
            ];
        }

        $discount    = (string) ($data['discount_amount'] ?? '0');
        $totalAmount = bcsub(bcadd($subtotal, $taxAmount, 6), $discount, 6);

        $invoiceNumber = $this->generateInvoiceNumber();

        $invoice = Invoice::create([
            'invoice_number'  => $invoiceNumber,
            'client_id'       => $client->id,
            'project_id'      => $data['project_id'] ?? null,
            'issued_by'       => $actorId,
            'invoice_date'    => $data['invoice_date'],
            'due_date'        => $data['due_date'],
            'billing_month'   => $data['billing_month'] ?? null,
            'is_monthly_auto' => (bool) ($data['is_monthly_auto'] ?? false),
            'currency'        => $data['currency'] ?? $client->currency,
            'subtotal'        => $subtotal,
            'tax_amount'      => $taxAmount,
            'discount_amount' => $discount,
            'total_amount'    => $totalAmount,
            'amount_paid'     => '0.000000',
            'status'          => 'draft',
            'notes'           => $data['notes'] ?? null,
        ]);

        foreach ($preparedItems as $item) {
            InvoiceItem::create(array_merge($item, ['invoice_id' => $invoice->id]));
        }

        return $invoice;
    }

    /**
     * Generate monthly invoices for Digital Marketing / monthly-billing projects.
     *
     * @return array{created: \Illuminate\Support\Collection, skipped: array<int, array{project: Project, reason: string}>}
     */
    public function generateMonthlyInvoices(
        string $billingMonth,
        int $actorId,
        ?array $projectIds = null,
        bool $autoMarkSent = false,
        int $dueDays = 15
    ): array {
        $monthStart = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();
        $monthLabel = $monthStart->format('M Y');

        $query = Project::with('client')
            ->monthlyBilling()
            ->where('status', '!=', 'completed')
            ->whereNotNull('client_id');

        if ($projectIds !== null && count($projectIds) > 0) {
            $query->whereIn('id', $projectIds);
        }

        $projects = $query->orderBy('name')->get();

        $created = collect();
        $skipped = [];

        foreach ($projects as $project) {
            if (! $project->client || ! $project->client->is_active) {
                $skipped[] = ['project' => $project, 'reason' => 'Client missing or inactive'];
                continue;
            }

            $alreadyExists = Invoice::where('project_id', $project->id)
                ->where('billing_month', $billingMonth)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($alreadyExists) {
                $skipped[] = ['project' => $project, 'reason' => "Invoice already exists for {$monthLabel}"];
                continue;
            }

            $items = $project->buildMonthlyLineItems($monthLabel);
            $hasPositiveLine = collect($items)->some(fn ($i) => bccomp((string) $i['unit_price'], '0', 6) > 0);
            if (! $hasPositiveLine) {
                $skipped[] = ['project' => $project, 'reason' => 'No monthly retainer amount or deliverables configured'];
                continue;
            }

            $day = max(1, min((int) ($project->billing_day ?: 1), $monthStart->daysInMonth));
            $invoiceDate = $monthStart->copy()->day($day);
            $dueDate     = $invoiceDate->copy()->addDays(max(1, $dueDays));

            $invoice = $this->createInvoice($project->client, [
                'project_id'      => $project->id,
                'invoice_date'    => $invoiceDate->toDateString(),
                'due_date'        => $dueDate->toDateString(),
                'billing_month'   => $billingMonth,
                'is_monthly_auto' => true,
                'currency'        => $project->budget_currency ?: $project->client->currency,
                'notes'           => "Monthly billing for {$project->name} ({$monthLabel}).",
                'items'           => $items,
            ], $actorId);

            if ($autoMarkSent) {
                $this->markSent($invoice, $actorId);
            }

            $created->push($invoice);
        }

        if ($created->isNotEmpty()) {
            Notification::send(
                $actorId,
                'monthly_invoice_generated',
                "Monthly Invoices Generated ({$monthLabel})",
                "{$created->count()} monthly invoice(s) generated for Digital Marketing projects.",
                route('admin.invoices.monthly', ['month' => $billingMonth])
            );
        }

        return compact('created', 'skipped');
    }

    /**
     * Record a payment (partial or full); update amount_paid, flip status.
     */
    public function recordPayment(Invoice $invoice, string $amount, int $actorId): void
    {
        $newAmountPaid = bcadd((string) $invoice->amount_paid, $amount, 6);

        $balance = bcsub((string) $invoice->total_amount, $newAmountPaid, 6);

        if (bccomp($balance, '0', 6) <= 0) {
            $status = 'paid';
        } else {
            $status = 'partial';
        }

        $invoice->update([
            'amount_paid' => $newAmountPaid,
            'status'      => $status,
        ]);
    }

    /**
     * Mark invoice as sent (draft→sent).
     */
    public function markSent(Invoice $invoice, int $actorId): void
    {
        if ($invoice->status !== 'draft') {
            throw new \InvalidArgumentException("Invoice must be in draft status to mark as sent. Current status: {$invoice->status}");
        }

        $invoice->update(['status' => 'sent']);
    }

    /**
     * Gather company profile settings for branded invoice bills.
     */
    public function companyDetails(): array
    {
        $settings = Schema::hasTable('settings')
            ? Setting::whereIn('key', [
                'company_name',
                'company_logo',
                'company_address',
                'company_email',
                'company_phone',
            ])->pluck('value', 'key')
            : collect();

        $logoRel = $settings->get('company_logo');
        $logoFile = $logoRel && is_file(storage_path('app/public/' . $logoRel))
            ? storage_path('app/public/' . $logoRel)
            : (is_file(public_path('assets/images/logo.png')) ? public_path('assets/images/logo.png') : null);

        $logoDataUri = null;
        if ($logoFile && is_readable($logoFile)) {
            $mime = mime_content_type($logoFile) ?: 'image/png';
            $logoDataUri = 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($logoFile));
        }

        return [
            'name'    => $settings->get('company_name') ?: config('app.name', 'Staffee'),
            'address' => $settings->get('company_address'),
            'email'   => $settings->get('company_email'),
            'phone'   => $settings->get('company_phone'),
            'logo'    => $logoDataUri,
        ];
    }

    /**
     * Render the PDF invoice bill binary via DomPDF.
     */
    public function generateBillPdf(Invoice $invoice): string
    {
        $invoice->loadMissing(['client', 'project', 'issuedBy', 'items']);
        $company = $this->companyDetails();

        return Pdf::loadView('admin.invoices.pdf', compact('invoice', 'company'))
            ->setPaper('a4')
            ->output();
    }

    /**
     * Send the generated PDF invoice bill to the client email and mark draft invoices as sent.
     *
     * @return array{emailed: bool, recipient: ?string, warning: ?string}
     */
    public function sendBillToClient(
        Invoice $invoice,
        int $actorId,
        ?string $recipientEmail = null,
        ?string $ccEmail = null,
        ?string $customMessage = null,
        bool $sendEmail = true
    ): array {
        $invoice->loadMissing(['client', 'project', 'issuedBy', 'items']);

        $targetEmail = $recipientEmail ?: $invoice->client?->email;
        $emailed = false;
        $warning = null;

        if ($sendEmail) {
            if (! $targetEmail) {
                throw new \InvalidArgumentException('Client has no email address configured. Enter a recipient email to send the invoice bill.');
            }

            $company = $this->companyDetails();
            $pdfBinary = $this->generateBillPdf($invoice);

            $mailable = new ClientInvoiceMail($invoice, $company, $pdfBinary, $customMessage);

            $mailer = Mail::to($targetEmail);
            if ($ccEmail) {
                $mailer->cc($ccEmail);
            }
            $mailer->send($mailable);
            $emailed = true;
        }

        if ($invoice->status === 'draft') {
            $invoice->update(['status' => 'sent']);
        }

        return [
            'emailed'   => $emailed,
            'recipient' => $targetEmail,
            'warning'   => $warning,
        ];
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-' . Carbon::now()->format('Ym') . '-';

        $last = Invoice::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        if ($last) {
            $seq = (int) substr($last, strlen($prefix));
        } else {
            $seq = 0;
        }

        return $prefix . str_pad($seq + 1, 5, '0', STR_PAD_LEFT);
    }
}
