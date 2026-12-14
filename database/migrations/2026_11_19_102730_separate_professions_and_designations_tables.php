<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('profession_designations', 'designations');
        Schema::create('professions', function (Blueprint $table): void {
            $table->id();
            $table->string('name_bn', 150)->unique();
            $table->string('name_en', 150)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professions');
        Schema::rename('designations', 'profession_designations');
    }
};
