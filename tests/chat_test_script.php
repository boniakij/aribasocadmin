<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Chat\Conversation;
use App\Models\Chat\Message;
use Illuminate\Support\Facades\DB;

// Ensure we have 2 users
$user1 = User::first();
$user2 = User::where('id', '!=', $user1->id)->first();

if (!$user1 || !$user2) {
    echo "Need at least 2 users.\n";
    exit(1);
}

echo "Testing Chat Between: {$user1->name} and {$user2->name}\n";

// 1. Create Conversation
$conv = Conversation::create([
    'type' => 'direct',
    'created_by' => $user1->id
]);
$conv->participants()->create(['user_id' => $user1->id, 'role' => 'admin']);
$conv->participants()->create(['user_id' => $user2->id, 'role' => 'member']);
echo "[OK] Conversation Created: ID {$conv->id}\n";

// 2. Send Message
$msg = $conv->messages()->create([
    'user_id' => $user1->id,
    'body' => 'Test Message Content from Script'
]);
echo "[OK] Message Sent: ID {$msg->id} - '{$msg->body}'\n";

// 3. Verify
$check = Message::find($msg->id);
if ($check && $check->conversation_id == $conv->id) {
    echo "[SUCCESS] Message verified in DB.\n";
} else {
    echo "[FAIL] Message not found.\n";
}
