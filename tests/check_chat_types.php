<?php

use App\Models\Chat\Conversation;
use App\Models\User;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Assuming we want to check for User ID 1 (Admin)
$user = User::find(1);

if (!$user) {
    echo "User ID 1 not found.\n";
    exit;
}

echo "Checking Conversations for User: {$user->name} (ID: {$user->id})\n";

$conversations = Conversation::whereHas('participants', function ($q) use ($user) {
    $q->where('user_id', $user->id);
})->get();

$typeCounts = [
    'direct' => 0,
    'ticket' => 0,
    'group' => 0,
    'other' => 0
];

foreach ($conversations as $c) {
    echo "[ID: {$c->id}] Type: {$c->type} | Title: " . ($c->title ?? 'NULL') . "\n";
    if (isset($typeCounts[$c->type])) {
        $typeCounts[$c->type]++;
    } else {
        $typeCounts['other']++;
    }
}

echo "\nSummary:\n";
echo "Direct (People): " . $typeCounts['direct'] . "\n";
echo "Ticket: " . $typeCounts['ticket'] . "\n";
echo "Group: " . $typeCounts['group'] . "\n";
echo "Other: " . $typeCounts['other'] . "\n";
