<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Sewa HT Kediri Raya');
            $table->string('tagline')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('booking_url')->default('https://sewahtkediriraya.com/booking');
            $table->string('whatsapp_number')->default('62857846088410');
            $table->string('instagram_handle')->default('sewaht.kediriraya');
            $table->string('address')->nullable();
            $table->string('opening_hours')->nullable();
            $table->string('gmaps_url')->nullable();
            $table->string('gmaps_review_url')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('histats_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
