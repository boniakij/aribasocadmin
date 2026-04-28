<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PlaybookController;
use App\Http\Controllers\NotificationController; // Added this line

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read_all');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread_count');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Attack Surface
    Route::get('/attack-surface', [App\Http\Controllers\AttackSurfaceController::class, 'index'])->name('attack-surface');

    // Alerts
    Route::resource('alerts', AlertController::class)->only(['index', 'show', 'update']);

    // Tickets
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/link-alert', [TicketController::class, 'linkAlert'])->name('tickets.link-alert');
    Route::get('tickets/{ticket}/activities', [TicketController::class, 'activities'])->name('tickets.activities'); // Added GET
    Route::post('tickets/{ticket}/activities', [TicketController::class, 'addActivity'])->name('tickets.activities.store'); // POST
    Route::post('tickets/{ticket}/artifacts', [TicketController::class, 'uploadArtifact'])->name('tickets.artifacts.store');
    Route::delete('tickets/{ticket}/artifacts/{artifact}', [TicketController::class, 'deleteArtifact'])->name('tickets.artifacts.destroy');

    // Playbooks
    Route::resource('playbooks', PlaybookController::class);
    Route::post('/playbooks/{playbook}/run', [PlaybookController::class, 'run'])->name('playbooks.run');

    // Agents
    Route::resource('agents', AgentController::class)->only(['index', 'show']);

    // Wazuh Integration Routes
    Route::prefix('wazuh')->name('wazuh.')->group(function () {
        // Wazuh Agents
        Route::get('/agents', [App\Http\Controllers\WazuhAgentController::class, 'index'])->name('agents.index');
        Route::get('/agents/{agent}', [App\Http\Controllers\WazuhAgentController::class, 'show'])->name('agents.show');
        Route::post('/agents/{agent}/sync', [App\Http\Controllers\WazuhAgentController::class, 'sync'])->name('agents.sync');

        // Wazuh Alerts
        Route::get('/alerts', [App\Http\Controllers\WazuhAlertController::class, 'index'])->name('alerts.index');
        Route::get('/alerts/my', [App\Http\Controllers\WazuhAlertController::class, 'myAlerts'])->name('alerts.my');
        Route::get('/alerts/{alert}', [App\Http\Controllers\WazuhAlertController::class, 'show'])->name('alerts.show');
        Route::post('/alerts/{alert}/assign', [App\Http\Controllers\WazuhAlertController::class, 'assign'])->name('alerts.assign');
        Route::post('/alerts/{alert}/create-ticket', [App\Http\Controllers\WazuhAlertController::class, 'createTicket'])->name('alerts.create-ticket');
    });

    // Global Search
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');

    // Operations
    Route::prefix('operations')->name('operations.')->middleware(['role_or_permission:manage settings'])->group(function () {
        Route::get('/shifts', [\App\Http\Controllers\Operations\ShiftLogController::class, 'index'])->name('shifts.index');
        Route::post('/shifts', [\App\Http\Controllers\Operations\ShiftLogController::class, 'store'])->name('shifts.store');
        Route::put('/shifts/{id}', [\App\Http\Controllers\Operations\ShiftLogController::class, 'update'])->name('shifts.update');
    });

    // Settings Group
    Route::group(['prefix' => 'settings', 'as' => 'settings.', 'middleware' => ['auth', 'role:SOC_ADMIN']], function () {

        // General
        Route::get('/', [\App\Http\Controllers\Settings\GeneralSettingsController::class, 'index'])->name('general');
        Route::post('/', [\App\Http\Controllers\SettingController::class, 'update'])->name('update'); // Keep legacy update for now
        Route::post('/ai', [\App\Http\Controllers\SettingController::class, 'updateAI'])->name('ai.update');

        // Users & Roles
        Route::get('/users', [\App\Http\Controllers\Settings\UserManagementController::class, 'index'])->name('users');
        Route::get('/users/create', [\App\Http\Controllers\Settings\UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [\App\Http\Controllers\Settings\UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [\App\Http\Controllers\Settings\UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [\App\Http\Controllers\Settings\UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [\App\Http\Controllers\Settings\UserManagementController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{id}/toggle-status', [\App\Http\Controllers\Settings\UserManagementController::class, 'toggleStatus'])->name('users.toggle_status');

        Route::get('/roles', [\App\Http\Controllers\Settings\RolesPermissionsController::class, 'index'])->name('roles');
        Route::get('/roles/create', [\App\Http\Controllers\Settings\RolesPermissionsController::class, 'create'])->name('roles.create');
        Route::post('/roles', [\App\Http\Controllers\Settings\RolesPermissionsController::class, 'store'])->name('roles.store');

        // Integrations
        Route::group(['prefix' => 'integrations', 'as' => 'integrations.'], function () {
            Route::get('/wazuh', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'index'])->name('wazuh');
            Route::post('/wazuh', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'store'])->name('wazuh.store');
            Route::delete('/wazuh/{id}', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'destroy'])->name('wazuh.destroy');
            Route::post('/wazuh/{id}/toggle', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'toggleStatus'])->name('wazuh.toggle');

            // Wazuh API Configuration
            Route::post('/wazuh/api-config', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'saveApiConfig'])->name('wazuh.api_config');
            Route::post('/wazuh/test-connection', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'testConnection'])->name('wazuh.test_connection');
            Route::post('/wazuh/toggle-auto-ticket', [\App\Http\Controllers\Settings\Integrations\WazuhSourceController::class, 'toggleAutoTicket'])->name('wazuh.toggle_auto_ticket');

            Route::get('/api-keys', [\App\Http\Controllers\Settings\Integrations\ApiKeyController::class, 'index'])->name('api_keys');
        });

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\Settings\NotificationSettingController::class, 'index'])->name('notifications');
        Route::post('/notifications', [\App\Http\Controllers\Settings\NotificationSettingController::class, 'update'])->name('notifications.update');

        // Integrations
        Route::get('/integrations', [\App\Http\Controllers\Settings\IntegrationSettingController::class, 'index'])->name('integrations');
        Route::post('/integrations', [\App\Http\Controllers\Settings\IntegrationSettingController::class, 'update'])->name('integrations.update');

        // Rules & Policies
        Route::get('/alert-rules', [\App\Http\Controllers\Settings\AlertRulesController::class, 'index'])->name('alert_rules');
        Route::post('/alert-rules', [\App\Http\Controllers\Settings\AlertRulesController::class, 'store'])->name('alert_rules.store');
        Route::put('/alert-rules/{rule}', [\App\Http\Controllers\Settings\AlertRulesController::class, 'update'])->name('alert_rules.update');
        Route::delete('/alert-rules/{rule}', [\App\Http\Controllers\Settings\AlertRulesController::class, 'destroy'])->name('alert_rules.destroy');
        Route::get('/sla', [\App\Http\Controllers\Settings\SlaPolicyController::class, 'index'])->name('sla');
        Route::put('/sla/{policy}', [\App\Http\Controllers\Settings\SlaPolicyController::class, 'update'])->name('sla.update');

        // Audit Logs
        Route::get('/audit', [\App\Http\Controllers\Settings\AuditLogsController::class, 'index'])->name('audit');
        Route::get('/audit/export', [\App\Http\Controllers\Settings\AuditLogsController::class, 'export'])->name('audit.export');
        Route::get('/audit/logins', [\App\Http\Controllers\Settings\AuditLogsController::class, 'logins'])->name('audit.logins');
        Route::get('/audit/api', [\App\Http\Controllers\Settings\AuditLogsController::class, 'apis'])->name('audit.api');
        Route::get('/audit/roles', [\App\Http\Controllers\Settings\AuditLogsController::class, 'roles'])->name('audit.roles');

        Route::get('/audit-logs-legacy', [\App\Http\Controllers\Settings\AuditLogController::class, 'index'])->name('audit_logs'); // Renamed legacy to avoid conflict

        // Alarm System
        // Alarm System (Notification Settings)
        Route::get('/alarm', [\App\Http\Controllers\Settings\AlarmSettingsController::class, 'index'])->name('alarm');
        Route::post('/alarm', [\App\Http\Controllers\Settings\AlarmSettingsController::class, 'store'])->name('alarm.store');
        Route::post('/alarm/audio/active', [\App\Http\Controllers\Settings\AlarmSettingsController::class, 'setActiveAudio'])->name('alarm.audio.active');
        Route::delete('/alarm/audio', [\App\Http\Controllers\Settings\AlarmSettingsController::class, 'deleteAudio'])->name('alarm.audio.delete');

        // Ticket Automation
        Route::get('/ticket-rules', [\App\Http\Controllers\Settings\TicketRulesController::class, 'index'])->name('ticket_rules');
        Route::post('/ticket-rules', [\App\Http\Controllers\Settings\TicketRulesController::class, 'store'])->name('ticket_rules.store');

        // Scheduler
        Route::get('/scheduler', [\App\Http\Controllers\Settings\SchedulerSettingsController::class, 'index'])->name('scheduler');
        Route::post('/scheduler/run', [\App\Http\Controllers\Settings\SchedulerSettingsController::class, 'run'])->name('scheduler.run');

    }); // End Settings Group

    // Reports
    Route::get('/reports', [\App\Http\Controllers\ReportsController::class, 'index'])->name('reports.index')->middleware(['permission:view reports']);
    Route::post('/reports/generate', [\App\Http\Controllers\ReportsController::class, 'generate'])->name('reports.generate')->middleware(['permission:export reports']);

    // Live Monitor
    Route::get('/monitor/heartbeat', [\App\Http\Controllers\MonitorController::class, 'heartbeat'])->name('monitor.heartbeat');

    // Alarm Runtime
    Route::get('/api/alarm/status', [\App\Http\Controllers\AlarmRuntimeController::class, 'status'])->name('alarm.status');
    Route::post('/api/alarm/stop', [\App\Http\Controllers\AlarmRuntimeController::class, 'stop'])->name('alarm.stop');
    Route::post('/api/alarm/test', [\App\Http\Controllers\AlarmRuntimeController::class, 'test'])->name('alarm.test');


    // Old Index Redirect
    Route::get('/settings-legacy', [SettingController::class, 'index'])->name('settings.index.legacy');

    // User Activity Routes
    Route::get('/activities', [App\Http\Controllers\UserActivityController::class, 'index'])->name('activities.index');

    // Chatbot Routes
    Route::get('/chatbot', [App\Http\Controllers\ChatbotController::class, 'index'])->name('chatbot');
    Route::get('/chatbot/init', [App\Http\Controllers\ChatbotController::class, 'init'])->name('chatbot.init');
    Route::post('/chatbot/send', [App\Http\Controllers\ChatbotController::class, 'send'])->name('chatbot.send');
    Route::get('/chatbot/history', [App\Http\Controllers\ChatbotController::class, 'history'])->name('chatbot.history');
    Route::delete('/chatbot/clear', [App\Http\Controllers\ChatbotController::class, 'clear'])->name('chatbot.clear');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/picture', [ProfileController::class, 'uploadPicture'])->name('profile.picture.upload');
    Route::delete('/profile/picture', [ProfileController::class, 'deletePicture'])->name('profile.picture.delete');

    // --- SOC Chat Module ---
    Route::get('/chat', [\App\Http\Controllers\Chat\ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/start', [\App\Http\Controllers\Chat\ChatController::class, 'start'])->name('chat.start');

    // Chat API (Ajax)
    Route::prefix('api/chat')->name('chat.api.')->middleware('throttle:api')->group(function () {
        Route::get('/users', [\App\Http\Controllers\Chat\ChatApiController::class, 'users'])->name('users');
        Route::post('/conversations', [\App\Http\Controllers\Chat\ChatApiController::class, 'store'])->name('store');
        Route::get('/conversations', [\App\Http\Controllers\Chat\ChatApiController::class, 'conversations'])->name('conversations');
        Route::get('/conversations/{conversation}/messages', [\App\Http\Controllers\Chat\ChatApiController::class, 'messages'])->name('messages');
        Route::post('/conversations/{conversation}/messages', [\App\Http\Controllers\Chat\ChatApiController::class, 'sendMessage'])->name('send');
        Route::get('/conversations/{conversation}/poll', [\App\Http\Controllers\Chat\ChatApiController::class, 'poll'])->name('poll');
        Route::get('/conversations/{conversation}/context', [\App\Http\Controllers\Chat\ChatApiController::class, 'context'])->name('context');
    });
});

require __DIR__ . '/auth.php';
