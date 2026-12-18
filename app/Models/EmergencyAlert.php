<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Support\Geo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An urgent request for blood that is pushed to matching donors (e-mail + donor dashboard).
 * Status flow: Pending -> Notified -> Donor Responded -> Fulfilled / Cancelled.
 */
class EmergencyAlert extends Model
{
    use LogsActivity;

    public const STATUSES = ['Pending', 'Notified', 'Donor Responded', 'Fulfilled', 'Cancelled'];
    public const ACTIVE_STATUSES = ['Pending', 'Notified', 'Donor Responded'];
    public const URGENCIES = ['Urgent', 'Critical'];

    protected $attributes = ['status' => 'Pending', 'urgency' => 'Urgent', 'notified_count' => 0, 'include_compatible' => false];

    // status, notified_*, fulfilled_at, created_by and blood_request_id are NOT fillable: only staff code sets them.
    protected $fillable = [
        'patient_name', 'hospital_name', 'blood_group', 'units_required', 'urgency', 'include_compatible',
        'city', 'area', 'pin_code', 'latitude', 'longitude',
        'contact_name', 'contact_phone', 'needed_by', 'notes',
    ];

    protected $casts = [
        'units_required' => 'integer',
        'include_compatible' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
        'needed_by' => 'datetime',
        'notified_at' => 'datetime',
        'fulfilled_at' => 'datetime',
        'notified_count' => 'integer',
    ];

    /* ---------- Relationships ---------- */

    public function responses(): HasMany
    {
        return $this->hasMany(EmergencyAlertResponse::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    /* ---------- Accessors ---------- */

    public function getAlertCodeAttribute(): string
    {
        return 'EMG-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getIsActiveAttribute(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Notified' => 'info',
            'Donor Responded' => 'primary',
            'Fulfilled' => 'success',
            'Cancelled' => 'secondary',
            default => 'warning',
        };
    }

    public function getUrgencyBadgeAttribute(): string
    {
        return $this->urgency === 'Critical' ? 'danger' : 'warning';
    }

    public function getLocationLineAttribute(): string
    {
        return collect([$this->hospital_name, $this->area, $this->city, $this->pin_code])->filter()->implode(', ');
    }

    public function position(): ?array
    {
        return Geo::positionOf($this->latitude, $this->longitude, $this->city);
    }

    /* ---------- Behaviour ---------- */

    /**
     * Keep Notified / Donor Responded in step with the donors' answers.
     * Does nothing for Fulfilled and Cancelled (those are decided by staff).
     */
    public function syncStatusFromResponses(): void
    {
        if (! $this->is_active) {
            return;
        }

        $accepted = $this->responses()->where('response', 'accepted')->exists();
        $notified = $this->responses()->exists();

        $status = $accepted ? 'Donor Responded' : ($notified ? 'Notified' : 'Pending');

        if ($status !== $this->status) {
            $this->forceFill(['status' => $status])->save();
        }
    }

    /* ---------- Activity log ---------- */

    public function activityLabel(): string
    {
        return $this->alert_code . ' ' . $this->blood_group . ' x' . $this->units_required . ' (' . $this->hospital_name . ')';
    }

    public function activityActionFor(array $changedFields): ?string
    {
        if (in_array('status', $changedFields, true)) {
            return match ($this->status) {
                'Fulfilled' => 'fulfilled',
                'Cancelled' => 'cancelled',
                default => null,
            };
        }

        return null;
    }

    /* ---------- Scopes ---------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . addcslashes(trim($term), '%_') . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('hospital_name', 'like', $like)
              ->orWhere('patient_name', 'like', $like)
              ->orWhere('city', 'like', $like)
              ->orWhere('contact_name', 'like', $like);
        });
    }
}
