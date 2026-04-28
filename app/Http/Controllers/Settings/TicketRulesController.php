<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;

class TicketRulesController extends Controller
{
    public function index()
    {
        $settings = [
            'auto_ticket_enabled' => SystemSetting::get('ticket_auto_create_enabled', false),
            'min_severity' => SystemSetting::get('ticket_min_severity', 'high'),
            'default_assignee' => SystemSetting::get('ticket_default_assignee'),
            'ignored_rules' => SystemSetting::get('ticket_ignored_rules'),
            'dedup_window' => SystemSetting::get('ticket_dedup_window', 24),
            'auto_close' => SystemSetting::get('ticket_auto_close', false),
        ];

        $users = User::all();

        return view('settings.ticket-rules', compact('settings', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'min_severity' => 'required|in:low,medium,high,critical',
            'default_assignee' => 'nullable|exists:users,id',
            'ignored_rules' => 'nullable|string',
            'dedup_window' => 'required|integer|min:1|max:168',
        ]);

        SystemSetting::set('ticket_auto_create_enabled', $request->has('auto_ticket_enabled'));
        SystemSetting::set('ticket_min_severity', $request->min_severity);
        SystemSetting::set('ticket_default_assignee', $request->default_assignee);
        SystemSetting::set('ticket_auto_close', $request->has('auto_close'));

        // New Settings
        SystemSetting::set('ticket_ignored_rules', $request->ignored_rules);
        SystemSetting::set('ticket_dedup_window', $request->dedup_window);

        return back()->with('success', 'Ticket automation rules updated successfully.');
    }
}
