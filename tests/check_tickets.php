<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ticket;

$ticket = Ticket::first();

if ($ticket) {
    echo "Found Ticket ID: {$ticket->id} - {$ticket->title}";
} else {
    echo "No Tickets Found.";
}
