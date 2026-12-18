<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            // Donors added by the admin are 'approved'. Donors who register on the public
            // page start as 'pending' until an administrator approves them.
            $table->enum('approval_status', ['approved', 'pending', 'rejected'])->default('approved')->after('last_donation_date');
            $table->index('approval_status');
        });
    }

    public function down(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            $table->dropIndex(['approval_status']);
            $table->dropColumn('approval_status');
        });
    }
};
