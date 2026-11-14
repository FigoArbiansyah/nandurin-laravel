<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pupuk = ProductCategory::where('name', 'Pupuk & Nutrisi')->first();
        $pestisida = ProductCategory::where('name', 'Pestisida & Proteksi')->first();
        $benih = ProductCategory::where('name', 'Benih & Bibit')->first();
        $alat = ProductCategory::where('name', 'Alat & Perlengkapan Tani')->first();

        $sak = UnitOfMeasure::where('code', 'SAK')->first();
        $btl = UnitOfMeasure::where('code', 'BTL')->first();
        $pack = UnitOfMeasure::where('code', 'PACK')->first();
        $pcs = UnitOfMeasure::where('code', 'PCS')->first();

        $products = [
            [
                'sku' => 'PRD-PPK-001',
                'name' => 'Pupuk Urea Pusri 50kg',
                'category_id' => $pupuk?->id,
                'uom_id' => $sak?->id,
                'current_stock' => 120.00,
                'min_stock' => 20.00,
                'cost_price' => 165000.00,
                'last_purchase_price' => 165000.00,
            ],
            [
                'sku' => 'PRD-PPK-002',
                'name' => 'Pupuk NPK Phonska Plus 50kg',
                'category_id' => $pupuk?->id,
                'uom_id' => $sak?->id,
                'current_stock' => 15.00,
                'min_stock' => 25.00, // stok menipis
                'cost_price' => 185000.00,
                'last_purchase_price' => 185000.00,
            ],
            [
                'sku' => 'PRD-PST-001',
                'name' => 'Herbisida Gramoxone 276 SL 1 Liter',
                'category_id' => $pestisida?->id,
                'uom_id' => $btl?->id,
                'current_stock' => 45.00,
                'min_stock' => 10.00,
                'cost_price' => 95000.00,
                'last_purchase_price' => 95000.00,
            ],
            [
                'sku' => 'PRD-BNH-001',
                'name' => 'Benih Jagung Hibrida Pioneer P32 5kg',
                'category_id' => $benih?->id,
                'uom_id' => $pack?->id,
                'current_stock' => 30.00,
                'min_stock' => 10.00,
                'cost_price' => 120000.00,
                'last_purchase_price' => 120000.00,
            ],
            [
                'sku' => 'PRD-ALT-001',
                'name' => 'Knapsack Sprayer Elektrik 16 Liter CBA',
                'category_id' => $alat?->id,
                'uom_id' => $pcs?->id,
                'current_stock' => 8.00,
                'min_stock' => 3.00,
                'cost_price' => 450000.00,
                'last_purchase_price' => 450000.00,
            ],
        ];

        foreach ($products as $product) {
            if ($product['category_id'] && $product['uom_id']) {
                Product::updateOrCreate(
                    ['sku' => $product['sku']],
                    $product
                );
            }
        }
    }
}
