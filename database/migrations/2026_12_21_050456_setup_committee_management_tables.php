<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('committee_levels')) {
            Schema::create('committee_levels', function (Blueprint $table): void {
                $table->id();
                $table->string('name_bn', 150);
                $table->string('name_en', 150);
                $table->string('code', 50)->unique();
                $table->string('badge_color', 40)->default('level-district');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('committee_designations')) {
            Schema::create('committee_designations', function (Blueprint $table): void {
                $table->id();
                $table->string('name_bn', 150);
                $table->string('name_en', 150)->nullable();
                $table->string('category', 30)->default('executive');
                $table->string('badge_color', 40)->default('bg-blue');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        Schema::table('committees', function (Blueprint $table): void {
            if (! Schema::hasColumn('committees', 'committee_level_id')) {
                $table->foreignId('committee_level_id')
                    ->nullable()
                    ->after('committee_type_id')
                    ->constrained('committee_levels')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('committees', 'upazila_id')) {
                $table->foreignId('upazila_id')
                    ->nullable()
                    ->after('district_id')
                    ->constrained('geographic_areas')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('committees', 'metropolitan_id')) {
                $table->foreignId('metropolitan_id')
                    ->nullable()
                    ->after('upazila_id')
                    ->constrained('geographic_areas')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('committees', 'total_members_limit')) {
                $table->unsignedInteger('total_members_limit')->default(0)->after('end_date');
            }

            if (! Schema::hasColumn('committees', 'executive_members_limit')) {
                $table->unsignedInteger('executive_members_limit')->default(0)->after('total_members_limit');
            }

            if (! Schema::hasColumn('committees', 'office_address')) {
                $table->string('office_address', 255)->nullable()->after('description_en');
            }

            if (! Schema::hasColumn('committees', 'contact_phone')) {
                $table->string('contact_phone', 40)->nullable()->after('office_address');
            }

            if (! Schema::hasColumn('committees', 'contact_email')) {
                $table->string('contact_email', 150)->nullable()->after('contact_phone');
            }

            if (! Schema::hasColumn('committees', 'contact_website')) {
                $table->string('contact_website', 255)->nullable()->after('contact_email');
            }
        });

        if (! Schema::hasTable('committee_members')) {
            Schema::create('committee_members', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('committee_id')->constrained('committees')->cascadeOnDelete();
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->foreignId('committee_designation_id')->nullable()->constrained('committee_designations')->nullOnDelete();
                $table->string('name_bn', 180);
                $table->string('name_en', 180)->nullable();
                $table->string('member_code', 80)->nullable();
                $table->string('designation_label', 150)->nullable();
                $table->string('workplace', 255)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('photo_path', 255)->nullable();
                $table->boolean('is_executive')->default(true);
                $table->boolean('is_top_leader')->default(false);
                $table->string('status', 20)->default('active');
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['committee_id', 'sort_order'], 'committee_members_order_idx');
                $table->index(['committee_id', 'is_top_leader'], 'committee_members_top_leader_idx');
            });
        } else {
            Schema::table('committee_members', function (Blueprint $table): void {
                if (! Schema::hasColumn('committee_members', 'committee_designation_id')) {
                    $table->foreignId('committee_designation_id')
                        ->nullable()
                        ->after('member_id')
                        ->constrained('committee_designations')
                        ->nullOnDelete();
                }

                if (! Schema::hasColumn('committee_members', 'workplace')) {
                    $table->string('workplace', 255)->nullable()->after('designation_label');
                }

                if (! Schema::hasColumn('committee_members', 'is_top_leader')) {
                    $table->boolean('is_top_leader')->default(false)->after('is_executive');
                }
            });
        }

        if (! Schema::hasTable('committee_documents')) {
            Schema::create('committee_documents', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('committee_id')->constrained('committees')->cascadeOnDelete();
                $table->string('title', 200);
                $table->string('document_type', 40)->default('other');
                $table->string('file_path', 255);
                $table->string('original_name', 255)->nullable();
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('committee_members') && Schema::hasColumn('committee_members', 'committee_designation_id')) {
            Schema::table('committee_members', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('committee_designation_id');
            });
        }

        Schema::table('committees', function (Blueprint $table): void {
            if (Schema::hasColumn('committees', 'committee_level_id')) {
                $table->dropConstrainedForeignId('committee_level_id');
            }
        });

        Schema::dropIfExists('committee_designations');
        Schema::dropIfExists('committee_levels');
    }
};
