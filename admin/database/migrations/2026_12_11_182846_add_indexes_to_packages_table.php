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
        Schema::table('packages', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'idx_packages_active_sort');
            $table->index('featured', 'idx_packages_featured');
            $table->index('name', 'idx_packages_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropIndex('idx_packages_active_sort');
            $table->dropIndex('idx_packages_featured');
            $table->dropIndex('idx_packages_name');
        });
    }
};