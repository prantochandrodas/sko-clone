<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('notice_category_id')->nullable()->constrained('notice_categories')->nullOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->nullOnDelete();
            $table->string('title_bn');
            $table->string('title_en');
            $table->string('circular_no', 120)->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('file_path')->nullable();
            $table->date('published_date');
            $table->boolean('is_important')->default(false);
            $table->boolean('is_new')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'published_date', 'sort_order']);
            $table->index(['notice_category_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
