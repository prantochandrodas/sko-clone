<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_category_id')->nullable()->constrained('publication_categories')->nullOnDelete();
            $table->string('title_bn');
            $table->string('title_en');
            $table->string('subtitle_bn', 500)->nullable();
            $table->string('subtitle_en', 500)->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('issue_info_bn', 120)->nullable();
            $table->string('issue_info_en', 120)->nullable();
            $table->string('cover_image_path', 500)->nullable();
            $table->string('file_path', 500)->nullable();
            $table->string('file_size_label', 40)->nullable();
            $table->date('published_date');
            $table->unsignedBigInteger('download_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'published_date', 'sort_order']);
            $table->index(['publication_category_id', 'is_active']);
            $table->index(['is_active', 'download_count']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
