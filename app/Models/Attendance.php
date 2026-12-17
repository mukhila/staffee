<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use \App\Traits\Auditable;
    protected $fillable = [
        'user_id', 'shift_id', 'date', 'check_in', 'check_out', 'status',
        'worked_minutes', 'overtime_minutes', 'is_shift_day', 'validated_at',
        'check_in_latitude', 'check_in_longitude', 'check_in_distance_m',
        'check_out_latitude', 'check_out_longitude', 'check_out_distance_m',
    ];

    protected $casts = [
        'date'         => 'date',
        'is_shift_day' => 'boolean',
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shift()
    {
        return $this->belongsTo(\App\Models\Shift\Shift::class);
    }

    public function exceptions()
    {
        return $this->hasMany(\App\Models\Shift\AttendanceException::class);
    }

    public function punches()
    {
        return $this->hasMany(AttendancePunch::class)->orderBy('punched_at')->orderBy('id');
    }

    public function getWorkedHoursAttribute(): float
    {
        return round(($this->worked_minutes ?? 0) / 60, 2);
    }

    /** True if the latest punch for this record is an 'in' (employee is currently at work). */
    public function isCurrentlyIn(): bool
    {
        $last = $this->punches()->reorder()->latest('punched_at')->latest('id')->first();
        return $last && $last->type === 'in';
    }

    /** Recompute worked_minutes from all complete in→out pairs and save. */
    public function recalculateWorkedMinutes(): void
    {
        $punches = $this->punches()->get();
        $minutes = 0;
        $openIn  = null;

        foreach ($punches as $punch) {
            if ($punch->type === 'in') {
                $openIn = $punch->punched_at;
            } elseif ($punch->type === 'out' && $openIn !== null) {
                $minutes += (int) $openIn->diffInMinutes($punch->punched_at);
                $openIn  = null;
            }
        }

        $this->update(['worked_minutes' => $minutes]);
    }

    public function isValidated(): bool
    {
        return $this->validated_at !== null;
    }

    public function scopeForDate($query, \Carbon\Carbon $date)
    {
        return $query->whereDate('date', $date->toDateString());
    }

    public function scopeUnvalidated($query)
    {
        return $query->whereNull('validated_at');
    }

    public function scopeForShift($query, \App\Models\Shift\Shift $shift)
    {
        return $query->where('shift_id', $shift->id);
    }

    public function scopeViolations($query)
    {
        return $query->whereHas('exceptions', fn ($q) => $q->where('status', 'pending'));
    }
}
