<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('central_instructions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('central_instruction_category_id')
                ->nullable()
                ->constrained('central_instruction_categories')
                ->nullOnDelete();
            $table->foreignId('organization_id')
                ->nullable()
                ->constrained('organizations')
                ->nullOnDelete();
            $table->string('target_scope', 30)->default('central');
            $table->string('title_bn');
            $table->string('title_en');
            $table->string('reference_no', 120)->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->string('file_path')->nullable();
            $table->date('issued_date');
            $table->string('instruction_status', 20)->default('active');
            $table->boolean('is_important')->default(false);
            $table->boolean('is_new')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'issued_date', 'sort_order']);
            $table->index(['central_instruction_category_id', 'is_active'], 'ci_category_active_idx');
            $table->index(['instruction_status', 'target_scope'], 'ci_status_scope_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('central_instructions');
    }
};
