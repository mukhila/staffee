<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\Client\Client;
use App\Models\Client\InfrastructureRenewal;
use App\Models\Project;
use App\Models\User;
use App\Services\Client\RenewalNotificationService;
use Illuminate\Http\Request;

class InfrastructureRenewalController extends Controller
{
    public function __construct(private readonly RenewalNotificationService $renewalService) {}

    public function index(Request $request)
    {
        $renewals = InfrastructureRenewal::with(['client', 'project', 'notifyUser'])
            ->when($request->type, fn ($q) => $q->where('type', $request->type))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->search, function ($q, $s) {
                $q->where(function ($sub) use ($s) {
                    $sub->where('name', 'like', "%{$s}%")
                        ->orWhere('provider', 'like', "%{$s}%")
                        ->orWhere('account_reference', 'like', "%{$s}%");
                });
            })
            ->orderBy('expiry_date')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total'       => InfrastructureRenewal::whereNotIn('status', ['cancelled'])->count(),
            'expiring_30' => InfrastructureRenewal::whereNotIn('status', ['cancelled', 'renewed'])
                ->whereBetween('expiry_date', [today(), today()->addDays(30)])
                ->count(),
            'expired'     => InfrastructureRenewal::whereNotIn('status', ['cancelled', 'renewed'])
                ->whereDate('expiry_date', '<', today())
                ->count(),
            'pending_reg' => InfrastructureRenewal::where('type', 'domain_registration')
                ->where('status', 'pending_registration')
                ->count(),
        ];

        $types    = InfrastructureRenewal::TYPES;
        $statuses = InfrastructureRenewal::STATUSES;

        return view('admin.renewals.index', compact('renewals', 'stats', 'types', 'statuses'));
    }

    public function create(Request $request)
    {
        $clients  = Client::where('is_active', true)->orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        $users    = User::where('is_active', true)->orderBy('name')->get();
        $types    = InfrastructureRenewal::TYPES;
        $cycles   = InfrastructureRenewal::CYCLES;
        $statuses = InfrastructureRenewal::STATUSES;

        return view('admin.renewals.create', compact('clients', 'projects', 'users', 'types', 'cycles', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRenewal($request);
        $validated['created_by'] = auth()->id();
        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['currency']   = strtoupper($validated['currency']);

        $renewal = InfrastructureRenewal::create($validated);

        // Immediately sync status & send notification if already within threshold
        $this->renewalService->checkAndNotify();

        return redirect()
            ->route('admin.renewals.index')
            ->with('success', "{$renewal->typeLabel()} \"{$renewal->name}\" saved.");
    }

    public function edit(InfrastructureRenewal $renewal)
    {
        $clients  = Client::where('is_active', true)->orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        $users    = User::where('is_active', true)->orderBy('name')->get();
        $types    = InfrastructureRenewal::TYPES;
        $cycles   = InfrastructureRenewal::CYCLES;
        $statuses = InfrastructureRenewal::STATUSES;

        return view('admin.renewals.edit', compact('renewal', 'clients', 'projects', 'users', 'types', 'cycles', 'statuses'));
    }

    public function update(Request $request, InfrastructureRenewal $renewal)
    {
        $validated = $this->validateRenewal($request);
        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['currency']   = strtoupper($validated['currency']);

        if ($renewal->expiry_date->toDateString() !== $validated['expiry_date']) {
            $validated['last_notified_threshold'] = null;
            $validated['last_notified_at']        = null;
        }

        $renewal->update($validated);
        $this->renewalService->checkAndNotify();

        return redirect()
            ->route('admin.renewals.index')
            ->with('success', "{$renewal->typeLabel()} \"{$renewal->name}\" updated.");
    }

    public function markRenewed(Request $request, InfrastructureRenewal $renewal)
    {
        $request->validate([
            'next_expiry_date' => 'nullable|date',
        ]);

        $updated = $this->renewalService->markRenewed($renewal, $request->input('next_expiry_date'));

        return back()->with('success', "\"{$updated->name}\" marked renewed. Next date: {$updated->expiry_date->format('d M Y')}.");
    }

    public function checkAlerts(Request $request)
    {
        $result = $this->renewalService->checkAndNotify(force: $request->boolean('force'));

        return back()->with(
            'success',
            "Checked {$result['checked']} renewal item(s): {$result['notified']} notification alert(s) sent, {$result['updated']} status update(s)."
        );
    }

    public function destroy(InfrastructureRenewal $renewal)
    {
        $name = $renewal->name;
        $renewal->delete();

        return redirect()->route('admin.renewals.index')->with('success', "\"{$name}\" removed.");
    }

    private function validateRenewal(Request $request): array
    {
        return $request->validate([
            'type'               => 'required|in:domain_renewal,domain_registration,server_renewal',
            'name'               => 'required|string|max:180',
            'client_id'          => 'nullable|exists:clients,id',
            'project_id'         => 'nullable|exists:projects,id',
            'notify_user_id'     => 'nullable|exists:users,id',
            'provider'           => 'nullable|string|max:120',
            'account_reference'  => 'nullable|string|max:150',
            'registered_at'      => 'nullable|date',
            'expiry_date'        => 'required|date',
            'billing_cycle'      => 'required|in:monthly,quarterly,yearly,biennial,one_time',
            'renewal_cost'       => 'nullable|numeric|min:0|max:999999999999',
            'currency'           => 'required|string|size:3',
            'notify_days_before' => 'nullable|string|max:60',
            'status'             => 'required|in:active,expiring_soon,expired,renewed,pending_registration,cancelled',
            'notes'              => 'nullable|string',
        ]);
    }
}
