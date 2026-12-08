<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('medicine_categories')->restrictOnDelete();
            $table->string('medicine_name')->index();
            $table->string('generic_name')->index();
            $table->string('manufacturer');
            $table->string('pack_size')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock_quantity')->nullable();
            $table->string('availability_status', 30)->default('available')->index();
            $table->decimal('ptr', 10, 2)->nullable();
            $table->decimal('ptc', 10, 2)->nullable();
            $table->timestamp('last_updated_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
