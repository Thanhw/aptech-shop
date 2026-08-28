<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Người bán mua gói VIP để được ưu tiên hiển thị
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_vip')->default(false)->after('avatar');
            $table->timestamp('vip_expires_at')->nullable()->after('is_vip');
        });

        // Sản phẩm được đẩy lên đầu danh sách/kết quả tìm kiếm khi seller có VIP
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_boosted')->default(false)->after('views');
            $table->timestamp('boosted_until')->nullable()->after('is_boosted');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_vip', 'vip_expires_at']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_boosted', 'boosted_until']);
        });
    }
};
