<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Chat\Conversation;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;

$user = User::find(1); // SOC Admin
$ticket = Ticket::find(1);

if (!$user || !$ticket) {
    echo "Error: User or Ticket not found.\n";
    exit;
}

echo "Seeding Chat Types for Verify...\n";

// 1. Create Ticket Conversation
$ticketConv = Conversation::create([
    'type' => 'ticket',
    'title' => "Incident #" . $ticket->id . ": " . $ticket->title,
    'created_by' => $user->id,
    'metadata' => ['ticket_id' => $ticket->id]
]);
$ticketConv->participants()->create(['user_id' => $user->id, 'role' => 'admin']);
echo "[OK] Created Ticket Chat: {$ticketConv->title}\n";

// 2. Create Group Conversation
$groupConv = Conversation::create([
    'type' => 'group',
    'title' => "SOC Team Alpha",
    'created_by' => $user->id
]);
$groupConv->participants()->create(['user_id' => $user->id, 'role' => 'admin']);
echo "[OK] Created Group Chat: {$groupConv->title}\n";

echo "Done.\n";
