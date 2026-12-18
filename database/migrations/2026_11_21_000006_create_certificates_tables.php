<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            // unique(): one certificate per donation, enforced by the database.
            $table->foreignId('donation_id')->nullable()->unique()->constrained('donations')->nullOnDelete();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('certificate_number', 40)->unique();

            // A copy of the facts printed on the certificate, so it stays the same document later.
            $table->string('donor_name', 100);
            $table->string('blood_group', 3);
            $table->date('donation_date');
            $table->string('camp_name', 150);
            $table->unsignedTinyInteger('units')->default(1);

            $table->string('status', 10)->default('valid');   // valid / revoked
            $table->timestamp('issued_at')->useCurrent();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason', 255)->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamps();

            $table->index('status');
            $table->index('donor_id');
        });

        // Every lookup on the public verification page is written here (result only, no personal data).
        Schema::create('certificate_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_id')->nullable()->constrained('certificates')->nullOnDelete();
            $table->string('number_checked', 60);
            $table->string('result', 10);                      // valid / revoked / not_found
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('certificate_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_verifications');
        Schema::dropIfExists('certificates');
    }
};
