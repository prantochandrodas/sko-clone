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

        $columns = array_values(array_filter(
            ['total_members_limit', 'executive_members_limit'],
            fn (string $column): bool => Schema::hasColumn('committees', $column)
        ));

        if ($columns !== []) {
            Schema::table('committees', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('committees')) {
            return;
        }

        Schema::table('committees', function (Blueprint $table): void {
            if (! Schema::hasColumn('committees', 'total_members_limit')) {
                $table->unsignedInteger('total_members_limit')->default(0)->after('end_date');
            }

            if (! Schema::hasColumn('committees', 'executive_members_limit')) {
                $table->unsignedInteger('executive_members_limit')->default(0)->after('total_members_limit');
            }
        });
    }
};
