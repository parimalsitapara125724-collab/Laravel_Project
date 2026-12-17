<?php

namespace Database\Seeders;

use App\Models\Camp;
use App\Models\Donor;
use App\Models\EmergencyAlert;
use App\Models\User;
use App\Services\AchievementService;
use App\Services\CertificateService;
use App\Services\EmergencyAlertService;
use App\Support\Geo;
use Illuminate\Database\Seeder;

/**
 * Demo data for the smart features: locations for donors and camps, camp capacity, donor logins,
 * one emergency alert, certificates for cleared donations and badges. Safe to run more than once.
 */
class SmartFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        $this->donorLocations();
        $this->campLocations();
        $this->donorLogins();

        // Donations seeded before the observer existed (or with events muted) still get certificates and badges.
        app(CertificateService::class)->issueMissing();
        app(AchievementService::class)->syncAll();

        $this->emergencyAlert();
    }

    private function donorLocations(): void
    {
        $rajkotAreas = [
            ['Kalawad Road', '360005', 22.2900, 70.7600],
            ['University Road', '360005', 22.2800, 70.7700],
            ['Yagnik Road', '360001', 22.3050, 70.7900],
            ['Raiya Road', '360007', 22.2870, 70.7850],
            ['Gondal Road', '360004', 22.2780, 70.8050],
            ['Mavdi', '360004', 22.2650, 70.7700],
        ];

        $i = 0;
        foreach (Donor::orderBy('id')->get() as $donor) {
            if ($donor->area || $donor->pin_code) {
                continue;
            }
            if (mb_strtolower($donor->city) === 'rajkot') {
                [$area, $pin, $lat, $lng] = $rajkotAreas[$i++ % count($rajkotAreas)];
                $donor->forceFill(['area' => $area, 'pin_code' => $pin, 'latitude' => $lat, 'longitude' => $lng])->saveQuietly();
            } elseif ($center = Geo::cityCenter($donor->city)) {
                // Other cities: no exact point, the centre of the city is used automatically.
                $donor->forceFill(['area' => 'City centre'])->saveQuietly();
            }
        }
    }

    private function campLocations(): void
    {
        $places = [
            'Civil Hospital Mega Blood Camp' => ['Rajkot', 'Jubilee Chowk', '360001', 22.3011, 70.7940, 150],
            'College Blood Donation Drive' => ['Rajkot', 'University Road', '360005', 22.2800, 70.7690, 200],
            'Rotary Club Blood Camp' => ['Rajkot', 'Morbi Road', '360003', 22.3160, 70.7800, 100],
            'Red Cross Awareness Camp' => ['Rajkot', 'Race Course', '360001', 22.3000, 70.7870, 80],
            'Community Health Blood Camp' => ['Gondal', 'Station Road', '360311', 21.9619, 70.7922, 60],
            'World Blood Donor Week Camp' => ['Rajkot', 'Kalawad Road', '360005', 22.2950, 70.7700, 120],
            'Corporate Blood Donation Day' => ['Rajkot', 'Aji GIDC', '360003', 22.2650, 70.8500, 3],
            'Winter Blood Camp (Postponed)' => ['Jamnagar', 'Town Hall', '361001', 22.4707, 70.0577, 50],
        ];

        foreach ($places as $name => [$city, $area, $pin, $lat, $lng, $capacity]) {
            $camp = Camp::where('camp_name', $name)->first();
            if ($camp && $camp->latitude === null) {
                $camp->forceFill(['city' => $city, 'area' => $area, 'pin_code' => $pin, 'latitude' => $lat, 'longitude' => $lng, 'capacity' => $capacity])->saveQuietly();
            }
        }
    }

    private function donorLogins(): void
    {
        // Demo donor logins (password for all: Donor@12345). Change before showing outside your lab!
        foreach (['aarav.patel', 'diya.shah', 'isha.joshi', 'kavya.rathod'] as $slug) {
            $donor = Donor::where('email', $slug . '@example.com')->first();
            if (! $donor || $donor->user_id) {
                continue;
            }
            $user = User::firstOrNew(['email' => $donor->email]);
            $user->name = $donor->full_name;
            $user->password = 'Donor@12345';
            $user->forceFill(['is_admin' => false, 'role' => User::DONOR_ROLE, 'is_active' => true])->save();
            $donor->forceFill(['user_id' => $user->id])->saveQuietly();
        }
    }

    private function emergencyAlert(): void
    {
        $alert = EmergencyAlert::firstOrNew(['hospital_name' => 'Civil Hospital, Rajkot', 'blood_group' => 'O+', 'contact_phone' => '9825011111']);
        if ($alert->exists) {
            return;
        }

        $alert->fill([
            'patient_name' => 'Demo patient', 'units_required' => 2, 'urgency' => 'Critical', 'include_compatible' => false,
            'city' => 'Rajkot', 'area' => 'Jubilee Chowk', 'pin_code' => '360001', 'contact_name' => 'Duty Doctor',
            'needed_by' => now()->addDay(), 'notes' => 'Demo emergency request created by the seeder.',
        ])->save();

        app(EmergencyAlertService::class)->dispatch($alert);
    }
}
