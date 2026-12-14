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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('office_title_bn', 255)->nullable();
            $table->string('office_title_en', 255)->nullable();
            $table->text('address_bn')->nullable();
            $table->text('address_en')->nullable();

            // Phone Numbers
            $table->string('contact_number', 30)->nullable();
            $table->string('member_support_number', 30)->nullable();

            // Emails
            $table->string('email', 255)->nullable();
            $table->string('support_email', 255)->nullable();

            // Office Hours
            $table->text('office_hours_bn')->nullable();
            $table->text('office_hours_en')->nullable();

            // Location & Google Maps
            $table->string('location_title_bn', 255)->nullable();
            $table->string('location_title_en', 255)->nullable();
            $table->text('map_embed_url')->nullable();
            $table->string('map_redirect_url', 500)->nullable();

            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
