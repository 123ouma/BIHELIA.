<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'address')) {
                $table->string('address')->nullable();
            }
            if (!Schema::hasColumn('orders', 'city')) {
                $table->string('city')->nullable();
            }
        });

        // إذا الكولون "status" موجود وكنت تحب تغيّر نوعو/الـDEFAULT من غير DBAL:
        if (Schema::hasColumn('orders', 'status')) {
            // MySQL:
            DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'pending'");
            // لو كنت تحتاج rename لعمود معيّن (مثال):
            // DB::statement("ALTER TABLE orders CHANGE old_name new_name VARCHAR(255) NULL");
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('orders', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('orders', 'phone')) {
                $table->dropColumn('phone');
            }
        });

        // (اختياري) ترجع status للقديم لو كنت مبدّلو فوق:
        // if (Schema::hasColumn('orders', 'status')) {
        //     DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(20) NOT NULL");
        // }
    }
};
