<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committee_member_applications', function (Blueprint $table): void {
            $table->id();
            $table->string('application_no', 60)->nullable()->unique();
            $table->foreignId('committee_id')->constrained('committees')->cascadeOnDelete();
            $table->foreignId('committee_level_id')->nullable()->constrained('committee_levels')->nullOnDelete();
            $table->decimal('unit_charge', 10, 2)->default(0);
            $table->unsignedInteger('member_count')->default(0);
            $table->decimal('total_charge', 12, 2)->default(0);
            $table->string('payment_status', 20)->default('unpaid')->index();
            $table->string('approval_status', 20)->default('pending')->index();
            $table->text('note')->nullable();
            $table->foreignId('applied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_note')->nullable();
            $table->timestamps();

            $table->index(['committee_id', 'approval_status'], 'cm_apps_committee_approval_idx');
        });

        Schema::create('committee_member_application_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained('committee_member_applications')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            // $table->foreignId('committee_designation_id')->nullable()->constrained('committee_designations')->nullOnDelete();
            $table->foreignId('committee_designation_id')
                ->nullable()
                ->constrained('committee_designations', indexName: 'cm_app_items_designation_fk')
                ->nullOnDelete();
            $table->boolean('is_executive')->default(true);
            $table->boolean('is_top_leader')->default(false);
            $table->timestamps();

            $table->unique(['application_id', 'member_id'], 'cm_app_items_unique_member');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_member_application_items');
        Schema::dropIfExists('committee_member_applications');
    }
};
