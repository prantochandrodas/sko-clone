<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('central_instruction_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name_bn', 150);
            $table->string('name_en', 150);
            $table->string('badge_bn', 80)->nullable();
            $table->string('badge_en', 80)->nullable();
            $table->string('badge_class', 40)->default('bg-blue');
            $table->string('icon', 80)->default('fa-regular fa-file-lines');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('central_instruction_categories');
    }
};
