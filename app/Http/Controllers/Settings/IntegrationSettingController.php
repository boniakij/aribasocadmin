<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class IntegrationSettingController extends Controller
{
    public function index()
    {
        $vtKey = SystemSetting::get('virustotal_api_key');
        return view('settings.integrations', compact('vtKey'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'virustotal_api_key' => 'nullable|string'
        ]);

        SystemSetting::set('virustotal_api_key', $request->virustotal_api_key);

        return back()->with('success', 'Integration settings updated successfully.');
    }
}
