<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Beverages',
            'Biscuits & Crackers',
            'Bread & Bakery',
            'Canned Goods',
            'Candy & Chocolates',
            'Coffee & Tea',
            'Condiments & Sauces',
            'Cooking Essentials',
            'Dairy Products',
            'Frozen Foods',
            'Instant Noodles',
            'Laundry & Cleaning',
            'Meat & Processed Meat',
            'Personal Care',
            'Pet Supplies',
            'Rice & Grains',
            'Snacks',
            'Spices & Seasonings',
            'Toiletries',
            'Household Supplies',
            'School & Office Supplies',
            'Others',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
            ]);
        }
    }
}
