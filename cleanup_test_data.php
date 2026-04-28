<?php
// Cleanup Test Data
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🧹 Cleaning up test data...\n\n";

// Delete test alerts
$deletedAlerts = DB::table('alerts')->where('source', 'test')->delete();
echo "✓ Deleted {$deletedAlerts} test alerts\n";

// Delete tickets created from test alerts
$deletedTickets = DB::table('tickets')
    ->where('title', 'like', '%test%')
    ->orWhere('title', 'like', '%Rootkit%')
    ->orWhere('title', 'like', '%Multiple authentication%')
    ->delete();
echo "✓ Deleted {$deletedTickets} test tickets\n\n";

echo "✅ Cleanup complete!\n";
