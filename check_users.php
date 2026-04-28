<?php
// Quick test to check users in database
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                  USER DATABASE CHECK                         ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$users = User::with('roles')->get();

echo "Total Users: " . $users->count() . "\n\n";

if ($users->count() > 0) {
    foreach ($users as $user) {
        $role = $user->getRoleNames()->first() ?? 'No Role';
        echo "✓ {$user->email}\n";
        echo "  Name: {$user->name}\n";
        echo "  Role: {$role}\n";
        echo "  Active: " . ($user->is_active ? 'Yes' : 'No') . "\n\n";
    }
} else {
    echo "⚠️  No users found in database!\n";
    echo "   Run: php artisan db:seed\n\n";
}

echo "Expected Test Users:\n";
echo "- admin@ariba.soc (password)\n";
echo "- analyst@ariba.soc (password)\n";
echo "- audit@ariba.soc (password)\n";
