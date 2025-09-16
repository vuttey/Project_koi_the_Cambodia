<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MembershipSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('memberships')->insert([
            [
                'membership_level' => 'Silver',
                'expire_date'      => $now->copy()->addYear(),
                'member_id'        => 1, // Pueng
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'membership_level' => 'Gold',
                'expire_date'      => $now->copy()->addYear(),
                'member_id'        => 2, // Lay
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ]);
    }
}
