<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class AlarmSettingsController extends Controller
{
    /**
     * Display the alarm settings page.
     */
    public function index()
    {
        // Scan for audio files
        $audioFiles = [];
        $soundDir = public_path('sounds');
        if (file_exists($soundDir)) {
            $files = \Illuminate\Support\Facades\File::files($soundDir);
            foreach ($files as $file) {
                if (in_array($file->getExtension(), ['mp3', 'wav'])) {
                    $audioFiles[] = [
                        'name' => $file->getFilename(),
                        'path' => '/sounds/' . $file->getFilename(),
                        'size' => number_format($file->getSize() / 1024 / 1024, 2) . ' MB',
                    ];
                }
            }
        }

        $settings = [
            'alarm_min_severity' => SystemSetting::get('alarm_min_severity', 'high'),
            'alarm_automation_enabled' => SystemSetting::get('alarm_automation_enabled', true),
            'ticket_min_severity' => SystemSetting::get('ticket_min_severity', 'high'),
            'ticket_automation_enabled' => SystemSetting::get('ticket_automation_enabled', true),
            'alarm_daily_limit' => SystemSetting::get('alarm_daily_limit', 100),
            'alarm_audio_path' => SystemSetting::get('alarm_audio_path', ''),
        ];

        return view('settings.alarm', compact('settings', 'audioFiles'));
    }

    public function store(Request $request)
    {
        // Method-level authorization (defense-in-depth)
        $this->authorize('manage settings');

        $request->validate([
            'min_severity' => 'required|in:low,medium,high,critical',
            'ticket_min_severity' => 'required|in:low,medium,high,critical',
            'daily_limit' => 'required|integer|min:0',
            'alarm_audio' => 'nullable|file|mimes:mp3,wav|max:10240', // Max 10MB
        ]);

        // Save old values for audit
        $old = [
            'alarm_min_severity' => SystemSetting::get('alarm_min_severity'),
            'alarm_automation_enabled' => SystemSetting::get('alarm_automation_enabled'),
            'ticket_min_severity' => SystemSetting::get('ticket_min_severity'),
            'ticket_automation_enabled' => SystemSetting::get('ticket_automation_enabled'),
            'alarm_daily_limit' => SystemSetting::get('alarm_daily_limit'),
        ];

        // General
        SystemSetting::set('alarm_min_severity', $request->min_severity);
        SystemSetting::set('alarm_automation_enabled', $request->has('alarm_enabled'));
        SystemSetting::set('ticket_min_severity', $request->ticket_min_severity);
        SystemSetting::set('ticket_automation_enabled', $request->has('ticket_enabled'));
        SystemSetting::set('alarm_daily_limit', $request->daily_limit);

        // Audio Upload Logic (Only if uploaded)
        if ($request->hasFile('alarm_audio')) {
            $file = $request->file('alarm_audio');
            // Sanitize filename: only allow alphanumeric, dash, underscore, dot
            $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $original);
            $filename = $safeName . '_' . time() . '.' . $extension;
            $file->move(public_path('sounds'), $filename);

            // Auto-select the newly uploaded file? Maybe optional. User can select manually.
            if (!SystemSetting::get('alarm_audio_path')) {
                SystemSetting::set('alarm_audio_path', '/sounds/' . $filename);
            }
        }

        // Audit log
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_alarm_settings',
            'auditable_type' => 'SystemSetting',
            'auditable_id' => null,
            'old_values' => $old,
            'new_values' => [
                'alarm_min_severity' => $request->min_severity,
                'alarm_automation_enabled' => $request->has('alarm_enabled'),
                'ticket_min_severity' => $request->ticket_min_severity,
                'ticket_automation_enabled' => $request->has('ticket_enabled'),
                'alarm_daily_limit' => $request->daily_limit,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $severityLabels = [
            'low' => 'All events (Low & above)',
            'medium' => 'Medium severity & above',
            'high' => 'High severity & above',
            'critical' => 'Critical events only'
        ];
        $msg = ($severityLabels[$request->min_severity] ?? 'Selected') . " audio alarm rule activated successfully.";

        return back()->with('success', $msg);
    }

    public function setActiveAudio(Request $request)
    {
        $request->validate(['audio_path' => 'required|string']);
        SystemSetting::set('alarm_audio_path', $request->audio_path);
        return back()->with('success', 'Active alarm sound updated.');
    }

    public function deleteAudio(Request $request)
    {
        $request->validate(['filename' => 'required|string']);
        $path = public_path('sounds/' . $request->filename);

        if (file_exists($path)) {
            unlink($path);

            $currentActive = SystemSetting::get('alarm_audio_path');
            if ($currentActive === '/sounds/' . $request->filename) {
                SystemSetting::set('alarm_audio_path', ''); // Clear active if deleted
            }

            return back()->with('success', 'Audio file deleted successfully.');
        }

        return back()->with('error', 'File not found.');
    }
}
