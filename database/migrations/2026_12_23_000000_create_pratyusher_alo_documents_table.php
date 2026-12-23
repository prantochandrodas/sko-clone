<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pratyusher_alo_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title')->nullable();
            $table->date('publish_date')->index();
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pratyusher_alo_documents');
    }
};
