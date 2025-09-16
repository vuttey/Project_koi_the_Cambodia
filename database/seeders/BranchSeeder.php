<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run()
    {
        DB::table('branches')->insert([
            ['location' => 'Phnom Penh'],
            ['location' => 'Siem Reap'],
            ['location' => 'Sihanoukville'],
        ]);
    }
}
