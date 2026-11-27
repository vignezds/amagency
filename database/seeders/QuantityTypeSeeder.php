<?php

namespace Database\Seeders;

use App\Models\QuantityType;
use Illuminate\Database\Seeder;

class QuantityTypeSeeder extends Seeder
{
    public function run(): void
    {
        $quantityTypes = [
            ['quantity_type_name' => 'Piece', 'abbreviation' => 'pc', 'sort_order' => 1],
            ['quantity_type_name' => 'Box', 'abbreviation' => 'box', 'sort_order' => 2],
            ['quantity_type_name' => 'Roll', 'abbreviation' => 'roll', 'sort_order' => 3],
            ['quantity_type_name' => 'Pack', 'abbreviation' => 'pack', 'sort_order' => 4],
            ['quantity_type_name' => 'Bundle', 'abbreviation' => 'bdl', 'sort_order' => 5],
            ['quantity_type_name' => 'Dozen', 'abbreviation' => 'dz', 'sort_order' => 6],
        ];

        foreach ($quantityTypes as $quantityType) {
            QuantityType::updateOrCreate(
                ['quantity_type_name' => $quantityType['quantity_type_name']],
                [
                    'abbreviation' => $quantityType['abbreviation'],
                    'sort_order' => $quantityType['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
