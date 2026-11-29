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
        Schema::create('house_hold_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('household_id')->constrained('house_holds')->cascadeOnDelete();
            $table->foreignId('resident_id')->constrained('residents')->restrictOnDelete();
            $table->string('relationship_to_head'); 
            $table->date('joined_date')->nullable();
            $table->date('left_date')->nullable(); 
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['household_id', 'resident_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('house_hold_members');
    }
};
