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
        Schema::table('gallery_photos', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'idx_gallery_photos_active_sort');
            $table->index('label', 'idx_gallery_photos_label');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery_photos', function (Blueprint $table) {
            $table->dropIndex('idx_gallery_photos_active_sort');
            $table->dropIndex('idx_gallery_photos_label');
        });
    }
};