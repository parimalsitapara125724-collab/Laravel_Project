<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->string('requester_type', 20);              // Hospital or Patient
            $table->string('requester_name', 100);             // person or organisation asking
            $table->string('patient_name', 100)->nullable();
            $table->string('hospital_name', 150)->nullable();
            $table->string('blood_group', 3);
            $table->unsignedTinyInteger('units_needed');
            $table->string('urgency', 20)->default('Normal');  // Normal, Urgent, Critical
            $table->date('required_by');
            $table->string('contact_phone', 10);
            $table->string('contact_email')->nullable();
            $table->string('city', 80);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('Pending');  // Pending, Fulfilled, Cancelled
            $table->string('source', 10)->default('Admin');    // Admin (typed in) or Public (web form)
            $table->timestamp('fulfilled_at')->nullable();
            $table->foreignId('fulfilled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('fulfilment_note', 255)->nullable();
            $table->timestamps();

            $table->index(['status', 'blood_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
