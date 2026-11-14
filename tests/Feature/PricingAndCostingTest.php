<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PricingAndCostingTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    public function test_dashboard_renders_with_valuation_metrics(): void
    {
        $response = $this->actingAs($this->user)->get('/');
        $response->assertStatus(200);
        $response->assertSee('Total Valuasi Aset Gudang');
        $response->assertSee('Biaya Pemakaian Lahan');
    }

    public function test_products_index_renders_with_hpp_and_inventory_value(): void
    {
        $response = $this->actingAs($this->user)->get('/products');
        $response->assertStatus(200);
        $response->assertSee('HPP (Avg)');
        $response->assertSee('Nilai Stok');
    }

    public function test_stock_ins_index_renders_with_total_amount(): void
    {
        $response = $this->actingAs($this->user)->get('/stock-ins');
        $response->assertStatus(200);
        $response->assertSee('Total Nilai');
    }

    public function test_stock_outs_index_renders_with_total_cost(): void
    {
        $response = $this->actingAs($this->user)->get('/stock-outs');
        $response->assertStatus(200);
        $response->assertSee('Total Biaya (HPP)');
    }

    public function test_stock_in_calculates_weighted_moving_average_correctly(): void
    {
        $category = ProductCategory::first();
        $uom = UnitOfMeasure::first();
        $supplier = Supplier::first();

        // Buat produk dengan stok awal 10 dan cost_price 10.000 (total nilai = 100.000)
        $product = Product::create([
            'sku' => 'TEST-WMA-' . uniqid(),
            'name' => 'Pupuk Uji Coba',
            'category_id' => $category->id,
            'uom_id' => $uom->id,
            'cost_price' => 10000,
            'last_purchase_price' => 10000,
            'current_stock' => 10,
            'min_stock' => 5,
        ]);

        // Catat stok masuk: 10 unit dengan harga 20.000 (subtotal = 200.000)
        // WMA baru = (10 * 10.000 + 10 * 20.000) / (10 + 10) = 300.000 / 20 = 15.000
        $response = $this->actingAs($this->user)->post('/stock-ins', [
            'doc_no' => 'IN-TEST-' . uniqid(),
            'date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'notes' => 'Testing WMA calculation',
            'items' => [
                [
                    'product_id' => $product->id,
                    'qty' => 10,
                    'unit_price' => 20000,
                ],
            ],
        ]);

        $response->assertRedirect(route('stock-ins.index'));

        $product->refresh();
        $this->assertEquals(20.0, (float) $product->current_stock);
        $this->assertEquals(15000.0, (float) $product->cost_price);
        $this->assertEquals(20000.0, (float) $product->last_purchase_price);
    }

    public function test_all_ui_routes_render_without_errors(): void
    {
        $routes = [
            '/products',
            '/products/create',
            '/stock-ins',
            '/stock-ins/create',
            '/stock-outs',
            '/stock-outs/create',
            '/blocks',
            '/blocks/create',
            '/suppliers',
            '/suppliers/create',
            '/product-categories',
            '/product-categories/create',
            '/units-of-measure',
            '/units-of-measure/create',
        ];

        foreach ($routes as $url) {
            $this->actingAs($this->user)->get($url)->assertStatus(200);
        }
    }
}

