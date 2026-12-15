<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendancePunch extends Model
{
    protected $fillable = [
        'attendance_id', 'user_id', 'type', 'punched_at',
        'note', 'latitude', 'longitude', 'distance_m',
    ];

    protected $casts = [
        'punched_at' => 'datetime',
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isIn(): bool  { return $this->type === 'in'; }
    public function isOut(): bool { return $this->type === 'out'; }

    public function labelForNote(): string
    {
        return match ($this->note) {
            'lunch'     => 'Lunch',
            'tea_break' => 'Tea Break',
            'personal'  => 'Personal',
            default     => 'Break',
        };
    }
}
