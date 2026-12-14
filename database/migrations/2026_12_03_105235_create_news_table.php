<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table): void {
            $table->id();
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('subtitle_bn')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('image_path')->nullable();
            $table->text('link')->nullable();
            $table->date('published_date');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'published_date', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
