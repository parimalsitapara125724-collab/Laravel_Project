<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Support\Geo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camp extends Model
{
    use LogsActivity;

    public const STATUSES = ['Upcoming', 'Completed', 'Cancelled'];

    protected $fillable = [
        'camp_name',
        'location',
        'camp_date',
        'start_time',
        'end_time',
        'organizer_name',
        'contact_number',
        'description',
        'status',
        'city',
        'area',
        'pin_code',
        'latitude',
        'longitude',
        'capacity',
    ];

    protected $casts = [
        'camp_date' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
        'capacity' => 'integer',
    ];

    /* ---------- Relationships ---------- */

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(CampRegistration::class);
    }

    /** Own coordinates ("exact"), else the centre of the camp's city found in city / address ("approx"). */
    public function position(): ?array
    {
        return Geo::positionOf($this->latitude, $this->longitude, $this->city, $this->location);
    }

    /** Free places. Pass the number of registered donors if it was already counted (withCount), to save a query. */
    public function slotsLeft(?int $taken = null): int
    {
        $taken ??= $this->registrations()->where('status', 'registered')->count();

        return max(0, (int) $this->capacity - $taken);
    }

    public function getIsOpenForRegistrationAttribute(): bool
    {
        return $this->status === 'Upcoming' && $this->camp_date !== null && $this->camp_date->gte(today());
    }

    public function activityLabel(): string
    {
        return $this->camp_code . ' ' . $this->camp_name;
    }

    /* ---------- Accessors ---------- */

    // Auto-generated Camp ID, e.g. CMP-0003
    public function getCampCodeAttribute(): string
    {
        return 'CMP-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getTimeRangeAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('h:i A') . ' - ' . Carbon::parse($this->end_time)->format('h:i A');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Upcoming' => 'info',
            'Completed' => 'success',
            'Cancelled' => 'danger',
            default => 'secondary',
        };
    }

    /* ---------- Scopes ---------- */

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . addcslashes(trim($term), '%_') . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('camp_name', 'like', $like)
              ->orWhere('location', 'like', $like)
              ->orWhere('city', 'like', $like)
              ->orWhere('area', 'like', $like)
              ->orWhere('pin_code', 'like', $like);
        });
    }
}
