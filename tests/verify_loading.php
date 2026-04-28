<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Chat\Conversation;
use Illuminate\Support\Facades\Auth;

// Mock login or just query
$user = \App\Models\User::first();

echo "Querying for user: {$user->id}\n";

$conv = Conversation::whereHas('participants', function ($q) use ($user) {
    $q->where('user_id', $user->id);
})
    ->with(['participants.user']) // The change we made
    ->first();

if ($conv) {
    echo "Conversation Found: {$conv->id}\n";
    foreach ($conv->participants as $p) {
        if ($p->user) {
            echo " - Participant: {$p->user->name} (Loaded)\n";
        } else {
            echo " - Participant: User NOT Loaded\n";
        }
    }
} else {
    echo "No conversation found.\n";
}
