<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blocks = [
            [
                'name' => 'Blok Alpha 01',
                'division' => 'Afdeling 1',
                'area_ha' => 25.50,
                'crop_type' => 'Kelapa Sawit',
            ],
            [
                'name' => 'Blok Alpha 02',
                'division' => 'Afdeling 1',
                'area_ha' => 30.00,
                'crop_type' => 'Kelapa Sawit',
            ],
            [
                'name' => 'Blok Bravo 01',
                'division' => 'Afdeling 2',
                'area_ha' => 18.75,
                'crop_type' => 'Karet',
            ],
            [
                'name' => 'Blok Charlie 01',
                'division' => 'Divisi Barat',
                'area_ha' => 12.20,
                'crop_type' => 'Jagung Hibrida',
            ],
            [
                'name' => 'Blok Delta 01',
                'division' => 'Divisi Timur',
                'area_ha' => 15.80,
                'crop_type' => 'Padi Sawah',
            ],
            [
                'name' => 'Blok Echo 01',
                'division' => 'Afdeling Khusus',
                'area_ha' => 8.40,
                'crop_type' => 'Kopi Robusta',
            ],
        ];

        foreach ($blocks as $block) {
            Block::updateOrCreate(
                ['name' => $block['name']],
                $block
            );
        }
    }
}
