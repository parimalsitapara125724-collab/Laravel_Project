<?php

namespace App\Observers;

use App\Models\Donation;
use App\Models\Donor;
use App\Services\AchievementService;
use App\Services\CertificateService;

/**
 * Keeps certificates and donor badges in step with the donation records.
 * Any problem here is only reported: saving a donation must never fail because of the extras.
 */
class DonationObserver
{
    public function __construct(private CertificateService $certificates, private AchievementService $achievements) {}

    public function saved(Donation $donation): void
    {
        $this->guard(function () use ($donation) {
            if ($donation->screening_status === 'cleared') {
                $this->certificates->issueFor($donation);
            } else {
                $this->certificates->revokeFor($donation, 'The screening result of this donation is no longer "cleared".');
            }

            // The donor may have changed on an edit: refresh both donors.
            $donorIds = array_filter(array_unique([$donation->donor_id, $donation->getOriginal('donor_id')]));
            foreach (Donor::whereIn('id', $donorIds)->get() as $donor) {
                $this->achievements->syncFor($donor);
            }
        });
    }

    // Runs BEFORE the row is removed, while the certificate can still be found by donation_id.
    public function deleting(Donation $donation): void
    {
        $this->guard(fn () => $this->certificates->revokeFor($donation, 'The donation record was deleted.'));
    }

    public function deleted(Donation $donation): void
    {
        $this->guard(function () use ($donation) {
            $donor = Donor::find($donation->donor_id);
            if ($donor) {
                $this->achievements->syncFor($donor);
            }
        });
    }

    private function guard(callable $work): void
    {
        try {
            $work();
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
