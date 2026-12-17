<?php

namespace Database\Seeders;

use App\Models\Donor;
use Illuminate\Database\Seeder;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        // [name, gender, date of birth, blood group, city]
        $people = [
            ['Aarav Patel', 'Male', '2001-03-14', 'O+', 'Rajkot'],
            ['Diya Shah', 'Female', '2002-07-22', 'A+', 'Rajkot'],
            ['Rohan Mehta', 'Male', '1998-11-05', 'B+', 'Ahmedabad'],
            ['Isha Joshi', 'Female', '2000-01-30', 'AB+', 'Rajkot'],
            ['Karan Desai', 'Male', '1995-09-18', 'O-', 'Surat'],
            ['Meera Trivedi', 'Female', '1999-04-09', 'A-', 'Jamnagar'],
            ['Vivek Solanki', 'Male', '1993-12-02', 'B-', 'Rajkot'],
            ['Nisha Parmar', 'Female', '2003-05-27', 'O+', 'Gondal'],
            ['Harsh Vyas', 'Male', '1997-08-11', 'A+', 'Morbi'],
            ['Pooja Bhatt', 'Female', '1996-02-19', 'B+', 'Rajkot'],
            ['Jay Chauhan', 'Male', '2000-10-25', 'AB-', 'Vadodara'],
            ['Kavya Rathod', 'Female', '2001-06-16', 'O+', 'Rajkot'],
            ['Dhruv Gohil', 'Male', '1994-03-03', 'A+', 'Bhavnagar'],
            ['Anjali Raval', 'Female', '1998-09-29', 'B+', 'Rajkot'],
            ['Manav Jadeja', 'Male', '1992-07-07', 'O+', 'Rajkot'],
            ['Sneha Kotak', 'Female', '2002-12-12', 'A+', 'Jetpur'],
            ['Yash Thakkar', 'Male', '1999-01-21', 'B-', 'Rajkot'],
            ['Riya Dave', 'Female', '2000-08-08', 'O-', 'Ahmedabad'],
            ['Parth Makwana', 'Male', '1996-11-17', 'AB+', 'Surat'],
            ['Tanvi Sheth', 'Female', '2001-02-24', 'A-', 'Rajkot'],
            ['Chirag Vora', 'Male', '1991-05-15', 'O+', 'Rajkot'],
            ['Hetal Pandya', 'Female', '1997-10-03', 'B+', 'Morbi'],
            ['Nikhil Dodiya', 'Male', '2003-03-28', 'A+', 'Rajkot'],
            ['Shreya Bhalodiya', 'Female', '1995-06-06', 'O+', 'Gondal'],
            ['Rahul Zala', 'Male', '1990-09-09', 'B+', 'Rajkot'],
        ];

        // Donors with no donation record yet but a known last-donation date (days ago).
        // They feed the "Donor Reminders" page with realistic data.
        $lastDonatedDaysAgo = [6 => 140, 11 => 100, 13 => 200, 18 => 130, 22 => 60];

        foreach ($people as $i => [$name, $gender, $dob, $group, $city]) {
            $n = $i + 1;
            $slug = strtolower(str_replace(' ', '.', $name));

            Donor::firstOrCreate(
                ['email' => $slug . '@example.com'],
                [
                    'full_name' => $name,
                    'phone' => '98250' . str_pad((string) (10000 + $n), 5, '0', STR_PAD_LEFT), // sample numbers
                    'gender' => $gender,
                    'date_of_birth' => $dob,
                    'blood_group' => $group,
                    'city' => $city,
                    'address' => ($n * 7) . ', Sample Society, ' . $city . ', Gujarat',
                    'last_donation_date' => isset($lastDonatedDaysAgo[$n]) ? now()->subDays($lastDonatedDaysAgo[$n])->toDateString() : null,
                ]
            );
        }

        // Two public self-registrations waiting for admin approval (demo of the approval flow).
        $pending = [
            ['Neha Kapadia', 'Female', '2002-04-12', 'B+', 'Rajkot', '9825010101'],
            ['Amit Chavda', 'Male', '1998-08-30', 'O+', 'Gondal', '9825010102'],
        ];
        foreach ($pending as [$name, $gender, $dob, $group, $city, $phone]) {
            $donor = Donor::firstOrNew(['email' => strtolower(str_replace(' ', '.', $name)) . '@example.com']);
            if (! $donor->exists) {
                $donor->fill([
                    'full_name' => $name, 'phone' => $phone, 'gender' => $gender, 'date_of_birth' => $dob,
                    'blood_group' => $group, 'city' => $city, 'address' => '1, Public Registration Lane, ' . $city,
                ]);
                $donor->forceFill(['approval_status' => 'pending'])->save();
            }
        }
    }
}
