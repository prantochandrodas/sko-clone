<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('committee_levels', function (Blueprint $table): void {
            $table->decimal('membership_charge', 10, 2)->default(0)->after('badge_color');
        });
    }

    public function down(): void
    {
        Schema::table('committee_levels', function (Blueprint $table): void {
            $table->dropColumn('membership_charge');
        });
    }
};
