<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_order_id')->constrained('seller_orders')->cascadeOnDelete();
            $table->string('carrier', 100)->nullable();
            $table->string('tracking_number', 255)->nullable();
            $table->decimal('shipping_fee', 15, 2)->default(0.00);
            // NOTE: status values were cut off in the source spec; adjust as needed.
            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'delivered', 'failed', 'returned'])->default('pending');
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
