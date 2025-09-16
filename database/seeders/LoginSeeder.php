<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginSeeder extends Seeder
{
    public function run()
    {
        // Fetch member IDs
        $members = DB::table('members')->pluck('member_id', 'first_name')->toArray();

        // Staff logins
        DB::table('logins')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('123'),
                'staff_id' => 1,
                'member_id' => null,
            ],
            [
                'username' => 'mengkheang',
                'password' => Hash::make('123'),
                'staff_id' => 2,
                'member_id' => null,
            ],
        ]);

        // Member logins – ensure members exist
        if (isset($members['pueng'])) {
            DB::table('logins')->insert([
                [
                    'username' => 'seavpheng',
                    'password' => Hash::make('123'),
                    'staff_id' => null,
                    'member_id' => $members['pueng'],
                ]
            ]);
        }

        if (isset($members['lay'])) {
            DB::table('logins')->insert([
                [
                    'username' => 'seakchhong',
                    'password' => Hash::make('123'),
                    'staff_id' => null,
                    'member_id' => $members['lay'],
                ]
            ]);
        }
    }
}
