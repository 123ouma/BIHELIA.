<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Si tu n'as PAS (encore) de table categories, laisse juste unsignedBigInteger sans FK
            if (!Schema::hasColumn('produits', 'categorie_id')) {
                $table->unsignedBigInteger('categorie_id')->nullable(); // pas de ->constrained() si pas de table
            }

            if (!Schema::hasColumn('produits', 'stock')) {
                $table->unsignedInteger('stock')->default(0);
            }

            if (!Schema::hasColumn('produits', 'is_populaire')) {
                $table->boolean('is_populaire')->default(false);
            }

            if (!Schema::hasColumn('produits', 'is_nouveau')) {
                $table->boolean('is_nouveau')->default(false);
            }

            if (!Schema::hasColumn('produits', 'is_promo')) {
                $table->boolean('is_promo')->default(false);
            }

            if (!Schema::hasColumn('produits', 'prix_promo')) {
                $table->decimal('prix_promo', 8, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // On droppe uniquement si ça existe (évite les erreurs en rollback)
            if (Schema::hasColumn('produits', 'prix_promo'))   $table->dropColumn('prix_promo');
            if (Schema::hasColumn('produits', 'is_promo'))     $table->dropColumn('is_promo');
            if (Schema::hasColumn('produits', 'is_nouveau'))   $table->dropColumn('is_nouveau');
            if (Schema::hasColumn('produits', 'is_populaire')) $table->dropColumn('is_populaire');
            if (Schema::hasColumn('produits', 'stock'))        $table->dropColumn('stock');
            if (Schema::hasColumn('produits', 'categorie_id')) $table->dropColumn('categorie_id');
        });
    }
};
