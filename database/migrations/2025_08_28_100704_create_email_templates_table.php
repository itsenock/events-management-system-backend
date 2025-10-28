<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only create the table if it doesn't already exist
        if (!Schema::hasTable('email_templates')) {
            Schema::create('email_templates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('account_id');
                $table->unsignedBigInteger('organizer_id')->nullable();
                $table->unsignedBigInteger('event_id')->nullable();
                $table->string('template_type', 50); // e.g., order_confirmation, attendee_ticket
                $table->string('subject', 255);
                $table->text('body');
                $table->json('cta')->nullable(); // Example: {"label": "Buy Now", "url_token": "xyz123"}
                $table->string('engine', 20)->default('liquid');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();

                // ✅ Add foreign keys safely
                if (Schema::hasTable('accounts')) {
                    $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
                }

                if (Schema::hasTable('organizers')) {
                    $table->foreign('organizer_id')->references('id')->on('organizers')->onDelete('cascade');
                }

                if (Schema::hasTable('events')) {
                    $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
                }

                // ✅ Useful indexes
                $table->index(['account_id', 'template_type', 'is_active']);
                $table->index(['event_id', 'template_type']);
                $table->index(['organizer_id', 'template_type']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('email_templates')) {
            Schema::dropIfExists('email_templates');
        }
    }
};
