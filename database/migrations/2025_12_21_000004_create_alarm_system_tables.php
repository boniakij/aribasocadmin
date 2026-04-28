<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Singleton Configuration
        Schema::create('alarm_configurations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false);
            $table->json('levels')->nullable(); // ['medium', 'high', 'critical']
            $table->string('audio_path')->nullable();
            $table->integer('volume')->default(80); // 0-100
            $table->boolean('is_loop')->default(true);
            $table->json('allowed_roles')->nullable(); // Who can stop it
            $table->timestamps();
        });

        // 2. Active Runtime State
        Schema::create('active_alarms', function (Blueprint $table) {
            $table->id();
            $table->string('alert_id')->unique(); // Link to specific Wazuh Alert
            $table->string('severity');
            $table->timestamp('triggered_at');
            $table->timestamp('stopped_at')->nullable();
            $table->foreignId('stopped_by')->nullable()->constrained('users');
            $table->enum('status', ['active', 'stopped'])->default('active');
            $table->timestamps();
        });

        // 3. Audit Logs
        Schema::create('alarm_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action'); // 'trigger', 'stop', 'test_trigger'
            $table->foreignId('user_id')->nullable()->constrained('users'); // Nullable for system triggers
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alarm_audit_logs');
        Schema::dropIfExists('active_alarms');
        Schema::dropIfExists('alarm_configurations');
    }
};
