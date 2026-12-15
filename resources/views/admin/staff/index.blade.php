<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Staff Directory</h1>
            <span>Manage organization staff members, roles, and access</span>
          </div>
          <div class="d-flex gap-2">
            @if(Auth::user()->hasPermission('bulk-import-staff'))
            <a href="{{ route('admin.staff.import') }}" class="btn btn-outline-secondary btn-sm">
              <i class="fi fi-rr-file-upload me-1"></i> Bulk Import
            </a>
            @endif
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary btn-sm">
              <i class="fi fi-rr-plus me-1"></i> Add Staff
            </a>
          </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between border-0 pb-0">
              <h6 class="card-title mb-0">Staff Members ({{ $staff->count() }})</h6>
            </div>
            <div class="card-body px-3 pt-2 pb-3">
              <div class="table-responsive">
                <table id="dt_Staff" class="table display table-row-rounded align-middle">
                  <thead>
                    <tr>
                      <th class="minw-150px">Staff Member</th>
                      <th class="minw-200px">Email</th>
                      <th class="minw-150px">Role</th>
                      <th class="minw-150px">Status</th>
                      <th class="text-end">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach($staff as $user)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          @include('people._avatar', ['person' => $user, 'size' => 32])
                          <div>
                            <div class="fw-semibold" style="color: var(--st-text);">{{ $user->name }}</div>
                            @if($user->designation)
                            <div class="text-muted" style="font-size:.72rem;">{{ $user->designation }}</div>
                            @endif
                          </div>
                        </div>
                      </td>
                      <td class="text-muted small">{{ $user->email }}</td>
                      <td><span class="badge bg-info-subtle text-info">{{ ucfirst($user->role) }}</span></td>
                      <td>
                          @if($user->is_active)
                              <span class="badge bg-success-subtle text-success">Active</span>
                          @else
                              <span class="badge bg-danger-subtle text-danger">Inactive</span>
                          @endif
                      </td>
                      <td class="text-end">
                        <div class="btn-group" role="group">
                          <button class="btn button-light-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                              <li><a class="dropdown-item" href="{{ route('admin.staff.edit', $user->id) }}">Edit</a></li>
                              <li>
                                  <form action="{{ route('admin.staff.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
