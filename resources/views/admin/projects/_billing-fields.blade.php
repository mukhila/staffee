@php
    $p = $project ?? null;
    $existingDeliverables = old('monthly_deliverables', $p?->monthly_deliverables ?? []);
    if (empty($existingDeliverables)) {
        $existingDeliverables = [['description' => '', 'quantity' => '1', 'unit_price' => '', 'tax_rate' => '']];
    }
    $trim = fn ($v) => $v === null ? '' : rtrim(rtrim((string) $v, '0'), '.');
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="client_id" class="form-label">Client</label>
        <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror">
            <option value="">— Internal / No Client —</option>
            @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected(old('client_id', $p?->client_id) == $client->id)>
                {{ $client->name }} ({{ $client->currency }})
            </option>
            @endforeach
        </select>
        @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="project_type" class="form-label">Project Category</label>
        <select name="project_type" id="project_type" class="form-select @error('project_type') is-invalid @enderror">
            @foreach(\App\Models\Project::PROJECT_TYPES as $val => $label)
            <option value="{{ $val }}" @selected(old('project_type', $p?->project_type ?? 'general') === $val)>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('project_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="card mb-3 border-primary border-opacity-25" style="background: var(--st-surface-subtle);">
    <div class="card-header border-0 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="card-title mb-0"><i class="fi fi-rr-calendar-clock me-1 text-primary"></i> Monthly Retainer &amp; Digital Marketing Billing</h6>
            <span class="text-muted small">Enable for Digital Marketing or recurring monthly client invoicing</span>
        </div>
        <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" id="is_monthly_billing" name="is_monthly_billing" value="1"
                   @checked(old('is_monthly_billing', $p?->is_monthly_billing ?? false))>
            <label class="form-check-label fw-semibold small" for="is_monthly_billing">Enable Monthly Billing</label>
        </div>
    </div>
    <div class="card-body pt-2" id="monthlyBillingBox">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label" for="monthly_retainer_amount">Monthly Retainer Amount</label>
                <input type="number" step="0.01" min="0" name="monthly_retainer_amount" id="monthly_retainer_amount"
                       class="form-control @error('monthly_retainer_amount') is-invalid @enderror"
                       value="{{ old('monthly_retainer_amount', $trim($p?->monthly_retainer_amount)) }}"
                       placeholder="Used if no deliverable lines below">
                @error('monthly_retainer_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="billing_day">Monthly Billing Day (1–28)</label>
                <input type="number" min="1" max="28" name="billing_day" id="billing_day"
                       class="form-control @error('billing_day') is-invalid @enderror"
                       value="{{ old('billing_day', $p?->billing_day ?? 1) }}">
                @error('billing_day')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="default_tax_rate">Default Tax %</label>
                <input type="number" step="0.01" min="0" max="100" name="default_tax_rate" id="default_tax_rate"
                       class="form-control @error('default_tax_rate') is-invalid @enderror"
                       value="{{ old('default_tax_rate', $trim($p?->default_tax_rate ?? 0)) }}">
                @error('default_tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label mb-0">Monthly Service Line Items <span class="text-muted fw-normal">(e.g. SEO, Meta Ads, Google Ads, Social Media)</span></label>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addDeliverableRow">
                <i class="fi fi-rr-plus me-1"></i> Add Service
            </button>
        </div>

        <div class="table-responsive border rounded-3" style="background: var(--st-surface);">
            <table class="table table-sm mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Service / Deliverable</th>
                        <th style="width: 90px;">Qty</th>
                        <th style="width: 140px;">Monthly Price</th>
                        <th style="width: 90px;">Tax %</th>
                        <th style="width: 44px;"></th>
                    </tr>
                </thead>
                <tbody id="deliverablesBody">
                    @foreach($existingDeliverables as $idx => $row)
                    <tr class="deliverable-row">
                        <td><input type="text" name="monthly_deliverables[{{ $idx }}][description]" class="form-control form-control-sm" value="{{ $row['description'] ?? '' }}" placeholder="e.g. SEO & Content Marketing"></td>
                        <td><input type="number" step="0.01" min="0.01" name="monthly_deliverables[{{ $idx }}][quantity]" class="form-control form-control-sm deliv-qty" value="{{ $row['quantity'] ?? 1 }}"></td>
                        <td><input type="number" step="0.01" min="0" name="monthly_deliverables[{{ $idx }}][unit_price]" class="form-control form-control-sm deliv-price" value="{{ $row['unit_price'] ?? '' }}" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" min="0" max="100" name="monthly_deliverables[{{ $idx }}][tax_rate]" class="form-control form-control-sm deliv-tax" value="{{ $row['tax_rate'] ?? '' }}" placeholder="0"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger remove-deliverable"><i class="fi fi-rr-trash"></i></button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('project_type');
    const monthlyChk = document.getElementById('is_monthly_billing');
    const body = document.getElementById('deliverablesBody');
    let dIdx = {{ count($existingDeliverables) }};

    if (typeSelect && monthlyChk) {
        typeSelect.addEventListener('change', function () {
            if (this.value === 'digital_marketing' || this.value === 'retainer') {
                monthlyChk.checked = true;
            }
        });
    }

    document.getElementById('addDeliverableRow')?.addEventListener('click', function () {
        const first = body.querySelector('.deliverable-row');
        if (!first) return;
        const clone = first.cloneNode(true);
        clone.querySelectorAll('input').forEach(inp => {
            inp.name = inp.name.replace(/\[\d+\]/, '[' + dIdx + ']');
            if (inp.classList.contains('deliv-qty')) inp.value = '1';
            else inp.value = '';
        });
        body.appendChild(clone);
        dIdx++;
    });

    body?.addEventListener('click', function (e) {
        if (e.target.closest('.remove-deliverable')) {
            if (body.querySelectorAll('.deliverable-row').length > 1) {
                e.target.closest('.deliverable-row').remove();
            } else {
                body.querySelectorAll('.deliverable-row input').forEach(inp => {
                    inp.value = inp.classList.contains('deliv-qty') ? '1' : '';
                });
            }
        }
    });
});
</script>
@endpush
