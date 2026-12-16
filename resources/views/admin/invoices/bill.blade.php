<x-app-layout>
    @push('styles')
    <style>
        .st-bill-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.10);
        }
        @media print {
            .app-header,
            .app-menubar,
            .footer-wrapper,
            .st-bill-toolbar,
            .st-sidebar-backdrop {
                display: none !important;
            }
            .app-wrapper {
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
            }
            .st-bill-sheet {
                max-width: 100%;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
    @endpush

    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between st-bill-toolbar">
            <div>
                <h1 class="app-page-title">Invoice Bill &mdash; {{ $invoice->invoice_number }}</h1>
                <span>Preview, print, download PDF, or email directly to {{ $invoice->client?->name }}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fi fi-rr-arrow-left me-1"></i> Back to Invoice
                </a>
                <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="fi fi-rr-print me-1"></i> Print Bill
                </button>
                <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fi fi-rr-download me-1"></i> Download PDF
                </a>
                @if($invoice->status !== 'cancelled')
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sendBillModal">
                    <i class="fi fi-rr-paper-plane me-1"></i> Send to Client
                </button>
                @endif
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show st-bill-toolbar">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show st-bill-toolbar">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="st-bill-sheet">
            {{-- Top Brand & Invoice Identity --}}
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4 pb-4 mb-4 border-bottom border-2 border-dark-subtle">
                <div>
                    @if(!empty($company['logo']))
                    <img src="{{ $company['logo'] }}" alt="{{ $company['name'] }}" class="mb-2" style="max-height: 52px; max-width: 170px; object-fit: contain;">
                    @endif
                    <h2 class="fw-bold fs-4 mb-1 text-dark">{{ $company['name'] ?: 'Staffee' }}</h2>
                    <div class="small text-secondary">
                        @if(!empty($company['address'])){!! nl2br(e($company['address'])) !!}<br>@endif
                        @if(!empty($company['email'])){{ $company['email'] }}@endif
                        @if(!empty($company['email']) && !empty($company['phone'])) &middot; @endif
                        @if(!empty($company['phone'])){{ $company['phone'] }}@endif
                    </div>
                </div>
                <div class="text-md-end">
                    <div class="text-uppercase fw-extrabold text-primary fs-3 lh-1">Invoice Bill</div>
                    <div class="fw-bold fs-6 mt-2 text-dark">#{{ $invoice->invoice_number }}</div>
                    @php
                        $colors = ['draft'=>'secondary','sent'=>'info','partial'=>'warning','paid'=>'success','overdue'=>'danger','cancelled'=>'dark'];
                    @endphp
                    <span class="badge bg-{{ $colors[$invoice->status] ?? 'secondary' }} mt-2">{{ strtoupper($invoice->status) }}</span>
                </div>
            </div>

            {{-- Client & Metadata --}}
            <div class="row g-3 p-3 rounded-3 border bg-light mb-4">
                <div class="col-md-7">
                    <div class="text-uppercase fw-bold text-secondary mb-1" style="font-size:.72rem;letter-spacing:.06em;">Bill To</div>
                    <div class="fw-bold fs-6 text-dark">{{ $invoice->client?->name }}</div>
                    <div class="small text-secondary mt-1">
                        @if($invoice->client?->contact_person)<div>Attn: {{ $invoice->client->contact_person }}</div>@endif
                        @if($invoice->client?->address)<div>{!! nl2br(e($invoice->client->address)) !!}</div>@endif
                        @if($invoice->client?->country)<div>{{ $invoice->client->country }}</div>@endif
                        @if($invoice->client?->email)<div>{{ $invoice->client->email }}</div>@endif
                        @if($invoice->client?->phone)<div>{{ $invoice->client->phone }}</div>@endif
                        @if($invoice->client?->gst_number)<div><strong>GST / Tax ID:</strong> {{ $invoice->client->gst_number }}</div>@endif
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="text-uppercase fw-bold text-secondary mb-1" style="font-size:.72rem;letter-spacing:.06em;">Invoice Summary</div>
                    <table class="table table-sm table-borderless mb-0 small text-dark">
                        <tr>
                            <td class="ps-0 text-secondary">Invoice Date</td>
                            <td class="pe-0 text-end fw-semibold tabular-nums">{{ $invoice->invoice_date->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="ps-0 text-secondary">Due Date</td>
                            <td class="pe-0 text-end fw-semibold tabular-nums">{{ $invoice->due_date->format('d M Y') }}</td>
                        </tr>
                        @if($invoice->billing_month)
                        <tr>
                            <td class="ps-0 text-secondary">Billing Month</td>
                            <td class="pe-0 text-end fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $invoice->billing_month)->format('F Y') }}</td>
                        </tr>
                        @endif
                        @if($invoice->project)
                        <tr>
                            <td class="ps-0 text-secondary">Project</td>
                            <td class="pe-0 text-end fw-semibold">{{ $invoice->project->name }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="ps-0 text-secondary">Currency</td>
                            <td class="pe-0 text-end fw-semibold">{{ $invoice->currency }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="table-responsive mb-4">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr style="background:#0f172a;color:#fff;">
                            <th style="background:#0f172a;color:#fff;">#</th>
                            <th style="background:#0f172a;color:#fff;">Service / Description</th>
                            <th class="text-end" style="background:#0f172a;color:#fff;">Qty</th>
                            <th class="text-end" style="background:#0f172a;color:#fff;">Unit Price</th>
                            <th class="text-end" style="background:#0f172a;color:#fff;">Tax %</th>
                            <th class="text-end" style="background:#0f172a;color:#fff;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $idx => $item)
                        <tr>
                            <td class="text-secondary small">{{ $idx + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $item->description }}</td>
                            <td class="text-end tabular-nums text-dark">{{ rtrim(rtrim((string) $item->quantity, '0'), '.') }}</td>
                            <td class="text-end tabular-nums text-dark">{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="text-end tabular-nums text-dark">{{ rtrim(rtrim((string) $item->tax_rate, '0'), '.') }}%</td>
                            <td class="text-end tabular-nums fw-bold text-dark">{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Totals & Notes --}}
            <div class="row g-4 align-items-start">
                <div class="col-md-6">
                    @if($invoice->notes)
                    <div class="text-uppercase fw-bold text-secondary mb-1" style="font-size:.72rem;letter-spacing:.06em;">Notes &amp; Payment Terms</div>
                    <div class="p-3 rounded-3 border bg-light small text-secondary">{!! nl2br(e($invoice->notes)) !!}</div>
                    @endif
                </div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0 tabular-nums text-dark">
                        <tr>
                            <td class="text-secondary">Subtotal</td>
                            <td class="text-end fw-medium">{{ $invoice->currency }} {{ number_format((float) $invoice->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">Tax</td>
                            <td class="text-end fw-medium">{{ $invoice->currency }} {{ number_format((float) $invoice->tax_amount, 2) }}</td>
                        </tr>
                        @if(bccomp((string) $invoice->discount_amount, '0', 6) > 0)
                        <tr>
                            <td class="text-secondary">Discount</td>
                            <td class="text-end text-danger fw-medium">- {{ $invoice->currency }} {{ number_format((float) $invoice->discount_amount, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="table-light fw-bold fs-6">
                            <td>Total</td>
                            <td class="text-end">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount, 2) }}</td>
                        </tr>
                        @if(bccomp((string) $invoice->amount_paid, '0', 6) > 0)
                        <tr>
                            <td class="text-success">Amount Paid</td>
                            <td class="text-end text-success fw-semibold">{{ $invoice->currency }} {{ number_format((float) $invoice->amount_paid, 2) }}</td>
                        </tr>
                        @endif
                        <tr style="background:#eff6ff;" class="fw-bold text-primary">
                            <td>Balance Due</td>
                            <td class="text-end">{{ $invoice->currency }} {{ number_format((float) $invoice->balanceDue(), 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-5 pt-3 border-top d-flex justify-content-between small text-secondary">
                <span>Generated by {{ $company['name'] ?: 'Staffee' }}</span>
                <span>Thank you for your business.</span>
            </div>
        </div>
    </div>

    @include('admin.invoices._send-modal', ['invoice' => $invoice])
</x-app-layout>
