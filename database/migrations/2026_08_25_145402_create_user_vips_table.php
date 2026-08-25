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
        Schema::create('user_vips', function (Blueprint $table) {
            $table->id();
            // Người dùng nào mua
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Mua gói VIP nào
            $table->foreignId('vip_package_id')->constrained('vip_packages')->onDelete('cascade');
            
            // Thời hạn sử dụng
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired'])->default('active'); // Trạng thái: Đang dùng hoặc Đã hết hạn
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_vips');
    }
};
