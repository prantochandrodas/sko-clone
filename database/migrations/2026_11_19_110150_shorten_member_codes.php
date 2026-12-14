<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            DB::table('members')->select('id')->orderBy('id')->chunkById(200, function ($members): void {
                foreach ($members as $member) {
                    DB::table('members')->where('id', $member->id)->update([
                        'member_code' => 'SKO-M-'.str_pad((string) $member->id, 6, '0', STR_PAD_LEFT),
                    ]);
                }
            });
        });
    }

    public function down(): void
    {
        throw new RuntimeException('The original member codes cannot be reconstructed.');
    }
};
