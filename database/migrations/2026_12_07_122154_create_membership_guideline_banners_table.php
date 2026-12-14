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
        Schema::create('membership_guideline_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title_bn', 255);
            $table->string('title_en', 255);
            $table->string('subtitle_bn', 1000)->nullable();
            $table->string('subtitle_en', 1000)->nullable();
            $table->string('banner_image', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_guideline_banners');
    }
};
