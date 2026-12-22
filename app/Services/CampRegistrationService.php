<?php

namespace App\Services;

use App\Models\Camp;
use App\Models\CampRegistration;
use App\Models\Donor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Registers a donor for a camp. Every rule is checked here on the server, whatever the browser sent.
 * Rules: donor approved, not medically deferred, camp upcoming and not full, not registered already,
 * and the usual donation gap must be over by the camp date. Medical staff still decide on the day.
 */
class CampRegistrationService
{
    /** @throws RegistrationException with a message that is safe to show to the donor */
    public function register(Donor $donor, Camp $camp, ?string $appointmentTime = null, ?string $notes = null): CampRegistration
    {
        return DB::transaction(function () use ($donor, $camp, $appointmentTime, $notes) {
            // Lock the camp row so two donors cannot take the last slot at the same moment.
            $camp = Camp::whereKey($camp->id)->lockForUpdate()->firstOrFail();

            if ($donor->approval_status !== 'approved') {
                throw new RegistrationException('Your donor registration is not approved yet, so you cannot book a camp.');
            }
            if ($donor->isMedicallyDeferred()) {
                throw new RegistrationException('Your latest screening result is a deferral. Please speak to the medical staff before booking a camp.');
            }
            if (! $camp->is_open_for_registration) {
                throw new RegistrationException('Registration is closed: this camp is not an upcoming camp.');
            }

            $next = $donor->nextGuidelineDate();
            if ($next && $next->startOfDay()->gt($camp->camp_date->copy()->startOfDay())) {
                throw new RegistrationException('The usual gap between donations ends on ' . $next->format('d M Y') . ', after this camp. Please pick a later camp.');
            }

            if ($appointmentTime !== null && $appointmentTime !== '') {
                $time = Carbon::createFromFormat('H:i', $appointmentTime);
                $start = Carbon::createFromFormat('H:i', substr((string) $camp->start_time, 0, 5));
                $end = Carbon::createFromFormat('H:i', substr((string) $camp->end_time, 0, 5));
                if ($time->lt($start) || $time->gt($end)) {
                    throw new RegistrationException('Please choose a time between ' . $start->format('h:i A') . ' and ' . $end->format('h:i A') . '.');
                }
            } else {
                $appointmentTime = null;
            }

            $existing = CampRegistration::where('camp_id', $camp->id)->where('donor_id', $donor->id)->first();
            if ($existing && $existing->is_active) {
                throw new RegistrationException('You are already registered for this camp.');
            }

            $taken = $camp->registrations()->where('status', 'registered')->count();
            if ($taken >= (int) $camp->capacity) {
                throw new RegistrationException('Sorry, this camp is full.');
            }

            $registration = $existing ?? new CampRegistration(['camp_id' => $camp->id, 'donor_id' => $donor->id]);
            $registration->appointment_time = $appointmentTime;
            $registration->notes = $notes !== null && $notes !== '' ? mb_substr($notes, 0, 255) : null;
            $registration->status = 'registered';
            $registration->registered_at = now();
            $registration->cancelled_at = null;
            $registration->save();

            return $registration;
        });
    }

    /** Cancel before the camp day. The slot becomes free again. */
    public function cancel(CampRegistration $registration): void
    {
        if (! $registration->is_active) {
            throw new RegistrationException('This registration is already cancelled.');
        }
        if ($registration->camp->camp_date->lt(today())) {
            throw new RegistrationException('The camp date has passed, so the registration cannot be cancelled.');
        }

        $registration->forceFill(['status' => 'cancelled', 'cancelled_at' => now()])->save();
    }
}
