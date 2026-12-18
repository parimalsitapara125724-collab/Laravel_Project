<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Digital certificate of appreciation. Created automatically when a donation is cleared by medical screening.
 * The printed facts are copied into the row, so the certificate stays the same document later.
 */
class Certificate extends Model
{
    use LogsActivity;

    // Nothing is mass-assignable: certificates are created only by App\Services\CertificateService.
    protected $guarded = ['*'];

    protected $casts = [
        'donation_date' => 'date',
        'issued_at' => 'datetime',
        'revoked_at' => 'datetime',
        'units' => 'integer',
        'download_count' => 'integer',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(CertificateVerification::class);
    }

    public function getIsValidAttribute(): bool
    {
        return $this->status === 'valid';
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->is_valid ? 'success' : 'danger';
    }

    // The public link that the QR code on the certificate opens.
    // Revoke reason for display (the internal "[auto] " marker is removed).
    public function getRevokeNoteAttribute(): ?string
    {
        return $this->revoked_reason === null ? null : preg_replace('/^\[auto\] /', '', $this->revoked_reason);
    }

    public function getVerifyUrlAttribute(): string
    {
        return route('certificates.verify', ['number' => $this->certificate_number]);
    }

    public function activityLabel(): string
    {
        return $this->certificate_number . ' (' . $this->donor_name . ')';
    }

    public function activityActionFor(array $changedFields): ?string
    {
        if (in_array('status', $changedFields, true)) {
            return $this->status === 'revoked' ? 'revoked' : 'issued';
        }

        return null;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . addcslashes(trim($term), '%_') . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('certificate_number', 'like', $like)
              ->orWhere('donor_name', 'like', $like)
              ->orWhere('camp_name', 'like', $like);
        });
    }
}
