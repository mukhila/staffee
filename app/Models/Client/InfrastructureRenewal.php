<?php

namespace App\Models\Client;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class InfrastructureRenewal extends Model
{
    use \App\Traits\Auditable;

    public const TYPES = [
        'domain_renewal'      => 'Domain Renewal',
        'domain_registration' => 'Domain Registration',
        'server_renewal'      => 'Server Renewal',
    ];

    public const CYCLES = [
        'monthly'   => 'Monthly',
        'quarterly' => 'Quarterly',
        'yearly'    => 'Yearly',
        'biennial'  => 'Every 2 Years',
        'one_time'  => 'One-Time Registration',
    ];

    public const STATUSES = [
        'active'               => 'Active',
        'expiring_soon'        => 'Expiring Soon',
        'expired'              => 'Expired',
        'renewed'              => 'Renewed',
        'pending_registration' => 'Pending Registration',
        'cancelled'            => 'Cancelled',
    ];

    protected $fillable = [
        'type',
        'name',
        'client_id',
        'project_id',
        'notify_user_id',
        'provider',
        'account_reference',
        'registered_at',
        'expiry_date',
        'billing_cycle',
        'renewal_cost',
        'currency',
        'auto_renew',
        'notify_days_before',
        'status',
        'last_notified_at',
        'last_notified_threshold',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'registered_at'           => 'date',
            'expiry_date'             => 'date',
            'renewal_cost'            => 'decimal:6',
            'auto_renew'              => 'boolean',
            'last_notified_at'        => 'datetime',
            'last_notified_threshold' => 'integer',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function notifyUser()
    {
        return $this->belongsTo(User::class, 'notify_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucwords(str_replace('_', ' ', $this->type));
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            'active'               => 'success',
            'expiring_soon'        => 'warning',
            'expired'              => 'danger',
            'renewed'              => 'primary',
            'pending_registration' => 'info',
            'cancelled'            => 'secondary',
            default                => 'secondary',
        };
    }

    public function daysRemaining(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->expiry_date->copy()->startOfDay(), false);
    }

    /**
     * Parsed descending threshold days (e.g. [30, 15, 7, 1]).
     */
    public function thresholds(): array
    {
        $parts = array_filter(array_map('trim', explode(',', (string) $this->notify_days_before)), fn ($v) => is_numeric($v));
        $days  = array_unique(array_map('intval', $parts));
        rsort($days);

        return $days ?: [30, 15, 7, 1];
    }
}
