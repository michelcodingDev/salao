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
        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('label')->nullable();
            $table->float('position_x')->default(0);
            $table->float('position_y')->default(0);
            $table->float('depth_z')->default(0);
            $table->float('rotation')->default(0);
            $table->float('width')->default(14);
            $table->float('mobile_x')->default(0);
            $table->float('mobile_y')->default(0);
            $table->string('color')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_photos');
    }
};
