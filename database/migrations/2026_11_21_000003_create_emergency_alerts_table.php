<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_alerts', function (Blueprint $table) {
            $table->id();
            // Optional link to an existing blood request (so the request data is reused, not copied by hand).
            $table->foreignId('blood_request_id')->nullable()->constrained('blood_requests')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('patient_name', 100)->nullable();
            $table->string('hospital_name', 150);
            $table->string('blood_group', 3);
            $table->unsignedTinyInteger('units_required');
            $table->string('urgency', 20)->default('Urgent');            // Urgent, Critical
            $table->boolean('include_compatible')->default(false);       // also alert compatible blood groups

            $table->string('city', 80);
            $table->string('area', 100)->nullable();
            $table->string('pin_code', 6)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('contact_name', 100);
            $table->string('contact_phone', 10);
            $table->dateTime('needed_by')->nullable();
            $table->text('notes')->nullable();

            // Pending -> Notified -> Donor Responded -> Fulfilled / Cancelled
            $table->string('status', 20)->default('Pending');
            $table->unsignedInteger('notified_count')->default(0);
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('fulfilled_at')->nullable();
            $table->string('closing_note', 255)->nullable();
            $table->timestamps();

            $table->index(['status', 'blood_group']);
            $table->index('city');
        });

        Schema::create('emergency_alert_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emergency_alert_id')->constrained('emergency_alerts')->cascadeOnDelete();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();

            $table->timestamp('notified_at')->useCurrent();
            $table->timestamp('email_sent_at')->nullable();
            $table->string('response', 10)->nullable();        // accepted / declined / NULL = no answer yet
            $table->timestamp('responded_at')->nullable();
            $table->string('message', 255)->nullable();
            $table->timestamps();

            // The database itself refuses a second notification for the same alert and donor.
            $table->unique(['emergency_alert_id', 'donor_id']);
            $table->index('donor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_alert_responses');
        Schema::dropIfExists('emergency_alerts');
    }
};
