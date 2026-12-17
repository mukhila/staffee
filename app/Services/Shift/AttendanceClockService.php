<?php

namespace App\Services\Shift;

use App\Models\Attendance;
use App\Models\AttendancePunch;
use App\Models\User;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Handles check-in and check-out with full multi-punch support
 * (morning → lunch out → lunch in → tea out → tea in → evening out).
 *
 * Rules:
 *  - You cannot punch 'in' while you are already 'in'.
 *  - You cannot punch 'out' while you are already 'out' (or never checked in).
 *  - worked_minutes = sum of all complete in→out intervals.
 *  - check_in on attendances = first in-punch of the day (preserved for shift validation).
 *  - check_out on attendances = latest out-punch (updated on each out).
 */
class AttendanceClockService
{
    public function __construct(
        private readonly ShiftService $shiftService,
        private readonly AttendanceValidationService $validationService,
        private readonly GeofenceService $geofence,
    ) {}

    public function checkIn(User $user, mixed $latitude = null, mixed $longitude = null, ?string $note = null): Attendance
    {
        $today    = Carbon::today();
        $location = $this->resolveLocation($latitude, $longitude);
        $now      = now();

        $attendance = $this->today($user);

        if (!$attendance) {
            // First punch of the day — create the daily record
            $shift = $this->shiftService->getShiftForDate($user, $today);

            $attendance = Attendance::create([
                'user_id'              => $user->id,
                'date'                 => $today->toDateString(),
                'check_in'             => $now->format('H:i:s'),
                'status'               => 'present',
                'shift_id'             => $shift?->id,
                'is_shift_day'         => $shift !== null,
                'check_in_latitude'    => $location['latitude']   ?? null,
                'check_in_longitude'   => $location['longitude']  ?? null,
                'check_in_distance_m'  => $location['distance_m'] ?? null,
            ]);
        } else {
            // Returning from a break, client visit, or earlier check-out — last punch must be 'out'
            $lastPunch = $attendance->punches()->reorder()->latest('punched_at')->latest('id')->first();
            if ($lastPunch && $lastPunch->type === 'in') {
                throw new InvalidArgumentException('You are already checked in.');
            }

            // Re-open the active work session until the next check-out
            $attendance->update([
                'check_out'            => null,
                'check_out_latitude'   => null,
                'check_out_longitude'  => null,
                'check_out_distance_m' => null,
            ]);
        }

        AttendancePunch::create([
            'attendance_id' => $attendance->id,
            'user_id'       => $user->id,
            'type'          => 'in',
            'punched_at'    => $now,
            'note'          => $note,
            'latitude'      => $location['latitude']   ?? null,
            'longitude'     => $location['longitude']  ?? null,
            'distance_m'    => $location['distance_m'] ?? null,
        ]);

        return $attendance;
    }

    public function checkOut(User $user, mixed $latitude = null, mixed $longitude = null, ?string $note = null): Attendance
    {
        $attendance = $this->today($user);

        if (!$attendance) {
            throw new InvalidArgumentException('You have not checked in today.');
        }

        $lastPunch = $attendance->punches()->reorder()->latest('punched_at')->latest('id')->first();
        if (!$lastPunch || $lastPunch->type === 'out') {
            throw new InvalidArgumentException('You have not checked in yet (or already checked out).');
        }

        $location = $this->resolveLocation($latitude, $longitude);
        $now      = now();

        AttendancePunch::create([
            'attendance_id' => $attendance->id,
            'user_id'       => $user->id,
            'type'          => 'out',
            'punched_at'    => $now,
            'note'          => $note,
            'latitude'      => $location['latitude']   ?? null,
            'longitude'     => $location['longitude']  ?? null,
            'distance_m'    => $location['distance_m'] ?? null,
        ]);

        $attendance->update([
            'check_out'             => $now->format('H:i:s'),
            'check_out_latitude'    => $location['latitude']   ?? null,
            'check_out_longitude'   => $location['longitude']  ?? null,
            'check_out_distance_m'  => $location['distance_m'] ?? null,
        ]);

        $attendance->recalculateWorkedMinutes();

        // Run shift validation on each check-out for shift days
        if ($attendance->is_shift_day) {
            $this->validationService->validate($attendance->fresh());
        }

        return $attendance->fresh();
    }

    public function today(User $user): ?Attendance
    {
        return Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today()->toDateString())
            ->first();
    }

    public function geofenceRequired(): bool
    {
        return $this->geofence->isEnabled();
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function resolveLocation(mixed $latitude, mixed $longitude): array
    {
        if (!$this->geofence->isEnabled()) {
            return [];
        }

        $distance = $this->geofence->assertInside($latitude, $longitude);

        return [
            'latitude'   => (float) $latitude,
            'longitude'  => (float) $longitude,
            'distance_m' => $distance,
        ];
    }
}
