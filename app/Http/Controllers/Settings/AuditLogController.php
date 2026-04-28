<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity; // Assuming installed or just mock

class AuditLogController extends Controller
{
    public function index()
    {
        // If spatie/laravel-activitylog is installed:
        // $logs = Activity::latest()->paginate(20);
        // Else mock:
        $logs = [];
        return view('settings.audit_logs.index', compact('logs'));
    }
}
