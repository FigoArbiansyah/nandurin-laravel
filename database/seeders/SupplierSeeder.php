<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'name' => 'PT Pupuk Sriwidjaja (Pusri)',
                'phone' => '081234567890',
                'address' => 'Jl. Mayor Zen, Palembang, Sumatera Selatan',
            ],
            [
                'name' => 'CV Tani Makmur Sejahtera',
                'phone' => '082198765432',
                'address' => 'Jl. Raya Agro No. 45, Sleman, D.I. Yogyakarta',
            ],
            [
                'name' => 'PT Benih Unggul Nusantara',
                'phone' => '081377889900',
                'address' => 'Kawasan Industri Pertanian Blok B-2, Karawang, Jawa Barat',
            ],
            [
                'name' => 'Toko Alat Pertanian Subur',
                'phone' => '085712344321',
                'address' => 'Jl. Kenanga No. 12, Malang, Jawa Timur',
            ],
            [
                'name' => 'Agro Lestari Organik',
                'phone' => '087855667788',
                'address' => 'Jl. Raya Lembang No. 88, Bandung Barat, Jawa Barat',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['name' => $supplier['name']],
                $supplier
            );
        }
    }
}
