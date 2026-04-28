<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemSetting;

class NotificationSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'alarm_email_enabled' => SystemSetting::get('alarm_email_enabled', false),
            'alarm_email_recipients' => SystemSetting::get('alarm_email_recipients', ''),
            'alarm_slack_enabled' => SystemSetting::get('alarm_slack_enabled', false),
            'alarm_slack_webhook' => SystemSetting::get('alarm_slack_webhook', ''),
            'alarm_teams_webhook' => SystemSetting::get('alarm_teams_webhook', ''),
        ];

        return view('settings.notifications', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // SMTP Settings
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',

            // Channel Settings
            'email_recipients' => 'nullable|string',
            'slack_webhook' => 'nullable|url',
            'teams_webhook' => 'nullable|url',
        ]);

        // Save settings to database
        SystemSetting::set('mail_mailer', $request->mail_mailer, 'notification');
        SystemSetting::set('mail_host', $request->mail_host, 'notification');
        SystemSetting::set('mail_port', $request->mail_port, 'notification');
        SystemSetting::set('mail_username', $request->mail_username, 'notification');
        if ($request->filled('mail_password')) {
            SystemSetting::set('mail_password', $request->mail_password, 'notification');
        }
        SystemSetting::set('mail_encryption', $request->mail_encryption, 'notification');
        SystemSetting::set('mail_from_address', $request->mail_from_address, 'notification');
        SystemSetting::set('mail_from_name', $request->mail_from_name, 'notification');

        // Save Channel Settings
        SystemSetting::set('alarm_email_enabled', $request->has('email_enabled'));
        SystemSetting::set('alarm_email_recipients', $request->email_recipients);
        SystemSetting::set('alarm_slack_enabled', $request->has('slack_enabled'));
        SystemSetting::set('alarm_slack_webhook', $request->slack_webhook);
        SystemSetting::set('alarm_teams_webhook', $request->teams_webhook);

        // Prepare data for .env update
        $envData = [
            'MAIL_MAILER' => $request->mail_mailer,
            'MAIL_HOST' => $request->mail_host,
            'MAIL_PORT' => $request->mail_port,
            'MAIL_USERNAME' => $request->mail_username,
            'MAIL_ENCRYPTION' => $request->mail_encryption,
            'MAIL_FROM_ADDRESS' => '"' . $request->mail_from_address . '"',
            'MAIL_FROM_NAME' => '"' . $request->mail_from_name . '"',
        ];

        if ($request->filled('mail_password')) {
            $envData['MAIL_PASSWORD'] = $request->mail_password;
        }

        $this->updateEnvFile($envData);

        return back()->with('success', 'Email notification settings updated successfully.');
    }

    /**
     * Update .env file
     */
    private function updateEnvFile(array $data)
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        file_put_contents($envFile, $envContent);
    }
}
