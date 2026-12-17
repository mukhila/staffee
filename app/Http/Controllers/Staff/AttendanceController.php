<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\Shift\AttendanceClockService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceClockService $clock) {}

    public function checkIn(Request $request)
    {
        $note = $request->input('note'); // 'lunch', 'tea_break', 'personal', null

        try {
            $this->clock->checkIn(
                $request->user(),
                $request->input('latitude'),
                $request->input('longitude'),
                $note,
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $msg = $note
            ? 'Checked in (' . ucwords(str_replace('_', ' ', $note)) . ').'
            : 'Checked in successfully.';
        return redirect()->back()->with('success', $msg);
    }

    public function checkOut(Request $request)
    {
        $note = $request->input('note');

        try {
            $this->clock->checkOut(
                $request->user(),
                $request->input('latitude'),
                $request->input('longitude'),
                $note,
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $msg = $note ? 'Checked out for ' . str_replace('_', ' ', $note) . '.' : 'Checked out successfully.';
        return redirect()->back()->with('success', $msg);
    }
}
