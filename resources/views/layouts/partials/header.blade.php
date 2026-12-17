    <!-- begin::Staffee Page Header -->
    @php
      $unreadNotifCount = $navCounts['unread_notifications'] ?? 0;
      $unreadChat = $navCounts['unread_chat'] ?? 0;
      $unreadMail = $navCounts['unread_mail'] ?? 0;
      $recentNotifs = $recentNotifs ?? collect();
    @endphp
    <header class="app-header">
      <div class="app-header-inner">
        <button class="app-toggler" type="button" aria-label="Toggle navigation">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <div class="app-header-start d-none d-md-flex align-items-center gap-2">
          <button type="button" class="st-search-trigger" data-bs-toggle="modal" data-bs-target="#searchResultsModal">
            <i class="fi fi-rr-search"></i>
            <span>Quick jump or search…</span>
            <span class="st-kbd">Ctrl K</span>
          </button>
        </div>

        <div class="app-header-end d-flex align-items-center gap-2">
          {{-- Mobile Search Trigger --}}
          <button type="button" class="st-header-icon-btn d-md-none" data-bs-toggle="modal" data-bs-target="#searchResultsModal" aria-label="Search">
            <i class="fi fi-rr-search"></i>
          </button>

          {{-- Quick Create Dropdown --}}
          <div class="dropdown">
            <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-2 px-sm-3" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fi fi-rr-plus"></i>
              <span class="d-none d-sm-inline">Quick Action</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 220px;">
              <li class="dropdown-header small text-uppercase fw-bold">Self Service</li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.leaves.create') }}">
                  <i class="fi fi-rr-calendar-minus text-warning"></i> Apply for Leave
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.time-log.index') }}">
                  <i class="fi fi-rr-clock text-primary"></i> Log Work Time
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.daily-status-reports.create') }}">
                  <i class="fi fi-rr-document text-info"></i> Submit DSR
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.bugs.create') }}">
                  <i class="fi fi-rr-bug text-danger"></i> Report a Bug
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.expenses.create') }}">
                  <i class="fi fi-rr-receipt text-success"></i> New Expense Claim
                </a>
              </li>
              @php $canAdminPanel = Auth::user()->isAdmin() || Auth::user()->role === 'pm'; @endphp
              @if(Auth::user()->isAdmin() || ($canAdminPanel && Auth::user()->hasAnyPermission(['create-project', 'create-task'])))
              <li><div class="dropdown-divider"></div></li>
              <li class="dropdown-header small text-uppercase fw-bold">Management</li>
              @if($canAdminPanel && Auth::user()->hasPermission('create-task'))
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.tasks.create') }}">
                  <i class="fi fi-rr-list-check text-primary"></i> Create Task
                </a>
              </li>
              @endif
              @if($canAdminPanel && Auth::user()->hasPermission('create-project'))
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.projects.create') }}">
                  <i class="fi fi-rr-briefcase text-info"></i> Create Project
                </a>
              </li>
              @endif
              @if(Auth::user()->isAdmin())
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.announcements.create') }}">
                  <i class="fi fi-rr-megaphone text-warning"></i> New Announcement
                </a>
              </li>
              @endif
              @endif
            </ul>
          </div>

          {{-- Theme Switcher --}}
          <div class="dropdown">
            <button class="st-header-icon-btn position-relative" id="ld-theme" type="button" data-bs-auto-close="outside" aria-expanded="false" data-bs-toggle="dropdown" title="Switch theme">
              <i class="fi fi-rr-brightness scale-1x theme-icon-active"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="light" aria-pressed="false">
                  <i class="fi fi-rr-brightness scale-1x" data-theme="light"></i> Light
                </button>
              </li>
              <li>
                <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                  <i class="fi fi-rr-moon scale-1x" data-theme="dark"></i> Dark
                </button>
              </li>
              <li>
                <button type="button" class="dropdown-item d-flex gap-2 align-items-center" data-bs-theme-value="auto" aria-pressed="true">
                  <i class="fi fi-br-circle-half-stroke scale-1x" data-theme="auto"></i> Auto
                </button>
              </li>
            </ul>
          </div>

          {{-- Notifications --}}
          <div class="dropdown">
            <button type="button" class="st-header-icon-btn position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="Notifications">
              <i class="fi fi-rr-bell"></i>
              @if($unreadNotifCount > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger tabular-nums" style="font-size: 0.6rem;">
                {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
              </span>
              @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0 mt-2" style="width: 320px;">
              <div class="px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Notifications
                  @if($unreadNotifCount > 0)
                  <span class="badge rounded-pill bg-primary ms-1">{{ $unreadNotifCount }}</span>
                  @endif
                </h6>
                @if($unreadNotifCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-link p-0 text-muted text-decoration-none">Mark all read</button>
                </form>
                @endif
              </div>
              <div class="p-2" style="max-height: 310px; overflow-y: auto;" data-simplebar>
                <ul class="list-group list-group-flush">
                  @forelse($recentNotifs as $notif)
                  <li class="list-group-item px-2 py-2 rounded {{ $notif->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                    <div class="d-flex gap-2 align-items-start">
                      <div class="avatar avatar-xs rounded-circle flex-shrink-0
                        @if($notif->type === 'task_assigned') bg-info
                        @elseif($notif->type === 'bug_assigned') bg-danger
                        @elseif($notif->type === 'leave_approved') bg-success
                        @elseif($notif->type === 'leave_rejected') bg-danger
                        @elseif(in_array($notif->type, ['domain_renewal', 'domain_registration', 'server_renewal'])) bg-warning
                        @elseif($notif->type === 'monthly_invoice_generated') bg-primary
                        @else bg-warning @endif text-white">
                        <i class="fi
                          @if(in_array($notif->type, ['domain_renewal', 'domain_registration'])) fi-rr-globe
                          @elseif($notif->type === 'server_renewal') fi-rr-server
                          @elseif($notif->type === 'monthly_invoice_generated') fi-rr-file-invoice
                          @else fi-rr-bell @endif"></i>
                      </div>
                      <div class="flex-grow-1 min-w-0">
                        <div class="small fw-semibold text-truncate">{{ $notif->title }}</div>
                        <div class="text-muted" style="font-size:0.74rem;">{{ Str::limit($notif->message, 65) }}</div>
                        <div class="text-muted mt-1" style="font-size:0.68rem;">{{ $notif->created_at->diffForHumans() }}</div>
                      </div>
                    </div>
                  </li>
                  @empty
                  <li class="list-group-item text-center text-muted small py-4 border-0">No notifications yet</li>
                  @endforelse
                </ul>
              </div>
              <div class="p-2 border-top">
                <a href="{{ route('notifications.index') }}" class="btn w-100 btn-primary btn-sm">View all notifications</a>
              </div>
            </div>
          </div>

          {{-- Chat unread badge --}}
          <a href="{{ route('chat.index') }}" class="st-header-icon-btn position-relative" title="Direct Messages" id="stHeaderChatLink">
            <i class="fi fi-rr-comment-alt"></i>
            <span id="stHeaderChatBadge"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success tabular-nums {{ $unreadChat > 0 ? '' : 'd-none' }}"
                  style="font-size:0.6rem;">
              {{ $unreadChat > 9 ? '9+' : $unreadChat }}
            </span>
          </a>

          {{-- Mail unread badge --}}
          <a href="{{ route('mail.index') }}" class="st-header-icon-btn position-relative" title="Internal Mail">
            <i class="fi fi-rr-envelope"></i>
            @if($unreadMail > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info tabular-nums" style="font-size:0.6rem;">
              {{ $unreadMail > 9 ? '9+' : $unreadMail }}
            </span>
            @endif
          </a>

          <div class="vr mx-1 d-none d-sm-block" style="height: 24px;"></div>

          {{-- User Profile Dropdown --}}
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 py-1 px-1 rounded-3 text-decoration-none" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
              <div class="avatar avatar-sm rounded-circle avatar-status-success bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;font-size:.82rem;">
                @if(Auth::user()->avatar_url)
                  <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="rounded-circle w-100 h-100 object-fit-cover">
                @else
                  {{ Auth::user()->avatar_initials }}
                @endif
              </div>
              <div class="text-start d-none d-lg-block lh-sm">
                <div class="fw-bold small" style="color: var(--st-text);">{{ Auth::user()->name ?? 'Guest' }}</div>
                <div class="text-muted" style="font-size: 0.7rem;">{{ Auth::user()->designation ?: ucfirst(Auth::user()->role ?? 'Staff') }}</div>
              </div>
              <i class="fi fi-rr-angle-down text-muted d-none d-lg-inline" style="font-size: 0.7rem;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-2" style="width: 240px;">
              <li class="d-flex align-items-center gap-2 p-2">
                <div class="avatar avatar-sm rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:38px;height:38px;">
                  {{ Auth::user()->avatar_initials }}
                </div>
                <div class="min-w-0">
                  <div class="fw-bold small text-truncate" style="color: var(--st-text);">{{ Auth::user()->name ?? 'Guest' }}</div>
                  <small class="text-muted d-block text-truncate">{{ Auth::user()->email ?? '' }}</small>
                </div>
              </li>
              <li><div class="dropdown-divider my-1"></div></li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('staff.profile.index') }}">
                  <i class="fi fi-rr-id-card-clip-alt"></i> Employee Profile
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.edit') }}">
                  <i class="fi fi-rr-user"></i> Account Settings
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.security') }}">
                  <i class="fi fi-rr-shield-check"></i> Security & 2FA
                  @if(Auth::user() && !Auth::user()->hasTwoFactorEnabled())
                  <span class="badge bg-warning-subtle text-warning ms-auto">2FA off</span>
                  @endif
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.api-tokens') }}">
                  <i class="fi fi-rr-key"></i> API Tokens
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('notifications.index') }}">
                  <i class="fi fi-rr-bell"></i> Notifications
                  @if($unreadNotifCount > 0)
                  <span class="badge bg-danger ms-auto">{{ $unreadNotifCount }}</span>
                  @endif
                </a>
              </li>
              <li><div class="dropdown-divider my-1"></div></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fi fi-sr-exit"></i> Log Out
                  </a>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </header>
    <!-- end::Staffee Page Header -->
