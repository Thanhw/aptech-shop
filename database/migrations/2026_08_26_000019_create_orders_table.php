<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 50)->unique();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('shipping_address_id')->nullable()->constrained('user_addresses')->nullOnDelete();
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('shipping_fee', 15, 2)->default(0.00);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            // NOTE: payment_method values were cut off in the source spec; adjust as needed.
            $table->enum('payment_method', ['cod', 'bank_transfer', 'wallet', 'vnpay', 'momo', 'zalopay']);
            // NOTE: payment_status values were cut off in the source spec; adjust as needed.
            $table->enum('payment_status', ['unpaid', 'paid', 'partially_paid', 'refunded', 'failed'])->default('unpaid');
            // NOTE: status values were cut off in the source spec; adjust as needed.
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipping', 'completed', 'cancelled', 'refunded'])->default('pending');
            $table->text('buyer_note')->nullable();
            $table->timestamps();

            $table->index(['buyer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
