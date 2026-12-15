<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Departments</h1>
            <span>Organize company structure and reporting groups</span>
          </div>
          <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-sm">
            <i class="fi fi-rr-plus me-1"></i> Add Department
          </a>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
              <h6 class="card-title mb-0">Department List ({{ $departments->count() }})</h6>
            </div>
            <div class="card-body px-3 pt-2 pb-3">
              <div class="table-responsive">
                <table id="dt_Departments" class="table display table-row-rounded align-middle">
                  <thead>
                    <tr>
                      <th class="minw-150px">Name</th>
                      <th class="minw-200px">Description</th>
                      <th class="minw-150px">Status</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach($departments as $department)
                    <tr>
                      <td class="fw-semibold" style="color: var(--st-text);">{{ $department->name }}</td>
                      <td class="text-muted small">{{ $department->description ?: '—' }}</td>
                      <td>
                          @if($department->is_active)
                              <span class="badge bg-success-subtle text-success">Active</span>
                          @else
                              <span class="badge bg-danger-subtle text-danger">Inactive</span>
                          @endif
                      </td>
                      <td class="text-end">
                        <div class="btn-group" role="group">
                          <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="{{ route('admin.departments.edit', $department->id) }}">Edit</a></li>
                              <li>
                                  <form action="{{ route('admin.departments.destroy', $department->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
