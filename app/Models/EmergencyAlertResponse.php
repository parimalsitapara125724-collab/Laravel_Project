<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One row = "this donor was notified about this alert" (unique per alert and donor, so no duplicate notification)
 * plus the donor's answer (accepted / declined) once given.
 */
class EmergencyAlertResponse extends Model
{
    protected $fillable = ['emergency_alert_id', 'donor_id', 'notified_at'];

    protected $casts = [
        'notified_at' => 'datetime',
        'email_sent_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function alert(): BelongsTo
    {
        return $this->belongsTo(EmergencyAlert::class, 'emergency_alert_id');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function getResponseLabelAttribute(): string
    {
        return match ($this->response) {
            'accepted' => 'Can donate',
            'declined' => 'Cannot donate',
            default => 'No answer yet',
        };
    }

    public function getResponseBadgeAttribute(): string
    {
        return match ($this->response) {
            'accepted' => 'success',
            'declined' => 'secondary',
            default => 'warning',
        };
    }
}
