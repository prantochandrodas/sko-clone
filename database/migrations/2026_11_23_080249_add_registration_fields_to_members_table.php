<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->string('index_number', 50)->nullable();
            $table->string('job_status', 20)->nullable();
            $table->string('current_organizational_post', 150)->nullable();
            $table->string('previous_organizational_post', 150)->nullable();
            $table->string('present_village', 150)->nullable();
            $table->string('present_post_office', 150)->nullable();
            $table->string('permanent_village', 150)->nullable();
            $table->string('permanent_post_office', 150)->nullable();
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $table->foreignId('permanent_'.$type.'_id')->nullable()->constrained('geographic_areas')->restrictOnDelete();
            }
            $table->timestamp('declaration_accepted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $table->dropConstrainedForeignId('permanent_'.$type.'_id');
            }
            $table->dropColumn(['index_number', 'job_status', 'current_organizational_post', 'previous_organizational_post', 'present_village', 'present_post_office', 'permanent_village', 'permanent_post_office', 'declaration_accepted_at']);
        });
    }
};
