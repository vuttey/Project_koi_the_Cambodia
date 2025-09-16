<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CategorySeeder::class,
            CupSizeSeeder::class,
            ProductSeeder::class,
            BranchSeeder::class,
            PositionSeeder::class,
            StaffSeeder::class,
            MemberSeeder::class,
            LoginSeeder::class,
            MembershipSeeder::class,
            AddonDetailSeeder::class,
            AddonSeeder::class,
            PaymentDetailSeeder::class,
        ]);
    }
}
