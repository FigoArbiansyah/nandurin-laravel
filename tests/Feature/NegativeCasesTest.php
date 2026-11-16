<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class NegativeCasesTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    public function test_master_data_with_transactions_cannot_be_deleted(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $supplier = Supplier::create(['name' => 'Supplier Terikat '.uniqid()]);
        $block = Block::create([
            'name' => 'Blok Terikat '.uniqid(),
            'division' => 'Afdeling Uji',
            'area_ha' => 10,
            'crop_type' => 'Kelapa Sawit',
        ]);

        $product = Product::create([
            'sku' => 'LOCK-DEL-'.uniqid(),
            'name' => 'Produk Terikat Transaksi',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 1,
        ]);

        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => 'IN-LOCK-'.uniqid(),
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 10, 'unit_price' => 5000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => 'OUT-LOCK-'.uniqid(),
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Uji proteksi hapus',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 2],
            ],
        ])->assertRedirect(route('stock-outs.index'));

        $this->actingAs($this->user)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);

        $this->actingAs($this->user)
            ->delete(route('blocks.destroy', $block))
            ->assertRedirect(route('blocks.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('blocks', ['id' => $block->id]);

        $this->actingAs($this->user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_stock_in_cannot_be_deleted_when_stock_has_already_been_consumed(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $block = Block::firstOrFail();

        $product = Product::create([
            'sku' => 'TEST-CONSUME-'.uniqid(),
            'name' => 'Produk Terpakai Sebagian',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 1,
        ]);

        $inDoc = 'IN-CONSUME-'.uniqid();
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => $inDoc,
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 10, 'unit_price' => 5000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => 'OUT-CONSUME-'.uniqid(),
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Pemakaian sebagian',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 4],
            ],
        ])->assertRedirect(route('stock-outs.index'));

        $stockIn = StockIn::where('doc_no', $inDoc)->firstOrFail();

        $this->actingAs($this->user)
            ->delete(route('stock-ins.destroy', $stockIn))
            ->assertRedirect(route('stock-ins.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('stock_ins', ['id' => $stockIn->id]);
        $this->assertEquals(6.0, (float) $product->fresh()->current_stock);
    }

    public function test_stock_in_deletion_recalculates_cost_price_and_last_purchase_price_from_remaining_history(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $block = Block::firstOrFail();

        $product = Product::create([
            'sku' => 'TEST-REPLAY-'.uniqid(),
            'name' => 'Produk Replay HPP',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 1,
            'cost_price' => 0,
            'last_purchase_price' => 0,
        ]);

        $doc1 = 'IN-HIST-1-'.uniqid();
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => $doc1,
            'supplier_id' => $supplier->id,
            'date' => now()->subDays(2)->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 10, 'unit_price' => 10000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => 'OUT-HIST-1-'.uniqid(),
            'block_id' => $block->id,
            'date' => now()->subDay()->toDateString(),
            'purpose' => 'Pemakaian tengah',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 5],
            ],
        ])->assertRedirect(route('stock-outs.index'));

        $doc2 = 'IN-HIST-2-'.uniqid();
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => $doc2,
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 15, 'unit_price' => 20000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $product->refresh();
        $this->assertEquals(20.0, (float) $product->current_stock);
        $this->assertEquals(17500.0, (float) $product->cost_price);
        $this->assertEquals(20000.0, (float) $product->last_purchase_price);

        $stockIn2 = StockIn::where('doc_no', $doc2)->firstOrFail();

        $this->actingAs($this->user)
            ->delete(route('stock-ins.destroy', $stockIn2))
            ->assertRedirect(route('stock-ins.index'))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals(5.0, (float) $product->current_stock);
        $this->assertEquals(10000.0, (float) $product->cost_price);
        $this->assertEquals(10000.0, (float) $product->last_purchase_price);
    }

    public function test_stock_in_and_stock_out_reject_zero_base_qty_and_numeric_overflow(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $tinyUom = UnitOfMeasure::create(['code' => 'M'.random_int(100, 999), 'name' => 'Micro Unit']);
        $hugeUom = UnitOfMeasure::create(['code' => 'H'.random_int(100, 999), 'name' => 'Huge Unit']);
        $supplier = Supplier::firstOrFail();
        $block = Block::firstOrFail();

        $product = Product::create([
            'sku' => 'TEST-OVF-'.uniqid(),
            'name' => 'Produk Uji Batas Numerik',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 0,
            'cost_price' => 1000,
        ]);

        $product->uomConversions()->createMany([
            ['uom_id' => $tinyUom->id, 'conversion_factor' => 0.0001],
            ['uom_id' => $hugeUom->id, 'conversion_factor' => 1000000],
        ]);

        // 0.01 * 0.0001 = 0.000001 -> dibulatkan 4 desimal menjadi 0.0000 (harus ditolak)
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => 'IN-ZERO-'.uniqid(),
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $tinyUom->id, 'qty' => 0.01, 'unit_price' => 100],
            ],
        ])->assertSessionHasErrors('items');

        $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => 'OUT-ZERO-'.uniqid(),
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Uji zero base qty',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $tinyUom->id, 'qty' => 0.01],
            ],
        ])->assertSessionHasErrors('items');

        // Overflow base_qty (> 9999999999.9999)
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => 'IN-OVF-QTY-'.uniqid(),
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $hugeUom->id, 'qty' => 20000, 'unit_price' => 1],
            ],
        ])->assertSessionHasErrors('items');

        // Overflow subtotal (> 9999999999999.99)
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => 'IN-OVF-AMT-'.uniqid(),
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 99999999, 'unit_price' => 99999999],
            ],
        ])->assertSessionHasErrors('items');
    }

    public function test_uom_normalization_edit_view_and_product_zero_conversion_validation(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();

        $this->actingAs($this->user)
            ->get(route('units-of-measure.edit', $kg))
            ->assertStatus(200);

        $this->actingAs($this->user)
            ->post(route('units-of-measure.store'), [
                'code' => ' kg ',
                'name' => 'Kilogram Duplikat',
            ])
            ->assertSessionHasErrors('code');

        $this->actingAs($this->user)
            ->post(route('products.store'), [
                'sku' => 'TEST-ZERO-CONV-'.uniqid(),
                'name' => 'Produk Konversi Nol',
                'category_id' => $category->id,
                'uom_id' => $kg->id,
                'current_stock' => 0,
                'min_stock' => 0,
                'uom_conversions' => [
                    ['uom_id' => '', 'conversion_factor' => '0'],
                ],
            ])
            ->assertSessionHasErrors([
                'uom_conversions.0.uom_id',
                'uom_conversions.0.conversion_factor',
            ]);
    }

    public function test_product_locks_current_stock_but_allows_cost_price_edit_after_transactions(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $supplier = Supplier::firstOrFail();

        $product = Product::create([
            'sku' => 'TEST-LOCK-STK-'.uniqid(),
            'name' => 'Produk Kunci Stok',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 5,
            'cost_price' => 1000,
        ]);

        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => 'IN-LOCK-STK-'.uniqid(),
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 10, 'unit_price' => 2000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $product->refresh();

        $this->actingAs($this->user)->put(route('products.update', $product), [
            'sku' => $product->sku,
            'name' => $product->name,
            'category_id' => $product->category_id,
            'uom_id' => $product->uom_id,
            'current_stock' => 999,
            'min_stock' => $product->min_stock,
            'cost_price' => $product->cost_price,
        ])->assertSessionHasErrors('current_stock');

        $this->actingAs($this->user)->put(route('products.update', $product), [
            'sku' => $product->sku,
            'name' => $product->name,
            'category_id' => $product->category_id,
            'uom_id' => $product->uom_id,
            'current_stock' => $product->current_stock,
            'min_stock' => $product->min_stock,
            'cost_price' => 2500,
        ])->assertRedirect(route('products.index'));

        $this->assertEquals(2500.0, (float) $product->fresh()->cost_price);
        $this->assertEquals(10.0, (float) $product->fresh()->current_stock);
    }

    public function test_block_duplicate_name_division_and_supplier_invalid_phone_are_rejected(): void
    {
        $uniqueName = 'Blok Unik '.uniqid();
        $division = 'Afdeling Barat';

        $this->actingAs($this->user)->post(route('blocks.store'), [
            'name' => $uniqueName,
            'division' => $division,
            'area_ha' => 12.5,
            'crop_type' => 'Kelapa Sawit',
        ])->assertRedirect(route('blocks.index'));

        $this->actingAs($this->user)->post(route('blocks.store'), [
            'name' => ' '.$uniqueName.' ',
            'division' => ' '.$division.' ',
            'area_ha' => 15,
            'crop_type' => 'Karet',
        ])->assertSessionHasErrors('name');

        $this->actingAs($this->user)->post(route('suppliers.store'), [
            'name' => 'Supplier Telepon Salah',
            'phone' => 'bukan-nomor-telepon',
        ])->assertSessionHasErrors('phone');
    }

    public function test_login_rate_limiting_and_json_unauthenticated_response(): void
    {
        $email = 'throttle-'.uniqid().'@example.com';
        $key = strtolower($email).'|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => $email,
            'password' => 'wrong-password',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email'),
        );

        RateLimiter::clear($key);

        $this->getJson(route('products.index'))->assertStatus(401);
    }

    public function test_stock_index_rejects_inverted_date_range_and_handles_multi_uom_display(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $sak = UnitOfMeasure::where('code', 'SAK')->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $block = Block::firstOrFail();

        $product = Product::create([
            'sku' => 'TEST-MULTI-DISP-'.uniqid(),
            'name' => 'Produk Multi UOM Tampil',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 1,
        ]);

        $product->uomConversions()->create([
            'uom_id' => $sak->id,
            'conversion_factor' => 50,
        ]);

        $inDoc = 'IN-CUSTOM-DOC-'.uniqid();
        $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => $inDoc,
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $sak->id, 'qty' => 2, 'unit_price' => 100000],
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 10, 'unit_price' => 2000],
            ],
        ])->assertRedirect(route('stock-ins.index'));

        $this->actingAs($this->user)
            ->get(route('stock-ins.index'))
            ->assertStatus(200)
            ->assertSee($inDoc)
            ->assertSee('SAK')
            ->assertSee('KG');

        $outDoc = 'OUT-CUSTOM-DOC-'.uniqid();
        $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => $outDoc,
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Uji tampilan multi UOM',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $sak->id, 'qty' => 1],
                ['product_id' => $product->id, 'uom_id' => $kg->id, 'qty' => 5],
            ],
        ])->assertRedirect(route('stock-outs.index'));

        $this->actingAs($this->user)
            ->get(route('stock-outs.index'))
            ->assertStatus(200)
            ->assertSee($outDoc)
            ->assertSee('SAK')
            ->assertSee('KG');

        $this->actingAs($this->user)
            ->get(route('stock-ins.index', [
                'start_date' => '2026-11-20',
                'end_date' => '2026-11-01',
            ]))
            ->assertStatus(200)
            ->assertSee('Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');

        $this->actingAs($this->user)
            ->get(route('stock-outs.index', [
                'start_date' => 'invalid-date',
            ]))
            ->assertStatus(200)
            ->assertSee('Format tanggal filter tidak valid.');
    }
}
