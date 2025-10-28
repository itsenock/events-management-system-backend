<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('outgoing_messages')) {
            Schema::create('outgoing_messages', static function (Blueprint $table) {
                $table->id();

                // Use nullable columns first — foreign keys will be added later if possible
                $table->unsignedBigInteger('event_id')->nullable();
                $table->unsignedBigInteger('message_id')->nullable();
                $table->string('subject');
                $table->string('recipient');
                $table->string('status');
                $table->timestamps();
                $table->softDeletes();

                $table->index('event_id');
                $table->index('message_id');
            });
        }

        // Add foreign keys only if referenced tables exist
        Schema::table('outgoing_messages', static function (Blueprint $table) {
            if (Schema::hasTable('events')) {
                $table->foreign('event_id')
                    ->references('id')
                    ->on('events')
                    ->cascadeOnDelete();
            }

            if (Schema::hasTable('messages')) {
                $table->foreign('message_id')
                    ->references('id')
                    ->on('messages')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outgoing_messages');
    }
};
