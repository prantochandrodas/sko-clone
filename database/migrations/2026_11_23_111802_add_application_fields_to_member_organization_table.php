<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_organization', function (Blueprint $table): void {
            $table->string('application_status', 20)->default('pending')->index();
            $table->date('starts_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->text('review_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->json('review_history')->nullable();
        });
        DB::table('members')->select(['id', 'status'])->orderBy('id')->chunkById(200, function ($members): void {
            foreach ($members as $member) {
                DB::table('member_organization')->where('member_id', $member->id)->update(['application_status' => $member->status === 'active' ? 'approved' : 'pending']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('member_organization', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropIndex(['application_status']);
            $table->dropColumn(['application_status', 'starts_at', 'expires_at', 'review_note', 'reviewed_at', 'review_history']);
        });
    }
};
