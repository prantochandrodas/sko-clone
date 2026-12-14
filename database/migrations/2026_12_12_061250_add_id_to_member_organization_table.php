<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::create('member_organization_tmp', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('member_id')->constrained()->cascadeOnDelete();
                $table->foreignId('organization_id')->constrained()->restrictOnDelete();
                $table->string('member_type', 20)->nullable();
                $table->timestamps();
                $table->string('application_status', 20)->default('pending')->index();
                $table->date('starts_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->text('review_note')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->json('review_history')->nullable();
                $table->unique(['member_id', 'organization_id'], 'member_organization_member_id_organization_id_unique');
            });

            DB::statement('INSERT INTO member_organization_tmp (member_id, organization_id, member_type, created_at, updated_at, application_status, starts_at, expires_at, review_note, reviewed_by, reviewed_at, review_history) SELECT member_id, organization_id, member_type, created_at, updated_at, application_status, starts_at, expires_at, review_note, reviewed_by, reviewed_at, review_history FROM member_organization');
            Schema::drop('member_organization');
            Schema::rename('member_organization_tmp', 'member_organization');

            return;
        }

        Schema::table('member_organization', function (Blueprint $table): void {
            $table->unique(['member_id', 'organization_id'], 'member_organization_member_id_organization_id_unique');
        });

        Schema::table('member_organization', function (Blueprint $table): void {
            $table->dropPrimary(['member_id', 'organization_id']);
            $table->id()->first();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            Schema::create('member_organization_tmp', function (Blueprint $table): void {
                $table->foreignId('member_id')->constrained()->cascadeOnDelete();
                $table->foreignId('organization_id')->constrained()->restrictOnDelete();
                $table->string('member_type', 20)->nullable();
                $table->timestamps();
                $table->string('application_status', 20)->default('pending')->index();
                $table->date('starts_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->text('review_note')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->json('review_history')->nullable();
                $table->primary(['member_id', 'organization_id']);
            });

            DB::statement('INSERT INTO member_organization_tmp (member_id, organization_id, member_type, created_at, updated_at, application_status, starts_at, expires_at, review_note, reviewed_by, reviewed_at, review_history) SELECT member_id, organization_id, member_type, created_at, updated_at, application_status, starts_at, expires_at, review_note, reviewed_by, reviewed_at, review_history FROM member_organization');
            Schema::drop('member_organization');
            Schema::rename('member_organization_tmp', 'member_organization');

            return;
        }

        Schema::table('member_organization', function (Blueprint $table): void {
            $table->dropColumn('id');
            $table->primary(['member_id', 'organization_id']);
        });

        Schema::table('member_organization', function (Blueprint $table): void {
            $table->dropUnique('member_organization_member_id_organization_id_unique');
        });
    }
};
