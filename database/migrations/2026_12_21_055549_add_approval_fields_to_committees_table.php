<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('committees')) {
            return;
        }

        Schema::table('committees', function (Blueprint $table): void {
            if (! Schema::hasColumn('committees', 'approval_status')) {
                $table->string('approval_status', 20)->default('approved')->after('committee_status');
            }

            if (! Schema::hasColumn('committees', 'approval_no')) {
                $table->string('approval_no', 120)->nullable()->after('approval_status');
            }

            if (! Schema::hasColumn('committees', 'approved_by')) {
                $table->foreignId('approved_by')
                    ->nullable()
                    ->after('approval_no')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('committees', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }

            if (! Schema::hasColumn('committees', 'approval_note')) {
                $table->text('approval_note')->nullable()->after('approved_at');
            }
        });

        $indexes = Schema::getIndexes('committees');
        $hasIndex = collect($indexes)->contains(
            fn (array $idx): bool => ($idx['name'] ?? '') === 'committees_approval_state_idx'
        );

        if (! $hasIndex) {
            Schema::table('committees', function (Blueprint $table): void {
                $table->index(['approval_status', 'committee_status'], 'committees_approval_state_idx');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('committees')) {
            return;
        }

        $indexes = Schema::getIndexes('committees');
        $hasIndex = collect($indexes)->contains(
            fn (array $idx): bool => ($idx['name'] ?? '') === 'committees_approval_state_idx'
        );

        Schema::table('committees', function (Blueprint $table) use ($hasIndex): void {
            if ($hasIndex) {
                $table->dropIndex('committees_approval_state_idx');
            }

            if (Schema::hasColumn('committees', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }

            $columns = array_values(array_filter(
                ['approval_status', 'approval_no', 'approved_at', 'approval_note'],
                fn (string $column): bool => Schema::hasColumn('committees', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
