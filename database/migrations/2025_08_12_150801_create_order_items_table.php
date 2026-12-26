<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Commande parente
            $table->foreignId('order_id')
                  ->constrained()              // => table "orders"
                  ->cascadeOnDelete();

            // Produit (facultatif si supprimé)
            $table->foreignId('product_id')
                  ->nullable()
                  ->constrained('produits')    // adapte si ta table s'appelle autrement
                  ->nullOnDelete();

            // Snapshot des infos produit au moment de l'achat
            $table->string('product_name');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 10, 2);

            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
