<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Roles &amp; Access</h1>
            <span>Configure organizational roles and permission grants</span>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.roles.matrix') }}" class="btn btn-outline-primary btn-sm">
              <i class="fi fi-rr-shield-check me-1"></i> Permission Matrix
            </a>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
              <i class="fi fi-rr-plus me-1"></i> Add Role
            </a>
          </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
              <h6 class="card-title mb-0">Role List ({{ $roles->count() }})</h6>
            </div>
            <div class="card-body px-3 pt-2 pb-3">
              <div class="table-responsive">
                <table id="dt_Roles" class="table display table-row-rounded align-middle">
                  <thead>
                    <tr>
                      <th class="minw-150px">Name</th>
                      <th class="minw-150px">Slug</th>
                      <th class="minw-200px">Description</th>
                      <th class="minw-120px">Permissions</th>
                      <th class="minw-150px">Status</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach($roles as $role)
                    <tr>
                      <td class="fw-semibold" style="color: var(--st-text);">{{ $role->name }}</td>
                      <td><code class="small">{{ $role->slug }}</code></td>
                      <td class="text-muted small">{{ $role->description ?: '—' }}</td>
                      <td>
                          <span class="badge bg-info-subtle text-info tabular-nums">{{ $role->permissions_count }} grants</span>
                      </td>
                      <td>
                          @if($role->is_active)
                              <span class="badge bg-success-subtle text-success">Active</span>
                          @else
                              <span class="badge bg-danger-subtle text-danger">Inactive</span>
                          @endif
                      </td>
                      <td class="text-end">
                        <div class="btn-group" role="group">
                          <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="{{ route('admin.roles.edit', $role->id) }}">Edit</a></li>
                              <li>
                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
