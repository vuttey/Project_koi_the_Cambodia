<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddonSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('addons')->insert([
            ['addondetail_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['addondetail_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['addondetail_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['addondetail_id' => 4, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
