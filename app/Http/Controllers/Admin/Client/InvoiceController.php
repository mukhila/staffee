<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\Client\Client;
use App\Models\Client\InfrastructureRenewal;
use App\Models\Client\Invoice;
use App\Models\Project;
use App\Services\Client\InvoiceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(private readonly InvoiceService $invoiceService) {}

    public function index(Request $request)
    {
        $invoices = Invoice::with(['client', 'project', 'issuedBy'])
            ->when($request->client_id, fn ($q) => $q->where('client_id', $request->client_id))
            ->when($request->project_id, fn ($q) => $q->where('project_id', $request->project_id))
            ->when($request->billing_month, fn ($q) => $q->where('billing_month', $request->billing_month))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $clients  = Client::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        $statuses = ['draft', 'sent', 'partial', 'paid', 'overdue', 'cancelled'];

        return view('admin.invoices.index', compact('invoices', 'clients', 'projects', 'statuses'));
    }

    public function monthly(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        $monthCarbon = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $monthLabel  = $monthCarbon->format('F Y');

        $projects = Project::with(['client'])
            ->monthlyBilling()
            ->orderBy('name')
            ->get();

        $existingInvoices = Invoice::with('client')
            ->where('billing_month', $month)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('project_id')
            ->get()
            ->keyBy('project_id');

        $monthlyHistory = Invoice::with(['client', 'project'])
            ->where('billing_month', $month)
            ->latest()
            ->get();

        return view('admin.invoices.monthly', compact(
            'month',
            'monthLabel',
            'projects',
            'existingInvoices',
            'monthlyHistory'
        ));
    }

    public function generateMonthly(Request $request)
    {
        $validated = $request->validate([
            'month'          => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'project_ids'    => 'nullable|array',
            'project_ids.*'  => 'exists:projects,id',
            'auto_mark_sent' => 'nullable|boolean',
            'due_days'       => 'nullable|integer|min:1|max:90',
        ]);

        $result = $this->invoiceService->generateMonthlyInvoices(
            $validated['month'],
            auth()->id(),
            $validated['project_ids'] ?? null,
            $request->boolean('auto_mark_sent'),
            (int) ($validated['due_days'] ?? 15)
        );

        $createdCount = $result['created']->count();
        $skippedCount = count($result['skipped']);

        $msg = "Generated {$createdCount} monthly invoice(s) for {$validated['month']}.";
        if ($skippedCount > 0) {
            $reasons = collect($result['skipped'])
                ->map(fn ($s) => "{$s['project']->name}: {$s['reason']}")
                ->take(3)
                ->implode('; ');
            $msg .= " Skipped {$skippedCount} project(s) ({$reasons}).";
        }

        return redirect()
            ->route('admin.invoices.monthly', ['month' => $validated['month']])
            ->with($createdCount > 0 ? 'success' : 'error', $msg);
    }

    public function create(Request $request)
    {
        $clients  = Client::where('is_active', true)->orderBy('name')->get();
        $projects = Project::with('client')->orderBy('name')->get();

        $prefill = [
            'client_id'     => $request->query('client_id'),
            'project_id'    => $request->query('project_id'),
            'billing_month' => $request->query('billing_month'),
            'currency'      => null,
            'notes'         => null,
            'items'         => [],
        ];

        if ($request->filled('project_id')) {
            $proj = $projects->firstWhere('id', (int) $request->query('project_id'));
            if ($proj) {
                $prefill['client_id'] = $prefill['client_id'] ?: $proj->client_id;
                $prefill['currency']  = $proj->budget_currency ?: $proj->client?->currency;
                $monthLabel = $prefill['billing_month']
                    ? Carbon::createFromFormat('Y-m', $prefill['billing_month'])->format('M Y')
                    : now()->format('M Y');
                if ($proj->is_monthly_billing || $proj->isDigitalMarketing()) {
                    $prefill['billing_month'] = $prefill['billing_month'] ?: now()->format('Y-m');
                    $prefill['items'] = $proj->buildMonthlyLineItems($monthLabel);
                    $prefill['notes'] = "Monthly billing for {$proj->name} ({$monthLabel}).";
                }
            }
        }

        if ($request->filled('renewal_id')) {
            $renewal = InfrastructureRenewal::with(['client', 'project'])->find($request->query('renewal_id'));
            if ($renewal) {
                $prefill['client_id']  = $prefill['client_id'] ?: $renewal->client_id;
                $prefill['project_id'] = $prefill['project_id'] ?: $renewal->project_id;
                $prefill['currency']   = $renewal->currency;
                $prefill['items']      = [[
                    'description' => "{$renewal->typeLabel()}: {$renewal->name}" . ($renewal->provider ? " ({$renewal->provider})" : ''),
                    'quantity'    => '1',
                    'unit_price'  => (string) (float) $renewal->renewal_cost,
                    'tax_rate'    => '0',
                ]];
                $prefill['notes'] = "Renewal / registration billing for {$renewal->name} (target date {$renewal->expiry_date->format('d M Y')}).";
            }
        }

        return view('admin.invoices.create', compact('clients', 'projects', 'prefill'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'       => 'required|exists:clients,id',
            'project_id'      => 'nullable|exists:projects,id',
            'invoice_date'    => 'required|date',
            'due_date'        => 'required|date|after_or_equal:invoice_date',
            'billing_month'   => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'currency'        => 'required|string|size:3',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string',
            'items'           => 'required|array|min:1',
            'items.*.description' => 'required|string|max:300',
            'items.*.quantity'    => 'required|numeric|min:0.0001',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'items.*.tax_rate'    => 'nullable|numeric|min:0|max:100',
        ]);

        $client  = Client::findOrFail($validated['client_id']);
        $invoice = $this->invoiceService->createInvoice($client, $validated, auth()->id());

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'issuedBy', 'items']);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function bill(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'issuedBy', 'items']);
        $company = $this->invoiceService->companyDetails();

        return view('admin.invoices.bill', compact('invoice', 'company'));
    }

    public function pdf(Invoice $invoice)
    {
        $pdfBytes = $this->invoiceService->generateBillPdf($invoice);

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $invoice->invoice_number . '.pdf"',
        ]);
    }

    public function send(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'recipient_email' => 'nullable|email|max:255',
            'cc_email' => 'nullable|email|max:255',
            'message' => 'nullable|string|max:2000',
            'send_email' => 'nullable|boolean',
        ]);

        $sendEmail = $request->has('send_email')
            ? $request->boolean('send_email')
            : (bool) ($validated['recipient_email'] ?? $invoice->client?->email);

        try {
            $result = $this->invoiceService->sendBillToClient(
                $invoice,
                auth()->id(),
                $validated['recipient_email'] ?? null,
                $validated['cc_email'] ?? null,
                $validated['message'] ?? null,
                $sendEmail
            );
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send invoice email: ' . $e->getMessage());
        }

        if ($result['emailed']) {
            return back()->with('success', 'Invoice bill emailed to ' . $result['recipient'] . ' with PDF attached.');
        }

        return back()->with('success', 'Invoice marked as sent.');
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $this->invoiceService->recordPayment($invoice, (string) $request->amount, auth()->id());

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function cancel(Invoice $invoice)
    {
        $invoice->update(['status' => 'cancelled']);

        return back()->with('success', 'Invoice cancelled.');
    }
}
