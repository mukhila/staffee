<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Projects</h1>
            <span>Manage project delivery, timelines, budgets, and team assignments</span>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.workload') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-users-alt me-1"></i> Team Workload
            </a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
              <i class="fi fi-rr-plus me-1"></i> Add Project
            </a>
          </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
              <h6 class="card-title mb-0">Project Portfolio ({{ $projects->count() }})</h6>
            </div>
            <div class="card-body px-3 pt-2 pb-3">
              <div class="table-responsive">
                <table id="dt_Projects" class="table display table-row-rounded align-middle">
                  <thead>
                    <tr>
                      <th class="minw-150px">Project</th>
                      <th class="minw-120px">Client / Type</th>
                      <th class="minw-100px">Start Date</th>
                      <th class="minw-100px">End Date</th>
                      <th class="minw-100px">Status</th>
                      <th class="minw-150px">Team</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach($projects as $project)
                    <tr>
                      <td class="fw-semibold">
                        <a href="{{ route('admin.projects.show', $project->id) }}" class="text-decoration-none" style="color: var(--st-text);">{{ $project->name }}</a>
                      </td>
                      <td>
                        <div class="small fw-medium">{{ $project->client?->name ?? 'Internal' }}</div>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                          <span class="badge bg-{{ $project->isDigitalMarketing() ? 'primary' : 'secondary' }}-subtle text-{{ $project->isDigitalMarketing() ? 'primary' : 'secondary' }}">{{ $project->projectTypeLabel() }}</span>
                          @if($project->is_monthly_billing)
                          <span class="badge bg-success-subtle text-success">Monthly Billing</span>
                          @endif
                        </div>
                      </td>
                      <td class="text-muted small tabular-nums">{{ $project->start_date }}</td>
                      <td class="text-muted small tabular-nums">{{ $project->end_date ?? 'Ongoing' }}</td>
                      <td>
                        @php
                          $pc = match($project->status) {
                            'active' => 'success',
                            'completed' => 'primary',
                            'on_hold' => 'warning',
                            default => 'secondary',
                          };
                        @endphp
                        <span class="badge bg-{{ $pc }}-subtle text-{{ $pc }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                      </td>
                      <td>
                          <div class="d-flex flex-wrap gap-1">
                          @foreach($project->users->take(4) as $user)
                              <span class="badge bg-secondary-subtle text-secondary">{{ $user->name }}</span>
                          @endforeach
                          @if($project->users->count() > 4)
                              <span class="badge bg-primary-subtle text-primary">+{{ $project->users->count() - 4 }}</span>
                          @endif
                          </div>
                      </td>
                      <td class="text-end">
                        <div class="btn-group" role="group">
                          <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="{{ route('admin.projects.show', $project->id) }}">View Workspace</a></li>
                              <li><a class="dropdown-item" href="{{ route('admin.projects.timeline', $project->id) }}">Gantt Timeline</a></li>
                              <li><a class="dropdown-item" href="{{ route('admin.projects.edit', $project->id) }}">Edit</a></li>
                              <li>
                                  <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
