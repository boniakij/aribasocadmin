<?php

namespace App\Http\Controllers\Operations;

use App\Http\Controllers\Controller;
use App\Models\ShiftLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftLogController extends Controller
{
    public function index()
    {
        $shifts = ShiftLog::with('user')->orderBy('created_at', 'desc')->paginate(10);
        $activeShift = ShiftLog::where('user_id', Auth::id())->where('status', 'active')->first();

        return view('operations.shifts.index', compact('shifts', 'activeShift'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shift_type' => 'required|in:morning,evening,night'
        ]);

        // Check if user already has an active shift
        if (ShiftLog::where('user_id', Auth::id())->where('status', 'active')->exists()) {
            return back()->with('error', 'You already have an active shift. Please end it first.');
        }

        ShiftLog::create([
            'user_id' => Auth::id(),
            'shift_type' => $request->shift_type,
            'start_time' => now(),
            'status' => 'active'
        ]);

        return back()->with('success', 'Shift started successfully.');
    }

    public function update(Request $request, $id)
    {
        $shiftLog = ShiftLog::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'tasks_completed' => 'required|string',
            'pending_incidents' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $shiftLog->update([
            'end_time' => now(),
            'tasks_completed' => $request->tasks_completed,
            'pending_incidents' => $request->pending_incidents,
            'notes' => $request->notes,
            'status' => 'completed'
        ]);

        return back()->with('success', 'Shift ended. Handover log saved.');
    }
}
