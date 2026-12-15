<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="app-page-head d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h1 class="app-page-title">Edit {{ $renewal->name }}</h1>
                <span>Update renewal dates, provider details, and notification thresholds</span>
            </div>
            <a href="{{ route('admin.renewals.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fi fi-rr-arrow-left me-1"></i> Back
            </a>
        </div>

        @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.renewals.update', $renewal) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.renewals._form', ['renewal' => $renewal])
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Renewal</button>
                        <a href="{{ route('admin.renewals.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
