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
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            // Liên kết với người dùng (Buyer)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Liên kết với sản phẩm (Tin đăng)
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
