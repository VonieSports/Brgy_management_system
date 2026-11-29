<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\BlotterStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blotter_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complainant_id')->nullable()->constrained('residents')->restrictOnDelete();
            $table->string('complainant_name')->nullable();
            $table->foreignId('respondent_id')->nullable()->constrained('residents')->restrictOnDelete();
            $table->string('respondent_name')->nullable();
            $table->foreignId('type_id')->nullable()->constrained('types')->restrictOnDelete();
            $table->foreignId('handled_by')->constrained('users')->restrictOnDelete();
            $table->string('case_number')->unique();
            $table->text('incident_description');
            $table->date('incident_date');
            $table->string('location_of_incident')->nullable();
            $table->string('status')->default(BlotterStatus::FILED->value);
            $table->text('resolution_details')->nullable();
            $table->date('resolution_date')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('incident_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blotter_records');
    }
};
