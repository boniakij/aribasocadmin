<?php

namespace App\Http\Controllers;

use App\Models\ActiveAlarm;
use App\Models\AlarmAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlarmRuntimeController extends Controller
{
    public function status()
    {
        $alarm = ActiveAlarm::where('status', 'active')->latest()->first();
        $config = \App\Models\AlarmConfiguration::settings();

        return response()->json([
            'active' => $alarm ? true : false,
            'alert_id' => $alarm ? $alarm->alert_id : null,
            'severity' => $alarm ? $alarm->severity : null,
            'audio_url' => $config->audio_path ? asset('storage/' . $config->audio_path) : null,
            'volume' => $config->volume,
            'loop' => $config->is_loop,
        ]);
    }

    public function stop(Request $request)
    {
        $alarm = ActiveAlarm::where('status', 'active')->latest()->first();

        if ($alarm) {
            $alarm->update([
                'status' => 'stopped',
                'stopped_at' => now(),
                'stopped_by' => Auth::id(),
            ]);

            AlarmAuditLog::create([
                'action' => 'stop',
                'user_id' => Auth::id(),
                'details' => 'Alarm stopped manually for alert ' . $alarm->alert_id,
            ]);

            return response()->json(['message' => 'Alarm stopped.']);
        }

        return response()->json(['message' => 'No active alarm.'], 404);
    }

    public function test()
    {
        // Prevent duplicate test if one is active
        $exists = ActiveAlarm::where('status', 'active')->exists();
        if ($exists) {
            return back()->with('error', 'Alarm is already active.');
        }

        $id = 'TEST-' . time();
        ActiveAlarm::create([
            'alert_id' => $id,
            'severity' => 'critical',
            'triggered_at' => now(),
            'status' => 'active'
        ]);

        broadcast(new \App\Events\AlarmTriggered($id, 'critical', 'Test alarm triggered by user.'));

        AlarmAuditLog::create([
            'action' => 'test_trigger',
            'user_id' => Auth::id(),
            'details' => 'Test alarm triggered by user.',
        ]);

        return back()->with('success', 'Test alarm triggered.');
    }
}
