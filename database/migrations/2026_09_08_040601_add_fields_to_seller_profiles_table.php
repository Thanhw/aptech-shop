<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->decimal('response_rate', 5, 2)->default(0)->after('seller_status');
            $table->unsignedInteger('response_time_minutes')->nullable()->after('response_rate');
            $table->unsignedInteger('shipping_time_days')->nullable()->after('response_time_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('seller_profiles', function (Blueprint $table) {
            $table->dropColumn(['response_rate', 'response_time_minutes', 'shipping_time_days']);
        });
    }
};