<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Donation;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

/**
 * Creates, revokes and looks up donation certificates.
 *
 * A certificate exists only for a donation whose medical screening was CLEARED (verified by the portal staff).
 * One donation can never have two certificates: donation_id is UNIQUE in the database and issueFor() is idempotent.
 */
class CertificateService
{
    // Reasons written by the system (the donation changed). Reasons typed by an administrator never start with this.
    public const AUTO_REASON_PREFIX = '[auto] ';

    /** Issue (or return the existing) certificate for a verified donation. Returns null if it is not verified. */
    public function issueFor(Donation $donation, ?int $issuedBy = null): ?Certificate
    {
        if ($donation->screening_status !== 'cleared') {
            return null;
        }

        $donation->loadMissing(['donor', 'camp']);

        $facts = [
            'donor_id' => $donation->donor_id,
            'donor_name' => $donation->donor->full_name,
            'blood_group' => $donation->blood_group,
            'donation_date' => $donation->donation_date->toDateString(),
            'camp_name' => $donation->camp->camp_name,
            'units' => $donation->units_collected,
        ];

        $existing = Certificate::where('donation_id', $donation->id)->first();
        if ($existing) {
            // Same certificate number; refresh the printed facts if the record was corrected, and re-activate if it was revoked.
            // A certificate that an administrator revoked by hand stays revoked; only an automatic revoke is undone.
            $autoRevoked = $existing->status === 'revoked' && str_starts_with((string) $existing->revoked_reason, self::AUTO_REASON_PREFIX);
            $existing->forceFill($facts + ($autoRevoked
                ? ['status' => 'valid', 'revoked_at' => null, 'revoked_reason' => null]
                : []))->save();

            return $existing;
        }

        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                $certificate = new Certificate();
                $certificate->forceFill($facts + [
                    'donation_id' => $donation->id,
                    'certificate_number' => $this->newNumber($donation),
                    'issued_by' => $issuedBy ?? auth()->id(),
                    'status' => 'valid',
                    'issued_at' => now(),
                ])->save();

                return $certificate;
            } catch (QueryException $e) {
                // Unique violation: either another request just issued this donation's certificate, or the number collided.
                $other = Certificate::where('donation_id', $donation->id)->first();
                if ($other) {
                    return $other;
                }
            }
        }

        return null;
    }

    /** The donation is no longer verified (or was deleted): the certificate is revoked, not erased. */
    public function revokeFor(Donation $donation, string $reason = 'The donation is no longer verified.'): void
    {
        $certificate = Certificate::where('donation_id', $donation->id)->where('status', 'valid')->first();

        $certificate?->forceFill(['status' => 'revoked', 'revoked_at' => now(), 'revoked_reason' => self::AUTO_REASON_PREFIX . $reason])->save();
    }

    public function revoke(Certificate $certificate, string $reason): void
    {
        $certificate->forceFill(['status' => 'revoked', 'revoked_at' => now(), 'revoked_reason' => mb_substr($reason, 0, 255)])->save();
    }

    /** Issue certificates for cleared donations that have none yet. Returns how many were created. */
    public function issueMissing(): int
    {
        $created = 0;

        Donation::query()
            ->where('screening_status', 'cleared')
            ->whereDoesntHave('certificate')
            ->with(['donor', 'camp'])
            ->orderBy('id')
            ->chunkById(200, function ($donations) use (&$created) {
                foreach ($donations as $donation) {
                    if ($this->issueFor($donation)) {
                        $created++;
                    }
                }
            });

        return $created;
    }

    // e.g. BDC-2026-000012-K7QX  (the random tail stops people from guessing other certificate numbers)
    private function newNumber(Donation $donation): string
    {
        return sprintf('BDC-%s-%06d-%s', now()->format('Y'), $donation->id, strtoupper(Str::random(4)));
    }
}
