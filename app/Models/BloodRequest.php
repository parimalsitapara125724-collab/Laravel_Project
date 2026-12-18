<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A request for blood from a hospital or a patient's family.
 * The admin marks it Fulfilled once the blood has been arranged.
 */
class BloodRequest extends Model
{
    use LogsActivity;

    public const TYPES = ['Hospital', 'Patient'];
    public const URGENCIES = ['Normal', 'Urgent', 'Critical'];
    public const STATUSES = ['Pending', 'Fulfilled', 'Cancelled'];

    protected $attributes = ['status' => 'Pending', 'source' => 'Admin', 'urgency' => 'Normal'];

    // status, source and the fulfilled_* columns are NOT fillable: only admin code can set them.
    protected $fillable = [
        'requester_type',
        'requester_name',
        'patient_name',
        'hospital_name',
        'blood_group',
        'units_needed',
        'urgency',
        'required_by',
        'contact_phone',
        'contact_email',
        'city',
        'notes',
    ];

    protected $casts = [
        'required_by' => 'date',
        'fulfilled_at' => 'datetime',
        'units_needed' => 'integer',
    ];

    public function fulfilledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fulfilled_by');
    }

    /* ---------- Accessors ---------- */

    public function getRequestCodeAttribute(): string
    {
        return 'REQ-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Fulfilled' => 'success',
            'Cancelled' => 'secondary',
            default => 'warning',
        };
    }

    public function getUrgencyBadgeAttribute(): string
    {
        return match ($this->urgency) {
            'Critical' => 'danger',
            'Urgent' => 'warning',
            default => 'info',
        };
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->status === 'Pending';
    }

    // Overdue = still pending after the date it was needed by.
    public function getIsOverdueAttribute(): bool
    {
        return $this->is_open && $this->required_by->lt(now()->startOfDay());
    }

    /* ---------- Activity log ---------- */

    public function activityLabel(): string
    {
        return $this->request_code . ' ' . $this->blood_group . ' x' . $this->units_needed . ' (' . $this->requester_name . ')';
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

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'Pending');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . addcslashes(trim($term), '%_') . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('requester_name', 'like', $like)
              ->orWhere('patient_name', 'like', $like)
              ->orWhere('hospital_name', 'like', $like)
              ->orWhere('city', 'like', $like);
        });
    }
}
