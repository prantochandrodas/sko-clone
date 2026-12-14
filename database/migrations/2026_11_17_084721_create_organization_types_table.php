use Illuminate\Support\Facades\Route;
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_types', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('name_bn');
            $table->string('name_en');
            $table->text('description_bn')->nullable();
            $table->text('description_en')->nullable();
            $table->timestamps();
        });
        $types = ['associate' => ['সহযোগী সংগঠন', 'Associate organization'], 'professional' => ['পেশাজীবী সংগঠন', 'Professional organization'], 'regional' => ['আঞ্চলিক সংগঠন', 'Regional organization']];
        foreach (DB::table('organizations')->distinct()->pluck('type') as $code) {
            $types[$code] ??= [$code, ucwords(str_replace(['-', '_'], ' ', $code))];
        }
        foreach ($types as $code => [$bn,$en]) {
            DB::table('organization_types')->insert(['code' => $code, 'name_bn' => $bn, 'name_en' => $en, 'created_at' => now(), 'updated_at' => now()]);
        }
        Schema::table('organizations', function (Blueprint $table): void {
            $table->foreign('type')->references('code')->on('organization_types')->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table): void {
            $table->dropForeign(['type']);
        });
        Schema::dropIfExists('organization_types');
    }
};
