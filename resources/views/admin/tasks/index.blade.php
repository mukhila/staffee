<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">All Tasks</h1>
            <span>Assign, track, and coordinate tasks across projects</span>
          </div>
          <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary btn-sm">
            <i class="fi fi-rr-plus me-1"></i> Add Task
          </a>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
              <h6 class="card-title mb-0">Task List ({{ $tasks->count() }})</h6>
            </div>
            <div class="card-body px-3 pt-2 pb-3">
              <div class="table-responsive">
                <table id="dt_Tasks" class="table display table-row-rounded align-middle">
                  <thead>
                    <tr>
                      <th class="minw-150px">Title</th>
                      <th class="minw-150px">Project</th>
                      <th class="minw-150px">Assigned To</th>
                      <th class="minw-100px">Status</th>
                      <th class="minw-100px">Due Date</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach($tasks as $task)
                    <tr>
                      <td class="fw-semibold" style="color: var(--st-text);">{{ $task->title }}</td>
                      <td><span class="badge bg-primary-subtle text-primary">{{ $task->project?->name ?? '—' }}</span></td>
                      <td class="small">{{ $task->assignedUser?->name ?? 'Unassigned' }}</td>
                      <td>
                        @php $tc = ['pending'=>'warning','in_progress'=>'primary','review'=>'info','completed'=>'success'][$task->status] ?? 'secondary'; @endphp
                        <span class="badge bg-{{ $tc }}-subtle text-{{ $tc }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                      </td>
                      <td class="text-muted small tabular-nums">{{ $task->due_date ?? '—' }}</td>
                      <td class="text-end">
                        <div class="btn-group" role="group">
                          <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="{{ route('admin.tasks.edit', $task->id) }}">Edit</a></li>
                              <li>
                                  <form action="{{ route('admin.tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                              </li>
                          </ul>
                        </div>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
        </div>
    </div>
</x-app-layout>
