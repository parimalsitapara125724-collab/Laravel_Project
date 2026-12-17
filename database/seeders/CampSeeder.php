<?php

namespace Database\Seeders;

use App\Models\Camp;
use Illuminate\Database\Seeder;

class CampSeeder extends Seeder
{
    public function run(): void
    {
        // Dates are relative to "today" so the dashboard always has upcoming camps.
        $camps = [
            ['Civil Hospital Mega Blood Camp', 'Civil Hospital, Rajkot', -120, '09:00', '16:00', 'Dr. Mehul Shah', '9825011111', 'Completed', 'Annual mega camp run with the hospital blood bank.'],
            ['College Blood Donation Drive', 'University Auditorium, Rajkot', -75, '10:00', '15:00', 'NSS Unit', '9825022222', 'Completed', 'Organised by the NSS unit for students and staff.'],
            ['Rotary Club Blood Camp', 'Rotary Hall, Morbi Road, Rajkot', -40, '09:30', '14:30', 'Rotary Club Rajkot', '9825033333', 'Completed', null],
            ['Red Cross Awareness Camp', 'Red Cross Bhavan, Rajkot', -12, '10:00', '17:00', 'Red Cross Society', '9825044444', 'Completed', 'Camp along with a blood donation awareness talk.'],
            ['Community Health Blood Camp', 'Community Hall, Gondal', 7, '09:00', '13:00', 'Gondal Youth Club', '9825055555', 'Upcoming', 'Open to all healthy adult volunteers.'],
            ['World Blood Donor Week Camp', 'City Mall Atrium, Rajkot', 21, '11:00', '18:00', 'Lions Club', '9825066666', 'Upcoming', null],
            ['Corporate Blood Donation Day', 'Industrial Area, Aji GIDC, Rajkot', 45, '10:00', '16:00', 'HR Department', '9825077777', 'Upcoming', 'Corporate social responsibility camp.'],
            ['Winter Blood Camp (Postponed)', 'Town Hall, Jamnagar', 3, '09:00', '14:00', 'Jamnagar Seva Trust', '9825088888', 'Cancelled', 'Cancelled due to venue unavailability.'],
        ];

        foreach ($camps as [$name, $location, $offset, $start, $end, $organizer, $contact, $status, $description]) {
            Camp::firstOrCreate(
                ['camp_name' => $name],
                [
                    'location' => $location,
                    'camp_date' => now()->addDays($offset)->toDateString(),
                    'start_time' => $start,
                    'end_time' => $end,
                    'organizer_name' => $organizer,
                    'contact_number' => $contact,
                    'description' => $description,
                    'status' => $status,
                ]
            );
        }
    }
}
