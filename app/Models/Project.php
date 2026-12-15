<?php

namespace App\Models;

use App\Models\Client\Client;
use App\Models\Client\InfrastructureRenewal;
use App\Models\Client\Invoice;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public const PROJECT_TYPES = [
        'general'           => 'General Project',
        'digital_marketing' => 'Digital Marketing',
        'web_development'   => 'Web & App Development',
        'retainer'          => 'Managed Retainer',
    ];

    protected $fillable = [
        'client_id', 'name', 'project_type', 'description', 'start_date', 'end_date', 'status', 'created_by',
        'documents', 'estimation_time',
        'budget_amount', 'budget_currency', 'budget_hours',
        'is_monthly_billing', 'monthly_retainer_amount', 'billing_day', 'default_tax_rate', 'monthly_deliverables',
    ];

    protected $casts = [
        'documents'               => 'array',
        'monthly_deliverables'    => 'array',
        'is_monthly_billing'      => 'boolean',
        'monthly_retainer_amount' => 'decimal:6',
        'default_tax_rate'        => 'decimal:2',
        'billing_day'             => 'integer',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'project_id');
    }

    public function renewals()
    {
        return $this->hasMany(InfrastructureRenewal::class, 'project_id');
    }

    public function timeEntries()
    {
        return $this->hasMany(TimeTracker::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function bugs()
    {
        return $this->hasMany(Bug::class);
    }

    public function testCases()
    {
        return $this->hasMany(TestCase::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class);
    }

    public function scopeDigitalMarketing($query)
    {
        return $query->where('project_type', 'digital_marketing');
    }

    public function scopeMonthlyBilling($query)
    {
        return $query->where(function ($q) {
            $q->where('is_monthly_billing', true)
              ->orWhere('project_type', 'digital_marketing');
        });
    }

    public function isDigitalMarketing(): bool
    {
        return $this->project_type === 'digital_marketing';
    }

    public function projectTypeLabel(): string
    {
        return self::PROJECT_TYPES[$this->project_type ?? 'general'] ?? ucfirst(str_replace('_', ' ', (string) $this->project_type));
    }

    /**
     * Build standard monthly line items for a given billing month (YYYY-MM).
     */
    public function buildMonthlyLineItems(string $monthLabel): array
    {
        $taxRate = (string) ($this->default_tax_rate ?? '0');
        $deliverables = collect($this->monthly_deliverables ?? [])
            ->filter(fn ($row) => !empty($row['description']));

        if ($deliverables->isNotEmpty()) {
            return $deliverables->map(function ($row) use ($monthLabel, $taxRate) {
                return [
                    'description' => trim($row['description']) . ' (' . $monthLabel . ')',
                    'quantity'    => (string) ($row['quantity'] ?? 1),
                    'unit_price'  => (string) ($row['unit_price'] ?? 0),
                    'tax_rate'    => (string) ($row['tax_rate'] ?? $taxRate),
                ];
            })->values()->all();
        }

        return [[
            'description' => $this->name . ' — Monthly Retainer (' . $monthLabel . ')',
            'quantity'    => '1',
            'unit_price'  => (string) ($this->monthly_retainer_amount ?? '0'),
            'tax_rate'    => $taxRate,
        ]];
    }
}
