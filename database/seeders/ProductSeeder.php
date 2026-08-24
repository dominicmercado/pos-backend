<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSellingUnit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Beverages',
                'name' => 'Coca-Cola Original Taste',
                'base_unit' => 'bottle',
                'description' => 'Coca-Cola soft drink',
                'reorder_level' => 12,
                'selling_units' => [
                    [
                        'display_name' => 'Bottle',
                        'unit' => 'bottle',
                        'conversion_qty' => 1,
                        'price' => 25.00,
                        'sku' => 'COKE-BTL',
                        'barcode' => '4800001000011',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Case (24)',
                        'unit' => 'case',
                        'conversion_qty' => 24,
                        'price' => 570.00,
                        'sku' => 'COKE-CS24',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Instant Noodles',
                'name' => 'Lucky Me! Pancit Canton Original',
                'base_unit' => 'pack',
                'description' => 'Instant stir-fried noodles',
                'reorder_level' => 20,
                'selling_units' => [
                    [
                        'display_name' => 'Pack',
                        'unit' => 'pack',
                        'conversion_qty' => 1,
                        'price' => 15.00,
                        'sku' => 'LM-PCANTON-1',
                        'barcode' => '4800016550014',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Bundle (5)',
                        'unit' => 'bundle',
                        'conversion_qty' => 5,
                        'price' => 73.00,
                        'sku' => 'LM-PCANTON-B5',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                    [
                        'display_name' => 'Case (60)',
                        'unit' => 'case',
                        'conversion_qty' => 60,
                        'price' => 840.00,
                        'sku' => 'LM-PCANTON-C60',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Canned Goods',
                'name' => 'Mega Sardines in Tomato Sauce',
                'base_unit' => 'can',
                'description' => 'Canned sardines',
                'reorder_level' => 24,
                'selling_units' => [
                    [
                        'display_name' => 'Can',
                        'unit' => 'can',
                        'conversion_qty' => 1,
                        'price' => 25.00,
                        'sku' => 'MEGA-SARD-1',
                        'barcode' => '4800016200018',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Case (50)',
                        'unit' => 'case',
                        'conversion_qty' => 50,
                        'price' => 1200.00,
                        'sku' => 'MEGA-SARD-C50',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Coffee',
                'name' => 'Nescafe Classic 25g',
                'base_unit' => 'sachet',
                'description' => 'Instant coffee',
                'reorder_level' => 20,
                'selling_units' => [
                    [
                        'display_name' => 'Sachet',
                        'unit' => 'sachet',
                        'conversion_qty' => 1,
                        'price' => 10.00,
                        'sku' => 'NES-CL25-1',
                        'barcode' => '4800016520011',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Pack (10)',
                        'unit' => 'pack',
                        'conversion_qty' => 10,
                        'price' => 98.00,
                        'sku' => 'NES-CL25-P10',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Laundry',
                'name' => 'Surf Powder Detergent',
                'base_unit' => 'sachet',
                'description' => 'Laundry detergent powder',
                'reorder_level' => 20,
                'selling_units' => [
                    [
                        'display_name' => 'Sachet',
                        'unit' => 'sachet',
                        'conversion_qty' => 1,
                        'price' => 8.00,
                        'sku' => 'SURF-DET-1',
                        'barcode' => '4800016400013',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Pack (10)',
                        'unit' => 'pack',
                        'conversion_qty' => 10,
                        'price' => 78.00,
                        'sku' => 'SURF-DET-P10',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Biscuits',
                'name' => 'Fita Crackers',
                'base_unit' => 'pack',
                'description' => 'Crackers',
                'reorder_level' => 15,
                'selling_units' => [
                    [
                        'display_name' => 'Pack',
                        'unit' => 'pack',
                        'conversion_qty' => 1,
                        'price' => 9.00,
                        'sku' => 'FITA-1',
                        'barcode' => '4800016201015',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Box (10)',
                        'unit' => 'box',
                        'conversion_qty' => 10,
                        'price' => 85.00,
                        'sku' => 'FITA-B10',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Rice',
                'name' => 'Premium Rice',
                'base_unit' => 'kg',
                'description' => 'Premium quality rice',
                'reorder_level' => 20,
                'selling_units' => [
                    [
                        'display_name' => '1 Kg',
                        'unit' => 'kg',
                        'conversion_qty' => 1,
                        'price' => 55.00,
                        'sku' => 'RICE-PREM-KG',
                        'barcode' => null,
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => '5 Kg',
                        'unit' => 'sack',
                        'conversion_qty' => 5,
                        'price' => 270.00,
                        'sku' => 'RICE-PREM-5KG',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                    [
                        'display_name' => '25 Kg',
                        'unit' => 'sack',
                        'conversion_qty' => 25,
                        'price' => 1325.00,
                        'sku' => 'RICE-PREM-25KG',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Cooking Ingredients',
                'name' => 'Datu Puti Soy Sauce',
                'base_unit' => 'bottle',
                'description' => 'Soy sauce',
                'reorder_level' => 12,
                'selling_units' => [
                    [
                        'display_name' => 'Bottle',
                        'unit' => 'bottle',
                        'conversion_qty' => 1,
                        'price' => 18.00,
                        'sku' => 'DATUPUTI-SOY-1',
                        'barcode' => '4800016330018',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Case (24)',
                        'unit' => 'case',
                        'conversion_qty' => 24,
                        'price' => 420.00,
                        'sku' => 'DATUPUTI-SOY-C24',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Personal Care',
                'name' => 'Safeguard Classic Soap',
                'base_unit' => 'bar',
                'description' => 'Bath soap',
                'reorder_level' => 15,
                'selling_units' => [
                    [
                        'display_name' => 'Bar',
                        'unit' => 'bar',
                        'conversion_qty' => 1,
                        'price' => 25.00,
                        'sku' => 'SAFEGUARD-BAR',
                        'barcode' => '4800016100016',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Pack (3)',
                        'unit' => 'pack',
                        'conversion_qty' => 3,
                        'price' => 72.00,
                        'sku' => 'SAFEGUARD-P3',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],

            [
                'category' => 'Snacks',
                'name' => 'Jack n Jill Piattos Cheese',
                'base_unit' => 'pack',
                'description' => 'Cheese flavored potato crisps',
                'reorder_level' => 20,
                'selling_units' => [
                    [
                        'display_name' => 'Pack',
                        'unit' => 'pack',
                        'conversion_qty' => 1,
                        'price' => 20.00,
                        'sku' => 'PIATTOS-CHEESE-1',
                        'barcode' => '4800016220014',
                        'is_base_unit' => true,
                    ],
                    [
                        'display_name' => 'Box (10)',
                        'unit' => 'box',
                        'conversion_qty' => 10,
                        'price' => 190.00,
                        'sku' => 'PIATTOS-CHEESE-B10',
                        'barcode' => null,
                        'is_base_unit' => false,
                    ],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();

            $product = Product::create([
                'category_id' => $category?->id,
                'name' => $productData['name'],
                'base_unit' => $productData['base_unit'],
                'description' => $productData['description'],
                'reorder_level' => $productData['reorder_level'],
                'is_active' => true,
            ]);

            foreach ($productData['selling_units'] as $unit) {
                ProductSellingUnit::create([
                    'product_id' => $product->id,
                    'display_name' => $unit['display_name'],
                    'unit' => $unit['unit'],
                    'conversion_qty' => $unit['conversion_qty'],
                    'price' => $unit['price'],
                    'sku' => $unit['sku'],
                    'barcode' => $unit['barcode'],
                    'is_base_unit' => $unit['is_base_unit'],
                    'is_active' => true,
                ]);
            }
        }
    }
}