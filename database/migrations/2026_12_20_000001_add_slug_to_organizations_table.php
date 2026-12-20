<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('organizations', 'slug')) {
            Schema::table('organizations', function (Blueprint $table): void {
                $table->string('slug')->nullable()->after('code');
            });
        }

        DB::table('organizations')
            ->whereNull('slug')
            ->orWhere('slug', '')
            ->orderBy('id')
            ->eachById(function (object $organization): void {
                $baseSlug = Str::slug($organization->name_en) ?: 'organization';
                $slug = $baseSlug;
                $suffix = 2;

                while (DB::table('organizations')->where('slug', $slug)->where('id', '!=', $organization->id)->exists()) {
                    $slug = $baseSlug.'-'.$suffix;
                    $suffix++;
                }

                DB::table('organizations')->where('id', $organization->id)->update(['slug' => $slug]);
            });

        Schema::table('organizations', function (Blueprint $table): void {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
