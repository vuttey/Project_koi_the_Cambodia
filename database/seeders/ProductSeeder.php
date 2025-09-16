<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\CupSize;
use App\Models\ProductPrice;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Get categories
        $drinkCategory = Category::firstOrCreate(['category_name' => 'Drink']);
        $snackCategory = Category::firstOrCreate(['category_name' => 'Snack']);

        // Get cup sizes
        $small = CupSize::firstOrCreate(['size' => 'Small']);
        $medium = CupSize::firstOrCreate(['size' => 'Medium']);
        $large = CupSize::firstOrCreate(['size' => 'Large']);
        $extraLarge = CupSize::firstOrCreate(['size' => 'Extra Large']);

        // Define products with their prices
        $products = [
            [
                'product_name' => 'Yogurt Strawberry Green Milk Tea',
                'category_id' => $drinkCategory->category_id,
                'description' => 'A fruity twist in every sip!',
                'image' => 'images/yogurt-strawberry-green-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 3.50],
                    ['size_id' => $medium->cupsize_id, 'price' => 4.00],
                    ['size_id' => $large->cupsize_id, 'price' => 4.50],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 5.00],
                ]
            ],
            [
                'product_name' => 'Ice Cream Bubble Milk Tea',
                'category_id' => $drinkCategory->category_id,
                'description' => 'Scoop!, chew and enjoy classic delight!',
                'image' => 'images/ice-cream-bubble-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 4.00],
                    ['size_id' => $medium->cupsize_id, 'price' => 4.50],
                    ['size_id' => $large->cupsize_id, 'price' => 5.00],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 5.50],
                ]
            ],
            [
                'product_name' => 'Bubble Milk Tea',
                'category_id' => $drinkCategory->category_id,
                'description' => 'Pearls of happiness in every cup!',
                'image' => 'images/bubble-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 3.00],
                    ['size_id' => $medium->cupsize_id, 'price' => 3.50],
                    ['size_id' => $large->cupsize_id, 'price' => 4.00],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 4.50],
                ]
            ],
            [
                'product_name' => 'Black and Golden Bubble Tea',
                'category_id' => $drinkCategory->category_id,
                'description' => 'Creamy matcha goodness',
                'image' => 'images/sesame-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 3.75],
                    ['size_id' => $medium->cupsize_id, 'price' => 4.25],
                    ['size_id' => $large->cupsize_id, 'price' => 4.75],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 5.25],
                ]
            ],
            [
                'product_name' => 'Jasmine Milk Tea',
                'category_id' => $drinkCategory->category_id,
                'description' => 'Refreshing berry blend',
                'image' => 'images/sesame-black-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 4.25],
                    ['size_id' => $medium->cupsize_id, 'price' => 4.75],
                    ['size_id' => $large->cupsize_id, 'price' => 5.25],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 5.75],
                ]
            ],
            [
                'product_name' => 'Iced Chocolate',
                'category_id' => $drinkCategory->category_id,
                'description' => 'Special combination package',
                'image' => 'images/golden-bubble-milk-tea.jpg',
                'prices' => [
                    ['size_id' => $small->cupsize_id, 'price' => 5.00],
                    ['size_id' => $medium->cupsize_id, 'price' => 5.50],
                    ['size_id' => $large->cupsize_id, 'price' => 6.00],
                    ['size_id' => $extraLarge->cupsize_id, 'price' => 6.50],
                ]
            ]
        ];

        foreach ($products as $productData) {
            $product = Product::create([
                'product_name' => $productData['product_name'],
                'category_id' => $productData['category_id'],
                'description' => $productData['description'],
                'image' => $productData['image'],
            ]);

            foreach ($productData['prices'] as $priceData) {
                ProductPrice::create([
                    'product_id' => $product->product_id,
                    'cupsize_id' => $priceData['size_id'],
                    'product_price' => $priceData['price']
                ]);
            }
        }

        $this->command->info('Products seeded successfully!');
    }
}
