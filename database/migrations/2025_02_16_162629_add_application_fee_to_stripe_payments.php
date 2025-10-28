<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Only add the column if the table exists
        if (Schema::hasTable('stripe_payments')) {
            if (!Schema::hasColumn('stripe_payments', 'application_fee')) {
                Schema::table('stripe_payments', static function (Blueprint $table) {
                    $table->bigInteger('application_fee')->default(0);
                });
            }
        }
    }

    public function down(): void
    {
        // Only drop the column if both the table and column exist
        if (Schema::hasTable('stripe_payments') && Schema::hasColumn('stripe_payments', 'application_fee')) {
            Schema::table('stripe_payments', static function (Blueprint $table) {
                $table->dropColumn('application_fee');
            });
        }
    }
};
