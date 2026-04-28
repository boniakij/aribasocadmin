<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique(); // ARIBA-YYYY-000001
            $table->string('title');
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->enum('status', ['new', 'assigned', 'investigation', 'containment', 'resolved', 'closed', 'false_positive', 'expired'])->default('new');
            $table->enum('category', ['malware', 'bruteforce', 'policy', 'integrity', 'network', 'anomaly', 'other'])->default('other');
            $table->enum('escalation_level', ['l1', 'l2', 'l3'])->default('l1');
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('sla_due_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->text('summary')->nullable();
            $table->text('resolution')->nullable();
            $table->timestamps();

            $table->index(['status', 'severity']);
        });

        Schema::create('ticket_alerts', function (Blueprint $table) {
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('alert_id')->constrained()->onDelete('cascade');
            $table->primary(['ticket_id', 'alert_id']);
        });

        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->text('comment');
            $table->timestamps();
        });

        Schema::create('ticket_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->string('action'); // created, status_change, escalated
            $table->string('from_status')->nullable();
            $table->string('to_status')->nullable();
            $table->json('meta_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_activities');
        Schema::dropIfExists('ticket_comments');
        Schema::dropIfExists('ticket_alerts');
        Schema::dropIfExists('tickets');
    }
};
