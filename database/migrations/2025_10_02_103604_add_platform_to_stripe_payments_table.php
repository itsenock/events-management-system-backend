<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ Only add the column if it doesn't exist
        if (Schema::hasTable('stripe_payments') && !Schema::hasColumn('stripe_payments', 'stripe_platform')) {
            Schema::table('stripe_payments', function (Blueprint $table) {
                // Add platform column to track which Stripe platform was used for this payment
                $table->string('stripe_platform', 2)->nullable()->after('connected_account_id');
            });

            // Add index safely (some DBs may fail if you add index and column in same statement)
            Schema::table('stripe_payments', function (Blueprint $table) {
                $table->index('stripe_platform', 'stripe_payments_platform_index');
            });
        }

        // ✅ Backfill existing stripe payments with 'ca' platform for Hi.Events cloud installations
        if (Schema::hasTable('stripe_payments') && config('app.is_hi_events')) {
            try {
                DB::table('stripe_payments')
                    ->whereNull('stripe_platform')
                    ->update(['stripe_platform' => 'ca']);
            } catch (\Throwable $e) {
                // Silently handle missing table/column during partial migrations
                info('Stripe platform backfill skipped: ' . $e->getMessage());
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('stripe_payments') && Schema::hasColumn('stripe_payments', 'stripe_platform')) {
            Schema::table('stripe_payments', function (Blueprint $table) {
                // Drop index safely before dropping column
                $table->dropIndex('stripe_payments_platform_index');
                $table->dropColumn('stripe_platform');
            });
        }
    }
};
