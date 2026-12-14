<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_items', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 20);
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('subtitle_bn')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->string('image_path')->nullable();
            $table->string('icon', 80)->nullable();
            $table->text('link')->nullable();
            $table->json('settings')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['type', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_items');
    }
};
