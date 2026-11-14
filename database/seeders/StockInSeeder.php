<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockInDetail;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StockInSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin Gudang',
                'email' => 'admin@nandurin.test',
            ]);
        }

        $supplierPusri = Supplier::where('name', 'like', '%Pupuk Sriwidjaja%')->first() ?? Supplier::first();
        $supplierMakmur = Supplier::where('name', 'like', '%Tani Makmur%')->first() ?? Supplier::skip(1)->first() ?? $supplierPusri;

        $urea = Product::where('sku', 'PRD-PPK-001')->first() ?? Product::first();
        $npk = Product::where('sku', 'PRD-PPK-002')->first() ?? Product::skip(1)->first() ?? $urea;
        $gramoxone = Product::where('sku', 'PRD-PST-001')->first() ?? $urea;

        // Transaksi 1
        $stockIn1 = StockIn::updateOrCreate(
            ['doc_no' => 'IN-202611-0001'],
            [
                'supplier_id' => $supplierPusri->id,
                'user_id' => $user->id,
                'date' => Carbon::parse('2026-11-01'),
                'total_amount' => (50 * 165000) + (25 * 185000), // 8.250.000 + 4.625.000 = 12.875.000
                'notes' => 'Penerimaan stok pupuk subsidi musim tanam akhir tahun.',
            ]
        );

        StockInDetail::updateOrCreate(
            ['stock_in_id' => $stockIn1->id, 'product_id' => $urea->id],
            [
                'qty' => 50.00,
                'unit_price' => 165000.00,
                'subtotal' => 50 * 165000.00,
                'expiry_date' => Carbon::parse('2028-12-31')
            ]
        );

        StockInDetail::updateOrCreate(
            ['stock_in_id' => $stockIn1->id, 'product_id' => $npk->id],
            [
                'qty' => 25.00,
                'unit_price' => 185000.00,
                'subtotal' => 25 * 185000.00,
                'expiry_date' => Carbon::parse('2028-12-31')
            ]
        );

        // Transaksi 2
        $stockIn2 = StockIn::updateOrCreate(
            ['doc_no' => 'IN-202611-0002'],
            [
                'supplier_id' => $supplierMakmur->id,
                'user_id' => $user->id,
                'date' => Carbon::parse('2026-11-03'),
                'total_amount' => 20 * 95000, // 1.900.000
                'notes' => 'Pengadaan herbisida untuk persiapan pembukaan lahan baru.',
            ]
        );

        StockInDetail::updateOrCreate(
            ['stock_in_id' => $stockIn2->id, 'product_id' => $gramoxone->id],
            [
                'qty' => 20.00,
                'unit_price' => 95000.00,
                'subtotal' => 20 * 95000.00,
                'expiry_date' => Carbon::parse('2027-10-15')
            ]
        );
    }
}
