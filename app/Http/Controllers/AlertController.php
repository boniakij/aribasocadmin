<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        // 1. Base Query
        $query = Alert::query();

        // 2. Statistics (Pre-filter)
        // We cache these specifically if performance becomes an issue, but for now live query is fine
        $stats = [
            'total' => Alert::count(),
            'critical' => Alert::where('severity', 'critical')->count(),
            'high' => Alert::where('severity', 'high')->count(),
            'today' => Alert::whereDate('created_at', today())->count(),
        ];

        // 3. Filtering
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('description', 'like', "%{$searchTerm}%")
                    ->orWhere('rule_id', 'like', "%{$searchTerm}%")
                    ->orWhere('agent_name', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('severity') && $request->severity != 'all' && $request->severity != '') {
            $query->where('severity', $request->severity);
        }

        if ($request->has('status') && $request->status != 'all' && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 4. Pagination
        $alerts = $query->latest()->paginate(20)->withQueryString();

        return view('alerts.index', compact('alerts', 'stats'));
    }

    public function show(Alert $alert)
    {
        return view('alerts.show', compact('alert'));
    }

    public function update(Request $request, Alert $alert)
    {
        // Add note or update status
        $alert->update($request->only('status'));
        return back();
    }
}
