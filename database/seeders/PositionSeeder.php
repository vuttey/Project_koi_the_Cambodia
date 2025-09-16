<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run()
    {
        DB::table('positions')->insert([
            ['position_name' => 'Admin', 'branch_id' => 1],
            ['position_name' => 'Cashier', 'branch_id' => 1],
            ['position_name' => 'Barista', 'branch_id' => 1],
            ['position_name' => 'Manager', 'branch_id' => 2],
        ]);
    }
}
