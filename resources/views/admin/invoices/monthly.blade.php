<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h1 class="app-page-title">Monthly Digital Marketing Invoices</h1>
                <span>Generate and track monthly retainer &amp; deliverable invoices for {{ $monthLabel }}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fi fi-rr-file-invoice me-1"></i> All Invoices
                </a>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fi fi-rr-plus me-1"></i> New DM Project
                </a>
                <a href="{{ route('admin.invoices.create', ['billing_month' => $month]) }}" class="btn btn-primary btn-sm">
                    <i class="fi fi-rr-pencil me-1"></i> Custom Invoice
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        @php
            $generatedCount = $projects->filter(fn ($p) => $existingInvoices->has($p->id))->count();
            $pendingCount   = $projects->count() - $generatedCount;
            $billedTotal    = $monthlyHistory->where('status', '!=', 'cancelled')->sum('total_amount');
            $prevMonth      = \Carbon\Carbon::createFromFormat('Y-m', $month)->subMonth()->format('Y-m');
            $nextMonth      = \Carbon\Carbon::createFromFormat('Y-m', $month)->addMonth()->format('Y-m');
        @endphp

        {{-- Month Selector & Summary --}}
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="st-stat-icon bg-primary-subtle text-primary"><i class="fi fi-rr-briefcase"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums" style="color: var(--st-text);">{{ $projects->count() }}</div>
                    <div class="text-muted small">Monthly / DM Projects</div>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="st-stat-icon bg-success-subtle text-success"><i class="fi fi-rr-check-circle"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums text-success">{{ $generatedCount }}</div>
                    <div class="text-muted small">Invoiced for {{ $monthLabel }}</div>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="st-stat-icon bg-warning-subtle text-warning"><i class="fi fi-rr-hourglass"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums text-warning">{{ $pendingCount }}</div>
                    <div class="text-muted small">Pending Generation</div>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="st-stat-icon bg-info-subtle text-info"><i class="fi fi-rr-sack-dollar"></i></span>
                    </div>
                    <div class="fs-4 fw-bold tabular-nums" style="color: var(--st-text);">{{ number_format((float) $billedTotal, 2) }}</div>
                    <div class="text-muted small">Total Billed ({{ $monthLabel }})</div>
                </div></div>
            </div>
        </div>

        {{-- Billing Month Toolbar --}}
        <div class="card mb-3">
            <div class="card-body py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <form method="GET" action="{{ route('admin.invoices.monthly') }}" class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="{{ route('admin.invoices.monthly', ['month' => $prevMonth]) }}" class="btn btn-sm btn-outline-secondary" title="Previous month">
                        <i class="fi fi-rr-angle-left"></i>
                    </a>
                    <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" style="width: 170px;" onchange="this.form.submit()">
                    <a href="{{ route('admin.invoices.monthly', ['month' => $nextMonth]) }}" class="btn btn-sm btn-outline-secondary" title="Next month">
                        <i class="fi fi-rr-angle-right"></i>
                    </a>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Load Month</button>
                </form>

                <div class="small text-muted">
                    Select pending Digital Marketing projects below to batch-generate monthly invoices.
                </div>
            </div>
        </div>

        {{-- Batch Generation Table --}}
        <form method="POST" action="{{ route('admin.invoices.monthly.generate') }}" id="monthlyGenerateForm">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">

            <div class="card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h6 class="card-title mb-0">Digital Marketing &amp; Retainer Projects &mdash; {{ $monthLabel }}</h6>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <label class="small text-muted mb-0" for="dueDaysInput">Due in (days):</label>
                            <input type="number" id="dueDaysInput" name="due_days" value="15" min="1" max="90" class="form-control form-control-sm" style="width: 72px;">
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="auto_mark_sent" value="1" id="autoMarkSentSwitch">
                            <label class="form-check-label small" for="autoMarkSentSwitch">Mark as Sent immediately</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" @disabled($projects->isEmpty())>
                            <i class="fi fi-rr-magic-wand me-1"></i> Generate Monthly Invoices
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">
                                        <input type="checkbox" class="form-check-input" id="selectAllPending" checked>
                                    </th>
                                    <th>Project</th>
                                    <th>Client</th>
                                    <th>Billing Day</th>
                                    <th>Monthly Plan / Deliverables</th>
                                    <th>{{ $monthLabel }} Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $project)
                                    @php
                                        $existing = $existingInvoices->get($project->id);
                                        $items = $project->buildMonthlyLineItems(\Carbon\Carbon::createFromFormat('Y-m', $month)->format('M Y'));
                                        $estTotal = collect($items)->reduce(function ($carry, $item) {
                                            $line = bcmul((string) $item['quantity'], (string) $item['unit_price'], 6);
                                            $tax  = bcmul($line, bcdiv((string) ($item['tax_rate'] ?? '0'), '100', 10), 6);
                                            return bcadd($carry, bcadd($line, $tax, 6), 6);
                                        }, '0');
                                        $currency = $project->budget_currency ?: ($project->client?->currency ?? 'INR');
                                        $canAutoGenerate = !$existing && $project->client && $project->client->is_active && bccomp($estTotal, '0', 6) > 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            @if($canAutoGenerate)
                                                <input type="checkbox" name="project_ids[]" value="{{ $project->id }}" class="form-check-input pending-project-cb" checked>
                                            @else
                                                <input type="checkbox" class="form-check-input" disabled>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.projects.show', $project) }}" class="fw-semibold text-decoration-none" style="color: var(--st-text);">
                                                {{ $project->name }}
                                            </a>
                                            <div class="small text-muted">{{ $project->projectTypeLabel() }}</div>
                                        </td>
                                        <td>
                                            @if($project->client)
                                                <a href="{{ route('admin.clients.show', $project->client) }}" class="text-decoration-none">{{ $project->client->name }}</a>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger">No Client Linked</span>
                                            @endif
                                        </td>
                                        <td class="tabular-nums small">Day {{ $project->billing_day ?: 1 }}</td>
                                        <td>
                                            <div class="fw-semibold tabular-nums" style="color: var(--st-text);">
                                                {{ $currency }} {{ number_format((float) $estTotal, 2) }}
                                            </div>
                                            <div class="small text-muted">
                                                @if(!empty($project->monthly_deliverables))
                                                    {{ count($project->monthly_deliverables) }} deliverable line(s)
                                                @elseif((float) $project->monthly_retainer_amount > 0)
                                                    Monthly retainer ({{ $project->default_tax_rate }}% tax)
                                                @else
                                                    <span class="text-warning">Set retainer or deliverables</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($existing)
                                                <a href="{{ route('admin.invoices.show', $existing) }}" class="badge bg-success-subtle text-success text-decoration-none">
                                                    <i class="fi fi-rr-check me-1"></i>{{ $existing->invoice_number }} ({{ ucfirst($existing->status) }})
                                                </a>
                                            @elseif(!$project->client)
                                                <span class="badge bg-danger-subtle text-danger">Needs Client</span>
                                            @elseif(bccomp($estTotal, '0', 6) <= 0)
                                                <span class="badge bg-secondary-subtle text-secondary">Needs Amount</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                @if($existing)
                                                    <a href="{{ route('admin.invoices.show', $existing) }}" class="btn btn-sm btn-outline-primary">View</a>
                                                    <a href="{{ route('admin.invoices.bill', $existing) }}" class="btn btn-sm btn-outline-secondary" title="Preview / Print Bill">
                                                        <i class="fi fi-rr-print"></i>
                                                    </a>
                                                    <a href="{{ route('admin.invoices.pdf', $existing) }}" class="btn btn-sm btn-outline-dark" title="Download PDF">
                                                        <i class="fi fi-rr-file-pdf"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.invoices.create', ['project_id' => $project->id, 'billing_month' => $month]) }}" class="btn btn-sm btn-outline-primary">
                                                        Customise
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary" title="Configure billing">
                                                    <i class="fi fi-rr-settings"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fi fi-rr-briefcase fs-2 d-block mb-2 opacity-25"></i>
                                            No Digital Marketing or Monthly Billing projects configured yet.
                                            <div class="mt-2">
                                                <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-primary">Create a Digital Marketing Project</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>

        {{-- History for Selected Month --}}
        <div class="card">
            <div class="card-header border-0 pb-2">
                <h6 class="card-title mb-0">Invoices Issued for {{ $monthLabel }} ({{ $monthlyHistory->count() }})</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Project</th>
                                <th>Client</th>
                                <th>Invoice Date</th>
                                <th>Due Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyHistory as $inv)
                            <tr>
                                <td><a href="{{ route('admin.invoices.show', $inv) }}" class="fw-semibold">{{ $inv->invoice_number }}</a></td>
                                <td>{{ $inv->project?->name ?? '—' }}</td>
                                <td>{{ $inv->client?->name ?? '—' }}</td>
                                <td class="small tabular-nums">{{ $inv->invoice_date->format('d M Y') }}</td>
                                <td class="small tabular-nums">{{ $inv->due_date->format('d M Y') }}</td>
                                <td class="fw-semibold tabular-nums">{{ $inv->currency }} {{ number_format((float) $inv->total_amount, 2) }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ ucfirst($inv->status) }}</span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.invoices.show', $inv) }}" class="btn btn-sm btn-outline-secondary">Open</a>
                                        <a href="{{ route('admin.invoices.bill', $inv) }}" class="btn btn-sm btn-outline-primary" title="Preview / Print Bill">
                                            <i class="fi fi-rr-print"></i>
                                        </a>
                                        <a href="{{ route('admin.invoices.pdf', $inv) }}" class="btn btn-sm btn-outline-dark" title="Download PDF">
                                            <i class="fi fi-rr-file-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No monthly invoices recorded for {{ $monthLabel }}.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('selectAllPending')?.addEventListener('change', function () {
            document.querySelectorAll('.pending-project-cb').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    </script>
    @endpush
</x-app-layout>
