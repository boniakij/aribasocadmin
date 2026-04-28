<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Add Wazuh-specific fields
            $table->string('wazuh_agent_id')->unique()->nullable()->after('agent_uid');
            $table->enum('status', ['active', 'disconnected', 'never_connected', 'pending'])
                ->default('disconnected')
                ->after('wazuh_agent_id');
            $table->json('groups')->nullable()->after('group_name');
            $table->timestamp('last_keepalive')->nullable()->after('last_seen_at');
            $table->string('version')->nullable()->after('last_keepalive');
        });
    }

    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn([
                'wazuh_agent_id',
                'status',
                'groups',
                'last_keepalive',
                'version',
            ]);
        });
    }
};
