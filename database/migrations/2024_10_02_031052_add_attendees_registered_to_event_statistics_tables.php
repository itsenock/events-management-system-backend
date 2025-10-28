<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ✅ Safely update event_statistics
        if (Schema::hasTable('event_statistics')) {
            if (!Schema::hasColumn('event_statistics', 'attendees_registered')) {
                Schema::table('event_statistics', static function (Blueprint $table) {
                    $table->unsignedInteger('attendees_registered')->default(0);
                });

                try {
                    DB::statement('UPDATE event_statistics SET attendees_registered = products_sold');
                } catch (\Throwable $e) {
                    // Silently skip if column 'products_sold' doesn't exist
                }
            }
        }

        // ✅ Safely update event_daily_statistics
        if (Schema::hasTable('event_daily_statistics')) {
            if (!Schema::hasColumn('event_daily_statistics', 'attendees_registered')) {
                Schema::table('event_daily_statistics', static function (Blueprint $table) {
                    $table->unsignedInteger('attendees_registered')->default(0);
                });

                try {
                    DB::statement('UPDATE event_daily_statistics SET attendees_registered = products_sold');
                } catch (\Throwable $e) {
                    // Silently skip if column 'products_sold' doesn't exist
                }
            }
        }
    }

    public function down(): void
    {
        // ✅ Drop columns safely if they exist
        if (Schema::hasTable('event_statistics') && Schema::hasColumn('event_statistics', 'attendees_registered')) {
            Schema::table('event_statistics', static function (Blueprint $table) {
                $table->dropColumn('attendees_registered');
            });
        }

        if (Schema::hasTable('event_daily_statistics') && Schema::hasColumn('event_daily_statistics', 'attendees_registered')) {
            Schema::table('event_daily_statistics', static function (Blueprint $table) {
                $table->dropColumn('attendees_registered');
            });
        }
    }
};
