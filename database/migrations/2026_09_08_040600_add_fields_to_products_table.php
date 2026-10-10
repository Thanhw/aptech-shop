<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('video_url', 500)->nullable()->after('description');
            $table->decimal('weight', 10, 2)->nullable()->after('quantity');
            $table->string('dimensions', 100)->nullable()->after('weight');
            $table->string('warranty_info', 255)->nullable()->after('dimensions');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['video_url', 'weight', 'dimensions', 'warranty_info']);
        });
    }
};