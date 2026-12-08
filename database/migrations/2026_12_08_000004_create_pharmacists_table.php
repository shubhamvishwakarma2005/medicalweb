<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacists', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('registration_number');
            $table->string('qualification');
            $table->string('designation')->nullable();
            $table->unsignedTinyInteger('experience_years')->nullable();
            $table->string('pharmacy_association')->nullable();
            $table->text('professional_profile')->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_primary')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacists');
    }
};
