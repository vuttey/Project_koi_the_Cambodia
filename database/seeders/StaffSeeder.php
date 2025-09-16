<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run()
    {
        DB::table('staff')->insert([
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'gender' => 'Male',
                'tel' => '010000000',
                'address' => 'Phnom Penh',
                'status' => 'Active',
                'hire_date' => now(),
                'position_id' => 1,
            ],
            [
                'first_name' => 'Mengkheang',
                'last_name' => 'Keo',
                'gender' => 'Male',
                'tel' => '012345678',
                'address' => 'Phnom Penh',
                'status' => 'Active',
                'hire_date' => now(),
                'position_id' => 2,
            ],
            [
                'first_name' => 'Sreymean',
                'last_name' => 'Tha',
                'gender' => 'Female',
                'tel' => '098765432',
                'address' => 'Siem Reap',
                'status' => 'Active',
                'hire_date' => now(),
                'position_id' => 3,
            ],
        ]);
    }
}
