<?php
// database/migrations/xxxx_xx_xx_create_coupons_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('coupons', function (Blueprint $t) {
      $t->id();
      $t->string('code')->unique();
      $t->enum('discount_type',['percent','amount']);
      $t->decimal('discount_value',8,2);
      $t->unsignedInteger('max_uses')->nullable();
      $t->unsignedInteger('used_count')->default(0);
      $t->timestamp('starts_at')->nullable();
      $t->timestamp('ends_at')->nullable();
      $t->boolean('active')->default(true);
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('coupons'); }
};
