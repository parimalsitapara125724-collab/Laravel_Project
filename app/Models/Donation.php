<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Donation extends Model
{
    use LogsActivity;

    // value stored in DB => label shown to the user
    public const SCREENING_STATUSES = [
        'pending' => 'Pending Screening',
        'cleared' => 'Cleared by Medical Staff',
        'deferred' => 'Deferred by Medical Staff',
    ];

    protected $fillable = [
        'donor_id',
        'camp_id',
        'donation_date',
        'blood_group',
        'units_collected',
        'screening_status',
        'remarks',
    ];

    protected $casts = [
        'donation_date' => 'date',
        'units_collected' => 'integer',
    ];

    /* ---------- Relationships ---------- */

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function camp(): BelongsTo
    {
        return $this->belongsTo(Camp::class);
    }

    /** The certificate issued for this donation (at most one: donation_id is unique). */
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function activityLabel(): string
    {
        return $this->donation_code . ' (' . ($this->donor?->full_name ?? 'donor #' . $this->donor_id) . ')';
    }

    // Units whose medical screening was cleared for one blood group (the same rule as the Blood Stock page).
    public static function clearedUnits(string $bloodGroup): int
    {
        return (int) static::where('blood_group', $bloodGroup)->where('screening_status', 'cleared')->sum('units_collected');
    }

    /* ---------- Accessors ---------- */

    // Auto-generated Donation ID, e.g. DON-0012
    public function getDonationCodeAttribute(): string
    {
        return 'DON-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getScreeningLabelAttribute(): string
    {
        return self::SCREENING_STATUSES[$this->screening_status] ?? ucfirst($this->screening_status);
    }

    public function getScreeningBadgeAttribute(): string
    {
        return match ($this->screening_status) {
            'cleared' => 'success',
            'deferred' => 'danger',
            default => 'warning',
        };
    }
}
