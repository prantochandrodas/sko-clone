<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('oath_contents', function (Blueprint $table) {
            $table->id();
            $table->string('content_key')->unique();
            $table->string('group_name', 80);
            $table->longText('content_bn');
            $table->longText('content_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oath_contents');
    }
};
