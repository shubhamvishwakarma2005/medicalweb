<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('store_name');
            $table->string('tagline')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('owner_name');
            $table->string('phone', 40);
            $table->string('whatsapp_number', 40)->nullable();
            $table->string('email');
            $table->text('address');
            $table->string('business_days')->default('Monday – Sunday');
            $table->string('opening_time', 30)->default('9:00 AM');
            $table->string('closing_time', 30)->default('10:00 PM');
            $table->text('about_intro')->nullable();
            $table->text('commitment_text')->nullable();
            $table->text('google_maps_embed_url')->nullable();
            $table->text('google_maps_directions_url')->nullable();
            $table->boolean('is_hospital_pharmacy')->default(false);
            $table->timestamp('last_website_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_profiles');
    }
};
