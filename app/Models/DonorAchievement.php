<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A badge a donor has earned. One row per donor and badge (unique in the database). */
class DonorAchievement extends Model
{
    protected $fillable = ['donor_id', 'donor_reward_id', 'donation_id', 'donations_at_award', 'awarded_at'];

    protected $casts = [
        'awarded_at' => 'datetime',
        'donations_at_award' => 'integer',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function reward(): BelongsTo
    {
        return $this->belongsTo(DonorReward::class, 'donor_reward_id');
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }
}
