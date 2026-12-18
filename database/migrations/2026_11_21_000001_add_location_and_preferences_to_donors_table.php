<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            // Link to the donor's own login (role "donor"). NULL = the donor has no portal login yet.
            $table->foreignId('user_id')->nullable()->unique()->after('id')->constrained('users')->nullOnDelete();

            // Location used by Smart Donor Matching (all optional: old records keep working).
            $table->string('area', 100)->nullable()->after('city');
            $table->string('pin_code', 6)->nullable()->after('area');
            $table->decimal('latitude', 10, 7)->nullable()->after('pin_code');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            // Privacy and notification choices made by the donor. Privacy-first defaults.
            $table->boolean('share_contact')->default(false)->after('approval_status');       // show phone number to staff lists
            $table->boolean('notify_emergency')->default(true)->after('share_contact');       // e-mail for emergency requests
            $table->boolean('notify_camps')->default(true)->after('notify_emergency');        // e-mail for new camps nearby
            $table->boolean('show_on_leaderboard')->default(true)->after('notify_camps');

            // Filled in by the rewards service (cached so the leaderboard is one cheap query).
            $table->unsignedSmallInteger('qualified_donations')->default(0)->after('show_on_leaderboard');
            $table->unsignedInteger('reward_points')->default(0)->after('qualified_donations');

            $table->index('pin_code');
            $table->index(['qualified_donations', 'reward_points']);
        });
    }

    public function down(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            $table->dropIndex(['pin_code']);
            $table->dropIndex(['qualified_donations', 'reward_points']);
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign(['user_id']);
            }
            $table->dropColumn([
                'user_id', 'area', 'pin_code', 'latitude', 'longitude', 'share_contact', 'notify_emergency',
                'notify_camps', 'show_on_leaderboard', 'qualified_donations', 'reward_points',
            ]);
        });
    }
};
