<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            // restrictOnDelete: a donor/camp that has donation records cannot be deleted,
            // so donation history is never lost by accident.
            $table->foreignId('donor_id')->constrained('donors')->restrictOnDelete();
            $table->foreignId('camp_id')->constrained('camps')->restrictOnDelete();

            $table->date('donation_date');
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']);
            $table->unsignedTinyInteger('units_collected')->default(1);

            // Recorded by authorised staff only - never decided automatically by the system.
            $table->enum('screening_status', ['pending', 'cleared', 'deferred'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();

            // One donation record per donor per day.
            $table->unique(['donor_id', 'donation_date']);
            $table->index('donation_date');
            $table->index('screening_status');
            $table->index('blood_group');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
