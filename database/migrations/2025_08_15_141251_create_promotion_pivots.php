<?php
// database/migrations/2025_08_15_000000_rename_pivot_to_promotion_product.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('promotion_produit')) {
            // 1) Renommer la table
            Schema::rename('promotion_produit', 'promotion_product');

            // 2) Renommer la colonne si elle s'appelle encore 'produit_id'
            if (Schema::hasColumn('promotion_product', 'produit_id')) {
                // Raw SQL (évite d’installer DBAL)
                DB::statement('ALTER TABLE promotion_product CHANGE COLUMN `produit_id` `product_id` BIGINT UNSIGNED NOT NULL');
            }

            // 3) (ré)assurer les clés étrangères et l’unicité
            Schema::table('promotion_product', function (Blueprint $table) {
                // Supprime d’anciens index/clefs si existants (ignorer erreurs si absents)
                try { $table->dropForeign(['promotion_id']); } catch (\Throwable $e) {}
                try { $table->dropForeign(['product_id']); } catch (\Throwable $e) {}
                try { $table->dropUnique(['promotion_id','product_id']); } catch (\Throwable $e) {}

                $table->foreign('promotion_id')->references('id')->on('promotions')->cascadeOnDelete();
                $table->foreign('product_id')->references('id')->on('produits')->cascadeOnDelete();
                $table->unique(['promotion_id','product_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('promotion_product')) {
            // Revenir à l’ancien schéma (optionnel)
            Schema::table('promotion_product', function (Blueprint $table) {
                try { $table->dropForeign(['promotion_id']); } catch (\Throwable $e) {}
                try { $table->dropForeign(['product_id']); } catch (\Throwable $e) {}
                try { $table->dropUnique(['promotion_id','product_id']); } catch (\Throwable $e) {}
            });

            // Re-rename colonne si besoin
            if (Schema::hasColumn('promotion_product', 'product_id')) {
                DB::statement('ALTER TABLE promotion_product CHANGE COLUMN `product_id` `produit_id` BIGINT UNSIGNED NOT NULL');
            }

            Schema::rename('promotion_product', 'promotion_produit');
        }
    }
};
