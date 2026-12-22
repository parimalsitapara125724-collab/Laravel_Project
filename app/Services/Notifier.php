<?php

namespace App\Services;

use App\Mail\BloodRequestReceived;
use App\Mail\CampAnnouncement;
use App\Mail\DonorContactRequest;
use App\Mail\DonorRegistrationReceived;
use App\Mail\EmergencyBloodAlert;
use App\Mail\NewBloodRequestAlert;
use App\Mail\NewDonorRegistrationAlert;
use App\Models\BloodRequest;
use App\Models\Camp;
use App\Models\Donor;
use App\Models\EmergencyAlert;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Every e-mail the portal sends goes through here.
 *
 * With MAIL_MAILER=log in .env no mail server is needed: each message is written to
 * storage/logs/laravel.log, which is enough to demonstrate the feature.
 * A mail problem never stops the real action (saving the donor, camp or request): it is only logged.
 */
class Notifier
{
    public static function donorRegistered(Donor $donor): void
    {
        self::send($donor->email, new DonorRegistrationReceived($donor));
        self::send(config('bloodcamp.admin_email'), new NewDonorRegistrationAlert($donor));
    }

    public static function bloodRequestReceived(BloodRequest $request): void
    {
        if ($request->contact_email) {
            self::send($request->contact_email, new BloodRequestReceived($request));
        }
        self::send(config('bloodcamp.admin_email'), new NewBloodRequestAlert($request));
    }

    // Tell approved donors living in the camp's city. Returns how many mails were sent.
    public static function campCreated(Camp $camp): int
    {
        if ($camp->status !== 'Upcoming' || $camp->camp_date->lt(now()->startOfDay())) {
            return 0; // no announcement for cancelled, finished or past-dated camps
        }

        $location = mb_strtolower($camp->location . ' ' . $camp->city);
        $sent = 0;

        // Donors who switched off camp e-mails on their dashboard are skipped.
        $donors = Donor::approved()->where('notify_camps', true)->orderBy('id')->get(['id', 'full_name', 'email', 'city']);

        foreach ($donors as $donor) {
            if ($sent >= (int) config('bloodcamp.camp_announcement_limit', 100)) {
                break;
            }
            if ($donor->city !== '' && str_contains($location, mb_strtolower($donor->city))) {
                self::send($donor->email, new CampAnnouncement($camp));
                $sent++;
            }
        }

        return $sent;
    }

    /** Emergency blood alert to one donor. Returns true when the mail was handed to the mail driver. */
    public static function emergencyAlert(EmergencyAlert $alert, Donor $donor): bool
    {
        return self::send($donor->email, new EmergencyBloodAlert($alert, $donor));
    }

    /** A hospital / staff member asks a donor to call back. The donor's own phone number is never put in the mail. */
    public static function donorContactRequest(Donor $donor, string $senderName, string $senderPhone, string $message, ?string $bloodGroup = null): bool
    {
        return self::send($donor->email, new DonorContactRequest($donor, $senderName, $senderPhone, $message, $bloodGroup));
    }

    private static function send(?string $to, Mailable $mail): bool
    {
        if (blank($to)) {
            return false;
        }

        try {
            Mail::to($to)->send($mail);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Mail not sent: ' . $e->getMessage());

            return false;
        }
    }
}
