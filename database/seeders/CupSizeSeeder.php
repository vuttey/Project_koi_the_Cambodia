<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CupSize;

class CupSizeSeeder extends Seeder
{
    public function run()
    {
        $sizes = [
            ['size' => 'Small'],
            ['size' => 'Medium'],
            ['size' => 'Large'],
            ['size' => 'Extra Large'],
        ];

        foreach ($sizes as $size) {
            CupSize::create($size);
        }
    }
}