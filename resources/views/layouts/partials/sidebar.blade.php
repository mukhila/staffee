<!-- begin::Staffee Sidebar Menu -->
@php
  $u = Auth::user();
  $c = $navCounts ?? [];
@endphp
<aside class="app-menubar" id="appMenubar">
  <div class="app-navbar-brand">
    <a class="st-brand-link" href="{{ route('dashboard') }}">
      <img src="{{ asset('assets/images/logo.png') }}" alt="Staffee logo" class="st-brand-logo">
      <div class="st-brand-text min-w-0">
        <div class="st-brand-title text-truncate">Staffee</div>
        <div class="st-brand-sub text-truncate">Workforce OS</div>
      </div>
    </a>
  </div>

  <nav class="app-navbar" data-simplebar>
    {{-- Live Menu Filter --}}
    <div class="st-sidebar-filter position-relative">
      <i class="fi fi-rr-search position-absolute text-muted" style="left: 11px; top: 9px; font-size: 0.78rem;"></i>
      <input type="search" id="stSidebarFilter" class="st-sidebar-filter-input" placeholder="Filter menu…" aria-label="Filter navigation menu">
    </div>

    {{-- Top Overview Links --}}
    <a class="st-nav-top-link" href="{{ route('dashboard') }}">
      <i class="fi fi-rr-apps"></i>
      <span class="st-nav-label">Dashboard</span>
    </a>
    <a class="st-nav-top-link" href="{{ route('staff.ess.index') }}">
      <i class="fi fi-rr-home"></i>
      <span class="st-nav-label">ESS Portal</span>
    </a>

    {{-- ── ADMIN & MANAGEMENT MODULES ──────────────────────────────────────── --}}
    @if($u->isAdmin() || $u->hasAnyPermission(['view-staff', 'view-attendance', 'approve-leave', 'manage-attendance', 'view-projects', 'view-tasks', 'view-reports', 'view-monitoring', 'view-screenshots', 'manage-monitoring']))
    <div class="st-nav-section-label">Administration</div>

    {{-- Staff, Leave & Attendance --}}
    @if($u->hasAnyPermission(['view-staff', 'bulk-import-staff', 'view-attendance', 'approve-leave', 'manage-attendance']) || $u->isAdmin())
    @php
      $peopleBadge = ($c['pending_leaves'] ?? 0) + ($c['pending_regularizations'] ?? 0) + ($c['pending_comp_off'] ?? 0) + ($c['pending_exceptions'] ?? 0);
    @endphp
    <div class="st-nav-group" data-group-id="admin-people" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-users"></i></span>
        <span class="st-nav-label">Staff & Attendance</span>
        @if($peopleBadge > 0)
        <span class="st-nav-badge bg-warning-subtle text-warning tabular-nums">{{ $peopleBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        @if($u->hasPermission('view-staff'))
        <li><a class="st-nav-link" href="{{ route('admin.staff.index') }}"><span class="st-nav-label">Staff Directory</span></a></li>
        @endif
        @if($u->hasPermission('bulk-import-staff'))
        <li><a class="st-nav-link" href="{{ route('admin.staff.import') }}"><span class="st-nav-label">Bulk Import</span></a></li>
        @endif
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.departments.index') }}"><span class="st-nav-label">Departments</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.roles.index') }}"><span class="st-nav-label">Roles</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.roles.matrix') }}"><span class="st-nav-label">Permission Matrix</span></a></li>
        @endif
        @if($u->hasPermission('view-attendance'))
        <li><a class="st-nav-link" href="{{ route('admin.attendances.index') }}"><span class="st-nav-label">Attendance Logs</span></a></li>
        @endif
        @if($u->hasPermission('manage-attendance'))
        <li>
          <a class="st-nav-link" href="{{ route('admin.attendances.regularizations.index') }}">
            <span class="st-nav-label">Regularisations</span>
            @if(($c['pending_regularizations'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_regularizations'] }}</span>@endif
          </a>
        </li>
        @endif
        @if($u->hasPermission('approve-leave'))
        <li>
          <a class="st-nav-link" href="{{ route('admin.leaves.index') }}">
            <span class="st-nav-label">Leave Requests</span>
            @if(($c['pending_leaves'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_leaves'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.leaves.approvals') }}"><span class="st-nav-label">Leave Approvals</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.leaves.calendar') }}"><span class="st-nav-label">Leave Calendar</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.leaves.comp-off.index') }}">
            <span class="st-nav-label">Comp-Off Claims</span>
            @if(($c['pending_comp_off'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_comp_off'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.leaves.delegations.index') }}"><span class="st-nav-label">Approval Delegation</span></a></li>
        @endif
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.leaves.types.index') }}"><span class="st-nav-label">Leave Types</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.leaves.policies.index') }}"><span class="st-nav-label">Leave Policies</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.leaves.balances.index') }}"><span class="st-nav-label">Leave Balances</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.shifts.dashboard') }}">
            <span class="st-nav-label">Shifts Dashboard</span>
            @if(($c['pending_exceptions'] ?? 0) > 0)<span class="st-nav-badge bg-danger text-white">{{ $c['pending_exceptions'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.shifts.index') }}"><span class="st-nav-label">Shift Definitions</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.shifts.assignments.index') }}"><span class="st-nav-label">Shift Assignments</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.shifts.exceptions.index') }}"><span class="st-nav-label">Shift Exceptions</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.shifts.change-requests.index') }}"><span class="st-nav-label">Shift Change Requests</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.shifts.holidays.index') }}"><span class="st-nav-label">Holidays</span></a></li>
        @endif
      </ul>
    </div>
    @endif

    {{-- HR Lifecycle & Talent --}}
    @if($u->isAdmin())
    @php
      $hrBadge = ($c['pending_promotions'] ?? 0) + ($c['pending_resignations'] ?? 0) + ($c['active_terminations'] ?? 0) + ($c['pending_transfers'] ?? 0) + ($c['active_warnings'] ?? 0);
    @endphp
    <div class="st-nav-group" data-group-id="admin-hr" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-people"></i></span>
        <span class="st-nav-label">HR, Talent & Assets</span>
        @if($hrBadge > 0)
        <span class="st-nav-badge bg-info-subtle text-info tabular-nums">{{ $hrBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('admin.hr.dashboard') }}"><span class="st-nav-label">HR Dashboard</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.hr.employees.index') }}"><span class="st-nav-label">Employee Profiles</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.recruitment.postings.index') }}"><span class="st-nav-label">Recruitment</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.onboarding.index') }}"><span class="st-nav-label">Onboarding</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.learning.courses.index') }}"><span class="st-nav-label">Learning & Courses</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.performance.cycles.index') }}"><span class="st-nav-label">Performance Cycles</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.hr.promotions.index') }}">
            <span class="st-nav-label">Promotions</span>
            @if(($c['pending_promotions'] ?? 0) > 0)<span class="st-nav-badge bg-info text-white">{{ $c['pending_promotions'] }}</span>@endif
          </a>
        </li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.hr.transfers.index') }}">
            <span class="st-nav-label">Transfers</span>
            @if(($c['pending_transfers'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_transfers'] }}</span>@endif
          </a>
        </li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.hr.warnings.index') }}">
            <span class="st-nav-label">Warnings</span>
            @if(($c['active_warnings'] ?? 0) > 0)<span class="st-nav-badge bg-danger text-white">{{ $c['active_warnings'] }}</span>@endif
          </a>
        </li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.hr.resignations.index') }}">
            <span class="st-nav-label">Resignations</span>
            @if(($c['pending_resignations'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_resignations'] }}</span>@endif
          </a>
        </li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.hr.terminations.index') }}">
            <span class="st-nav-label">Terminations</span>
            @if(($c['active_terminations'] ?? 0) > 0)<span class="st-nav-badge bg-danger text-white">{{ $c['active_terminations'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.assets.index') }}"><span class="st-nav-label">Assets & Equipment</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.document-requests.index') }}"><span class="st-nav-label">Document Requests</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.suggestions.index') }}"><span class="st-nav-label">Suggestions Box</span></a></li>
      </ul>
    </div>
    @endif

    {{-- Projects & Time Tracking --}}
    @if($u->hasAnyPermission(['view-projects', 'view-tasks']) || $u->isAdmin())
    <div class="st-nav-group" data-group-id="admin-projects" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-briefcase"></i></span>
        <span class="st-nav-label">Projects & Time</span>
        @if(($c['pending_time_approvals'] ?? 0) > 0)
        <span class="st-nav-badge bg-danger-subtle text-danger tabular-nums">{{ $c['pending_time_approvals'] }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        @if($u->hasPermission('view-projects'))
        <li><a class="st-nav-link" href="{{ route('admin.projects.index') }}"><span class="st-nav-label">Projects</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.projects.workload') }}"><span class="st-nav-label">Team Workload</span></a></li>
        @endif
        @if($u->hasPermission('view-tasks'))
        <li><a class="st-nav-link" href="{{ route('admin.tasks.index') }}"><span class="st-nav-label">All Tasks</span></a></li>
        @endif
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.time.index') }}"><span class="st-nav-label">Time Logs</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.time-entries.approvals.index') }}">
            <span class="st-nav-label">Time Approvals</span>
            @if(($c['pending_time_approvals'] ?? 0) > 0)<span class="st-nav-badge bg-danger text-white">{{ $c['pending_time_approvals'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.time.reports.index') }}"><span class="st-nav-label">Time Reports</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.time.categories.index') }}"><span class="st-nav-label">Time Categories</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.time.rates.index') }}"><span class="st-nav-label">Billable Rates</span></a></li>
        @endif
      </ul>
    </div>
    @endif

    {{-- Finance, Payroll, Clients & Billing --}}
    @if($u->isAdmin())
    @php $financeBadge = ($c['pending_adjustments'] ?? 0) + ($c['due_renewals'] ?? 0); @endphp
    <div class="st-nav-group" data-group-id="admin-finance" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-sack-dollar"></i></span>
        <span class="st-nav-label">Payroll & Finance</span>
        @if($financeBadge > 0)
        <span class="st-nav-badge bg-warning-subtle text-warning tabular-nums">{{ $financeBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('admin.payroll.dashboard') }}"><span class="st-nav-label">Payroll Dashboard</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.runs.index') }}"><span class="st-nav-label">Payroll Runs</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.bank-export') }}"><span class="st-nav-label">Bank Export</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.salary-structures.index') }}"><span class="st-nav-label">Salary Structures</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.payroll.adjustments.index') }}">
            <span class="st-nav-label">Adjustments</span>
            @if(($c['pending_adjustments'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['pending_adjustments'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.tax-regimes.index') }}"><span class="st-nav-label">Tax Regimes</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.loans.index') }}"><span class="st-nav-label">Employee Loans</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.benefit-deductions.index') }}"><span class="st-nav-label">Benefit Deductions</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.payroll.tax-declarations.index') }}"><span class="st-nav-label">Tax Declarations</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.expenses.index') }}"><span class="st-nav-label">Expense Claims</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.expense-categories.index') }}"><span class="st-nav-label">Expense Categories</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.clients.index') }}"><span class="st-nav-label">Clients</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.invoices.index') }}"><span class="st-nav-label">Invoices</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.invoices.monthly') }}"><span class="st-nav-label">Monthly Billing (DM)</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('admin.renewals.index') }}">
            <span class="st-nav-label">Domain &amp; Server Renewals</span>
            @if(($c['due_renewals'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['due_renewals'] }}</span>@endif
          </a>
        </li>
      </ul>
    </div>
    @endif

    {{-- Monitoring & Analytics --}}
    @if($u->hasAnyPermission(['view-monitoring', 'view-screenshots', 'manage-monitoring', 'view-reports']))
    <div class="st-nav-group" data-group-id="admin-monitoring" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-chart-histogram"></i></span>
        <span class="st-nav-label">Monitoring & Insights</span>
        @if(($c['online_monitoring'] ?? 0) > 0)
        <span class="st-nav-badge bg-success-subtle text-success tabular-nums">{{ $c['online_monitoring'] }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        @if($u->hasPermission('view-monitoring'))
        <li>
          <a class="st-nav-link" href="{{ route('admin.monitoring.index') }}">
            <span class="st-nav-label">Live Status</span>
            @if(($c['online_monitoring'] ?? 0) > 0)<span class="st-nav-badge bg-success text-white">{{ $c['online_monitoring'] }}</span>@endif
          </a>
        </li>
        @endif
        @if($u->hasPermission('manage-monitoring'))
        <li><a class="st-nav-link" href="{{ route('admin.monitoring.settings.index') }}"><span class="st-nav-label">Settings & Tokens</span></a></li>
        @endif
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.monitoring.app-rules.index') }}"><span class="st-nav-label">Productivity Rules</span></a></li>
        @endif
        @if($u->hasPermission('view-reports'))
        <li><a class="st-nav-link" href="{{ route('admin.monitoring.reports.daily') }}"><span class="st-nav-label">Monitoring Reports</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.reports.index') }}"><span class="st-nav-label">Operations Reports</span></a></li>
        @endif
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.analytics.workforce') }}"><span class="st-nav-label">Workforce Analytics</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.analytics.attendance') }}"><span class="st-nav-label">Attendance Analytics</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.analytics.leaves') }}"><span class="st-nav-label">Leave Analytics</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.analytics.turnover') }}"><span class="st-nav-label">Turnover Analytics</span></a></li>
        @endif
      </ul>
    </div>
    @endif

    {{-- System Settings --}}
    @if($u->isAdmin())
    <div class="st-nav-group" data-group-id="admin-system" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-settings"></i></span>
        <span class="st-nav-label">System & Security</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('admin.settings.index') }}"><span class="st-nav-label">Company Settings</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.audit-logs.index') }}"><span class="st-nav-label">Audit Log</span></a></li>
        <li><a class="st-nav-link" href="{{ route('admin.imports.index') }}"><span class="st-nav-label">Import Data</span></a></li>
      </ul>
    </div>
    @endif
    @endif

    {{-- ── PERSONAL WORKSPACE (ALL USERS) ───────────────────────────────────── --}}
    <div class="st-nav-section-label">My Workspace</div>

    <div class="st-nav-group" data-group-id="my-work" data-default-open="true">
      <button type="button" class="st-nav-group-btn" aria-expanded="true">
        <span class="st-nav-icon"><i class="fi fi-rr-list-check"></i></span>
        <span class="st-nav-label">My Work & QA</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('staff.tasks.index') }}"><span class="st-nav-label">My Tasks</span></a></li>
        <li><a class="st-nav-link" href="{{ route('kanban.index') }}"><span class="st-nav-label">Kanban Board</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.bugs.index') }}"><span class="st-nav-label">Bugs</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.test-cases.index') }}"><span class="st-nav-label">Test Cases</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.daily-status-reports.index') }}"><span class="st-nav-label">Daily Status Report</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.performance.index') }}"><span class="st-nav-label">Performance Review</span></a></li>
      </ul>
    </div>

    <div class="st-nav-group" data-group-id="my-time" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-clock"></i></span>
        <span class="st-nav-label">Time & Attendance</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('staff.time-log.index') }}"><span class="st-nav-label">My Time Log</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.my-activity.index') }}"><span class="st-nav-label">My Activity</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.attendance.index') }}"><span class="st-nav-label">My Attendance</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.attendance.regularizations.index') }}"><span class="st-nav-label">Regularisation</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.comp-off.index') }}"><span class="st-nav-label">Comp-Off</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.shifts.index') }}"><span class="st-nav-label">My Shift</span></a></li>
      </ul>
    </div>

    <div class="st-nav-group" data-group-id="my-hr" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-calendar-minus"></i></span>
        <span class="st-nav-label">Leave, Assets & Growth</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('staff.leaves.index') }}"><span class="st-nav-label">My Leaves</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.leaves.team-calendar') }}"><span class="st-nav-label">Team Calendar</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.assets.index') }}"><span class="st-nav-label">My Assets</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.learning.index') }}"><span class="st-nav-label">Learning</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.profile.index') }}"><span class="st-nav-label">My Profile</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.document-requests.index') }}"><span class="st-nav-label">Document Requests</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.suggestions.index') }}"><span class="st-nav-label">Suggestions</span></a></li>
      </ul>
    </div>

    <div class="st-nav-group" data-group-id="my-finance" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-money"></i></span>
        <span class="st-nav-label">My Finance</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        <li><a class="st-nav-link" href="{{ route('staff.payslips.index') }}"><span class="st-nav-label">My Payslips</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.expenses.index') }}"><span class="st-nav-label">Expense Claims</span></a></li>
        <li><a class="st-nav-link" href="{{ route('staff.tax-declarations.index') }}"><span class="st-nav-label">Tax Declarations</span></a></li>
      </ul>
    </div>

    {{-- ── COMMUNICATION & DIRECTORY ────────────────────────────────────────── --}}
    <div class="st-nav-section-label">Connect</div>

    <div class="st-nav-group" data-group-id="connect" data-default-open="false">
      <button type="button" class="st-nav-group-btn" aria-expanded="false">
        <span class="st-nav-icon"><i class="fi fi-rr-comments"></i></span>
        <span class="st-nav-label">Communication & People</span>
        @if(($c['unread_chat'] ?? 0) + ($c['unread_mail'] ?? 0) > 0)
        <span class="st-nav-badge bg-primary-subtle text-primary tabular-nums">{{ ($c['unread_chat'] ?? 0) + ($c['unread_mail'] ?? 0) }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <ul class="st-nav-sublist">
        @if($u->isAdmin())
        <li><a class="st-nav-link" href="{{ route('admin.announcements.index') }}"><span class="st-nav-label">Announcements</span></a></li>
        @endif
        <li>
          <a class="st-nav-link" href="{{ route('chat.index') }}">
            <span class="st-nav-label">Direct Messages</span>
            @if(($c['unread_chat'] ?? 0) > 0)<span class="st-nav-badge bg-success text-white">{{ $c['unread_chat'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('chat.channels.index') }}"><span class="st-nav-label">Group Channels</span></a></li>
        <li><a class="st-nav-link" href="{{ route('chat.search') }}"><span class="st-nav-label">Search Messages</span></a></li>
        <li>
          <a class="st-nav-link" href="{{ route('mail.index') }}">
            <span class="st-nav-label">Internal Mail</span>
            @if(($c['unread_mail'] ?? 0) > 0)<span class="st-nav-badge bg-info text-white">{{ $c['unread_mail'] }}</span>@endif
          </a>
        </li>
        <li><a class="st-nav-link" href="{{ route('people.directory') }}"><span class="st-nav-label">People Directory</span></a></li>
        <li><a class="st-nav-link" href="{{ route('people.org-chart') }}"><span class="st-nav-label">Org Chart</span></a></li>
        @if($canScheduledReports ?? false)
        <li><a class="st-nav-link" href="{{ route('reports.scheduled.index') }}"><span class="st-nav-label">Reports by Email</span></a></li>
        @endif
        <li><a class="st-nav-link" href="{{ route('jobs.index') }}"><span class="st-nav-label">Careers Board</span></a></li>
      </ul>
    </div>
  </nav>

  <div class="app-footer">
    <a href="{{ route('profile.security') }}" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
      <i class="fi fi-rr-shield-check text-primary"></i>
      <span class="st-sidebar-footer-text">Security & Account</span>
    </a>
  </div>
</aside>
<!-- end::Staffee Sidebar Menu -->
