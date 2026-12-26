<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Champs demandés par le cahier de charges
            if (!Schema::hasColumn('orders','full_name')) {
                $table->string('full_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('orders','phone')) {
                $table->string('phone', 30)->nullable()->after('full_name');
            }
            if (!Schema::hasColumn('orders','email')) {
                $table->string('email')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('orders','address')) {
                $table->text('address')->nullable()->after('email');
            }
            if (!Schema::hasColumn('orders','payment_mode')) {
                $table->string('payment_mode', 20)->nullable()->after('address'); // 'cash' | 'carte'
            }
        });

        // Valeur par défaut éventuelle pour les anciennes lignes
        DB::table('orders')->whereNull('payment_mode')->update(['payment_mode' => 'cash']);

        // (Optionnel) uniformiser le statut par défaut à 'pending'
        // -> nécessite doctrine/dbal si tu veux faire $table->change()
        // DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders','payment_mode')) $table->dropColumn('payment_mode');
            if (Schema::hasColumn('orders','address'))      $table->dropColumn('address');
            if (Schema::hasColumn('orders','email'))        $table->dropColumn('email');
            if (Schema::hasColumn('orders','phone'))        $table->dropColumn('phone');
            if (Schema::hasColumn('orders','full_name'))    $table->dropColumn('full_name');
        });
    }
};
