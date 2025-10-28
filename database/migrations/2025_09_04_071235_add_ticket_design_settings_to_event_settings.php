<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Only add the column if the table and column don't already exist
        if (Schema::hasTable('event_settings') && !Schema::hasColumn('event_settings', 'ticket_design_settings')) {
            Schema::table('event_settings', function (Blueprint $table) {
                // Use jsonb if using PostgreSQL (Laravel automatically maps this)
                $table->jsonb('ticket_design_settings')->nullable();
            });
        }
    }

    public function down(): void
    {
        // ✅ Drop the column only if it exists
        if (Schema::hasTable('event_settings') && Schema::hasColumn('event_settings', 'ticket_design_settings')) {
            Schema::table('event_settings', function (Blueprint $table) {
                $table->dropColumn('ticket_design_settings');
            });
        }
    }
};
