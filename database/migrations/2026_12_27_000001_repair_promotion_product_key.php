<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('promotion_product') && Schema::hasColumn('promotion_product', 'produit_id') && !Schema::hasColumn('promotion_product', 'product_id')) {
            DB::statement('ALTER TABLE promotion_product CHANGE COLUMN produit_id product_id BIGINT UNSIGNED NOT NULL');
        }
    }

    public function down(): void
    {
        // Deliberately keep the canonical column: rollback of existing data is not required.
    }
};
