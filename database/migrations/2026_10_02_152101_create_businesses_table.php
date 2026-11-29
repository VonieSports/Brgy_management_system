<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use App\Enums\BusinessStatus;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('residents')->onDelete('cascade');
            $table->string('business_name');
            $table->string('business_type')->nullable();
            $table->string('documents')->nullable();
            $table->text('address')->nullable();
            $table->string('permit_number')->unique()->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default(BusinessStatus::ACTIVE->value);
            $table->timestamps();

            $table->index('status');
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
