<?php

namespace Database\Seeders;

use App\Models\UnitOfMeasure;
use Illuminate\Database\Seeder;

class UnitOfMeasureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uoms = [
            ['code' => 'KG', 'name' => 'Kilogram'],
            ['code' => 'GR', 'name' => 'Gram'],
            ['code' => 'LTR', 'name' => 'Liter'],
            ['code' => 'ML', 'name' => 'Mililiter'],
            ['code' => 'SAK', 'name' => 'Sak / Karung'],
            ['code' => 'BTL', 'name' => 'Botol'],
            ['code' => 'PCS', 'name' => 'Pcs / Buah'],
            ['code' => 'PACK', 'name' => 'Pack / Bungkus'],
        ];

        foreach ($uoms as $uom) {
            UnitOfMeasure::updateOrCreate(
                ['code' => $uom['code']],
                $uom
            );
        }
    }
}
