<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\AlertRule;
use Illuminate\Http\Request;

class AlertRulesController extends Controller
{
    public function index()
    {
        $rules = AlertRule::latest()->get();
        return view('settings.alert_rules.index', compact('rules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'conditions' => 'required|json', // Simple validation for now
            'actions' => 'required|json',
        ]);

        // Decode JSON to ensure it's valid, then re-encode or just save if casted?
        // Model casts to array, so we pass array.
        // If input is JSON string, we should decode it first if we want to rely on Eloquent casting or pass as is?
        // Let's assume input is a JSON string from the form.

        $rule = new AlertRule();
        $rule->name = $validated['name'];
        $rule->conditions = json_decode($validated['conditions'], true);
        $rule->actions = json_decode($validated['actions'], true);
        $rule->enabled = true;
        $rule->save();

        return back()->with('success', 'Alert rule created successfully.');
    }

    public function update(Request $request, $id)
    {
        $rule = AlertRule::findOrFail($id);

        if ($request->has('toggle_active')) {
            $rule->enabled = !$rule->enabled;
            $rule->save();
            return back()->with('success', 'Rule status updated.');
        }

        // Full update logic can be added here
        return back();
    }

    public function destroy($id)
    {
        AlertRule::findOrFail($id)->delete();
        return back()->with('success', 'Rule deleted successfully.');
    }
}
