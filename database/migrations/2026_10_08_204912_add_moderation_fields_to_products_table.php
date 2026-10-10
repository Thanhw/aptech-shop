<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'moderator_id')) {
                $table->foreignId('moderator_id')->nullable()->after('status')
                      ->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderator_id');
            }
            if (!Schema::hasColumn('products', 'moderation_note')) {
                $table->text('moderation_note')->nullable()->after('moderated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['moderator_id']);
            $table->dropColumn(['moderator_id', 'moderated_at', 'moderation_note']);
        });
    }
};