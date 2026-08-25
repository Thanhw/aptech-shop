<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Thêm cột giá giảm (có thể để null nếu seller không giảm giá)
            $table->decimal('discount_price', 15, 2)->nullable()->after('price');
            // Thêm cột vị trí (Tỉnh/Thành phố)
            $table->string('location')->nullable()->after('discount_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Xóa cột nếu lỡ chạy rollback
            $table->dropColumn(['discount_price', 'location']);
        });
    }
};
