{{-- ── Needs your attention (approvers) ────────────────────────────────── --}}
@if(($pendingActions ?? collect())->isNotEmpty())
<div class="card mb-3 border-primary border-opacity-25">
  <div class="card-header border-0 pb-2 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <span class="st-stat-icon bg-primary-subtle text-primary" style="width:32px;height:32px;border-radius:9px;font-size:.9rem;">
        <i class="fi fi-rr-bell"></i>
      </span>
      <div>
        <h6 class="card-title mb-0">Needs Your Attention</h6>
        <span class="text-muted" style="font-size:.75rem;">Items awaiting your review or approval</span>
      </div>
    </div>
    <span class="badge bg-primary rounded-pill tabular-nums">{{ $pendingActions->sum('count') }} pending</span>
  </div>
  <div class="card-body pt-2">
    <div class="row g-2">
      @foreach($pendingActions as $item)
      <div class="col-6 col-md-4 col-xl-3">
        <a href="{{ $item['url'] }}" class="d-flex align-items-center gap-2 p-2 rounded-3 border text-decoration-none h-100" style="background: var(--st-surface-subtle); transition: border-color .15s ease;">
          <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary-subtle text-primary flex-shrink-0" style="width:30px;height:30px;">
            <i class="fi {{ $item['icon'] }}" style="font-size:.82rem;"></i>
          </span>
          <span class="small fw-medium flex-grow-1 text-truncate" style="color: var(--st-text);">{{ $item['label'] }}</span>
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
<div class="card mb-3">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
      <div class="d-flex align-items-center gap-2">
        <span class="st-pulse-dot bg-success"></span>
        <h6 class="mb-0 fw-bold">Company Pulse Today</h6>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-4 tabular-nums">
        <div><span class="fs-5 fw-bold text-success">{{ $companyToday['in'] }}</span> <span class="small text-muted">checked in</span></div>
        <div><span class="fs-5 fw-bold text-warning">{{ $companyToday['on_leave'] }}</span> <span class="small text-muted">on leave</span></div>
        <div><span class="fs-5 fw-bold text-secondary">{{ $companyToday['not_in'] }}</span> <span class="small text-muted">not in yet</span></div>
        <span class="badge bg-secondary-subtle text-secondary">{{ $companyToday['total'] }} total staff</span>
      </div>
    </div>
    @if($companyToday['total'] > 0)
    <div class="progress w-100 rounded-pill" style="height: 8px;" role="img"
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
<div class="card mb-3">
  <div class="card-header border-0 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <h6 class="card-title mb-0">My Team Today</h6>
    <span class="small text-muted tabular-nums">
      {{ $teamToday->whereIn('state', ['in', 'done'])->count() }} in &middot;
      {{ $teamToday->where('state', 'leave')->count() }} on leave &middot;
      {{ $teamToday->where('state', 'not_in')->count() }} not in yet
    </span>
  </div>
  <div class="card-body pt-2">
    <div class="row g-2">
      @foreach($teamToday as $row)
      <div class="col-sm-6 col-lg-4">
        <div class="d-flex align-items-center gap-2 p-2 border rounded-3" style="background: var(--st-surface-subtle);">
          @include('people._avatar', ['person' => $row['user'], 'size' => 34])
          <div class="min-w-0 flex-grow-1">
            <div class="small fw-semibold text-truncate" style="color: var(--st-text);">{{ $row['user']->name }}</div>
            <div class="text-muted text-truncate" style="font-size:.72rem">{{ $row['time'] ?? ($row['user']->designation ?: '') }}</div>
          </div>
          <span class="badge bg-{{ $stateColors[$row['state']] }}-subtle text-{{ $stateColors[$row['state']] }}">{{ $row['label'] }}</span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif
