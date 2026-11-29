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
        Schema::create('barangay_infos', function (Blueprint $table) {
            $table->id();
            $table->string('barangay_name', 150);
            $table->string('barangay_code', 50)->nullable()->unique();
            $table->string('province_name', 150)->nullable();
            $table->string('region_name', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->address();
            $table->string('captain_name', 150)->nullable();
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangay_infos');
    }
};
