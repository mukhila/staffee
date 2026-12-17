<!-- begin::Staffee Sidebar Menu -->
@php
  $u = Auth::user();
  $c = $navCounts ?? [];
  $canAdminPanel = $u && ($u->isAdmin() || $u->role === 'pm');
  $canAdminStaffGroup = $canAdminPanel && ($u->isAdmin() || $u->hasPermission('view-staff'));
  $canAdminAttLeaveGroup = $canAdminPanel && ($u->isAdmin() || $u->hasAnyPermission(['view-attendance', 'manage-attendance', 'approve-leave']));
  $canAdminProjectsGroup = $canAdminPanel && ($u->isAdmin() || $u->hasAnyPermission(['view-projects', 'view-tasks']));
  $canAdminMonitoringGroup = $canAdminPanel && ($u->isAdmin() || $u->hasAnyPermission(['view-monitoring', 'view-reports']));
  $canAnyAdminSection = $u && ($u->isAdmin() || $canAdminStaffGroup || $canAdminAttLeaveGroup || $canAdminProjectsGroup || $canAdminMonitoringGroup);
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

  <nav class="app-navbar" aria-label="Primary Navigation">
    {{-- Core Overview --}}
    <a class="st-nav-top-link" href="{{ route('dashboard') }}">
      <i class="fi fi-rr-apps"></i>
      <span class="st-nav-label">Dashboard</span>
    </a>
    <a class="st-nav-top-link" href="{{ route('staff.ess.index') }}">
      <i class="fi fi-rr-home"></i>
      <span class="st-nav-label">ESS Portal</span>
    </a>

    {{-- ── SELF-SERVICE WORKSPACE ───────────────────────────────────────────── --}}
    <div class="st-nav-section-label">My Workspace</div>

    <div class="st-nav-group" data-group-id="my-work" data-default-open="true">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navMyWork" aria-expanded="true" aria-controls="navMyWork">
        <span class="st-nav-icon"><i class="fi fi-rr-list-check"></i></span>
        <span class="st-nav-label">Work &amp; QA</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse show" id="navMyWork">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('staff.tasks.index') }}"><span class="st-nav-label">My Tasks</span></a></li>
          <li><a class="st-nav-link" href="{{ route('kanban.index') }}"><span class="st-nav-label">Kanban Board</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.bugs.index') }}"><span class="st-nav-label">Bugs</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.test-cases.index') }}"><span class="st-nav-label">Test Cases</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.daily-status-reports.index') }}"><span class="st-nav-label">Daily Status Report</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.performance.index') }}"><span class="st-nav-label">Performance Review</span></a></li>
        </ul>
      </div>
    </div>

    <div class="st-nav-group" data-group-id="my-time" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navMyTime" aria-expanded="false" aria-controls="navMyTime">
        <span class="st-nav-icon"><i class="fi fi-rr-clock"></i></span>
        <span class="st-nav-label">Time &amp; Attendance</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navMyTime">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('staff.attendance.index') }}"><span class="st-nav-label">My Attendance</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.attendance.regularizations.index') }}"><span class="st-nav-label">Regularisation</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.shifts.index') }}"><span class="st-nav-label">My Shift</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.time-log.index') }}"><span class="st-nav-label">My Time Log</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.my-activity.index') }}"><span class="st-nav-label">My Activity</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.comp-off.index') }}"><span class="st-nav-label">Comp-Off</span></a></li>
        </ul>
      </div>
    </div>

    <div class="st-nav-group" data-group-id="my-hr" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navMyHr" aria-expanded="false" aria-controls="navMyHr">
        <span class="st-nav-icon"><i class="fi fi-rr-calendar-minus"></i></span>
        <span class="st-nav-label">Leaves &amp; Profile</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navMyHr">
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
    </div>

    <div class="st-nav-group" data-group-id="my-finance" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navMyFinance" aria-expanded="false" aria-controls="navMyFinance">
        <span class="st-nav-icon"><i class="fi fi-rr-money"></i></span>
        <span class="st-nav-label">My Finance</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navMyFinance">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('staff.payslips.index') }}"><span class="st-nav-label">My Payslips</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.expenses.index') }}"><span class="st-nav-label">Expense Claims</span></a></li>
          <li><a class="st-nav-link" href="{{ route('staff.tax-declarations.index') }}"><span class="st-nav-label">Tax Declarations</span></a></li>
        </ul>
      </div>
    </div>

    {{-- ── COMMUNICATION & PEOPLE ───────────────────────────────────────────── --}}
    <div class="st-nav-section-label">Connect</div>

    <div class="st-nav-group" data-group-id="connect" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navConnect" aria-expanded="false" aria-controls="navConnect">
        <span class="st-nav-icon"><i class="fi fi-rr-comments"></i></span>
        <span class="st-nav-label">Communication</span>
        @if(($c['unread_chat'] ?? 0) + ($c['unread_mail'] ?? 0) > 0)
        <span class="st-nav-badge bg-primary-subtle text-primary tabular-nums">{{ ($c['unread_chat'] ?? 0) + ($c['unread_mail'] ?? 0) }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navConnect">
        <ul class="st-nav-sublist">
          @if($u->isAdmin())
          <li><a class="st-nav-link" href="{{ route('admin.announcements.index') }}"><span class="st-nav-label">Announcements</span></a></li>
          @endif
          <li>
            <a class="st-nav-link" href="{{ route('chat.index') }}">
              <span class="st-nav-label">Direct Messages</span>
              <span id="stSidebarChatBadge" class="st-nav-badge bg-success text-white {{ ($c['unread_chat'] ?? 0) > 0 ? '' : 'd-none' }}">{{ $c['unread_chat'] ?? 0 }}</span>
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
          @if(!empty($canScheduledReports))
          <li><a class="st-nav-link" href="{{ route('reports.scheduled.index') }}"><span class="st-nav-label">Reports by Email</span></a></li>
          @endif
          <li><a class="st-nav-link" href="{{ route('jobs.index') }}"><span class="st-nav-label">Careers Board</span></a></li>
        </ul>
      </div>
    </div>

    {{-- ── ADMINISTRATION (ROLE & PERMISSION GATED) ───────────────────────────── --}}
    @if($canAnyAdminSection)
    <div class="st-nav-section-label">Administration</div>

    @if($canAdminStaffGroup)
    <div class="st-nav-group" data-group-id="admin-staff" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminStaff" aria-expanded="false" aria-controls="navAdminStaff">
        <span class="st-nav-icon"><i class="fi fi-rr-users"></i></span>
        <span class="st-nav-label">Staff &amp; Access</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminStaff">
        <ul class="st-nav-sublist">
          @if($u->hasPermission('view-staff'))
          <li><a class="st-nav-link" href="{{ route('admin.staff.index') }}"><span class="st-nav-label">Staff Directory</span></a></li>
          @endif
          @if($u->isAdmin())
          <li><a class="st-nav-link" href="{{ route('admin.staff.import') }}"><span class="st-nav-label">Bulk Import</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.departments.index') }}"><span class="st-nav-label">Departments</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.roles.index') }}"><span class="st-nav-label">Roles</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.roles.matrix') }}"><span class="st-nav-label">Permission Matrix</span></a></li>
          @endif
        </ul>
      </div>
    </div>
    @endif

    @if($canAdminAttLeaveGroup)
    @php
      $attLeaveBadge = ($c['pending_leaves'] ?? 0) + ($c['pending_regularizations'] ?? 0) + ($c['pending_comp_off'] ?? 0) + ($c['pending_exceptions'] ?? 0);
    @endphp
    <div class="st-nav-group" data-group-id="admin-attendance-leave" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminAttLeave" aria-expanded="false" aria-controls="navAdminAttLeave">
        <span class="st-nav-icon"><i class="fi fi-rr-calendar-clock"></i></span>
        <span class="st-nav-label">Attendance &amp; Leave</span>
        @if($attLeaveBadge > 0)
        <span class="st-nav-badge bg-warning-subtle text-warning tabular-nums">{{ $attLeaveBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminAttLeave">
        <ul class="st-nav-sublist">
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
          <li><a class="st-nav-link" href="{{ route('admin.leaves.delegations.index') }}"><span class="st-nav-label">Delegations</span></a></li>
          @endif
          @if($u->isAdmin())
          <li><a class="st-nav-link" href="{{ route('admin.leaves.types.index') }}"><span class="st-nav-label">Leave Types &amp; Policies</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.leaves.balances.index') }}"><span class="st-nav-label">Leave Balances</span></a></li>
          <li>
            <a class="st-nav-link" href="{{ route('admin.shifts.dashboard') }}">
              <span class="st-nav-label">Shifts &amp; Holidays</span>
              @if(($c['pending_exceptions'] ?? 0) > 0)<span class="st-nav-badge bg-danger text-white">{{ $c['pending_exceptions'] }}</span>@endif
            </a>
          </li>
          @endif
        </ul>
      </div>
    </div>
    @endif

    @if($u->isAdmin())
    @php
      $hrBadge = ($c['pending_promotions'] ?? 0) + ($c['pending_resignations'] ?? 0) + ($c['active_terminations'] ?? 0) + ($c['pending_transfers'] ?? 0) + ($c['active_warnings'] ?? 0);
    @endphp
    <div class="st-nav-group" data-group-id="admin-hr" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminHr" aria-expanded="false" aria-controls="navAdminHr">
        <span class="st-nav-icon"><i class="fi fi-rr-people"></i></span>
        <span class="st-nav-label">HR &amp; Talent</span>
        @if($hrBadge > 0)
        <span class="st-nav-badge bg-info-subtle text-info tabular-nums">{{ $hrBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminHr">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('admin.hr.dashboard') }}"><span class="st-nav-label">HR Dashboard</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.employees.index') }}"><span class="st-nav-label">Employee Profiles</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.recruitment.postings.index') }}"><span class="st-nav-label">Recruitment</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.onboarding.index') }}"><span class="st-nav-label">Onboarding</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.learning.courses.index') }}"><span class="st-nav-label">Learning &amp; Courses</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.performance.cycles.index') }}"><span class="st-nav-label">Performance Cycles</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.promotions.index') }}"><span class="st-nav-label">Promotions</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.transfers.index') }}"><span class="st-nav-label">Transfers</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.warnings.index') }}"><span class="st-nav-label">Warnings</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.resignations.index') }}"><span class="st-nav-label">Resignations</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.hr.terminations.index') }}"><span class="st-nav-label">Terminations</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.assets.index') }}"><span class="st-nav-label">Assets</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.document-requests.index') }}"><span class="st-nav-label">Document Requests</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.suggestions.index') }}"><span class="st-nav-label">Suggestions</span></a></li>
        </ul>
      </div>
    </div>
    @endif

    @if($canAdminProjectsGroup)
    <div class="st-nav-group" data-group-id="admin-projects" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminProjects" aria-expanded="false" aria-controls="navAdminProjects">
        <span class="st-nav-icon"><i class="fi fi-rr-briefcase"></i></span>
        <span class="st-nav-label">Projects &amp; Time</span>
        @if(($c['pending_time_approvals'] ?? 0) > 0)
        <span class="st-nav-badge bg-danger-subtle text-danger tabular-nums">{{ $c['pending_time_approvals'] }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminProjects">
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
          <li><a class="st-nav-link" href="{{ route('admin.time-entries.approvals.index') }}"><span class="st-nav-label">Time Approvals</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.time.reports.index') }}"><span class="st-nav-label">Time Reports</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.time.categories.index') }}"><span class="st-nav-label">Categories &amp; Rates</span></a></li>
          @endif
        </ul>
      </div>
    </div>
    @endif

    @if($u->isAdmin())
    @php $billingBadge = $c['due_renewals'] ?? 0; @endphp
    <div class="st-nav-group" data-group-id="admin-billing" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminBilling" aria-expanded="false" aria-controls="navAdminBilling">
        <span class="st-nav-icon"><i class="fi fi-rr-file-invoice"></i></span>
        <span class="st-nav-label">Clients, Billing &amp; Renewals</span>
        @if($billingBadge > 0)
        <span class="st-nav-badge bg-warning-subtle text-warning tabular-nums">{{ $billingBadge }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminBilling">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('admin.clients.index') }}"><span class="st-nav-label">Clients</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.invoices.index') }}"><span class="st-nav-label">Invoices</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.invoices.monthly') }}"><span class="st-nav-label">Monthly Billing (DM)</span></a></li>
          <li>
            <a class="st-nav-link" href="{{ route('admin.renewals.index') }}">
              <span class="st-nav-label">Domain &amp; Server Renewals</span>
              @if(($c['due_renewals'] ?? 0) > 0)<span class="st-nav-badge bg-warning text-dark">{{ $c['due_renewals'] }}</span>@endif
            </a>
          </li>
          <li><a class="st-nav-link" href="{{ route('admin.expenses.index') }}"><span class="st-nav-label">Expense Claims</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.expense-categories.index') }}"><span class="st-nav-label">Expense Categories</span></a></li>
        </ul>
      </div>
    </div>

    <div class="st-nav-group" data-group-id="admin-payroll" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminPayroll" aria-expanded="false" aria-controls="navAdminPayroll">
        <span class="st-nav-icon"><i class="fi fi-rr-sack-dollar"></i></span>
        <span class="st-nav-label">Payroll</span>
        @if(($c['pending_adjustments'] ?? 0) > 0)
        <span class="st-nav-badge bg-warning-subtle text-warning tabular-nums">{{ $c['pending_adjustments'] }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminPayroll">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('admin.payroll.dashboard') }}"><span class="st-nav-label">Payroll Dashboard</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.runs.index') }}"><span class="st-nav-label">Payroll Runs</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.bank-export') }}"><span class="st-nav-label">Bank Export</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.salary-structures.index') }}"><span class="st-nav-label">Salary Structures</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.adjustments.index') }}"><span class="st-nav-label">Adjustments</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.tax-regimes.index') }}"><span class="st-nav-label">Tax Regimes</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.loans.index') }}"><span class="st-nav-label">Employee Loans</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.benefit-deductions.index') }}"><span class="st-nav-label">Benefit Deductions</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.payroll.tax-declarations.index') }}"><span class="st-nav-label">Tax Declarations</span></a></li>
        </ul>
      </div>
    </div>
    @endif

    @if($canAdminMonitoringGroup)
    <div class="st-nav-group" data-group-id="admin-monitoring" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminMonitoring" aria-expanded="false" aria-controls="navAdminMonitoring">
        <span class="st-nav-icon"><i class="fi fi-rr-chart-histogram"></i></span>
        <span class="st-nav-label">Monitoring &amp; Analytics</span>
        @if(($c['online_monitoring'] ?? 0) > 0)
        <span class="st-nav-badge bg-success-subtle text-success tabular-nums">{{ $c['online_monitoring'] }}</span>
        @endif
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminMonitoring">
        <ul class="st-nav-sublist">
          @if($u->hasPermission('view-monitoring'))
          <li><a class="st-nav-link" href="{{ route('admin.monitoring.index') }}"><span class="st-nav-label">Live Status</span></a></li>
          @endif
          @if($u->isAdmin())
          <li><a class="st-nav-link" href="{{ route('admin.monitoring.settings.index') }}"><span class="st-nav-label">Settings &amp; Tokens</span></a></li>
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
    </div>
    @endif

    @if($u->isAdmin())
    <div class="st-nav-group" data-group-id="admin-system" data-default-open="false">
      <button type="button" class="st-nav-group-btn" data-bs-toggle="collapse" data-bs-target="#navAdminSystem" aria-expanded="false" aria-controls="navAdminSystem">
        <span class="st-nav-icon"><i class="fi fi-rr-settings"></i></span>
        <span class="st-nav-label">System</span>
        <i class="fi fi-rr-angle-small-right st-nav-chevron"></i>
      </button>
      <div class="collapse" id="navAdminSystem">
        <ul class="st-nav-sublist">
          <li><a class="st-nav-link" href="{{ route('admin.settings.index') }}"><span class="st-nav-label">Company Settings</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.audit-logs.index') }}"><span class="st-nav-label">Audit Log</span></a></li>
          <li><a class="st-nav-link" href="{{ route('admin.imports.index') }}"><span class="st-nav-label">Import Data</span></a></li>
        </ul>
      </div>
    </div>
    @endif
    @endif
  </nav>

  <div class="app-footer">
    <a href="{{ route('profile.security') }}" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
      <i class="fi fi-rr-shield-check text-primary"></i>
      <span class="st-sidebar-footer-text">Security &amp; Account</span>
    </a>
  </div>
</aside>
<!-- end::Staffee Sidebar Menu -->
