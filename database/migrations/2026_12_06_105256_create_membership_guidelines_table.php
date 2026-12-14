<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_guidelines', function (Blueprint $table) {
            $table->id();
            $table->string('section', 40);
            $table->string('title_bn');
            $table->string('title_en');
            $table->string('subtitle_bn', 1000)->nullable();
            $table->string('subtitle_en', 1000)->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('icon', 80)->nullable();
            $table->string('color_class', 40)->nullable();
            $table->string('button_text_bn', 120)->nullable();
            $table->string('button_text_en', 120)->nullable();
            $table->string('link', 500)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['section', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_guidelines');
    }
};
