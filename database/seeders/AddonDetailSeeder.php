<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddonDetailSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('addon_details')->insert([
            ['name' => 'Pearl', 'price' => 0.5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Coconut Jelly', 'price' => 0.5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pudding', 'price' => 0.75, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Red Bean', 'price' => 0.5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
