<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Only create if table doesn’t exist
        if (!Schema::hasTable('account_stripe_platforms')) {
            Schema::create('account_stripe_platforms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('account_id');
                $table->string('stripe_connect_account_type')->nullable();
                $table->string('stripe_connect_platform', 2)->nullable(); // e.g. 'ca'
                $table->string('stripe_account_id')->nullable()->unique();
                $table->timestamp('stripe_setup_completed_at')->nullable();
                $table->jsonb('stripe_account_details')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('account_id')
                    ->references('id')
                    ->on('accounts')
                    ->onDelete('cascade');

                $table->index(['account_id', 'stripe_connect_platform']);
                $table->index('stripe_connect_platform');
            });
        }

        // ✅ Safely migrate existing data from accounts table
        if (Schema::hasTable('accounts')) {
            $isHiEvents = config('app.is_hi_events', false);
            $platform = $isHiEvents ? "'ca'" : 'NULL';

            // Only run if relevant columns exist
            $columns = Schema::getColumnListing('accounts');
            if (in_array('stripe_account_id', $columns)) {
                DB::statement("
                    INSERT INTO account_stripe_platforms (
                        account_id,
                        stripe_connect_account_type,
                        stripe_connect_platform,
                        stripe_account_id,
                        stripe_setup_completed_at,
                        created_at,
                        updated_at
                    )
                    SELECT
                        id,
                        stripe_connect_account_type,
                        {$platform},
                        stripe_account_id,
                        CASE
                            WHEN stripe_connect_setup_complete = true THEN NOW()
                            ELSE NULL
                        END,
                        NOW(),
                        NOW()
                    FROM accounts
                    WHERE stripe_account_id IS NOT NULL
                ");
            }
        }
    }

    public function down(): void
    {
        // ✅ Only migrate data back if both tables exist
        if (Schema::hasTable('account_stripe_platforms') && Schema::hasTable('accounts')) {
            $columns = Schema::getColumnListing('accounts');
            if (
                in_array('stripe_connect_account_type', $columns) &&
                in_array('stripe_account_id', $columns)
            ) {
                DB::statement('
                    UPDATE accounts a
                    SET
                        stripe_connect_account_type = asp.stripe_connect_account_type,
                        stripe_account_id = asp.stripe_account_id,
                        stripe_connect_setup_complete = CASE
                            WHEN asp.stripe_setup_completed_at IS NOT NULL THEN true
                            ELSE false
                        END
                    FROM account_stripe_platforms asp
                    WHERE a.id = asp.account_id
                ');
            }
        }

        Schema::dropIfExists('account_stripe_platforms');
    }
};
