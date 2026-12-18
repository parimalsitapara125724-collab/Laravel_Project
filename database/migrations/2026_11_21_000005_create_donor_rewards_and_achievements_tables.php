<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // donor_rewards = the achievement RULES (badges) that an administrator manages.
        Schema::create('donor_rewards', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('description', 255)->nullable();
            $table->unsignedSmallInteger('min_donations')->unique();   // verified donations needed
            $table->unsignedSmallInteger('points')->default(0);
            $table->string('tier', 20)->default('bronze');             // colour: bronze, silver, gold, champion, red
            $table->string('icon', 40)->default('bi-award-fill');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // donor_achievements = the badges a donor has actually EARNED (one row per donor and badge).
        Schema::create('donor_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('donor_reward_id')->constrained('donor_rewards')->cascadeOnDelete();
            $table->foreignId('donation_id')->nullable()->constrained('donations')->nullOnDelete(); // the donation that unlocked it
            $table->unsignedSmallInteger('donations_at_award');        // verified donations the donor had when it was earned
            $table->timestamp('awarded_at')->useCurrent();
            $table->timestamps();

            $table->unique(['donor_id', 'donor_reward_id']);
            $table->index('awarded_at');
        });

        // Default badges. Administrators can edit them on the Donor Rewards page.
        $now = now();
        $defaults = [
            ['First Donation', 'Completed your first verified blood donation.', 1, 10, 'red', 'bi-droplet-fill'],
            ['Bronze Donor', 'Three verified donations. Thank you for coming back!', 3, 30, 'bronze', 'bi-award-fill'],
            ['Silver Donor', 'Five verified donations. You are a reliable lifesaver.', 5, 50, 'silver', 'bi-award-fill'],
            ['Gold Donor', 'Ten verified donations. An inspiration to others.', 10, 100, 'gold', 'bi-trophy-fill'],
            ['Champion Donor', 'Twenty verified donations. A true blood donation champion.', 20, 250, 'champion', 'bi-gem'],
        ];
        foreach ($defaults as [$name, $description, $min, $points, $tier, $icon]) {
            DB::table('donor_rewards')->insert([
                'name' => $name, 'description' => $description, 'min_donations' => $min, 'points' => $points,
                'tier' => $tier, 'icon' => $icon, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_achievements');
        Schema::dropIfExists('donor_rewards');
    }
};
