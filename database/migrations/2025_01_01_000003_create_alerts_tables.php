<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wazuh_source_id')->constrained()->onDelete('cascade');
            $table->timestamp('received_at');
            $table->foreignId('agent_id')->nullable()->constrained('agents')->nullOnDelete();
            $table->string('agent_name')->nullable(); // Denormalized for query speed
            $table->string('agent_ip')->nullable();
            $table->string('rule_id');
            $table->integer('rule_level');
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->text('description');
            $table->string('src_ip')->nullable();
            $table->string('dst_ip')->nullable();
            $table->string('event_hash')->unique(); // Deduplication
            $table->enum('status', ['new', 'processed', 'linked', 'ignored'])->default('new');
            $table->json('raw_json');
            $table->timestamps();

            $table->index(['created_at']);
            $table->index(['severity', 'status']);
        });

        Schema::create('alert_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_id')->constrained()->onDelete('cascade');
            $table->string('tag');
            $table->timestamps();

            $table->index(['tag']);
        });

        Schema::create('alert_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Requires users table
            $table->text('note');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_notes');
        Schema::dropIfExists('alert_tags');
        Schema::dropIfExists('alerts');
    }
};
