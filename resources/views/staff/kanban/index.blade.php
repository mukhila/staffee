<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Kanban Board</h1>
            <span>Drag tasks across columns to update status in real time</span>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('staff.tasks.index') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-list-check me-1"></i> List View
            </a>
          </div>
        </div>

        @php
          $columns = [
            'pending'     => ['label' => 'Pending',     'color' => 'warning'],
            'in_progress' => ['label' => 'In Progress', 'color' => 'primary'],
            'review'      => ['label' => 'In Review',   'color' => 'info'],
            'completed'   => ['label' => 'Completed',   'color' => 'success'],
          ];
        @endphp

        <div class="row g-3 flex-nowrap overflow-auto pb-4" style="min-height: 70vh;">
            @foreach($columns as $status => $meta)
                @php $colTasks = $tasks->where('status', $status); @endphp
                <div class="col-md-3 col-sm-6" style="min-width: 290px;">
                    <div class="card h-100" style="background: var(--st-surface-subtle);">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                              <span class="rounded-circle bg-{{ $meta['color'] }}" style="width:9px;height:9px;"></span>
                              <h6 class="mb-0 fw-bold" style="color: var(--st-text);">{{ $meta['label'] }}</h6>
                            </div>
                            <span class="badge bg-{{ $meta['color'] }}-subtle text-{{ $meta['color'] }} rounded-pill tabular-nums kanban-count">{{ $colTasks->count() }}</span>
                        </div>
                        <div class="card-body p-2 kanban-column" data-status="{{ $status }}" id="kanban-{{ $status }}">
                            @foreach($colTasks as $task)
                                <div class="card mb-2 kanban-item" style="cursor: grab;" data-id="{{ $task->id }}">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                          <h6 class="card-title mb-0 small fw-bold" style="color: var(--st-text);">{{ $task->title }}</h6>
                                        </div>
                                        @if($task->description)
                                        <p class="card-text text-muted small mb-2">{{ Str::limit($task->description, 65) }}</p>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                                            <span class="badge bg-primary-subtle text-primary text-truncate" style="max-width: 150px;">{{ $task->project?->name ?? 'General' }}</span>
                                            @if($task->due_date)
                                            <small class="text-muted tabular-nums"><i class="fi fi-rr-calendar me-1"></i>{{ $task->due_date }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @push('scripts')
    <script src="{{ asset('assets/libs/sortable/Sortable.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const columns = document.querySelectorAll('.kanban-column');

            function refreshCounts() {
                columns.forEach(col => {
                    const badge = col.closest('.card')?.querySelector('.kanban-count');
                    if (badge) badge.textContent = col.querySelectorAll('.kanban-item').length;
                });
            }

            columns.forEach(column => {
                new Sortable(column, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'opacity-50',
                    onEnd: function (evt) {
                        const itemEl = evt.item;
                        const newStatus = evt.to.getAttribute('data-status');
                        const taskId = itemEl.getAttribute('data-id');
                        refreshCounts();

                        fetch(`/kanban/update-status/${taskId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: newStatus })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                alert('Failed to update status');
                                evt.from.appendChild(itemEl);
                                refreshCounts();
                            }
                        })
                        .catch(() => {
                            alert('An error occurred');
                            evt.from.appendChild(itemEl);
                            refreshCounts();
                        });
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
