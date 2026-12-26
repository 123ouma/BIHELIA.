<?php
// database/migrations/xxxx_xx_xx_create_promotions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('promotions', function (Blueprint $t) {
      $t->id();
      $t->string('nom');
      $t->enum('discount_type',['percent','amount']);
      $t->decimal('discount_value',8,2);
      $t->enum('scope',['product','category','global']);
      $t->timestamp('starts_at')->nullable();
      $t->timestamp('ends_at')->nullable();
      $t->boolean('active')->default(true);
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('promotions'); }
};
