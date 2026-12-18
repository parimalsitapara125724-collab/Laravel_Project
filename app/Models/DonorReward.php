<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An achievement RULE (badge): "reach N verified donations to earn this badge".
 * Administrators manage these on the Donor Rewards page.
 */
class DonorReward extends Model
{
    use LogsActivity;

    // Allowed values for the colour and icon pickers (also used for validation, so nothing else can be stored).
    public const TIERS = ['red' => 'Red', 'bronze' => 'Bronze', 'silver' => 'Silver', 'gold' => 'Gold', 'champion' => 'Champion (purple)'];
    public const ICONS = [
        'bi-droplet-fill' => 'Blood drop', 'bi-award-fill' => 'Medal', 'bi-trophy-fill' => 'Trophy',
        'bi-gem' => 'Gem', 'bi-star-fill' => 'Star', 'bi-heart-fill' => 'Heart', 'bi-shield-fill-check' => 'Shield',
    ];

    protected $fillable = ['name', 'description', 'min_donations', 'points', 'tier', 'icon', 'is_active'];

    protected $casts = [
        'min_donations' => 'integer',
        'points' => 'integer',
        'is_active' => 'boolean',
    ];

    public function achievements(): HasMany
    {
        return $this->hasMany(DonorAchievement::class);
    }

    public function activityLabel(): string
    {
        return $this->name . ' (' . $this->min_donations . ' donations)';
    }
}
