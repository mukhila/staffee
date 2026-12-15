<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staffee — Workforce Operating System</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        .st-hero-grid {
            background-image: radial-gradient(rgba(37, 99, 235, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900">
    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3 text-decoration-none">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Staffee logo" class="h-10 w-10 rounded-xl border border-slate-200 object-cover shadow-sm">
                    <div>
                        <p class="text-base font-extrabold tracking-tight text-slate-900 leading-none">Staffee</p>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500 mt-1">Workforce OS</p>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="#modules" class="hover:text-blue-600 transition">Modules</a>
                    <a href="#architecture" class="hover:text-blue-600 transition">Platform</a>
                    <a href="{{ route('jobs.index') }}" class="hover:text-blue-600 transition">Careers</a>
                </nav>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                                Open Workspace <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 px-3 py-2 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">Get Started</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden st-hero-grid pt-16 pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Unified HR, Payroll, Projects &amp; Operations
                    </div>

                    <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                        One workspace for your entire <span class="text-blue-600">workforce lifecycle.</span>
                    </h1>
                    <p class="mt-5 text-lg leading-relaxed text-slate-600">
                        Staffee brings attendance, shifts, leave policies, full-run payroll, HR lifecycle workflows, project sprints, QA tracking, desktop monitoring, and team communication into a single unified platform.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-blue-600/20 hover:bg-blue-700 transition">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-blue-600/20 hover:bg-blue-700 transition">
                                Start Workspace
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Sign In
                            </a>
                        @endauth
                        <a href="{{ route('jobs.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600 transition">
                            <i class="fa-solid fa-briefcase text-blue-600"></i> Browse Open Roles
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                            <p class="text-2xl font-extrabold text-slate-900">18+</p>
                            <p class="text-xs font-medium text-slate-500 mt-1">Integrated Modules</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                            <p class="text-2xl font-extrabold text-slate-900">RBAC</p>
                            <p class="text-xs font-medium text-slate-500 mt-1">Permission Matrix</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                            <p class="text-2xl font-extrabold text-slate-900">BCMath</p>
                            <p class="text-xs font-medium text-slate-500 mt-1">Precision Payroll</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                            <p class="text-2xl font-extrabold text-slate-900">2FA + API</p>
                            <p class="text-xs font-medium text-slate-500 mt-1">Enterprise Security</p>
                        </div>
                    </div>
                </div>

                {{-- Interactive Workspace Preview Card --}}
                <div class="lg:col-span-6">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xl shadow-slate-900/10">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-blue-600">Live Operations Snapshot</p>
                                <h2 class="mt-1 text-xl font-bold text-slate-900">Command Center Overview</h2>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span> Real-time
                            </span>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                                    <span>Attendance Pulse</span>
                                    <i class="fa-solid fa-location-dot text-blue-600"></i>
                                </div>
                                <p class="mt-2 text-2xl font-extrabold text-slate-900">Geofenced</p>
                                <p class="mt-1 text-xs text-slate-500">Multi-punch &amp; break tracking</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                                    <span>Payroll Engine</span>
                                    <i class="fa-solid fa-calculator text-emerald-600"></i>
                                </div>
                                <p class="mt-2 text-2xl font-extrabold text-slate-900">Automated</p>
                                <p class="mt-1 text-xs text-slate-500">Slips, Loans, Tax &amp; Bank Export</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                                    <span>Delivery &amp; QA</span>
                                    <i class="fa-solid fa-diagram-project text-indigo-600"></i>
                                </div>
                                <p class="mt-2 text-2xl font-extrabold text-slate-900">Sprints + Kanban</p>
                                <p class="mt-1 text-xs text-slate-500">Milestones, Bugs, Test Cases, DSR</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                                    <span>People Lifecycle</span>
                                    <i class="fa-solid fa-user-tie text-amber-600"></i>
                                </div>
                                <p class="mt-2 text-2xl font-extrabold text-slate-900">End-to-End</p>
                                <p class="mt-1 text-xs text-slate-500">Hiring, Onboarding, Reviews, Exit</p>
                            </div>
                        </div>

                        <div class="mt-6 rounded-2xl bg-slate-900 px-5 py-4 text-white flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Role-Aware Experience</p>
                                <p class="mt-1 text-sm font-semibold">Dedicated Admin, Project Manager &amp; Staff ESS portals</p>
                            </div>
                            <i class="fa-solid fa-layer-group text-2xl text-blue-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $modules = [
            ['cat'=>'operations','title'=>'Role-Aware Dashboard','icon'=>'fa-gauge-high','color'=>'bg-blue-600','desc'=>'Personalized command center with pending approval queues, company pulse, team status, attendance console, and live timers.','tags'=>['Pending Actions','Company Pulse','Team Today']],
            ['cat'=>'operations','title'=>'Attendance & Geofencing','icon'=>'fa-clock','color'=>'bg-emerald-600','desc'=>'Multi-punch check-in/out with lunch/tea breaks, optional office geofence verification, regularisation requests, and admin overrides.','tags'=>['Break Punches','Geofence','Regularisation']],
            ['cat'=>'operations','title'=>'Leave Management','icon'=>'fa-calendar-check','color'=>'bg-teal-600','desc'=>'Custom leave types, accrual policies, carry-forward, comp-off claims, approval delegations, clash warnings, and team calendars.','tags'=>['Accruals','Comp-Off','Delegations','Compliance']],
            ['cat'=>'operations','title'=>'Shift Scheduling','icon'=>'fa-business-time','color'=>'bg-indigo-600','desc'=>'Shift definitions, employee assignments, holiday calendars, attendance exception resolution, and staff shift change requests.','tags'=>['Assignments','Exceptions','Holidays']],
            ['cat'=>'hr','title'=>'HR Lifecycle & Profiles','icon'=>'fa-user-tie','color'=>'bg-slate-800','desc'=>'Full employee dossiers (education, experience, skills, docs, emergency contacts), promotions, transfers, warnings, resignations, and terminations.','tags'=>['Promotions','Transfers','Warnings','F&F Exit']],
            ['cat'=>'hr','title'=>'Recruitment & Onboarding','icon'=>'fa-user-plus','color'=>'bg-violet-600','desc'=>'Public careers board, applicant pipeline tracking, one-click hire conversion, and automated onboarding checklists.','tags'=>['Careers Board','Applications','Checklists']],
            ['cat'=>'hr','title'=>'Performance & Learning','icon'=>'fa-graduation-cap','color'=>'bg-amber-600','desc'=>'Structured review cycles with self-assessments & acknowledgements alongside a corporate LMS for course enrollments and certifications.','tags'=>['Review Cycles','Self-Assessment','LMS Courses']],
            ['cat'=>'hr','title'=>'Assets, Docs & Suggestions','icon'=>'fa-laptop','color'=>'bg-cyan-600','desc'=>'Track hardware/equipment assignments and repairs, fulfill employee document requests, and manage an internal suggestions box.','tags'=>['Asset Tracking','Doc Requests','Suggestions']],
            ['cat'=>'finance','title'=>'Payroll Engine','icon'=>'fa-sack-dollar','color'=>'bg-blue-700','desc'=>'Salary structures & revisions, automated monthly runs, PDF payslips, bank export, tax regimes, loans, benefit deductions, and tax declarations.','tags'=>['Payroll Runs','Bank Export','Loans & Tax']],
            ['cat'=>'finance','title'=>'Expenses, Clients & Invoices','icon'=>'fa-file-invoice-dollar','color'=>'bg-emerald-700','desc'=>'Staff expense claims with receipt workflows, client registry, invoice generation, and payment tracking.','tags'=>['Expense Claims','Clients','Invoices']],
            ['cat'=>'delivery','title'=>'Projects, Sprints & Workload','icon'=>'fa-diagram-project','color'=>'bg-sky-600','desc'=>'Project budgets vs actuals, milestones, sprints, Gantt timelines, team workload balancing, and shared project documents.','tags'=>['Sprints','Gantt Timeline','Budget vs Actual']],
            ['cat'=>'delivery','title'=>'Tasks, Kanban & QA Tools','icon'=>'fa-bug','color'=>'bg-rose-600','desc'=>'Drag-and-drop Kanban board, task dependencies, bug tracking, test case suites, and Daily Status Reports (DSR).','tags'=>['Kanban','Bug Tracker','Test Cases','DSR']],
            ['cat'=>'delivery','title'=>'Time Tracking & Billing','icon'=>'fa-stopwatch','color'=>'bg-orange-600','desc'=>'Live task/bug timers, manual time logs, billable categories & rates, approval queues, utilization, and revenue reports.','tags'=>['Live Timer','Billable Rates','Utilization']],
            ['cat'=>'insights','title'=>'Desktop Monitoring','icon'=>'fa-desktop','color'=>'bg-purple-600','desc'=>'Desktop agent heartbeat & session tracking, app productivity rules, screenshot review gallery, idle alerts, and My Activity view.','tags'=>['Live Status','App Rules','Productivity']],
            ['cat'=>'insights','title'=>'Workforce Analytics & Reports','icon'=>'fa-chart-line','color'=>'bg-blue-600','desc'=>'Workforce, attendance, leave, and turnover analytics plus downloadable CSV/email scheduled report subscriptions.','tags'=>['Turnover','Scheduled Email','CSV Exports']],
            ['cat'=>'connect','title'=>'Chat, Mail & People Directory','icon'=>'fa-comments','color'=>'bg-indigo-700','desc'=>'Real-time direct messages, group channels with @mentions & secure attachments, internal mail, announcements, people directory, and org chart.','tags'=>['Group Channels','Internal Mail','Org Chart']],
            ['cat'=>'connect','title'=>'ESS Portal & Security','icon'=>'fa-shield-halved','color'=>'bg-slate-900','desc'=>'Unified Employee Self-Service portal, TOTP 2FA, recovery codes, personal API v1 tokens, role permission matrix, CSV importer, and audit log.','tags'=>['ESS Portal','2FA & API v1','Audit Log']],
        ];
    @endphp

    {{-- Modules Explorer --}}
    <section id="modules" class="py-20 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-600">Complete Feature Suite</p>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">Every operational module, built to work together.</h2>
                <p class="mt-4 text-base text-slate-600">Filter by domain to explore how Staffee connects HR, Payroll, Delivery, Monitoring, and Self-Service.</p>
            </div>

            {{-- Category Filter Pills --}}
            <div class="mt-8 flex flex-wrap justify-center gap-2" id="moduleFilterBar">
                @foreach([
                    'all' => 'All Modules',
                    'operations' => 'Operations & Time',
                    'hr' => 'HR & Talent',
                    'finance' => 'Payroll & Finance',
                    'delivery' => 'Projects & QA',
                    'insights' => 'Monitoring & Analytics',
                    'connect' => 'Connect & Security',
                ] as $key => $label)
                    <button type="button" data-filter="{{ $key }}"
                            class="module-filter-btn rounded-full px-4 py-2 text-xs font-semibold border transition {{ $key === 'all' ? 'bg-blue-600 text-white border-blue-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-blue-300' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3" id="moduleGrid">
                @foreach($modules as $m)
                <article class="module-card rounded-2xl border border-slate-200 bg-slate-50/60 p-6 hover:bg-white hover:shadow-lg hover:border-blue-200 transition" data-cat="{{ $m['cat'] }}">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-white {{ $m['color'] }} shadow-sm">
                            <i class="fa-solid {{ $m['icon'] }}"></i>
                        </span>
                        <h3 class="text-lg font-bold text-slate-900">{{ $m['title'] }}</h3>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-600">{{ $m['desc'] }}</p>
                    <div class="mt-4 flex flex-wrap gap-1.5">
                        @foreach($m['tags'] as $tag)
                        <span class="rounded-md bg-white border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-600">{{ $tag }}</span>
                        @endforeach
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Architecture CTA --}}
    <section id="architecture" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-blue-950 to-blue-900 p-8 sm:p-12 text-white shadow-xl">
                <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-300">Ready to run smarter</p>
                        <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold leading-tight">Sign in to your organization workspace.</h2>
                        <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed">
                            Access role-tailored dashboards, real-time messaging, automated payroll workflows, and employee self-service tools in seconds.
                        </p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('login') }}" class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-slate-900 hover:bg-blue-50 transition">Sign In Now</a>
                            <a href="{{ route('jobs.index') }}" class="rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">Explore Careers</a>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5">
                            <p class="text-xs uppercase tracking-wider text-blue-200">Permissions</p>
                            <p class="mt-2 text-2xl font-bold">Role Matrix</p>
                            <p class="mt-1 text-xs text-slate-300">Admin, PM &amp; Staff granular gates</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 border border-white/10 p-5">
                            <p class="text-xs uppercase tracking-wider text-blue-200">Automation</p>
                            <p class="mt-2 text-2xl font-bold">7+ Jobs</p>
                            <p class="mt-1 text-xs text-slate-300">Accruals, alerts, scheduled reports</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 text-slate-400 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Staffee" class="h-8 w-8 rounded-lg object-cover">
                <span class="font-bold text-white">Staffee</span>
                <span class="text-xs text-slate-500">Workforce Operating System</span>
            </div>
            <div class="flex items-center gap-6 text-xs">
                <a href="{{ route('jobs.index') }}" class="hover:text-white transition">Careers</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a>
                <span>&copy; {{ date('Y') }} Staffee</span>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.module-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                document.querySelectorAll('.module-filter-btn').forEach(b => {
                    const active = b === btn;
                    b.classList.toggle('bg-blue-600', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-blue-600', active);
                    b.classList.toggle('bg-slate-50', !active);
                    b.classList.toggle('text-slate-600', !active);
                    b.classList.toggle('border-slate-200', !active);
                });
                document.querySelectorAll('.module-card').forEach(card => {
                    card.style.display = (filter === 'all' || card.dataset.cat === filter) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
