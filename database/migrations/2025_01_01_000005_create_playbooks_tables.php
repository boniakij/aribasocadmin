<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('playbooks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('enabled')->default(true);
            $table->json('trigger_json'); // Conditions to auto-trigger
            $table->json('actions_json'); // Steps to execute
            $table->timestamps();
        });

        Schema::create('playbook_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playbook_id')->constrained('playbooks')->onDelete('cascade');
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->enum('status', ['queued', 'running', 'success', 'failed']);
            $table->json('logs_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playbook_runs');
        Schema::dropIfExists('playbooks');
    }
};
