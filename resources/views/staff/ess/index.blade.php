<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h1 class="app-page-title">Employee Self-Service (ESS)</h1>
                <span>Welcome back, {{ $user->name }} &middot; Personal HR, attendance, and payroll hub</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('staff.leaves.create') }}" class="btn btn-primary btn-sm">
                    <i class="fi fi-rr-calendar-plus me-1"></i> Apply for Leave
                </a>
                <a href="{{ route('staff.payslips.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fi fi-rr-money me-1"></i> Payslips
                </a>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="row g-2 mb-3">
            <div class="col-6 col-xl-3">
                <a href="{{ route('staff.leaves.index') }}" class="text-decoration-none d-block h-100">
                    <div class="card st-stat-card st-dash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="st-stat-icon bg-warning-subtle text-warning"><i class="fi fi-rr-calendar-minus"></i></span>
                                <i class="fi fi-rr-arrow-up-right text-muted small"></i>
                            </div>
                            <div class="fs-4 fw-bold tabular-nums lh-1 mb-1" style="color: var(--st-text);">{{ $pendingLeaves }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Pending Leaves</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-xl-3">
                <a href="{{ route('staff.attendance.index') }}" class="text-decoration-none d-block h-100">
                    <div class="card st-stat-card st-dash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="st-stat-icon bg-success-subtle text-success"><i class="fi fi-rr-calendar-clock"></i></span>
                                <i class="fi fi-rr-arrow-up-right text-muted small"></i>
                            </div>
                            @if($todayAttendance)
                                <div class="fw-bold tabular-nums lh-sm" style="color: var(--st-text); font-size:1rem;">
                                    {{ $todayAttendance->check_in ? 'In: '.\Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') : 'Not checked in' }}
                                </div>
                                <div class="text-muted tabular-nums" style="font-size:.76rem;">
                                    {{ $todayAttendance->check_out ? 'Out: '.\Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') : 'Shift active' }}
                                </div>
                            @else
                                <div class="fw-bold text-danger lh-sm" style="font-size:.95rem;">Not checked in</div>
                                <div class="text-muted" style="font-size:.76rem;">Today's attendance</div>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-xl-3">
                <a href="{{ route('staff.tasks.index') }}" class="text-decoration-none d-block h-100">
                    <div class="card st-stat-card st-dash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="st-stat-icon bg-info-subtle text-info"><i class="fi fi-rr-list-check"></i></span>
                                <i class="fi fi-rr-arrow-up-right text-muted small"></i>
                            </div>
                            <div class="fs-4 fw-bold tabular-nums lh-1 mb-1" style="color: var(--st-text);">{{ $currentTasksCount }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Active Tasks</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-xl-3">
                <a href="{{ route('staff.payslips.index') }}" class="text-decoration-none d-block h-100">
                    <div class="card st-stat-card st-dash-card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="st-stat-icon bg-primary-subtle text-primary"><i class="fi fi-rr-money"></i></span>
                                <i class="fi fi-rr-arrow-up-right text-muted small"></i>
                            </div>
                            @if($upcomingPayslip)
                                <div class="fw-bold lh-sm" style="color: var(--st-text); font-size:1rem;">{{ $upcomingPayslip->period_start->format('M Y') }}</div>
                                <div class="text-muted" style="font-size:.76rem;">Latest Payslip Ready</div>
                            @else
                                <div class="fw-bold text-muted lh-sm" style="font-size:.95rem;">No payslips yet</div>
                                <div class="text-muted" style="font-size:.76rem;">Payslips</div>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-2 g-md-3">
            {{-- Left column --}}
            <div class="col-lg-8">
                {{-- Announcements --}}
                <div class="card mb-2 st-dash-card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-megaphone me-2 text-primary"></i>Recent Announcements</h6>
                    </div>
                    <div class="card-body p-0">
                        @forelse($announcements as $ann)
                        <div class="px-3 py-2 border-top">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="fw-semibold small" style="color: var(--st-text);">{{ $ann->title }}</div>
                                <span class="text-muted flex-shrink-0" style="font-size:.72rem;">{{ $ann->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-muted mt-1" style="font-size:.78rem;">{{ \Illuminate\Support\Str::limit($ann->body, 140) }}</div>
                        </div>
                        @empty
                        <div class="px-3 py-3 text-muted text-center border-top small">No announcements yet</div>
                        @endforelse
                    </div>
                </div>

                {{-- My Team --}}
                @if($teammates->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-header border-0 pb-2 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0"><i class="fi fi-rr-users me-2 text-primary"></i>My Team &mdash; {{ $user->department?->name }}</h6>
                        <a href="{{ route('people.directory') }}" class="btn btn-sm btn-link text-decoration-none">Directory</a>
                    </div>
                    <div class="card-body pt-2">
                        <div class="row g-2">
                            @foreach($teammates as $mate)
                            <div class="col-sm-6 col-md-4">
                                <div class="d-flex align-items-center gap-2 p-2 rounded-3 border" style="background: var(--st-surface-subtle);">
                                    @if($mate->avatar_url)
                                        <img src="{{ $mate->avatar_url }}" class="rounded-circle object-fit-cover" width="34" height="34" alt="{{ $mate->name }}">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px;height:34px;font-size:12px;">
                                            {{ $mate->avatar_initials }}
                                        </div>
                                    @endif
                                    <span class="small fw-medium text-truncate" style="color: var(--st-text);">{{ $mate->name }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Right column — Action items --}}
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header border-0 pb-2">
                        <h6 class="card-title mb-0"><i class="fi fi-rr-bell me-2 text-warning"></i>My Pending Requests</h6>
                    </div>
                    <div class="card-body p-0">
                        @if($pendingLeaveRequests->isNotEmpty())
                        <div class="px-3 py-2 border-top">
                            <div class="small fw-bold text-muted text-uppercase mb-1" style="font-size:.7rem;">Leaves Awaiting</div>
                            @foreach($pendingLeaveRequests as $lr)
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="small" style="color: var(--st-text);">{{ $lr->type_label }}</span>
                                <span class="badge bg-{{ $lr->status_color }}-subtle text-{{ $lr->status_color }}">{{ $lr->status_label }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        @if($pendingExpenses->isNotEmpty())
                        <div class="px-3 py-2 border-top">
                            <div class="small fw-bold text-muted text-uppercase mb-1" style="font-size:.7rem;">Expense Claims</div>
                            @foreach($pendingExpenses as $exp)
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="small" style="color: var(--st-text);">{{ \Illuminate\Support\Str::limit($exp->title, 30) }}</span>
                                <span class="badge bg-warning-subtle text-warning">{{ ucfirst($exp->status) }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        @if($pendingLeaveRequests->isEmpty() && $pendingExpenses->isEmpty())
                        <div class="px-3 py-4 text-center text-muted small border-top">No pending requests</div>
                        @endif
                    </div>
                </div>

                {{-- Quick links --}}
                <div class="card">
                    <div class="card-header border-0 pb-2">
                        <h6 class="card-title mb-0"><i class="fi fi-rr-apps me-2 text-primary"></i>Self-Service Shortcuts</h6>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('staff.leaves.create') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-calendar-plus text-warning"></i> <span>Apply for Leave</span>
                        </a>
                        <a href="{{ route('staff.document-requests.create') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-file-copy text-info"></i> <span>Request Document</span>
                        </a>
                        <a href="{{ route('staff.suggestions.create') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-comment-dots text-primary"></i> <span>Submit Suggestion</span>
                        </a>
                        <a href="{{ route('staff.payslips.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-money text-success"></i> <span>My Payslips</span>
                        </a>
                        <a href="{{ route('staff.tax-declarations.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-file-invoice text-secondary"></i> <span>Tax Declarations</span>
                        </a>
                        <a href="{{ route('staff.profile.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                            <i class="fi fi-rr-id-card-clip-alt text-primary"></i> <span>My Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
