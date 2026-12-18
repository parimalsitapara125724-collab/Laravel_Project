<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('email')->unique();
            $table->string('phone', 15)->unique();
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth');
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']);
            $table->string('city', 80);
            $table->string('address', 255);
            $table->date('last_donation_date')->nullable();
            $table->timestamps(); // created_at is shown as the "Registration Date"

            // Indexes make searching and filtering faster.
            $table->index('full_name');
            $table->index('blood_group');
            $table->index('city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
