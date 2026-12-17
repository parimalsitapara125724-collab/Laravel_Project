<?php

namespace Database\Seeders;

use App\Models\Camp;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        // [donor index (1-based, same order as DonorSeeder), camp name, screening status, units, remarks]
        $records = [
            [1, 'Civil Hospital Mega Blood Camp', 'cleared', 1, 'Regular donor.'],
            [2, 'Civil Hospital Mega Blood Camp', 'cleared', 1, null],
            [3, 'Civil Hospital Mega Blood Camp', 'deferred', 1, 'Deferred by medical officer (low haemoglobin).'],
            [4, 'Civil Hospital Mega Blood Camp', 'cleared', 1, null],
            [5, 'College Blood Donation Drive', 'cleared', 1, 'Universal donor group.'],
            [8, 'College Blood Donation Drive', 'cleared', 1, null],
            [10, 'College Blood Donation Drive', 'cleared', 1, null],
            [12, 'College Blood Donation Drive', 'pending', 1, 'Awaiting screening report.'],
            [14, 'Rotary Club Blood Camp', 'cleared', 1, null],
            [15, 'Rotary Club Blood Camp', 'cleared', 1, null],
            [16, 'Rotary Club Blood Camp', 'cleared', 1, null],
            [20, 'Rotary Club Blood Camp', 'deferred', 1, 'Deferred - recent illness reported.'],
            [1, 'Red Cross Awareness Camp', 'cleared', 1, 'Second donation recorded in the system.'],
            [7, 'Red Cross Awareness Camp', 'cleared', 1, null],
            [9, 'Red Cross Awareness Camp', 'cleared', 1, null],
            [17, 'Red Cross Awareness Camp', 'cleared', 1, null],
            [19, 'Red Cross Awareness Camp', 'cleared', 1, null],
            [21, 'Red Cross Awareness Camp', 'pending', 1, null],
        ];

        foreach ($records as [$index, $campName, $screening, $units, $remarks]) {
            $slug = strtolower(str_replace(' ', '.', $this->donorNames()[$index - 1]));
            $donor = Donor::where('email', $slug . '@example.com')->first();
            $camp = Camp::where('camp_name', $campName)->first();

            if (! $donor || ! $camp) {
                continue;
            }

            Donation::firstOrCreate(
                ['donor_id' => $donor->id, 'donation_date' => $camp->camp_date->toDateString()],
                [
                    'camp_id' => $camp->id,
                    'blood_group' => $donor->blood_group, // always the donor's own blood group
                    'units_collected' => $units,
                    'screening_status' => $screening,
                    'remarks' => $remarks,
                ]
            );
        }

        // Update "last donation date" from cleared donations.
        Donor::each(fn (Donor $donor) => $donor->refreshLastDonation());
    }

    private function donorNames(): array
    {
        return [
            'Aarav Patel', 'Diya Shah', 'Rohan Mehta', 'Isha Joshi', 'Karan Desai',
            'Meera Trivedi', 'Vivek Solanki', 'Nisha Parmar', 'Harsh Vyas', 'Pooja Bhatt',
            'Jay Chauhan', 'Kavya Rathod', 'Dhruv Gohil', 'Anjali Raval', 'Manav Jadeja',
            'Sneha Kotak', 'Yash Thakkar', 'Riya Dave', 'Parth Makwana', 'Tanvi Sheth',
            'Chirag Vora', 'Hetal Pandya', 'Nikhil Dodiya', 'Shreya Bhalodiya', 'Rahul Zala',
        ];
    }
}
