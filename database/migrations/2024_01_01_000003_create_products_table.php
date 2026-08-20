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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // seller
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('rent_price_per_day', 12, 2)->nullable();
            $table->enum('listing_type', ['sale', 'rent', 'both'])->default('sale');
            $table->enum('condition', ['new', 'like_new', 'used', 'old'])->default('used');
            $table->enum('status', ['available', 'sold', 'rented', 'hidden'])->default('available');
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
