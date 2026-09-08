<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Suy Sing',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'Princeton',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'JTI',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'PMFTC',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'J-ONE',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'RGPI',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'Nolicious',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
            [
                'name' => 'Gardenia',
                'contact_person' => '',
                'phone' => '',
                'email' => '',
                'address' => '',
            ],
               [
                'name' => 'Coca-Cola Philippines',
                'contact_person' => 'Sales Representative',
                'phone' => '09170000001',
            ],
            [
                'name' => 'Universal Robina Corporation',
                'contact_person' => 'Sales Representative',
                'phone' => '09170000002',
            ],
            [
                'name' => 'Nestlé Philippines',
                'contact_person' => 'Sales Representative',
                'phone' => '09170000003',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['name' => $supplier['name']],
                array_merge($supplier, [
                    'is_active' => true,
                ])
            );
        }
    }
}
