@php $r = $renewal ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="type">Alert Category <span class="text-danger">*</span></label>
        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach($types as $val => $label)
            <option value="{{ $val }}" @selected(old('type', $r?->type ?? request('type')) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label class="form-label" for="name">Domain / Server Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $r?->name) }}" placeholder="e.g. clientbrand.com or prod-app-server-01" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach($statuses as $val => $label)
            <option value="{{ $val }}" @selected(old('status', $r?->status ?? 'active') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="client_id">Client</label>
        <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror">
            <option value="">— Internal / Agency Asset —</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $r?->client_id) == $client->id)>{{ $client->name }}</option>
            @endforeach
        </select>
        @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="project_id">Linked Project</label>
        <select name="project_id" id="project_id" class="form-select @error('project_id') is-invalid @enderror">
            <option value="">— None —</option>
            @foreach($projects as $project)
            <option value="{{ $project->id }}" @selected(old('project_id', $r?->project_id) == $project->id)>{{ $project->name }}</option>
            @endforeach
        </select>
        @error('project_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="notify_user_id">Additional Person to Notify</label>
        <select name="notify_user_id" id="notify_user_id" class="form-select @error('notify_user_id') is-invalid @enderror">
            <option value="">— Admins Only —</option>
            @foreach($users as $user)
            <option value="{{ $user->id }}" @selected(old('notify_user_id', $r?->notify_user_id) == $user->id)>{{ $user->name }} ({{ ucfirst($user->role) }})</option>
            @endforeach
        </select>
        @error('notify_user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="provider">Registrar / Hosting Provider</label>
        <input type="text" name="provider" id="provider" class="form-control"
               value="{{ old('provider', $r?->provider) }}" placeholder="e.g. GoDaddy, Cloudflare, AWS, DigitalOcean">
    </div>

    <div class="col-md-4">
        <label class="form-label" for="account_reference">Account / IP / Reference</label>
        <input type="text" name="account_reference" id="account_reference" class="form-control"
               value="{{ old('account_reference', $r?->account_reference) }}" placeholder="Account ID, IP, or Registrar tag">
    </div>

    <div class="col-md-4">
        <label class="form-label" for="billing_cycle">Billing Cycle <span class="text-danger">*</span></label>
        <select name="billing_cycle" id="billing_cycle" class="form-select" required>
            @foreach($cycles as $val => $label)
            <option value="{{ $val }}" @selected(old('billing_cycle', $r?->billing_cycle ?? 'yearly') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="registered_at">Registered / Start Date</label>
        <input type="date" name="registered_at" id="registered_at" class="form-control"
               value="{{ old('registered_at', $r?->registered_at?->format('Y-m-d')) }}">
    </div>

    <div class="col-md-3">
        <label class="form-label" for="expiry_date">Renewal / Target Date <span class="text-danger">*</span></label>
        <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror"
               value="{{ old('expiry_date', $r?->expiry_date?->format('Y-m-d')) }}" required>
        @error('expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="renewal_cost">Renewal / Registration Cost</label>
        <input type="number" step="0.01" min="0" name="renewal_cost" id="renewal_cost" class="form-control"
               value="{{ old('renewal_cost', $r ? number_format((float) $r->renewal_cost, 2, '.', '') : '0.00') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label" for="currency">Currency <span class="text-danger">*</span></label>
        <input type="text" name="currency" id="currency" maxlength="3" class="form-control text-uppercase"
               value="{{ old('currency', $r?->currency ?? 'INR') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="notify_days_before">Notify Days Before</label>
        <input type="text" name="notify_days_before" id="notify_days_before" class="form-control"
               value="{{ old('notify_days_before', $r?->notify_days_before ?? '30,15,7,1') }}" placeholder="30,15,7,1">
        <div class="form-text">Comma-separated reminder thresholds in days before expiry/target date.</div>
    </div>

    <div class="col-md-6 d-flex align-items-center pt-md-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="auto_renew" name="auto_renew" value="1"
                   @checked(old('auto_renew', $r?->auto_renew ?? false))>
            <label class="form-check-label fw-semibold" for="auto_renew">Auto-Renew enabled with provider</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label" for="notes">Notes</label>
        <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="DNS details, server specs, or renewal instructions…">{{ old('notes', $r?->notes) }}</textarea>
    </div>
</div>
