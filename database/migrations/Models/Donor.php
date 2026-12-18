<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Support\Geo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    use LogsActivity;

    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public const GENDERS = ['Male', 'Female', 'Other'];
    public const APPROVALS = ['approved', 'pending', 'rejected'];

    // Default for objects created in code; the database column has the same default.
    protected $attributes = [
        'approval_status' => 'approved',
        'share_contact' => false,
        'notify_emergency' => true,
        'notify_camps' => true,
        'show_on_leaderboard' => true,
        'qualified_donations' => 0,
        'reward_points' => 0,
    ];

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'blood_group',
        'city',
        'area',
        'pin_code',
        'latitude',
        'longitude',
        'address',
        'last_donation_date',
        // Donor's own privacy / notification choices (user_id, qualified_donations, reward_points are NOT fillable)
        'share_contact',
        'notify_emergency',
        'notify_camps',
        'show_on_leaderboard',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'last_donation_date' => 'date',
        'latitude' => 'float',
        'longitude' => 'float',
        'share_contact' => 'boolean',
        'notify_emergency' => 'boolean',
        'notify_camps' => 'boolean',
        'show_on_leaderboard' => 'boolean',
        'qualified_donations' => 'integer',
        'reward_points' => 'integer',
    ];

    /* ---------- Relationships ---------- */

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** The donor's own login (role "donor"), if staff created one. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(DonorAchievement::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function campRegistrations(): HasMany
    {
        return $this->hasMany(CampRegistration::class);
    }

    public function emergencyResponses(): HasMany
    {
        return $this->hasMany(EmergencyAlertResponse::class);
    }

    /* ---------- Accessors ---------- */

    // Auto-generated Donor ID, e.g. DNR-0007
    public function getDonorCodeAttribute(): string
    {
        return 'DNR-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    // GUIDELINE ONLY: common gap between whole-blood donations is 3 months (men) / 4 months (women).
    // This is NOT a medical eligibility decision - that is made only by screening staff.
    public function getGuidelineNextDateAttribute(): ?\Carbon\Carbon
    {
        return $this->nextGuidelineDate();
    }

    /** Usual gap between whole-blood donations in days (config/bloodcamp.php): men 90, women 120. */
    public function gapDays(): int
    {
        return (int) config($this->gender === 'Female' ? 'bloodcamp.donation_gap_days.female' : 'bloodcamp.donation_gap_days.male', $this->gender === 'Female' ? 120 : 90);
    }

    public function nextGuidelineDate(): ?\Carbon\Carbon
    {
        return $this->last_donation_date?->copy()->addDays($this->gapDays());
    }

    /** True when the donor's most recent donation record was deferred by the medical staff. */
    public function isMedicallyDeferred(): bool
    {
        $latest = $this->donations()->orderByDesc('donation_date')->orderByDesc('id')->value('screening_status');

        return $latest === 'deferred';
    }

    /** 'eligible' | 'waiting' | 'deferred' | 'not_approved'. A guideline only; the medical team decides. */
    public function eligibilityStatus(): string
    {
        if ($this->approval_status !== 'approved') {
            return 'not_approved';
        }
        if ($this->isMedicallyDeferred()) {
            return 'deferred';
        }
        $next = $this->nextGuidelineDate();

        return ($next && $next->startOfDay()->gt(today())) ? 'waiting' : 'eligible';
    }

    /** Own coordinates ("exact") or the centre of the donor's city ("approx"). */
    public function position(): ?array
    {
        return Geo::positionOf($this->latitude, $this->longitude, $this->city);
    }

    /** "Aarav Patel" -> "Aarav P." : used on public pages and the leaderboard. */
    public static function maskName(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        if (! $parts) {
            return 'Donor';
        }
        $first = array_shift($parts);

        return $parts ? $first . ' ' . mb_strtoupper(mb_substr(end($parts), 0, 1)) . '.' : $first;
    }

    public function getApprovalBadgeAttribute(): string
    {
        return match ($this->approval_status) {
            'pending' => 'warning',
            'rejected' => 'danger',
            default => 'success',
        };
    }

    /* ---------- Activity log ---------- */

    public function activityLabel(): string
    {
        return $this->donor_code . ' ' . $this->full_name;
    }

    // Changing only the approval status is logged as "approved" or "rejected" instead of "updated".
    public function activityActionFor(array $changedFields): ?string
    {
        if ($changedFields === ['approval_status']) {
            return match ($this->approval_status) {
                'approved' => 'approved',
                'rejected' => 'rejected',
                default => null,
            };
        }

        return null;
    }

    /* ---------- Scopes ---------- */

    // approval_status is NOT in $fillable: it can only be changed by admin code, never by form input.
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approval_status', 'approved');
    }

    // Approved donors whose usual gap (3 months men / 4 months women) has ended. Guideline only.
    public function scopeDueForReminder(Builder $query): Builder
    {
        $men = today()->subDays(90)->toDateString();
        $women = today()->subDays(120)->toDateString();

        return $query->where('approval_status', 'approved')
            ->whereNotNull('last_donation_date')
            ->where(function (Builder $q) use ($men, $women) {
                $q->where(fn (Builder $m) => $m->where('gender', '!=', 'Female')->whereDate('last_donation_date', '<=', $men))
                  ->orWhere(fn (Builder $f) => $f->where('gender', 'Female')->whereDate('last_donation_date', '<=', $women));
            });
    }

    // Search by name, phone number or blood group.
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . addcslashes(trim($term), '%_') . '%';

        return $query->where(function (Builder $q) use ($like, $term) {
            $q->where('full_name', 'like', $like)
              ->orWhere('phone', 'like', $like)
              ->orWhere('blood_group', trim($term));
        });
    }

    /* ---------- Helpers ---------- */

    // The last-donation date follows the most recent CLEARED donation record.
    public function refreshLastDonation(): void
    {
        $latest = $this->donations()->where('screening_status', 'cleared')->max('donation_date');

        if ($latest) {
            $this->forceFill(['last_donation_date' => $latest])->save();
        }
    }
}
