<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="theme-color" content="#2563EB">
  <meta name="robots" content="noindex, nofollow">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @php
    $routeName = Route::currentRouteName() ?? '';
    $routeTitles = [
      'dashboard' => 'Dashboard',
      'staff.ess.index' => 'ESS Portal',
      'staff.tasks.index' => 'My Tasks',
      'kanban.index' => 'Kanban Board',
      'staff.bugs.index' => 'Bugs',
      'staff.test-cases.index' => 'Test Cases',
      'staff.daily-status-reports.index' => 'Daily Status Reports',
      'staff.performance.index' => 'Performance Reviews',
      'staff.attendance.index' => 'My Attendance',
      'staff.attendance.regularizations.index' => 'Attendance Regularisation',
      'staff.shifts.index' => 'My Shift',
      'staff.time-log.index' => 'My Time Log',
      'staff.my-activity.index' => 'My Activity',
      'staff.comp-off.index' => 'Comp-Off Claims',
      'staff.leaves.index' => 'My Leaves',
      'staff.leaves.team-calendar' => 'Team Leave Calendar',
      'staff.assets.index' => 'My Assets',
      'staff.learning.index' => 'Learning & Courses',
      'staff.profile.index' => 'My Profile',
      'staff.document-requests.index' => 'Document Requests',
      'staff.suggestions.index' => 'Suggestions',
      'staff.payslips.index' => 'My Payslips',
      'staff.expenses.index' => 'Expense Claims',
      'staff.tax-declarations.index' => 'Tax Declarations',
      'chat.index' => 'Direct Messages',
      'chat.channels.index' => 'Group Channels',
      'chat.search' => 'Search Messages',
      'mail.index' => 'Internal Mail — Inbox',
      'mail.sent' => 'Internal Mail — Sent',
      'mail.drafts' => 'Internal Mail — Drafts',
      'mail.create' => 'Compose Mail',
      'people.directory' => 'People Directory',
      'people.org-chart' => 'Org Chart',
      'notifications.index' => 'Notifications',
      'profile.edit' => 'Account Settings',
      'profile.security' => 'Security & 2FA',
      'profile.api-tokens' => 'API Tokens',
      'admin.staff.index' => 'Staff Directory',
      'admin.departments.index' => 'Departments',
      'admin.roles.index' => 'Roles',
      'admin.roles.matrix' => 'Permission Matrix',
      'admin.projects.index' => 'Projects',
      'admin.tasks.index' => 'All Tasks',
      'admin.clients.index' => 'Clients',
      'admin.invoices.index' => 'Invoices',
      'admin.invoices.create' => 'New Invoice',
      'admin.invoices.show' => 'Invoice Details',
      'admin.invoices.bill' => 'Invoice Bill',
      'admin.invoices.monthly' => 'Monthly Billing (Digital Marketing)',
      'admin.renewals.index' => 'Domain & Server Renewals',
      'admin.renewals.create' => 'Add Domain / Server Renewal',
      'admin.payroll.dashboard' => 'Payroll Dashboard',
      'admin.hr.dashboard' => 'HR Dashboard',
      'admin.monitoring.index' => 'Live Monitoring',
      'admin.settings.index' => 'Company Settings',
    ];
    $derivedTitle = $title
      ?? ($ViewTitle ?? null)
      ?? ($routeTitles[$routeName] ?? ($routeName
          ? \Illuminate\Support\Str::of($routeName)
              ->replace(['admin.', 'staff.', '.index'], '')
              ->replace(['.', '-', '_'], ' ')
              ->title()
              ->toString()
          : 'Workspace'));
  @endphp
  <title>{{ $derivedTitle }} — Staffee</title>

  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <link rel="stylesheet" href="{{ asset('assets/libs/flaticon/css/all/all.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/lucide/lucide.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/simplebar/simplebar.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/node-waves/waves.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-select/css/bootstrap-select.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/libs/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/staffee-ui.css') }}?v={{ @filemtime(public_path('assets/css/staffee-ui.css')) }}">

  @stack('styles')
</head>

<body data-auth-user-id="{{ Auth::id() }}"
      data-chat-unread-url="{{ Auth::check() ? route('chat.unread-count') : '' }}"
      data-chat-index-url="{{ Auth::check() ? route('chat.index') : '' }}">
  <div class="page-layout">

    @include('layouts.partials.header')

    @include('layouts.partials.sidebar')

    <div class="st-sidebar-backdrop" id="stSidebarBackdrop" aria-hidden="true"></div>

    <main class="app-wrapper">
        {{ $slot }}
    </main>

    @include('layouts.partials.footer')

  </div>

  {{-- Global Command Search Modal (Ctrl+K / Cmd+K) --}}
  @php
    $cmdExtras = [
      ['label' => 'Apply for Leave', 'href' => route('staff.leaves.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-calendar-minus'],
      ['label' => 'Submit Daily Status Report', 'href' => route('staff.daily-status-reports.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-document'],
      ['label' => 'Report a Bug', 'href' => route('staff.bugs.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-bug'],
      ['label' => 'New Expense Claim', 'href' => route('staff.expenses.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-receipt'],
      ['label' => 'Compose Mail', 'href' => route('mail.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-envelope'],
      ['label' => 'Account Settings', 'href' => route('profile.edit'), 'category' => 'My Account', 'icon' => 'fi fi-rr-user'],
      ['label' => 'Security & 2FA', 'href' => route('profile.security'), 'category' => 'My Account', 'icon' => 'fi fi-rr-shield-check'],
      ['label' => 'Personal API Tokens', 'href' => route('profile.api-tokens'), 'category' => 'My Account', 'icon' => 'fi fi-rr-key'],
      ['label' => 'All Notifications', 'href' => route('notifications.index'), 'category' => 'My Account', 'icon' => 'fi fi-rr-bell'],
    ];
    if (Auth::user()?->isAdmin()) {
      $cmdExtras[] = ['label' => 'New Announcement', 'href' => route('admin.announcements.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-megaphone'];
      $cmdExtras[] = ['label' => 'Add Staff Member', 'href' => route('admin.staff.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-user-add'];
      $cmdExtras[] = ['label' => 'Generate Monthly DM Invoices', 'href' => route('admin.invoices.monthly'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-calendar-clock'];
      $cmdExtras[] = ['label' => 'Add Domain / Server Renewal', 'href' => route('admin.renewals.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-globe'];
    }
    $canAdminPanel = Auth::user()?->isAdmin() || Auth::user()?->role === 'pm';
    if ($canAdminPanel && Auth::user()?->hasPermission('create-project')) {
      $cmdExtras[] = ['label' => 'New Project', 'href' => route('admin.projects.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-briefcase'];
    }
    if ($canAdminPanel && Auth::user()?->hasPermission('create-task')) {
      $cmdExtras[] = ['label' => 'New Task', 'href' => route('admin.tasks.create'), 'category' => 'Quick Actions', 'icon' => 'fi fi-rr-list-check'];
    }
  @endphp
  <div class="modal fade st-cmd-modal" id="searchResultsModal" tabindex="-1" aria-labelledby="stCmdSearchLabel" aria-hidden="true" data-extra-items='@json($cmdExtras)'>
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="st-cmd-input-wrap">
          <i class="fi fi-rr-search text-primary"></i>
          <label for="stCmdSearchInput" id="stCmdSearchLabel" class="visually-hidden">Jump to module or action</label>
          <input type="search" id="stCmdSearchInput" class="st-cmd-input" placeholder="Search modules, pages, or quick actions..." autocomplete="off">
          <span class="st-kbd">ESC</span>
        </div>
        <div class="st-cmd-results" id="stCmdResults"></div>
        <div class="px-3 py-2 border-top d-flex align-items-center justify-content-between text-muted" style="font-size: 0.74rem;">
          <span>Use <kbd class="px-1 border rounded">↑</kbd> <kbd class="px-1 border rounded">↓</kbd> to navigate, <kbd class="px-1 border rounded">Enter</kbd> to open</span>
          <span>Shortcut: <kbd class="px-1 border rounded">Ctrl</kbd> + <kbd class="px-1 border rounded">K</kbd></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Page Scripts -->
  <script src="{{ asset('assets/libs/global/global.min.js') }}"></script>
  <script src="{{ asset('assets/libs/sortable/Sortable.min.js') }}"></script>
  <script src="{{ asset('assets/libs/chartjs/chart.js') }}"></script>
  <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
  <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/libs/datatables/datatables.min.js') }}"></script>
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  <script src="{{ asset('assets/js/todolist.js') }}"></script>
  <script src="{{ asset('assets/js/appSettings.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/js/staffee-ui.js') }}?v={{ @filemtime(public_path('assets/js/staffee-ui.js')) }}"></script>
  @stack('scripts')
</body>

</html>
