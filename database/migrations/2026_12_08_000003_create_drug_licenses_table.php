<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drug_licenses', function (Blueprint $table) {
            $table->id();
            $table->string('pharmacy_name');
            $table->string('license_holder_name');
            $table->string('license_number');
            $table->string('license_type');
            $table->text('store_address');
            $table->string('issuing_authority')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('document_path')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drug_licenses');
    }
};
