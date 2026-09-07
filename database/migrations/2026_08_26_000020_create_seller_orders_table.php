<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('shipping_fee', 15, 2)->default(0.00);
            $table->decimal('commission_fee', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            // NOTE: status values were cut off in the source spec; adjust as needed.
            $table->enum('status', ['pending', 'confirmed', 'preparing', 'shipping', 'completed', 'cancelled', 'refunded'])->default('pending');
            $table->text('seller_note')->nullable();
            $table->timestamps();

            $table->index(['seller_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_orders');
    }
};
