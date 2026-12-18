<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A donor's registration (booking) for a donation camp. Cancelling keeps the row, so history is not lost. */
class CampRegistration extends Model
{
    public const STATUSES = ['registered', 'cancelled'];

    protected $fillable = ['camp_id', 'donor_id', 'appointment_time', 'notes'];

    protected $attributes = ['status' => 'registered'];

    protected $casts = [
        'registered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function camp(): BelongsTo
    {
        return $this->belongsTo(Camp::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'registered';
    }

    public function getAppointmentLabelAttribute(): ?string
    {
        return $this->appointment_time ? Carbon::parse($this->appointment_time)->format('h:i A') : null;
    }

    public function getRegistrationCodeAttribute(): string
    {
        return 'REG-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
