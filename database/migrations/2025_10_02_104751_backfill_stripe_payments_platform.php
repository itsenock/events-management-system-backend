<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only proceed if table and column exist
        if (Schema::hasTable('stripe_payments') && Schema::hasColumn('stripe_payments', 'stripe_platform')) {
            if (config('app.is_hi_events')) {
                try {
                    // Backfill existing stripe payments with 'ca' platform for Hi.Events cloud installations
                    DB::table('stripe_payments')
                        ->whereNull('stripe_platform')
                        ->update(['stripe_platform' => 'ca']);
                } catch (\Throwable $e) {
                    info('Stripe platform backfill skipped: ' . $e->getMessage());
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('stripe_payments') && Schema::hasColumn('stripe_payments', 'stripe_platform')) {
            if (config('app.is_hi_events')) {
                try {
                    // Revert the backfill for Hi.Events cloud installations
                    DB::table('stripe_payments')
                        ->where('stripe_platform', 'ca')
                        ->update(['stripe_platform' => null]);
                } catch (\Throwable $e) {
                    info('Stripe platform revert skipped: ' . $e->getMessage());
                }
            }
        }
    }
};
