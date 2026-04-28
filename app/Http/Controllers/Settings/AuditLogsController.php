<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AuditLog;
use App\Models\UserActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuditLogsController extends \App\Http\Controllers\Controller
{
    /**
     * Display the unified Audit Dashboard
     */
    public function index()
    {
        return view('settings.audit.index');
    }

    /**
     * AJAX: Login History
     */
    public function logins(Request $request)
    {
        $query = AuditLog::with('user')
            ->where('action', 'login')
            ->latest();

        return response()->json($query->paginate(20));
    }

    /**
     * AJAX: API Access Logs
     */
    public function apis(Request $request)
    {
        $query = DB::table('api_logs')
            ->orderBy('created_at', 'desc');

        // Optional: Join users table if needed for names, but keep it light

        return response()->json($query->paginate(20));
    }

    /**
     * AJAX: Role Changes
     */
    public function roles(Request $request)
    {
        // Finds audits where user roles were changed
        // This relies on Spatie permission logging OR manual audit logging
        // We will look for AuditLog entries where auditable_type is User and action relates to roles
        // For MVP, we look for generic 'update' on User which might include role pivots

        // BETTER: Use the existing AuditLog entries created by your Role Controller?
        // Assuming we start logging 'role_change' action specifically.

        $query = AuditLog::with('user', 'auditable')
            ->where('auditable_type', User::class)
            // ->where('action', 'role_change') // Adjust based on actual implementation
            ->latest();

        return response()->json($query->paginate(20));
    }
    /**
     * Export Audit Logs to CSV
     */
    public function export(Request $request)
    {
        $type = $request->query('type', 'logins');
        $filename = "audit_{$type}_" . date('Y-m-d_H-i') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($type) {
            $file = fopen('php://output', 'w');

            if ($type === 'logins') {
                fputcsv($file, ['ID', 'User', 'Action', 'IP Address', 'User Agent', 'Time']);

                AuditLog::with('user')
                    ->where('action', 'login')
                    ->latest()
                    ->chunk(100, function ($logs) use ($file) {
                        foreach ($logs as $log) {
                            fputcsv($file, [
                                $log->id,
                                $log->user ? $log->user->name : 'Unknown',
                                $log->action,
                                $log->ip_address,
                                $log->user_agent,
                                $log->created_at
                            ]);
                        }
                    });

            } elseif ($type === 'api') {
                fputcsv($file, ['ID', 'User ID', 'Method', 'Endpoint', 'Status', 'Duration (ms)', 'IP', 'Time']);

                DB::table('api_logs')
                    ->orderBy('created_at', 'desc')
                    ->chunk(500, function ($logs) use ($file) {
                        foreach ($logs as $log) {
                            fputcsv($file, [
                                $log->id,
                                $log->user_id,
                                $log->method,
                                $log->endpoint,
                                $log->status_code,
                                $log->duration_ms,
                                $log->ip_address,
                                $log->created_at
                            ]);
                        }
                    });
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
