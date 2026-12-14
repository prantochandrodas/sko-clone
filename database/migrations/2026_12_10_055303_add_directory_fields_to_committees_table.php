<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('committees', function (Blueprint $table): void {
            $table->foreignId('division_id')
                ->nullable()
                ->after('committee_type_id')
                ->constrained('geographic_areas')
                ->nullOnDelete();
            $table->foreignId('district_id')
                ->nullable()
                ->after('division_id')
                ->constrained('geographic_areas')
                ->nullOnDelete();
            $table->string('tenure_bn', 120)->nullable()->after('slug');
            $table->string('tenure_en', 120)->nullable()->after('tenure_bn');
            $table->date('start_date')->nullable()->after('tenure_en');
            $table->date('end_date')->nullable()->after('start_date');
            $table->string('committee_status', 20)->default('current')->after('end_date');
            $table->string('reference_no', 120)->nullable()->after('committee_status');
            $table->text('description_bn')->nullable()->after('reference_no');
            $table->text('description_en')->nullable()->after('description_bn');

            $table->index(['is_active', 'committee_status', 'sort_order'], 'committees_active_status_idx');
            $table->index(['district_id', 'is_active'], 'committees_district_active_idx');
            $table->index(['division_id', 'district_id'], 'committees_div_dist_idx');
        });
    }

    public function down(): void
    {
        Schema::table('committees', function (Blueprint $table): void {
            $table->dropIndex('committees_active_status_idx');
            $table->dropIndex('committees_district_active_idx');
            $table->dropIndex('committees_div_dist_idx');
            $table->dropConstrainedForeignId('district_id');
            $table->dropConstrainedForeignId('division_id');
            $table->dropColumn([
                'tenure_bn',
                'tenure_en',
                'start_date',
                'end_date',
                'committee_status',
                'reference_no',
                'description_bn',
                'description_en',
            ]);
        });
    }
};
