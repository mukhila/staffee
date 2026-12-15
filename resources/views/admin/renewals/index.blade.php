<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h1 class="app-page-title">Domain &amp; Server Renewals</h1>
                <span>Track Domain Renewals, Domain Registrations, and Server Renewals with automated alerts</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.renewals.check-alerts') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm">
                        <i class="fi fi-rr-bell me-1"></i> Check &amp; Send Alerts Now
                    </button>
                </form>
                <a href="{{ route('admin.renewals.create') }}" class="btn btn-primary btn-sm">
                    <i class="fi fi-rr-plus me-1"></i> Add Domain / Server
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        {{-- KPI Summary --}}
        <div class="row g-3 mb-3">
            <div class="col-6 col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="st-stat-icon bg-primary-subtle text-primary"><i class="fi fi-rr-globe"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums" style="color: var(--st-text);">{{ $stats['total'] }}</div>
                    <div class="text-muted small">Active Tracked Items</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="st-stat-icon bg-warning-subtle text-warning"><i class="fi fi-rr-time-half-past"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums text-warning">{{ $stats['expiring_30'] }}</div>
                    <div class="text-muted small">Expiring in 30 Days</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="st-stat-icon bg-danger-subtle text-danger"><i class="fi fi-rr-triangle-warning"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums text-danger">{{ $stats['expired'] }}</div>
                    <div class="text-muted small">Expired / Overdue</div>
                </div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card st-stat-card h-100 mb-0"><div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="st-stat-icon bg-info-subtle text-info"><i class="fi fi-rr-add-document"></i></span>
                    </div>
                    <div class="fs-3 fw-bold tabular-nums text-info">{{ $stats['pending_reg'] }}</div>
                    <div class="text-muted small">Pending Registrations</div>
                </div></div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label mb-1">Search</label>
                        <input type="search" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Domain, server, provider, or account…">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Category</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach($types as $val => $label)
                            <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $val => $label)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-sm btn-primary">Filter</button>
                        <a href="{{ route('admin.renewals.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Renewals Table --}}
        <div class="card overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Domain / Server</th>
                                <th>Category</th>
                                <th>Client / Project</th>
                                <th>Provider</th>
                                <th>Renewal / Target Date</th>
                                <th>Cost</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($renewals as $renewal)
                            @php
                                $days = $renewal->daysRemaining();
                                $typeIcon = match($renewal->type) {
                                    'domain_renewal'      => 'fi-rr-globe text-primary',
                                    'domain_registration' => 'fi-rr-add-document text-info',
                                    'server_renewal'      => 'fi-rr-server text-warning',
                                    default               => 'fi-rr-bell',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="fi {{ $typeIcon }}"></i>
                                        <div>
                                            <div class="fw-semibold" style="color: var(--st-text);">{{ $renewal->name }}</div>
                                            @if($renewal->auto_renew)
                                            <span class="badge bg-success-subtle text-success" style="font-size:.66rem;">Auto-renew ON</span>
                                            @endif
                                            @if($renewal->last_notified_at)
                                            <span class="text-muted" style="font-size:.68rem;">Alerted {{ $renewal->last_notified_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $renewal->typeLabel() }}</span>
                                    <div class="text-muted small mt-1">{{ \App\Models\Client\InfrastructureRenewal::CYCLES[$renewal->billing_cycle] ?? $renewal->billing_cycle }}</div>
                                </td>
                                <td>
                                    <div class="small fw-medium">{{ $renewal->client?->name ?? 'Internal' }}</div>
                                    @if($renewal->project)
                                    <div class="text-muted" style="font-size:.72rem;">{{ $renewal->project->name }}</div>
                                    @endif
                                </td>
                                <td class="small">
                                    <div>{{ $renewal->provider ?: '—' }}</div>
                                    @if($renewal->account_reference)
                                    <div class="text-muted" style="font-size:.72rem;">{{ $renewal->account_reference }}</div>
                                    @endif
                                </td>
                                <td class="tabular-nums">
                                    <div class="fw-semibold small" style="color: var(--st-text);">{{ $renewal->expiry_date->format('d M Y') }}</div>
                                    @if(!in_array($renewal->status, ['cancelled', 'renewed']))
                                        @if($days < 0)
                                        <span class="badge bg-danger-subtle text-danger">Overdue {{ abs($days) }}d</span>
                                        @elseif($days === 0)
                                        <span class="badge bg-danger text-white">Due Today</span>
                                        @elseif($days <= 30)
                                        <span class="badge bg-warning-subtle text-warning">{{ $days }}d left</span>
                                        @else
                                        <span class="text-muted small">{{ $days }}d left</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="small tabular-nums fw-medium">
                                    {{ $renewal->currency }} {{ number_format((float) $renewal->renewal_cost, 2) }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $renewal->statusBadgeColor() }}-subtle text-{{ $renewal->statusBadgeColor() }}">
                                        {{ \App\Models\Client\InfrastructureRenewal::STATUSES[$renewal->status] ?? ucfirst($renewal->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            @if(!in_array($renewal->status, ['cancelled', 'renewed']))
                                            <li>
                                                <form method="POST" action="{{ route('admin.renewals.mark-renewed', $renewal) }}">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="fi fi-rr-check me-1"></i> Mark Renewed
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($renewal->client_id)
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.invoices.create', ['renewal_id' => $renewal->id]) }}">
                                                    <i class="fi fi-rr-file-invoice me-1"></i> Bill Client
                                                </a>
                                            </li>
                                            @endif
                                            <li><a class="dropdown-item" href="{{ route('admin.renewals.edit', $renewal) }}">Edit</a></li>
                                            <li>
                                                <form method="POST" action="{{ route('admin.renewals.destroy', $renewal) }}" onsubmit="return confirm('Delete this renewal entry?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">Delete</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fi fi-rr-globe fs-2 d-block mb-2 opacity-25"></i>
                                    No Domain Renewals, Registrations, or Server Renewals tracked yet.
                                    <div class="mt-2">
                                        <a href="{{ route('admin.renewals.create') }}" class="btn btn-sm btn-primary">Add First Item</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($renewals->hasPages())
            <div class="card-footer">{{ $renewals->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
