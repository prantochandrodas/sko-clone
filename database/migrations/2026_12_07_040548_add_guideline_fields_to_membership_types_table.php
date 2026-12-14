<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('membership_types', function (Blueprint $table) {
            $table->string('subtitle_bn', 1000)->nullable()->after('name_en');
            $table->string('subtitle_en', 1000)->nullable()->after('subtitle_bn');
            $table->string('icon', 80)->nullable()->default('fa-solid fa-circle-check')->after('subtitle_en');
            $table->string('color_class', 50)->nullable()->after('icon');
            $table->unsignedInteger('sort_order')->default(0)->after('color_class');
            $table->boolean('is_active')->default(true)->after('sort_order');

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membership_types', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'sort_order']);
            $table->dropColumn([
                'subtitle_bn',
                'subtitle_en',
                'icon',
                'color_class',
                'sort_order',
                'is_active',
            ]);
        });
    }
};
