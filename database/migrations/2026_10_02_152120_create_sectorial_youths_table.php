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
        Schema::create('sectorial_youths', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->unique()->constrained()->onDelete('cascade');
            $table->string('school_attended')->nullable();
            $table->string('year_level')->nullable();
            $table->boolean('is_out_of_school_youth')->default(false);
            $table->string('skills_interests')->nullable(); 
            $table->boolean('is_sk_member')->default(false); 
            $table->string('sk_position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sectorial_youths');
    }
};
