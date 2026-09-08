<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductComponent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $beverages = Category::where('slug', 'beverages')->first();
        $instantNoodles = Category::where('slug', 'instant-noodles')->first();
        $snacks = Category::where('slug', 'snacks')->first();

        /*
        |--------------------------------------------------------------------------
        | Standard Products
        |--------------------------------------------------------------------------
        */

        $coke = Product::updateOrCreate(
            ['sku' => 'COK01'],
            [
                'category_id' => $beverages?->id,
                'name' => 'Coca-Cola 1.5L',
                'slug' => Str::slug('Coca-Cola 1.5L'),
                'barcode' => '4800001234567',
                'price' => 75.00,
                'product_type' => 'standard',
                'reorder_level' => 20,
                'is_active' => true,
            ]
        );

        $sprite = Product::updateOrCreate(
            ['sku' => 'SPR01'],
            [
                'category_id' => $beverages?->id,
                'name' => 'Sprite 1.5L',
                'slug' => Str::slug('Sprite 1.5L'),
                'barcode' => '4800001234568',
                'price' => 75.00,
                'product_type' => 'standard',
                'reorder_level' => 20,
                'is_active' => true,
            ]
        );

        $luckyMe = Product::updateOrCreate(
            ['sku' => 'LM01'],
            [
                'category_id' => $instantNoodles?->id,
                'name' => 'Lucky Me Pancit Canton',
                'slug' => Str::slug('Lucky Me Pancit Canton'),
                'barcode' => '4800012345678',
                'price' => 15.00,
                'product_type' => 'standard',
                'reorder_level' => 30,
                'is_active' => true,
            ]
        );

        $piattos = Product::updateOrCreate(
            ['sku' => 'PIA01'],
            [
                'category_id' => $snacks?->id,
                'name' => 'Piattos Cheese',
                'slug' => Str::slug('Piattos Cheese'),
                'barcode' => '4800012345679',
                'price' => 30.00,
                'product_type' => 'standard',
                'reorder_level' => 20,
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Composite Products
        |--------------------------------------------------------------------------
        */

        $cokeCase = Product::updateOrCreate(
            ['sku' => 'COK01-CS'],
            [
                'category_id' => $beverages?->id,
                'name' => 'Coca-Cola 1.5L Case',
                'slug' => Str::slug('Coca-Cola 1.5L Case'),
                'barcode' => '4800001234999',
                'price' => 1700.00,
                'product_type' => 'composite',
                'reorder_level' => 0,
                'is_active' => true,
            ]
        );

        ProductComponent::updateOrCreate(
            [
                'product_id' => $cokeCase->id,
                'component_product_id' => $coke->id,
            ],
            [
                'quantity' => 24,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Example Snack Bundle
        |--------------------------------------------------------------------------
        */

        $snackBundle = Product::updateOrCreate(
            ['sku' => 'BUNDLE01'],
            [
                'category_id' => $snacks?->id,
                'name' => 'Snack Bundle',
                'slug' => Str::slug('Snack Bundle'),
                'barcode' => null,
                'price' => 100.00,
                'product_type' => 'composite',
                'reorder_level' => 0,
                'is_active' => true,
            ]
        );

        ProductComponent::updateOrCreate(
            [
                'product_id' => $snackBundle->id,
                'component_product_id' => $coke->id,
            ],
            [
                'quantity' => 1,
            ]
        );

        ProductComponent::updateOrCreate(
            [
                'product_id' => $snackBundle->id,
                'component_product_id' => $piattos->id,
            ],
            [
                'quantity' => 1,
            ]
        );
    }
}
