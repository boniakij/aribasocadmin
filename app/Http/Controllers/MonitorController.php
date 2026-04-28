<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alert;

class MonitorController extends Controller
{
    public function heartbeat(Request $request)
    {
        $lastId = $request->input('last_id', 0);

        // Fetch new alerts
        $newAlerts = Alert::where('id', '>', $lastId)->get();

        $config = \App\Models\AlarmConfiguration::settings();

        if ($config->is_enabled) {
            foreach ($newAlerts as $alert) {
                // Check if severity is in configured levels (e.g. ['critical', 'high'])
                // Ensure 'levels' is array.
                $levels = $config->levels ?? [];

                if (in_array($alert->severity, $levels)) {
                    // Check singleton
                    $active = \App\Models\ActiveAlarm::where('status', 'active')->exists();
                    if (!$active) {
                        \App\Models\ActiveAlarm::create([
                            'alert_id' => $alert->alert_id ?? (string) $alert->id,
                            'severity' => $alert->severity,
                            'triggered_at' => now(),
                            'status' => 'active'
                        ]);

                        \App\Models\AlarmAuditLog::create([
                            'action' => 'trigger',
                            'details' => 'Alarm triggered automatically by Alert ID: ' . $alert->id
                        ]);
                    }
                }
            }
        }

        $newCritical = $newAlerts->where('severity', 'critical')->count() > 0;
        $latestId = Alert::max('id') ?? $lastId;

        return response()->json([
            'new_critical' => $newCritical,
            'latest_id' => $latestId
        ]);
    }
}
