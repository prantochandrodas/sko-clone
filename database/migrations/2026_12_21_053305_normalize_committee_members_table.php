<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('committee_members')) {
            return;
        }

        // Remove all existing rows first because member_id must be required
        DB::table('committee_members')->delete();

        $foreignKeys = Schema::getForeignKeys('committee_members');
        $hasMemberFk = collect($foreignKeys)->contains(
            fn (array $fk): bool => in_array('member_id', $fk['columns'] ?? [], true)
        );

        Schema::table('committee_members', function (Blueprint $table) use ($hasMemberFk): void {
            if ($hasMemberFk) {
                $table->dropForeign(['member_id']);
            }
        });

        $redundantColumns = array_values(array_filter(
            ['name_bn', 'name_en', 'member_code', 'workplace', 'phone', 'email', 'photo_path'],
            fn (string $column): bool => Schema::hasColumn('committee_members', $column)
        ));

        Schema::table('committee_members', function (Blueprint $table) use ($redundantColumns): void {
            if ($redundantColumns !== []) {
                $table->dropColumn($redundantColumns);
            }

            $table->foreignId('member_id')->nullable(false)->change();
            $table->foreign('member_id')
                ->references('id')
                ->on('members')
                ->cascadeOnDelete();
        });

        $indexes = Schema::getIndexes('committee_members');
        $hasUnique = collect($indexes)->contains(
            fn (array $idx): bool => ($idx['name'] ?? '') === 'committee_members_committee_member_unique'
        );

        if (! $hasUnique) {
            Schema::table('committee_members', function (Blueprint $table): void {
                $table->unique(['committee_id', 'member_id'], 'committee_members_committee_member_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('committee_members')) {
            return;
        }

        $indexes = Schema::getIndexes('committee_members');
        $hasUnique = collect($indexes)->contains(
            fn (array $idx): bool => ($idx['name'] ?? '') === 'committee_members_committee_member_unique'
        );

        Schema::table('committee_members', function (Blueprint $table) use ($hasUnique): void {
            if ($hasUnique) {
                $table->dropUnique('committee_members_committee_member_unique');
            }
        });

        $foreignKeys = Schema::getForeignKeys('committee_members');
        $hasMemberFk = collect($foreignKeys)->contains(
            fn (array $fk): bool => in_array('member_id', $fk['columns'] ?? [], true)
        );

        Schema::table('committee_members', function (Blueprint $table) use ($hasMemberFk): void {
            if ($hasMemberFk) {
                $table->dropForeign(['member_id']);
            }
            $table->foreignId('member_id')->nullable()->change();
            $table->foreign('member_id')
                ->references('id')
                ->on('members')
                ->nullOnDelete();

            if (! Schema::hasColumn('committee_members', 'name_bn')) {
                $table->string('name_bn', 180)->default('');
            }
            if (! Schema::hasColumn('committee_members', 'name_en')) {
                $table->string('name_en', 180)->nullable();
            }
            if (! Schema::hasColumn('committee_members', 'member_code')) {
                $table->string('member_code', 80)->nullable();
            }
            if (! Schema::hasColumn('committee_members', 'workplace')) {
                $table->string('workplace', 255)->nullable();
            }
            if (! Schema::hasColumn('committee_members', 'phone')) {
                $table->string('phone', 40)->nullable();
            }
            if (! Schema::hasColumn('committee_members', 'email')) {
                $table->string('email', 150)->nullable();
            }
            if (! Schema::hasColumn('committee_members', 'photo_path')) {
                $table->string('photo_path', 255)->nullable();
            }
        });
    }
};
