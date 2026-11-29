<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\DocumentStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('issued_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained('residents')->restrictOnDelete();
            $table->foreignId('document_type_id')->constrained('document_types')->restrictOnDelete();
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->string('control_number')->unique();
            $table->string('or_number')->nullable()->index();
            $table->date('date_issued');
            $table->date('expiry_date')->nullable();
            $table->decimal('amount_paid', 8, 2)->default(0.00);
            $table->string('purpose')->nullable();
            $table->string('status')->default(DocumentStatus::PENDING->value);
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('date_issued');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issued_documents');
    }
};
