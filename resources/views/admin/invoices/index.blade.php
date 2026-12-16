<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h1 class="app-page-title">Invoices</h1>
                <span>Manage client invoices and monthly Digital Marketing billing</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.invoices.monthly') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fi fi-rr-calendar-clock me-1"></i> Monthly Billing (DM)
                </a>
                <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary btn-sm">
                    <i class="fi fi-rr-plus me-1"></i> New Invoice
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Filters --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Client</label>
                        <select name="client_id" class="form-select form-select-sm">
                            <option value="">All Clients</option>
                            @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ request('client_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Project</label>
                        <select name="project_id" class="form-select form-select-sm">
                            <option value="">All Projects</option>
                            @foreach($projects as $p)
                            <option value="{{ $p->id }}" {{ request('project_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Billing Month</label>
                        <input type="month" name="billing_month" value="{{ request('billing_month') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-sm btn-primary">Filter</button>
                        <a href="{{ route('admin.invoices.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Client / Project</th>
                                <th>Billing Month</th>
                                <th>Date</th>
                                <th>Due</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                            @php
                                $colors = ['draft'=>'secondary','sent'=>'info','partial'=>'warning','paid'=>'success','overdue'=>'danger','cancelled'=>'dark'];
                            @endphp
                            <tr>
                                <td><a href="{{ route('admin.invoices.show', $invoice) }}" class="fw-semibold">{{ $invoice->invoice_number }}</a></td>
                                <td>
                                    <div class="fw-medium">{{ $invoice->client?->name }}</div>
                                    @if($invoice->project)
                                    <div class="text-muted small">{{ $invoice->project->name }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($invoice->billing_month)
                                    <span class="badge bg-primary-subtle text-primary">{{ \Carbon\Carbon::createFromFormat('Y-m', $invoice->billing_month)->format('M Y') }}</span>
                                    @else
                                    <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="small tabular-nums">{{ $invoice->invoice_date->format('d M Y') }}</td>
                                <td class="small tabular-nums">{{ $invoice->due_date->format('d M Y') }}</td>
                                <td class="tabular-nums">{{ $invoice->currency }} {{ number_format($invoice->total_amount, 2) }}</td>
                                <td class="tabular-nums">{{ $invoice->currency }} {{ number_format($invoice->amount_paid, 2) }}</td>
                                <td class="tabular-nums">{{ $invoice->currency }} {{ number_format($invoice->balanceDue(), 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $colors[$invoice->status] ?? 'secondary' }}-subtle text-{{ $colors[$invoice->status] ?? 'secondary' }}">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary" title="View Invoice">
                                            <i class="fi fi-rr-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.invoices.bill', $invoice) }}" class="btn btn-sm btn-outline-secondary" title="Preview / Print Bill">
                                            <i class="fi fi-rr-print"></i>
                                        </a>
                                        <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="btn btn-sm btn-outline-dark" title="Download PDF Bill">
                                            <i class="fi fi-rr-file-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">No invoices found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($invoices->hasPages())
            <div class="card-footer">{{ $invoices->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
