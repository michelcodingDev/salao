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
        Schema::table('menu_items', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'idx_menu_items_active_sort');
            $table->index('category', 'idx_menu_items_category');
            $table->index('name', 'idx_menu_items_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropIndex('idx_menu_items_active_sort');
            $table->dropIndex('idx_menu_items_category');
            $table->dropIndex('idx_menu_items_name');
        });
    }
};