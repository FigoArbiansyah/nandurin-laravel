<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Product;
use App\Models\StockOut;
use App\Models\StockOutDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class StockOutSeeder extends Seeder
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

        $blockAlpha = Block::where('name', 'like', '%Alpha 01%')->first() ?? Block::first();
        $blockDelta = Block::where('name', 'like', '%Delta 01%')->first() ?? Block::skip(1)->first() ?? $blockAlpha;

        $urea = Product::where('sku', 'PRD-PPK-001')->first() ?? Product::first();
        $gramoxone = Product::where('sku', 'PRD-PST-001')->first() ?? $urea;

        // Transaksi 1
        $stockOut1 = StockOut::updateOrCreate(
            ['doc_no' => 'OUT-202611-0001'],
            [
                'block_id' => $blockAlpha->id,
                'user_id' => $user->id,
                'date' => Carbon::parse('2026-11-04'),
                'total_cost' => 15 * 165000.00, // 2.475.000
                'purpose' => 'Pemupukan dasar kelapa sawit TM-1',
                'notes' => 'Diambil oleh mandor lapangan Pak Joko.',
            ]
        );

        StockOutDetail::updateOrCreate(
            ['stock_out_id' => $stockOut1->id, 'product_id' => $urea->id],
            [
                'qty' => 15.00,
                'unit_cost' => 165000.00,
                'subtotal_cost' => 15 * 165000.00,
            ]
        );

        // Transaksi 2
        $stockOut2 = StockOut::updateOrCreate(
            ['doc_no' => 'OUT-202611-0002'],
            [
                'block_id' => $blockDelta->id,
                'user_id' => $user->id,
                'date' => Carbon::parse('2026-11-05'),
                'total_cost' => 5 * 95000.00, // 475.000
                'purpose' => 'Pemberantasan gulma ilalang persiapan tebas',
                'notes' => 'Alokasi tim semprot regu 2.',
            ]
        );

        StockOutDetail::updateOrCreate(
            ['stock_out_id' => $stockOut2->id, 'product_id' => $gramoxone->id],
            [
                'qty' => 5.00,
                'unit_cost' => 95000.00,
                'subtotal_cost' => 5 * 95000.00,
            ]
        );
    }
}
