<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Carbon;

class SchedulerSettingsController extends Controller
{
    public function index(Schedule $schedule)
    {
        $events = [];

        foreach ($schedule->events() as $event) {
            $events[] = [
                'expression' => $event->expression,
                'command' => $this->getCommandName($event->command),
                'next_run' => $event->nextRunDate()->format('Y-m-d H:i:s'),
                'description' => $event->description,
                // 'timezone' => $event->timezone,
            ];
        }

        return view('settings.scheduler', compact('events'));
    }

    public function run(\Illuminate\Http\Request $request)
    {
        $request->validate(['command' => 'required|string']);

        try {
            // Security: In a real app, verify command is in whitelist or actually scheduled
            \Illuminate\Support\Facades\Artisan::call($request->command);

            return back()->with('success', "Command executable initiated. Output: " . \Illuminate\Support\Facades\Artisan::output());
        } catch (\Exception $e) {
            return back()->with('error', "Execution failed: " . $e->getMessage());
        }
    }

    private function getCommandName($command)
    {
        // Extract "artisan command:name" from the full string
        if (preg_match('/artisan\s+(.+)/', $command, $matches)) {
            return trim($matches[1]);
        }
        return $command;
    }
}
