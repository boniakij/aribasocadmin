<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sla_policies', function (Blueprint $table) {
            $table->id();
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->unique();
            $table->integer('minutes_to_due');
            $table->timestamps();
        });

        Schema::create('alert_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('enabled')->default(true);
            $table->json('match_json'); // e.g. {"rule_level": [">=", 10]}
            $table->json('action_json'); // e.g. {"create_ticket": true, "severity": "high"}
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_rules');
        Schema::dropIfExists('sla_policies');
    }
};
