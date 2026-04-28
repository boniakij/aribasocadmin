<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\SlaPolicy;
use Illuminate\Http\Request;

class SlaPolicyController extends Controller
{
    public function index()
    {
        $policies = \App\Models\SlaPolicy::all();
        return view('settings.sla.index', compact('policies'));
    }

    public function update(Request $request, SlaPolicy $policy)
    {
        $validated = $request->validate([
            'minutes_to_due' => 'required|integer|min:1',
        ]);

        $policy->update($validated);

        return back()->with('success', 'SLA Policy updated successfully.');
    }
}
