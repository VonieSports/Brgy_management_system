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
        Schema::create('resident_disabilities', function (Blueprint $table) {
            $table->foreignId('resident_id')->constrained('residents')->restrictOnDelete();
            $table->foreignId('disability_type_id')->constrained('disability_types')->restrictOnDelete();
            $table->timestamps();
            
            $table->primary(['resident_id', 'disability_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resident_disabilities');
    }
};
