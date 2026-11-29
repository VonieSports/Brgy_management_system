<?php

use App\Enums\ResidencyStatus;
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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('civil_status_id')->nullable()->constrained('civil_statuses')->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('barangay_id')->nullable()->constrained('barangays')->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete();
            $table->foreignId('province_id')->nullable()->constrained('provinces')->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('email')->nullable();
            $table->date('date_of_birth');
            $table->string('place_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('religion')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('street')->nullable();
            $table->string('year_level')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->string('employment_status')->nullable();
            $table->string('voter_id')->nullable()->unique();
            $table->string('precinct_number')->nullable();
            $table->boolean('is_registered_voter')->default(false);
            $table->string('senior_citizen_id')->nullable()->unique();
            $table->string('pwd_id')->nullable()->unique();
            $table->boolean('is_solo_parent')->default(false);
            $table->boolean('is_4ps_beneficiary')->default(false);
            $table->string('ip_affiliation')->nullable();
            $table->string('residency_status')->default(ResidencyStatus::PERMANENT->value);
            $table->timestamps();

            $table->index(['last_name', 'first_name']);
            $table->index('mobile_number');
            $table->index('barangay_id');
            $table->index('city_id');
            $table->index('residency_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};