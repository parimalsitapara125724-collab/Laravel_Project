<?php

namespace Database\Seeders;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class BloodRequestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@bloodcamp.test')->first();

        // [type, requester, patient, hospital, group, units, urgency, days until needed, phone, city, status, source, notes]
        $rows = [
            ['Hospital', 'Civil Hospital Blood Bank', null, 'Civil Hospital, Rajkot', 'O-', 3, 'Critical', 1, '9825101010', 'Rajkot', 'Pending', 'Admin', 'Road accident case in the trauma ward.'],
            ['Patient', 'Meena Parmar', 'Ramesh Parmar', null, 'B+', 2, 'Urgent', 3, '9825202020', 'Rajkot', 'Pending', 'Public', 'Surgery planned in two days.'],
            ['Hospital', 'Sterling Hospital', null, 'Sterling Hospital, Rajkot', 'A+', 1, 'Normal', 7, '9825303030', 'Rajkot', 'Pending', 'Admin', null],
            ['Patient', 'Kiran Vora', 'Hetal Vora', null, 'AB-', 1, 'Urgent', 2, '9825404040', 'Surat', 'Pending', 'Public', 'Rare group: please share with other blood banks if possible.'],
            ['Hospital', 'Red Cross Hospital', null, 'Red Cross Hospital, Jamnagar', 'O+', 2, 'Normal', -10, '9825505050', 'Jamnagar', 'Fulfilled', 'Admin', 'Supplied from the Rotary Club camp.'],
            ['Patient', 'Nilesh Dave', 'Asha Dave', null, 'A-', 1, 'Normal', -6, '9825606060', 'Rajkot', 'Cancelled', 'Public', 'Family arranged blood elsewhere.'],
        ];

        foreach ($rows as [$type, $requester, $patient, $hospital, $group, $units, $urgency, $days, $phone, $city, $status, $source, $notes]) {
            if (BloodRequest::where('requester_name', $requester)->where('blood_group', $group)->exists()) {
                continue; // running the seeder twice must not duplicate the demo requests
            }

            $request = new BloodRequest([
                'requester_type' => $type,
                'requester_name' => $requester,
                'patient_name' => $patient,
                'hospital_name' => $hospital,
                'blood_group' => $group,
                'units_needed' => $units,
                'urgency' => $urgency,
                'required_by' => now()->addDays($days)->toDateString(),
                'contact_phone' => $phone,
                'city' => $city,
                'notes' => $notes,
            ]);

            // status, source and the fulfilment columns are not mass-assignable.
            $request->forceFill(['status' => $status, 'source' => $source]);

            if ($status === 'Fulfilled') {
                $request->forceFill([
                    'fulfilled_at' => now()->subDays(8),
                    'fulfilled_by' => $admin?->id,
                    'fulfilment_note' => 'Two units issued from stock.',
                ]);
            }

            $request->save();
        }
    }
}
