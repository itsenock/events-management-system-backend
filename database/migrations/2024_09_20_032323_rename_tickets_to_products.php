<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ✅ Safe renames — only run if tables exist
        $this->safeRenameTable('tickets', 'products');
        $this->safeRenameTable('ticket_prices', 'product_prices');
        $this->safeRenameTable('ticket_taxes_and_fees', 'product_taxes_and_fees');
        $this->safeRenameTable('ticket_questions', 'product_questions');
        $this->safeRenameTable('ticket_check_in_lists', 'product_check_in_lists');
        $this->safeRenameTable('ticket_capacity_assignments', 'product_capacity_assignments');

        // ✅ Safe sequence renames
        $this->safeRenameSequence('ticket_capacity_assignments_id_seq', 'product_capacity_assignments_id_seq');
        $this->safeRenameSequence('ticket_check_in_lists_id_seq', 'product_check_in_lists_id_seq');

        // ✅ Safe column renames
        $this->safeRenameColumn('order_items', 'ticket_id', 'product_id');
        $this->safeRenameColumn('order_items', 'ticket_price_id', 'product_price_id');

        $this->safeRenameColumn('attendees', 'ticket_id', 'product_id');
        $this->safeRenameColumn('attendees', 'ticket_price_id', 'product_price_id');

        $this->safeRenameColumn('product_prices', 'ticket_id', 'product_id');
        $this->safeRenameColumn('product_taxes_and_fees', 'ticket_id', 'product_id');
        $this->safeRenameColumn('product_questions', 'ticket_id', 'product_id');
        $this->safeRenameColumn('product_check_in_lists', 'ticket_id', 'product_id');
        $this->safeRenameColumn('attendee_check_ins', 'ticket_id', 'product_id');
        $this->safeRenameColumn('product_capacity_assignments', 'ticket_id', 'product_id');
        $this->safeRenameColumn('question_answers', 'ticket_id', 'product_id');
        $this->safeRenameColumn('promo_codes', 'applicable_ticket_ids', 'applicable_product_ids');
        $this->safeRenameColumn('event_statistics', 'tickets_sold', 'products_sold');
        $this->safeRenameColumn('event_daily_statistics', 'tickets_sold', 'products_sold');
        $this->safeRenameColumn('messages', 'ticket_ids', 'product_ids');
        $this->safeRenameColumn('event_settings', 'ticket_page_message', 'product_page_message');

        // ✅ Safe index renames
        $this->renameIndex('idx_ticket_prices_ticket_id', 'idx_product_prices_product_id');
        $this->renameIndex('order_items_ticket_id_index', 'order_items_product_id_index');
        $this->renameIndex('order_items_ticket_price_id_index', 'order_items_product_price_id_index');
        $this->renameIndex('idx_attendees_ticket_id_deleted_at', 'idx_attendees_product_id_deleted_at');
        $this->renameIndex('ticket_tax_and_fees_ticket_id_index', 'product_tax_and_fees_product_id_index');
        $this->renameIndex('idx_ticket_questions_active', 'idx_product_questions_active');
        $this->renameIndex('ticket_check_in_lists_ticket_id_check_in_list_id_index', 'product_check_in_lists_product_id_check_in_list_id_index');
        $this->renameIndex('idx_ticket_check_in_lists_ticket_id_deleted_at', 'idx_product_check_in_lists_product_id_deleted_at');
        $this->renameIndex('attendee_check_ins_ticket_id_index', 'attendee_check_ins_product_id_index');
        $this->renameIndex('ticket_capacity_assignments_ticket_id_index', 'product_capacity_assignments_product_id_index');
        $this->renameIndex('attendees_ticket_prices_id_fk', 'attendees_product_prices_id_fk');
    }

    public function down(): void
    {
        // Reverse renames safely
        $this->safeRenameTable('products', 'tickets');
        $this->safeRenameTable('product_prices', 'ticket_prices');
        $this->safeRenameTable('product_taxes_and_fees', 'ticket_taxes_and_fees');
        $this->safeRenameTable('product_questions', 'ticket_questions');
        $this->safeRenameTable('product_check_in_lists', 'ticket_check_in_lists');
        $this->safeRenameTable('product_capacity_assignments', 'ticket_capacity_assignments');

        $this->safeRenameSequence('product_capacity_assignments_id_seq', 'ticket_capacity_assignments_id_seq');
        $this->safeRenameSequence('product_check_in_lists_id_seq', 'ticket_check_in_lists_id_seq');
    }

    // ✅ --- HELPER METHODS BELOW ---

    private function safeRenameTable(string $from, string $to): void
    {
        if (Schema::hasTable($from) && !Schema::hasTable($to)) {
            Schema::rename($from, $to);
        }
    }

    private function safeRenameSequence(string $from, string $to): void
    {
        try {
            DB::statement("ALTER SEQUENCE IF EXISTS {$from} RENAME TO {$to}");
        } catch (\Throwable $e) {
            // Ignore if missing
        }
    }

    private function safeRenameColumn(string $table, string $from, string $to): void
    {
        if (Schema::hasTable($table) && Schema::hasColumn($table, $from) && !Schema::hasColumn($table, $to)) {
            Schema::table($table, function (Blueprint $table) use ($from, $to) {
                $table->renameColumn($from, $to);
            });
        }
    }

    private function renameIndex(string $from, string $to): void
    {
        try {
            DB::statement("ALTER INDEX IF EXISTS {$from} RENAME TO {$to}");
        } catch (\Throwable $e) {
            // Ignore missing indexes
        }
    }
};
