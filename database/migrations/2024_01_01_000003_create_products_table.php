<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('rent_price_per_day', 12, 2)->nullable();
            $table->string('listing_type'); // sale, rent, etc.

            // 1. Sửa cột condition (đảm bảo độ dài hoặc dùng enum đúng)
            $table->string('condition', 50);

            // 2. PHẢI KHAI BÁO CỘT status TẠI ĐÂY (trước khi đánh index)
            $table->string('status', 50)->default('pending');
            // Hoặc dùng enum: $table->enum('status', ['pending', 'active', 'inactive'])->default('pending');
            $table->unsignedBigInteger('views')->default(0);

            $table->timestamps();

            // 3. ĐÁNH INDEX SAU KHI ĐÃ CÓ CẢ 2 CỘT category_id VÀ status
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
