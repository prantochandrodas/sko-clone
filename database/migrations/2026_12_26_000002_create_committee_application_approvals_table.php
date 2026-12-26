<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committee_application_approvals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained('committee_member_applications')->cascadeOnDelete();
            $table->foreignId('committee_level_id')->nullable()->constrained('committee_levels')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('decision', 10);
            $table->boolean('is_final')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committee_application_approvals');
    }
};
