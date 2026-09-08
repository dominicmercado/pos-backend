<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $supplier = Supplier::where(
            'name',
            'Coca-Cola Philippines'
        )->first();

        $coke = Product::where('sku', 'COK01')->first();
        $sprite = Product::where('sku', 'SPR01')->first();

        /*
        |--------------------------------------------------------------------------
        | Stock In
        |--------------------------------------------------------------------------
        */

        $stockIn = StockIn::updateOrCreate(
            [
                'reference_number' => 'SI-2026-0001',
            ],
            [
                'supplier_id' => $supplier?->id,
                'received_date' => '2026-09-05',
                'total_cost' => 9800.00,
                'remarks' => 'Initial inventory',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Coca-Cola Batch
        |--------------------------------------------------------------------------
        */

        InventoryBatch::updateOrCreate(
            [
                'product_id' => $coke->id,
                'batch_number' => 'COKE-20260901-A',
            ],
            [
                'stock_in_id' => $stockIn->id,
                'quantity_received' => 100,
                'quantity_remaining' => 100,
                'unit_cost' => 50.00,
                'received_date' => '2026-09-05',
                'expiration_date' => '2027-03-01',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Sprite Batch
        |--------------------------------------------------------------------------
        */

        InventoryBatch::updateOrCreate(
            [
                'product_id' => $sprite->id,
                'batch_number' => 'SPRITE-20260901-A',
            ],
            [
                'stock_in_id' => $stockIn->id,
                'quantity_received' => 100,
                'quantity_remaining' => 100,
                'unit_cost' => 50.00,
                'received_date' => '2026-09-05',
                'expiration_date' => '2027-03-01',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Current Inventory
        |--------------------------------------------------------------------------
        */

        Inventory::updateOrCreate(
            ['product_id' => $coke->id],
            ['quantity' => 100]
        );

        Inventory::updateOrCreate(
            ['product_id' => $sprite->id],
            ['quantity' => 100]
        );
    
    }
}
