<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('observables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('alert_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('type'); // ip, domain, hash, url
            $table->string('value');
            $table->integer('reputation_score')->nullable(); // 0-100 (0=safe, 100=malicious)
            $table->string('source')->default('manual');
            $table->json('meta_data')->nullable(); // VT API response
            $table->timestamps();

            $table->index(['type', 'value']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observables');
    }
};
