<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Add to event_statistics if the table exists and column missing
        if (Schema::hasTable('event_statistics') && !Schema::hasColumn('event_statistics', 'orders_cancelled')) {
            Schema::table('event_statistics', function (Blueprint $table) {
                $table->unsignedInteger('orders_cancelled')->default(0);
            });
        }

        // ✅ Add to event_daily_statistics if the table exists and column missing
        if (Schema::hasTable('event_daily_statistics') && !Schema::hasColumn('event_daily_statistics', 'orders_cancelled')) {
            Schema::table('event_daily_statistics', function (Blueprint $table) {
                $table->unsignedInteger('orders_cancelled')->default(0);
            });
        }
    }

    public function down(): void
    {
        // ✅ Drop safely if both table and column exist
        if (Schema::hasTable('event_statistics') && Schema::hasColumn('event_statistics', 'orders_cancelled')) {
            Schema::table('event_statistics', function (Blueprint $table) {
                $table->dropColumn('orders_cancelled');
            });
        }

        if (Schema::hasTable('event_daily_statistics') && Schema::hasColumn('event_daily_statistics', 'orders_cancelled')) {
            Schema::table('event_daily_statistics', function (Blueprint $table) {
                $table->dropColumn('orders_cancelled');
            });
        }
    }
};
