<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('membership_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->unsignedBigInteger('organization_id')->nullable()->index();
            $table->string('member_type', 50)->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('payment_method', 30)->nullable();
            $table->string('transaction_id', 100)->nullable()->unique();
            $table->string('payment_status', 20)->default('pending')->index();
            $table->date('date')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // system_settings থেকে membership_fee নেওয়া
        $membershipFee = DB::table('system_settings')
            ->value('membership_fee') ?? 0;

        // আগের member-দের জন্যও একটি করে pending payment তৈরি
        DB::table('members')->orderBy('id')->chunkById(500, function ($members) use ($membershipFee): void {
            DB::table('membership_payments')->insert($members->map(fn($member): array => [
                'member_id' => $member->id,
                'organization_id' => $member->organization_id,
                'member_type' => $member->member_type,
                'amount' => $membershipFee,
                'created_by' => $member->created_by,
                'created_at' => $member->created_at ?? now(),
                'updated_at' => now(),
            ])->all());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_payments');
    }
};
