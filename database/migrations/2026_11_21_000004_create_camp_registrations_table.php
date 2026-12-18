<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camp_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camp_id')->constrained('camps')->cascadeOnDelete();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();

            $table->time('appointment_time')->nullable();          // the time slot the donor picked (optional)
            $table->string('status', 15)->default('registered');   // registered / cancelled
            $table->string('notes', 255)->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            // A donor can hold only one registration per camp (cancelling and re-registering re-uses the row).
            $table->unique(['camp_id', 'donor_id']);
            $table->index(['camp_id', 'status']);
            $table->index('donor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camp_registrations');
    }
};
