<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->string('group_name', 150)->nullable();
            $table->string('name_bn', 150)->nullable();
            $table->text('details_bn')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->dropColumn(['group_name', 'name_bn', 'details_bn']);
        });
    }
};
