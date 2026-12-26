<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('promotion_product', function (Blueprint $t) {
      $t->id();
      $t->foreignId('promotion_id')->constrained()->cascadeOnDelete();
      $t->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
      $t->unique(['promotion_id','produit_id']);
    });
    Schema::create('promotion_category', function (Blueprint $t) {
      $t->id();
      $t->foreignId('promotion_id')->constrained()->cascadeOnDelete();
      $t->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
      $t->unique(['promotion_id','category_id']);
    });
  }
  public function down(): void {
    Schema::dropIfExists('promotion_product');
    Schema::dropIfExists('promotion_category');
  }
};
