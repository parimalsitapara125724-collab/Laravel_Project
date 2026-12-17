<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Demo admin account - change the password before showing it outside your lab!
        $admin = User::firstOrNew(['email' => 'admin@bloodcamp.test']);

        $admin->name = 'Portal Administrator';
        $admin->password = 'Admin@12345'; // hashed automatically by the 'hashed' cast
        // is_admin, role and is_active are not mass-assignable, so they are set on purpose here.
        $admin->forceFill(['is_admin' => true, 'role' => 'admin', 'is_active' => true])->save();

        // Demo staff account: can add and edit records, but cannot delete anything or manage accounts.
        $staff = User::firstOrNew(['email' => 'staff@bloodcamp.test']);
        $staff->name = 'Camp Volunteer (Staff)';
        $staff->password = 'Staff@12345';
        $staff->forceFill(['is_admin' => true, 'role' => 'staff', 'is_active' => true])->save();
    }
}
