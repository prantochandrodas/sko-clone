<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('committees', function (Blueprint $table): void {
            $table->dropForeign(['committee_type_id']);
            $table->unsignedBigInteger('committee_type_id')->nullable()->change();
            $table->foreign('committee_type_id')
                ->references('id')
                ->on('committee_types')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('committees', function (Blueprint $table): void {
            $table->dropForeign(['committee_type_id']);
            $table->unsignedBigInteger('committee_type_id')->nullable(false)->change();
            $table->foreign('committee_type_id')
                ->references('id')
                ->on('committee_types')
                ->restrictOnDelete();
        });
    }
};
