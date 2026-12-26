<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // si la colonne n’existe pas déjà
            if (!Schema::hasColumn('produits', 'type_id')) {
                $table->foreignId('type_id')
                    ->nullable()
                    ->after('categorie_id')   // adapte si besoin
                    ->constrained('types')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            if (Schema::hasColumn('produits', 'type_id')) {
                $table->dropConstrainedForeignId('type_id');
            }
        });
    }
};
