<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committee_level_heads', function (Blueprint $table): void {
            $table->foreignId('committee_level_id')->constrained('committee_levels')->cascadeOnDelete();
            $table->foreignId('head_level_id')->constrained('committee_levels')->cascadeOnDelete();
            $table->primary(['committee_level_id', 'head_level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_level_heads');
    }
};
