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
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('original_price', 15, 2)->nullable();
            $table->enum('condition_type', ['new', 'like_new', 'used_good', 'used_fair'])->default('used_good');
            $table->enum('listing_type', ['fixed_price', 'negotiable'])->default('fixed_price');
            $table->unsignedInteger('quantity')->default(1);
            $table->string('location_province', 100)->nullable();
            $table->string('location_district', 100)->nullable();
            $table->string('location_ward', 100)->nullable();
            $table->enum('status', ['draft', 'pending', 'active', 'sold', 'expired', 'hidden'])->default('pending');
            $table->unsignedBigInteger('views')->default(0);
            $table->boolean('is_boosted')->default(false);
            $table->timestamp('boosted_until')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Thêm indexes cho tìm kiếm nhanh hơn
            $table->index(['status', 'category_id']);
            $table->index(['location_province']);
            $table->index(['title']);
            $table->index(['is_boosted', 'boosted_until']);
            $table->index(['created_at']);
            $table->index(['seller_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};