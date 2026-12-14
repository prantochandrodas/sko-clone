<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['organization_user' => ['organization_id', 'organizations'], 'geographic_area_user' => ['geographic_area_id', 'geographic_areas'], 'organization_unit_user' => ['organization_unit_id', 'organization_units']] as $name => [$column, $related]) {
            Schema::create($name, function (Blueprint $table) use ($column, $related): void {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId($column)->constrained($related)->restrictOnDelete();
                $table->primary(['user_id', $column]);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_unit_user');
        Schema::dropIfExists('geographic_area_user');
        Schema::dropIfExists('organization_user');
    }
};
