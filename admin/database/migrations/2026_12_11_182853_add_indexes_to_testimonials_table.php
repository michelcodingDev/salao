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
        Schema::table('testimonials', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'idx_testimonials_active_sort');
            $table->index('rating', 'idx_testimonials_rating');
            $table->index('name', 'idx_testimonials_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex('idx_testimonials_active_sort');
            $table->dropIndex('idx_testimonials_rating');
            $table->dropIndex('idx_testimonials_name');
        });
    }
};