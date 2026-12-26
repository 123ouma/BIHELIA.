<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Ajouter la colonne si elle n’existe pas
        Schema::table('produits', function (Blueprint $table) {
            if (!Schema::hasColumn('produits', 'categorie_id')) {
                // nullOnDelete() => si catégorie supprimée, on met la FK à null
                $table->foreignId('categorie_id')
                      ->nullable()
                      ->after('categorie') // place la colonne après l’ancienne colonne "categorie" (si présente)
                      ->constrained('categories')
                      ->nullOnDelete();
            }
        });

        // 2) Backfill: si la colonne texte 'categorie' existe et contient des noms,
        //    on tente de lier automatiquement aux 'categories.nom'
        if (Schema::hasColumn('produits', 'categorie')) {
            // Cas MySQL/PostgreSQL: on peut faire un UPDATE join performant
            $driver = DB::getDriverName();

            try {
                if ($driver === 'mysql') {
                    DB::statement("
                        UPDATE produits p
                        JOIN categories c ON c.nom = p.categorie
                        SET p.categorie_id = c.id
                        WHERE p.categorie_id IS NULL
                    ");
                } elseif ($driver === 'pgsql') {
                    DB::statement("
                        UPDATE produits p
                        SET categorie_id = c.id
                        FROM categories c
                        WHERE c.nom = p.categorie
                          AND p.categorie_id IS NULL
                    ");
                } else {
                    // Fallback (SQLite, etc.) : boucle PHP
                    $produits = DB::table('produits')->whereNull('categorie_id')->get(['id','categorie']);
                    foreach ($produits as $prod) {
                        if (!$prod->categorie) continue;
                        $cat = DB::table('categories')->where('nom', $prod->categorie)->first(['id']);
                        if ($cat !== null) {
                            DB::table('produits')
                                ->where('id', $prod->id)
                                ->update(['categorie_id' => $cat->id]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Si ça échoue (pas grave), on laisse la colonne vide : l’admin choisira manuellement
                // logger optionnel : \Log::warning('Backfill categorie_id failed', ['err' => $e->getMessage()]);
            }
        }
    }

    public function down(): void
    {
        // Supprimer la contrainte + la colonne si elle existe
        Schema::table('produits', function (Blueprint $table) {
            if (Schema::hasColumn('produits', 'categorie_id')) {
                // dropConstrainedForeignId disponible Laravel 8+
                if (method_exists($table, 'dropConstrainedForeignId')) {
                    $table->dropConstrainedForeignId('categorie_id');
                } else {
                    // fallback ancien Laravel
                    $table->dropForeign(['categorie_id']);
                    $table->dropColumn('categorie_id');
                }
            }
        });
    }
};
