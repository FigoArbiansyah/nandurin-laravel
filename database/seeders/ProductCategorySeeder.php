<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pupuk & Nutrisi',
                'description' => 'Pupuk kimia, organik, hayati, dan pembenah tanah.',
            ],
            [
                'name' => 'Pestisida & Proteksi',
                'description' => 'Insektisida, fungisida, dan herbisida pengendali hama dan gulma.',
            ],
            [
                'name' => 'Benih & Bibit',
                'description' => 'Benih tanaman pangan, hortikultura, dan perkebunan berkualitas unggul.',
            ],
            [
                'name' => 'Alat & Perlengkapan Tani',
                'description' => 'Peralatan perkebunan, sprayer, APD, dan perlengkapan panen.',
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
