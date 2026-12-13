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
        Schema::table('videos', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'idx_videos_active_sort');
            $table->index('type', 'idx_videos_type');
            $table->index('title', 'idx_videos_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex('idx_videos_active_sort');
            $table->dropIndex('idx_videos_type');
            $table->dropIndex('idx_videos_title');
        });
    }
};