<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('transaction_code', 100)->nullable()->unique();
            $table->decimal('amount', 15, 2);
            // NOTE: method values were cut off in the source spec; adjust as needed.
            $table->enum('method', ['cod', 'bank_transfer', 'wallet', 'vnpay', 'momo', 'zalopay']);
            // NOTE: status values were cut off in the source spec; adjust as needed.
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->string('provider', 100)->nullable();
            $table->string('provider_transaction_id', 255)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
