<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->string('member_code', 40)->unique();
            $table->string('name_bn', 150);
            $table->string('name_en', 150);
            $table->string('gender', 10)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('father_name', 150)->nullable();
            $table->string('mother_name', 150)->nullable();
            $table->string('nid', 17)->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email')->nullable();
            foreach (['division', 'district', 'upazila', 'metropolitan'] as $type) {
                $table->foreignId($type.'_id')->nullable()->constrained('geographic_areas')->restrictOnDelete();
            }
            $table->text('address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('qualification', 150)->nullable();
            $table->string('institution', 150)->nullable();
            $table->foreignId('profession_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('designation_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('workplace', 150)->nullable();
            $table->string('work_experience', 150)->nullable();
            $table->foreignId('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('member_type', 20)->nullable();
            $table->string('photo_path')->nullable();
            $table->string('nid_softcopy_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
