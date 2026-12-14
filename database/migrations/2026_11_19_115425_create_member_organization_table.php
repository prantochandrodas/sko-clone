<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_organization', function (Blueprint $table): void {
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->restrictOnDelete();
            $table->string('member_type', 20)->nullable();
            $table->timestamps();
            $table->primary(['member_id', 'organization_id']);
        });
        DB::table('members')->whereNotNull('organization_id')->orderBy('id')->chunkById(200, function ($members): void {
            $rows = $members->map(fn ($member): array => ['member_id' => $member->id, 'organization_id' => $member->organization_id, 'member_type' => $member->member_type, 'created_at' => $member->created_at, 'updated_at' => $member->updated_at])->all();
            DB::table('member_organization')->insert($rows);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_organization');
    }
};
