<x-app-layout>
    <div class="container-fluid px-2 px-sm-3 px-lg-4">
        @php
          $hour = (int) now()->format('H');
          $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
          $u = Auth::user();
        @endphp

        {{-- Workspace Compact Header --}}
        <div class="app-page-head d-flex flex-wrap gap-2 align-items-center justify-content-between">
          <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <h1 class="app-page-title mb-0">{{ $greeting }}, {{ Str::of($u->name)->explode(' ')->first() }}</h1>
              <span class="badge bg-primary-subtle text-primary">{{ ucfirst($u->role ?? 'staff') }}</span>
            </div>
            <span>{{ now()->format('D, M j, Y') }} &middot; {{ $u->department?->name ?? 'General Workspace' }}</span>
          </div>
          <div class="d-flex flex-wrap gap-1 gap-sm-2">
            <a href="{{ route('staff.ess.index') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-home me-1"></i> ESS
            </a>
            <a href="{{ route('kanban.index') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-layout-fluid me-1"></i> Kanban
            </a>
            <a href="{{ route('chat.index') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-comment-alt me-1"></i> Chat
            </a>
            @if($u->isAdmin())
            <a href="{{ route('admin.payroll.dashboard') }}" class="btn btn-outline-primary btn-sm">
              <i class="fi fi-rr-calculator me-1"></i> Payroll
            </a>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm">
              <i class="fi fi-rr-megaphone me-1"></i> Announce
            </a>
            @endif
          </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 py-2 mb-2 small">
          <i class="fi fi-rr-check-circle"></i>
          <span>{{ session('success') }}</span>
          <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 py-2 mb-2 small" role="alert">
          <i class="fi fi-rr-exclamation"></i>
          <span>{{ session('error') }}</span>
          <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row g-2 g-md-3 align-items-start">

          <div class="col-12 col-xl-8 col-xxl-9">

            @include('dashboard._role-cards')

            {{-- ── Admin stat cards ─────────────────────────────────────────────── --}}
            @if($u->isAdmin() && $adminStats)
            <div class="row g-2 mb-2">
              @php
              $statCards = [
                ['label'=>'Total Staff',     'value'=>$adminStats['total_staff'],        'icon'=>'fi-rr-users',      'color'=>'primary',   'url'=>route('admin.staff.index')],
                ['label'=>'Active Projects', 'value'=>$adminStats['active_projects'],    'icon'=>'fi-rr-briefcase',  'color'=>'info',      'url'=>route('admin.projects.index')],
                ['label'=>'On Leave Today',  'value'=>$adminStats['on_leave'],           'icon'=>'fi-rr-calendar-minus','color'=>'warning', 'url'=>route('admin.leaves.calendar')],
                ['label'=>'Open Bugs',       'value'=>$adminStats['open_bugs'],          'icon'=>'fi-rr-bug',        'color'=>'danger',    'url'=>route('staff.bugs.index')],
                ['label'=>'Pending Tasks',   'value'=>$adminStats['pending_tasks'],      'icon'=>'fi-rr-list-check', 'color'=>'success',   'url'=>route('admin.tasks.index')],
                ['label'=>'Pending Adj.',    'value'=>$adminStats['pending_adjustments'],'icon'=>'fi-rr-sack-dollar','color'=>'secondary', 'url'=>route('admin.payroll.adjustments.index')],
              ];
              @endphp
              @foreach($statCards as $card)
              <div class="col-6 col-sm-4 col-lg-2">
                <a href="{{ $card['url'] }}" class="text-decoration-none d-block h-100">
                  <div class="card st-stat-card st-dash-card h-100 mb-0">
                    <div class="card-body">
                      <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="st-stat-icon bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }}">
                          <i class="fi {{ $card['icon'] }}"></i>
                        </span>
                        <i class="fi fi-rr-arrow-up-right text-muted" style="font-size:.7rem;"></i>
                      </div>
                      <div class="fs-4 fw-bold tabular-nums lh-1 mb-1" style="color: var(--st-text);">{{ $card['value'] }}</div>
                      <div class="text-muted fw-medium text-truncate" style="font-size:.76rem;">{{ $card['label'] }}</div>
                    </div>
                  </div>
                </a>
              </div>
              @endforeach
            </div>

            {{-- Admin HR Alerts --}}
            @if($adminAlerts && ($adminAlerts['probationAlerts']->count() || $adminAlerts['contractAlerts']->count()))
            <div class="row g-2 mb-2">
                @if($adminAlerts['probationAlerts']->count())
                <div class="col-md-6">
                    <div class="card border-warning border-opacity-50 st-dash-card h-100">
                        <div class="card-header border-0 d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0 small fw-bold text-warning"><i class="fi fi-rr-triangle-warning me-1"></i> Probation Ending Soon</h6>
                            <span class="badge bg-warning-subtle text-warning tabular-nums">{{ $adminAlerts['probationAlerts']->count() }}</span>
                        </div>
                        <div class="card-body p-0">
                            @foreach($adminAlerts['probationAlerts'] as $emp)
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top">
                                <div class="fw-medium small text-truncate" style="color: var(--st-text);">{{ $emp->name }}</div>
                                <div class="text-warning small fw-semibold tabular-nums flex-shrink-0 ms-2">{{ \Carbon\Carbon::parse($emp->probation_end_date)->format('d M Y') }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                @if($adminAlerts['contractAlerts']->count())
                <div class="col-md-6">
                    <div class="card border-danger border-opacity-50 st-dash-card h-100">
                        <div class="card-header border-0 d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0 small fw-bold text-danger"><i class="fi fi-rr-file-invoice me-1"></i> Contracts Expiring Soon</h6>
                            <span class="badge bg-danger-subtle text-danger tabular-nums">{{ $adminAlerts['contractAlerts']->count() }}</span>
                        </div>
                        <div class="card-body p-0">
                            @foreach($adminAlerts['contractAlerts'] as $emp)
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top">
                                <div class="min-w-0">
                                    <div class="fw-medium small text-truncate" style="color: var(--st-text);">{{ $emp->name }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">{{ ucwords(str_replace('_',' ',$emp->contract_type)) }}</div>
                                </div>
                                <div class="text-danger small fw-semibold tabular-nums flex-shrink-0 ms-2">{{ \Carbon\Carbon::parse($emp->contract_end_date)->format('d M Y') }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endif
            @endif

            {{-- ── Compact Staff Widgets Row ───────────────────────────────────── --}}
            <div class="row g-2 mb-2">

              {{-- Attendance card --}}
              @php
                $lastPunch = $todayPunches->last();
                $attStatusLabel = 'Not Checked In';
                $attStatusClass = 'secondary';
                if ($attendance) {
                    if ($currentlyIn) {
                        $attStatusLabel = 'Working';
                        $attStatusClass = 'success';
                    } elseif ($lastPunch?->note === 'client_visit') {
                        $attStatusLabel = 'Client Visit';
                        $attStatusClass = 'info';
                    } elseif ($lastPunch?->note === 'urgent') {
                        $attStatusLabel = 'Urgent Out';
                        $attStatusClass = 'warning';
                    } elseif (in_array($lastPunch?->note, ['lunch', 'tea_break', 'personal'], true)) {
                        $attStatusLabel = 'On Break';
                        $attStatusClass = 'warning';
                    } else {
                        $attStatusLabel = 'Checked Out';
                        $attStatusClass = 'secondary';
                    }
                }
              @endphp
              <div class="col-12 col-md-4">
                <div class="card st-dash-card h-100">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-calendar-clock me-1 text-primary"></i> Attendance</h6>
                        <span class="badge bg-{{ $attStatusClass }}-subtle text-{{ $attStatusClass }} d-inline-flex align-items-center gap-1">
                            @if($currentlyIn)<span class="st-pulse-dot bg-success" style="width:6px;height:6px;"></span>@endif
                            {{ $attStatusLabel }}
                        </span>
                    </div>
                    <div class="card-body pt-1 pb-2 d-flex flex-column gap-2">

                        {{-- Worked time / live running attendance timer --}}
                        @if($attendance && ($currentlyIn || ($attendance->worked_minutes ?? 0) > 0))
                        @php
                            $baseSeconds = (int) (($attendance->worked_minutes ?? 0) * 60);
                            $sessionStartTs = ($currentlyIn && $lastPunch) ? $lastPunch->punched_at->timestamp : null;
                            $wh = floor(($attendance->worked_minutes ?? 0) / 60);
                            $wm = ($attendance->worked_minutes ?? 0) % 60;
                        @endphp
                        <div class="rounded-3 px-2 py-1 text-center {{ $currentlyIn ? 'bg-success-subtle text-success border-success' : 'bg-light text-secondary border-secondary' }} border border-opacity-25 tabular-nums small">
                            <i class="fi fi-rr-clock me-1"></i>
                            @if($currentlyIn && $sessionStartTs)
                                <strong id="stAttendanceLiveTimer"
                                        data-base-sec="{{ $baseSeconds }}"
                                        data-start-ts="{{ $sessionStartTs }}">{{ sprintf('%02d:%02d:00', $wh, $wm) }}</strong>
                                <span>worked today</span>
                            @else
                                <strong>{{ sprintf('%02d:%02d', $wh, $wm) }}</strong> worked today
                            @endif
                        </div>
                        @endif

                        {{-- Punch timeline --}}
                        @if($todayPunches->count())
                        <div class="rounded-3 px-2 py-1 border" style="background: var(--st-surface-subtle); max-height: 92px; overflow-y: auto;">
                            @foreach($todayPunches as $punch)
                            <div class="d-flex align-items-center gap-2 py-1">
                                <span class="badge bg-{{ $punch->type === 'in' ? 'success' : 'danger' }}-subtle text-{{ $punch->type === 'in' ? 'success' : 'danger' }}" style="width:36px;font-size:.65rem;">{{ strtoupper($punch->type) }}</span>
                                <span class="small fw-semibold tabular-nums" style="color: var(--st-text); font-size:.78rem;">{{ $punch->punched_at->format('H:i') }}</span>
                                @if($punch->note)
                                <span class="text-muted text-truncate" style="font-size:.72rem;">&mdash; {{ $punch->labelForNote() }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Action buttons --}}
                        <div class="mt-auto">
                        @if(!$attendance || !$currentlyIn)
                            @if(!$attendance)
                                <div class="text-muted mb-2" style="font-size:.78rem;">Ready to start your day? Clock in below.</div>
                                <form action="{{ route('attendance.check-in') }}" method="POST" class="js-attendance-form">
                                    @csrf
                                    <input type="hidden" name="latitude">
                                    <input type="hidden" name="longitude">
                                    <button type="submit" class="btn btn-success btn-sm w-100" data-label="Check In">
                                        <i class="fi fi-rr-sign-in me-1"></i> Check In
                                    </button>
                                </form>
                            @else
                                <div class="text-muted mb-2" style="font-size:.76rem;">
                                    Checked out{{ $lastPunch?->punched_at ? ' at ' . $lastPunch->punched_at->format('H:i') : '' }}{{ $lastPunch?->note ? ' (' . $lastPunch->labelForNote() . ')' : '' }}. Back at work?
                                </div>
                                <form action="{{ route('attendance.check-in') }}" method="POST" class="js-attendance-form">
                                    @csrf
                                    <input type="hidden" name="latitude">
                                    <input type="hidden" name="longitude">
                                    <input type="hidden" name="note" value="">
                                    <button type="submit" class="btn btn-success btn-sm w-100" data-label="Check In">
                                        <i class="fi fi-rr-sign-in me-1"></i> Check In Again
                                    </button>
                                </form>
                            @endif
                        @else
                            <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                @csrf
                                <input type="hidden" name="latitude">
                                <input type="hidden" name="longitude">
                                <input type="hidden" name="note" value="">
                                <button type="submit" class="btn btn-danger w-100 btn-sm" data-label="Check Out">
                                    <i class="fi fi-rr-sign-out me-1"></i> Check Out
                                </button>
                            </form>
                            <div class="mt-2 pt-2 border-top">
                                <div class="row g-1 mb-1">
                                    <div class="col-6">
                                        <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <input type="hidden" name="note" value="client_visit">
                                            <button type="submit" class="btn btn-outline-info btn-sm w-100 px-1" style="font-size:.73rem;" data-label="Client Visit Out">
                                                <i class="fi fi-rr-briefcase"></i> Client Visit
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-6">
                                        <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <input type="hidden" name="note" value="urgent">
                                            <button type="submit" class="btn btn-outline-warning btn-sm w-100 px-1" style="font-size:.73rem;" data-label="Urgent Work Out">
                                                <i class="fi fi-rr-bolt"></i> Urgent Work
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="row g-1">
                                    <div class="col-4">
                                        <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <input type="hidden" name="note" value="lunch">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100 px-1" style="font-size:.72rem;" data-label="Lunch Out">
                                                <i class="fi fi-rr-utensils"></i> Lunch
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-4">
                                        <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <input type="hidden" name="note" value="tea_break">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100 px-1" style="font-size:.72rem;" data-label="Tea Break Out">
                                                <i class="fi fi-rr-mug-hot"></i> Tea
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-4">
                                        <form action="{{ route('attendance.check-out') }}" method="POST" class="js-attendance-form">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <input type="hidden" name="note" value="personal">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm w-100 px-1" style="font-size:.72rem;" data-label="Personal Out">
                                                <i class="fi fi-rr-person-walking"></i> Break
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($geofenceEnabled ?? false)
                        <div class="text-muted mt-1" id="attendance-location-status" aria-live="polite" style="font-size:.74rem;">
                            <i class="fi fi-rr-marker me-1"></i> Location verified on clock in/out.
                        </div>
                        @endif
                        </div>
                    </div>
                    <div class="card-footer border-0">
                        <a href="{{ route('staff.attendance.index') }}" class="btn btn-sm btn-outline-secondary w-100">View Full Attendance</a>
                    </div>
                </div>
              </div>

              {{-- Leave Balances --}}
              <div class="col-12 col-sm-6 col-md-4">
                <div class="card st-dash-card h-100">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-calendar-minus me-1 text-warning"></i> Leave Balance</h6>
                        <span class="badge bg-secondary-subtle text-secondary tabular-nums">{{ now()->year }}</span>
                    </div>
                    <div class="card-body p-0">
                        @forelse($leaveBalances as $balance)
                        <div class="px-3 py-2 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-truncate" style="color: var(--st-text); font-size:.8rem;">{{ $balance->leaveType?->name ?? 'Leave' }}</span>
                                <span class="text-muted tabular-nums flex-shrink-0 ms-2" style="font-size:.75rem;">{{ number_format($balance->available_balance, 1) }} / {{ number_format(($balance->opening_balance + $balance->carry_forward_days + $balance->accrued_days), 1) }} d</span>
                            </div>
                            @php
                                $total = ($balance->opening_balance + $balance->carry_forward_days + $balance->accrued_days);
                                $pct = $total > 0 ? min(100, round($balance->available_balance / $total * 100)) : 0;
                                $barColor = $pct > 50 ? 'success' : ($pct > 20 ? 'warning' : 'danger');
                            @endphp
                            <div class="progress rounded-pill" style="height:4px;">
                                <div class="progress-bar bg-{{ $barColor }}" style="width:{{ $pct }}%"></div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-3 px-3 small border-top">No leave balances for {{ now()->year }}.</div>
                        @endforelse
                    </div>
                    <div class="card-footer border-0 mt-auto">
                        <a href="{{ route('staff.leaves.create') }}" class="btn btn-sm btn-outline-primary w-100">Apply for Leave</a>
                    </div>
                </div>
              </div>

              {{-- Today's Time / Running Timer --}}
              <div class="col-12 col-sm-6 col-md-4">
                <div class="card st-dash-card h-100">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-clock me-1 text-info"></i> Today's Time</h6>
                        @if($runningTimer)
                        <span class="badge bg-success-subtle text-success d-inline-flex align-items-center gap-1">
                            <span class="st-pulse-dot bg-success" style="width:6px;height:6px;"></span> Live
                        </span>
                        @endif
                    </div>
                    <div class="card-body pt-1 pb-2 d-flex flex-column justify-content-between gap-2">
                        @php
                            $loggedH = floor($todayLoggedMinutes / 60);
                            $loggedM = $todayLoggedMinutes % 60;
                        @endphp
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3 border" style="background: var(--st-surface-subtle);">
                            <span class="text-muted small">Logged Today</span>
                            <span class="fs-4 fw-bold text-primary tabular-nums lh-1">{{ sprintf('%02d', $loggedH) }}:{{ sprintf('%02d', $loggedM) }}</span>
                        </div>

                        @if($runningTimer)
                        <div class="rounded-3 p-2 bg-success-subtle border border-success border-opacity-25">
                            <div class="d-flex align-items-center gap-2">
                                <span class="st-pulse-dot bg-success flex-shrink-0"></span>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="small fw-semibold text-truncate" style="color: var(--st-text);">{{ $runningTimer->trackable?->title ?? 'Timer Running' }}</div>
                                    <div class="text-muted tabular-nums" style="font-size:.7rem;">Started {{ $runningTimer->start_time->format('H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm w-100 dashboard-stop-timer-btn" data-bs-toggle="modal" data-bs-target="#dashboardStopTimerModal">
                            <i class="fi fi-rr-stop me-1"></i> Stop Timer
                        </button>
                        @else
                        <div class="text-center text-muted py-2" style="font-size:.78rem;">No active timer running. Start one from Tasks or Bugs.</div>
                        @endif
                    </div>
                    <div class="card-footer border-0 mt-auto">
                        <a href="{{ route('staff.time-log.index') }}" class="btn btn-sm btn-outline-secondary w-100">View Time Log</a>
                    </div>
                </div>
              </div>
            </div>

            {{-- ── Tasks & Bugs Row ────────────────────────────────────────────── --}}
            <div class="row g-2">
              {{-- Pending tasks --}}
              <div class="col-12 col-md-6">
                <div class="card st-dash-card h-100">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-list-check me-1 text-primary"></i> My Pending Tasks</h6>
                        <a href="{{ route('staff.tasks.index') }}" class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:.78rem;">View All</a>
                    </div>
                    <div class="card-body p-0">
                        @if(count($pendingTasks) > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($pendingTasks as $task)
                            <li class="list-group-item px-3 py-2">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate" style="color: var(--st-text); font-size:.82rem;">{{ $task->title }}</div>
                                        <div class="text-muted tabular-nums" style="font-size:.7rem;">Due: {{ $task->due_date ?? 'No due date' }}</div>
                                    </div>
                                    <span class="badge bg-info-subtle text-info flex-shrink-0" style="font-size:.68rem;">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <div class="text-muted text-center py-3 px-3 border-top small">
                          <i class="fi fi-rr-check-circle me-1 opacity-50"></i>
                          You're all caught up on tasks.
                        </div>
                        @endif
                    </div>
                </div>
              </div>

              {{-- Assigned bugs --}}
              <div class="col-12 col-md-6">
                <div class="card st-dash-card h-100">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-bug me-1 text-danger"></i> Assigned Bugs</h6>
                        <a href="{{ route('staff.bugs.index') }}" class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:.78rem;">View All</a>
                    </div>
                    <div class="card-body p-0">
                        @if(count($assignedBugs) > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($assignedBugs as $bug)
                            <li class="list-group-item px-3 py-2">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate" style="color: var(--st-text); font-size:.82rem;">{{ $bug->title }}</div>
                                        <div class="text-muted" style="font-size:.7rem;">Severity: {{ ucfirst($bug->severity) }}</div>
                                    </div>
                                    @php
                                    $bc = ['open'=>'danger','in_progress'=>'warning','resolved'=>'info'][$bug->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $bc }}-subtle text-{{ $bc }} flex-shrink-0" style="font-size:.68rem;">{{ ucfirst(str_replace('_',' ',$bug->status)) }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <div class="text-muted text-center py-3 px-3 border-top small">
                          <i class="fi fi-rr-shield-check me-1 opacity-50"></i>
                          No active bugs assigned.
                        </div>
                        @endif
                    </div>
                </div>
              </div>
            </div>
          </div>

          {{-- ── Right Rail: Announcements, Celebrations, Quick Links ─────────── --}}
          <div class="col-12 col-xl-4 col-xxl-3">
            {{-- Announcements --}}
            <div class="card st-dash-card mb-2">
              <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 small fw-bold"><i class="fi fi-rr-megaphone me-1 text-primary"></i> Announcements</h6>
                @if($u->isAdmin())
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:.78rem;">New</a>
                @endif
              </div>
              <div class="card-body p-0">
                @forelse($announcements as $announcement)
                <div class="px-3 py-2 border-top">
                  <div class="d-flex justify-content-between align-items-baseline gap-2">
                    <div class="fw-semibold text-truncate" style="color: var(--st-text); font-size:.82rem;">{{ $announcement->title }}</div>
                    <span class="text-muted flex-shrink-0" style="font-size: 0.68rem;">{{ $announcement->created_at->diffForHumans(null, true) }}</span>
                  </div>
                  <div class="text-muted mt-1" style="font-size: 0.74rem;">{{ Str::limit($announcement->body, 85) }}</div>
                </div>
                @empty
                <div class="py-3 px-3 text-center text-muted small border-top">No announcements yet.</div>
                @endforelse
              </div>
              @if($u->isAdmin())
              <div class="card-footer border-0">
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary w-100 btn-sm">Manage Announcements</a>
              </div>
              @endif
            </div>

            {{-- Celebrations --}}
            <div class="card st-dash-card mb-2">
              <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0 small fw-bold">Celebrations This Week</h6>
                <a href="{{ route('people.directory') }}" class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:.78rem;">Directory</a>
              </div>
              <div class="card-body p-0 border-top">
                @include('people._celebrations', ['celebrations' => $celebrations ?? collect(), 'emptyText' => 'No birthdays or anniversaries in the next 7 days.'])
              </div>
            </div>

            {{-- Compact Quick Links Grid --}}
            <div class="card st-dash-card">
              <div class="card-header border-0">
                <h6 class="card-title mb-0 small fw-bold">Quick Links</h6>
              </div>
              <div class="card-body pt-1 border-top">
                <div class="row g-2">
                  <div class="col-6">
                    <a href="{{ route('staff.leaves.create') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-calendar-minus text-warning"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Apply Leave</span>
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="{{ route('staff.time-log.index') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-clock text-primary"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Log Time</span>
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="{{ route('staff.daily-status-reports.create') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-document text-info"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Submit DSR</span>
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="{{ route('staff.bugs.create') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-bug text-danger"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Report Bug</span>
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="{{ route('staff.payslips.index') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-money text-success"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Payslips</span>
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="{{ route('chat.index') }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none" style="color: var(--st-text); background: var(--st-surface-subtle);">
                      <i class="fi fi-rr-comment-alt text-primary"></i>
                      <span class="fw-medium text-truncate" style="font-size:.78rem;">Open Chat</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

    </div>

{{-- Stop Timer Modal (shown when dashboard has a running timer) --}}
@if($runningTimer ?? false)
<div class="modal fade" id="dashboardStopTimerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Stop Timer & Update Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3">
                    <i class="fi fi-rr-clock me-1"></i>
                    <strong>{{ $runningTimer->trackable?->title ?? 'Timer Running' }}</strong>
                    &mdash; started at {{ $runningTimer->start_time->format('H:i') }}
                </div>
                <form id="dashboardStopTimerForm">
                    <div class="mb-3">
                        <label class="form-label">Description (What did you do?) <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="dashTimerDescription" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" id="dashTimerCategory">
                            <option value="">— Loading categories… —</option>
                        </select>
                        <div class="form-text" id="dashCategoryBillableHint"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <input type="text" class="form-control" id="dashTimerNotes" maxlength="500" placeholder="Optional internal notes">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Update Status</label>
                        <select class="form-select" id="dashTimerStatus" required>
                            <option value="in_progress">In Progress</option>
                            <option value="review">Review</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="dashConfirmStopTimer">Save & Stop</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';

    const stopModal = document.getElementById('dashboardStopTimerModal');
    if (!stopModal) return;

    stopModal.addEventListener('show.bs.modal', function () {
        fetch('{{ route("time-tracker.categories") }}', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })
        .then(r => r.json())
        .then(cats => {
            const sel = document.getElementById('dashTimerCategory');
            sel.innerHTML = '<option value="">— No category —</option>';
            cats.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.name + (c.is_billable ? ' (Billable)' : ' (Non-billable)');
                opt.dataset.billable = c.is_billable ? '1' : '0';
                sel.appendChild(opt);
            });
        })
        .catch(() => {
            document.getElementById('dashTimerCategory').innerHTML = '<option value="">— Categories unavailable —</option>';
        });
    });

    document.getElementById('dashTimerCategory').addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const hint = document.getElementById('dashCategoryBillableHint');
        if (opt && opt.dataset.billable === '1') {
            hint.textContent = 'This entry will be counted as billable.';
            hint.className = 'form-text text-success';
        } else if (opt && opt.value) {
            hint.textContent = 'This entry will be counted as non-billable.';
            hint.className = 'form-text text-muted';
        } else {
            hint.textContent = '';
        }
    });

    document.getElementById('dashConfirmStopTimer').addEventListener('click', function () {
        const description = document.getElementById('dashTimerDescription').value.trim();
        const status      = document.getElementById('dashTimerStatus').value;
        const category_id = document.getElementById('dashTimerCategory').value || null;
        const notes       = document.getElementById('dashTimerNotes').value.trim() || null;

        if (!description) { alert('Please enter a description'); return; }

        this.disabled = true;
        fetch('{{ route("time-tracker.stop") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ description, status, category_id, notes })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) { location.reload(); }
            else { alert(data.error || 'Error stopping timer'); this.disabled = false; }
        })
        .catch(() => { alert('Network error. Please try again.'); this.disabled = false; });
    });
});
</script>
@endpush
@endif

@if($geofenceEnabled ?? false)
@push('scripts')
<script>
document.querySelectorAll('.js-attendance-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (form.dataset.located === '1') {
            return;
        }
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const status = document.getElementById('attendance-location-status');
        const say = function (text, isError) {
            if (!status) return;
            status.textContent = text;
            status.classList.toggle('text-danger', !!isError);
            status.classList.toggle('text-muted', !isError);
        };
        const reset = function () {
            button.disabled = false;
            button.textContent = button.dataset.label;
        };

        if (!navigator.geolocation) {
            say('This browser cannot share a location, so you cannot clock in here. Try your phone, or ask HR to regularise your attendance.', true);
            return;
        }

        button.disabled = true;
        button.textContent = 'Getting your location…';
        say('Checking where you are. Your browser may ask for permission.');

        navigator.geolocation.getCurrentPosition(function (position) {
            form.querySelector('[name="latitude"]').value  = position.coords.latitude;
            form.querySelector('[name="longitude"]').value = position.coords.longitude;
            form.dataset.located = '1';
            button.textContent = button.dataset.label + '…';
            form.submit();
        }, function (error) {
            reset();
            if (error.code === error.PERMISSION_DENIED) {
                say('Location access is blocked. Allow location for this site in your browser settings, then try again.', true);
            } else if (error.code === error.TIMEOUT) {
                say('Finding your location took too long. Move near a window or turn on Wi-Fi, then try again.', true);
            } else {
                say('Your location could not be found. Check that location services are on, then try again.', true);
            }
        }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    });
});
</script>
@endpush
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const liveEl = document.getElementById('stAttendanceLiveTimer');
    if (!liveEl) return;

    const baseSec = parseInt(liveEl.dataset.baseSec || '0', 10);
    const startTs = parseInt(liveEl.dataset.startTs || '0', 10);
    if (!startTs) return;

    function tick() {
        const nowTs = Math.floor(Date.now() / 1000);
        const total = Math.max(0, baseSec + Math.max(0, nowTs - startTs));
        const h = Math.floor(total / 3600);
        const m = Math.floor((total % 3600) / 60);
        const s = total % 60;
        const pad = (n) => String(n).padStart(2, '0');
        liveEl.textContent = pad(h) + ':' + pad(m) + ':' + pad(s);
    }

    tick();
    setInterval(tick, 1000);
});
</script>
@endpush
</x-app-layout>
