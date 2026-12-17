{{-- ── Needs your attention (approvers) ────────────────────────────────── --}}
@if(($pendingActions ?? collect())->isNotEmpty())
<div class="card mb-2 border-primary border-opacity-25 st-dash-card">
  <div class="card-header border-0 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2 min-w-0">
      <span class="st-stat-icon bg-primary-subtle text-primary" style="width:28px;height:28px;border-radius:8px;font-size:.82rem;">
        <i class="fi fi-rr-bell"></i>
      </span>
      <div class="min-w-0">
        <h6 class="card-title mb-0 small fw-bold">Needs Your Attention</h6>
      </div>
    </div>
    <span class="badge bg-primary rounded-pill tabular-nums">{{ $pendingActions->sum('count') }} pending</span>
  </div>
  <div class="card-body pt-1">
    <div class="row g-2">
      @foreach($pendingActions as $item)
      <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ $item['url'] }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none h-100" style="background: var(--st-surface-subtle);">
          <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary-subtle text-primary flex-shrink-0" style="width:26px;height:26px;">
            <i class="fi {{ $item['icon'] }}" style="font-size:.78rem;"></i>
          </span>
          <span class="small fw-medium flex-grow-1 text-truncate" style="color: var(--st-text); font-size:.78rem;">{{ $item['label'] }}</span>
          <span class="badge bg-primary text-white rounded-pill tabular-nums">{{ $item['count'] }}</span>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── Company today (admins) ──────────────────────────────────────────── --}}
@if($companyToday ?? null)
<div class="card mb-2 st-dash-card">
  <div class="card-body py-2 px-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
      <div class="d-flex align-items-center gap-2">
        <span class="st-pulse-dot bg-success"></span>
        <h6 class="mb-0 fw-bold small">Company Pulse Today</h6>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-3 tabular-nums small">
        <div><span class="fw-bold text-success">{{ $companyToday['in'] }}</span> <span class="text-muted">in</span></div>
        <div><span class="fw-bold text-warning">{{ $companyToday['on_leave'] }}</span> <span class="text-muted">leave</span></div>
        <div><span class="fw-bold text-secondary">{{ $companyToday['not_in'] }}</span> <span class="text-muted">not in</span></div>
        <span class="badge bg-secondary-subtle text-secondary">{{ $companyToday['total'] }} staff</span>
      </div>
    </div>
    @if($companyToday['total'] > 0)
    <div class="progress w-100 rounded-pill" style="height: 6px;" role="img"
         aria-label="{{ $companyToday['in'] }} checked in, {{ $companyToday['on_leave'] }} on leave, {{ $companyToday['not_in'] }} not in yet">
      <div class="progress-bar bg-success" style="width: {{ $companyToday['in'] / $companyToday['total'] * 100 }}%"></div>
      <div class="progress-bar bg-warning" style="width: {{ $companyToday['on_leave'] / $companyToday['total'] * 100 }}%"></div>
    </div>
    @endif
  </div>
</div>
@endif

{{-- ── My team today (managers) ────────────────────────────────────────── --}}
@if(($teamToday ?? collect())->isNotEmpty())
@php $stateColors = ['in' => 'success', 'done' => 'secondary', 'not_in' => 'warning', 'leave' => 'info']; @endphp
<div class="card mb-2 st-dash-card">
  <div class="card-header border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h6 class="card-title mb-0 small fw-bold">My Team Today</h6>
    <span class="text-muted tabular-nums" style="font-size:.76rem;">
      {{ $teamToday->whereIn('state', ['in', 'done'])->count() }} in &middot;
      {{ $teamToday->where('state', 'leave')->count() }} on leave &middot;
      {{ $teamToday->where('state', 'not_in')->count() }} not in
    </span>
  </div>
  <div class="card-body pt-1">
    <div class="row g-2">
      @foreach($teamToday as $row)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="d-flex align-items-center gap-2 px-2 py-1 border rounded-3" style="background: var(--st-surface-subtle);">
          @include('people._avatar', ['person' => $row['user'], 'size' => 30])
          <div class="min-w-0 flex-grow-1">
            <div class="fw-semibold text-truncate" style="color: var(--st-text); font-size:.8rem;">{{ $row['user']->name }}</div>
            <div class="text-muted text-truncate" style="font-size:.7rem;">{{ $row['time'] ?? ($row['user']->designation ?: '') }}</div>
          </div>
          <span class="badge bg-{{ $stateColors[$row['state']] }}-subtle text-{{ $stateColors[$row['state']] }}" style="font-size:.68rem;">{{ $row['label'] }}</span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif
