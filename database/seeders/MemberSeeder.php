<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MemberSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('members')->insert([
            [
                'first_name' => 'pueng',
                'last_name'  => 'seavpheng',
                'tel'        => '010000000',
                'dob'        => '2025-08-25',
                'email'      => 'pueng.seavpheng@gmail.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'first_name' => 'lay',
                'last_name'  => 'seakchhong',
                'tel'        => '020000000',
                'dob'        => '2025-08-25',
                'email'      => 'lay.seakchhong@gmail.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
