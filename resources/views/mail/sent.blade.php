<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
          <div>
            <h1 class="app-page-title">Internal Mail &mdash; Sent</h1>
            <span>Messages you have sent</span>
          </div>
          <div class="d-flex flex-wrap gap-2">
              <a href="{{ route('mail.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fi fi-rr-inbox-in me-1"></i> Inbox
              </a>
              <a href="{{ route('mail.drafts') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fi fi-rr-file me-1"></i> Drafts
              </a>
              <a href="{{ route('mail.create') }}" class="btn btn-primary btn-sm">
                <i class="fi fi-rr-pencil me-1"></i> Compose
              </a>
          </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th>To</th>
                      <th>Subject</th>
                      <th>Date</th>
                      <th class="text-end">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                      @forelse($emails as $email)
                    <tr>
                      <td>{{ $email->to->name }}</td>
                      <td>{{ $email->subject }}</td>
                      <td class="text-muted small tabular-nums">{{ $email->created_at->format('M d, Y H:i') }}</td>
                      <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('mail.show', $email->id) }}">View</a>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="4" class="text-center text-muted py-5">No sent messages yet.</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              @if($emails->hasPages())
              <div class="p-3 border-top">
                  {{ $emails->links() }}
              </div>
              @endif
            </div>
        </div>
    </div>
</x-app-layout>
