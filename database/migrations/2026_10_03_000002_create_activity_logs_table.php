<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // The user row may be deleted later, so the name is copied here and the link is set to NULL.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name', 100)->nullable();
            $table->string('action', 30);                       // created, updated, deleted, approved, login ...
            $table->string('subject_type', 40)->nullable();     // Donor, Camp, Donation, BloodRequest, User
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_label', 191)->nullable();   // e.g. "DNR-0007 Aarav Patel"
            $table->json('changes')->nullable();                // {"city": {"old": "Surat", "new": "Rajkot"}}
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();      // no updated_at: a log line is never edited

            $table->index('created_at');
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
