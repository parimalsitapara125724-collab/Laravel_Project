<?php

namespace App\Services;

use App\Models\EmergencyAlert;
use App\Models\EmergencyAlertResponse;
use Illuminate\Database\QueryException;

/**
 * Sends an emergency alert to the matching donors.
 * - A donor is never notified twice for the same alert (unique row per alert + donor).
 * - The e-mail goes only to donors who kept "emergency e-mails" switched on; every matched donor
 *   still sees the alert on the donor dashboard.
 * - Running it again later only reaches donors who were not notified before.
 */
class EmergencyAlertService
{
    public function __construct(private DonorMatcher $matcher) {}

    /**
     * @return array{matched: int, new: int, emailed: int}
     */
    public function dispatch(EmergencyAlert $alert): array
    {
        if (! $alert->is_active) {
            return ['matched' => 0, 'new' => 0, 'emailed' => 0];
        }

        $matches = $this->matcher->forEmergency($alert);
        $new = 0;
        $emailed = 0;

        foreach ($matches as $row) {
            $donor = $row['donor'];

            $response = EmergencyAlertResponse::firstOrNew(['emergency_alert_id' => $alert->id, 'donor_id' => $donor->id]);
            if ($response->exists) {
                continue; // already notified: no duplicate
            }

            $response->notified_at = now();
            try {
                $response->save();
            } catch (QueryException $e) {
                continue; // another request inserted the same row a moment earlier (unique index)
            }
            $new++;

            if ($donor->notify_emergency && Notifier::emergencyAlert($alert, $donor)) {
                $response->forceFill(['email_sent_at' => now()])->save();
                $emailed++;
            }
        }

        $total = $alert->responses()->count();
        $alert->forceFill([
            'notified_count' => $total,
            'notified_at' => $total > 0 ? ($alert->notified_at ?? now()) : null,
        ])->save();
        $alert->syncStatusFromResponses();

        return ['matched' => $matches->count(), 'new' => $new, 'emailed' => $emailed];
    }
}
