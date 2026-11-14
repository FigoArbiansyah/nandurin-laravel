<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MultiUomConversionTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    public function test_product_can_be_created_and_updated_with_uom_conversions(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $sak = UnitOfMeasure::where('code', 'SAK')->firstOrFail();
        $gr = UnitOfMeasure::where('code', 'GR')->firstOrFail();

        $sku = 'TEST-UOM-'.uniqid();

        $response = $this->actingAs($this->user)->post(route('products.store'), [
            'sku' => $sku,
            'name' => 'Pupuk Multi Satuan',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 100,
            'min_stock' => 10,
            'cost_price' => 3000,
            'uom_conversions' => [
                ['uom_id' => $sak->id, 'conversion_factor' => 50],
            ],
        ]);

        $response->assertRedirect(route('products.index'));

        $product = Product::where('sku', $sku)->firstOrFail();
        $this->assertCount(1, $product->uomConversions);
        $this->assertEquals(50.0, (float) $product->uomConversions->first()->conversion_factor);

        $this->actingAs($this->user)
            ->get(route('products.edit', $product))
            ->assertStatus(200)
            ->assertSee('Satuan Alternatif & Konversi', false);

        // Update conversions
        $updateResponse = $this->actingAs($this->user)->put(route('products.update', $product), [
            'sku' => $sku,
            'name' => 'Pupuk Multi Satuan Updated',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 100,
            'min_stock' => 10,
            'cost_price' => 3000,
            'uom_conversions' => [
                ['uom_id' => $sak->id, 'conversion_factor' => 50],
                ['uom_id' => $gr->id, 'conversion_factor' => 0.001],
            ],
        ]);

        $updateResponse->assertRedirect(route('products.index'));
        $product->refresh();
        $this->assertCount(2, $product->uomConversions);
    }

    public function test_product_rejects_duplicate_or_same_as_base_uom_conversions(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $sak = UnitOfMeasure::where('code', 'SAK')->firstOrFail();

        $response = $this->actingAs($this->user)->post(route('products.store'), [
            'sku' => 'TEST-INV-'.uniqid(),
            'name' => 'Produk Validasi Gagal',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 0,
            'min_stock' => 0,
            'uom_conversions' => [
                ['uom_id' => $kg->id, 'conversion_factor' => 1],
                ['uom_id' => $sak->id, 'conversion_factor' => 50],
                ['uom_id' => $sak->id, 'conversion_factor' => 40],
            ],
        ]);

        $response->assertSessionHasErrors([
            'uom_conversions.0.uom_id',
            'uom_conversions.1.uom_id',
            'uom_conversions.2.uom_id',
        ]);
    }

    public function test_stock_in_with_alternative_uom_converts_stock_wma_and_rollbacks_correctly(): void
    {
        $category = ProductCategory::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $sak = UnitOfMeasure::where('code', 'SAK')->firstOrFail();

        // Stok awal: 100 KG @ Rp 3.000/KG (nilai = Rp 300.000)
        $product = Product::create([
            'sku' => 'TEST-IN-UOM-'.uniqid(),
            'name' => 'Pupuk Uji Multi-UOM',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 100,
            'min_stock' => 20,
            'cost_price' => 3000,
            'last_purchase_price' => 3000,
        ]);

        $product->uomConversions()->create([
            'uom_id' => $sak->id,
            'conversion_factor' => 50,
        ]);

        // Beli 2 SAK @ Rp 200.000/SAK (= 100 KG @ Rp 4.000/KG, subtotal = Rp 400.000)
        // WMA baru = (300.000 + 400.000) / (100 + 100) = Rp 3.500/KG
        $docNo = 'IN-UOM-'.uniqid();
        $response = $this->actingAs($this->user)->post(route('stock-ins.store'), [
            'doc_no' => $docNo,
            'supplier_id' => $supplier->id,
            'date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $product->id,
                    'uom_id' => $sak->id,
                    'qty' => 2,
                    'unit_price' => 200000,
                ],
            ],
        ]);

        $response->assertRedirect(route('stock-ins.index'));

        $product->refresh();
        $this->assertEquals(200.0, (float) $product->current_stock);
        $this->assertEquals(3500.0, (float) $product->cost_price);
        $this->assertEquals(4000.0, (float) $product->last_purchase_price);

        $stockIn = StockIn::where('doc_no', $docNo)->firstOrFail();
        $detail = $stockIn->details()->firstOrFail();
        $this->assertEquals($sak->id, $detail->uom_id);
        $this->assertEquals(2.0, (float) $detail->qty);
        $this->assertEquals(50.0, (float) $detail->conversion_factor);
        $this->assertEquals(100.0, (float) $detail->base_qty);

        // Pastikan halaman show menampilkan satuan transaksi dan ekuivalen satuan dasar
        $this->actingAs($this->user)
            ->get(route('stock-ins.show', $stockIn))
            ->assertStatus(200)
            ->assertSee('SAK')
            ->assertSee('100,00 KG');

        // Base UOM tidak boleh diubah karena sudah ada transaksi
        $editBaseResponse = $this->actingAs($this->user)->put(route('products.update', $product), [
            'sku' => $product->sku,
            'name' => $product->name,
            'category_id' => $product->category_id,
            'uom_id' => $sak->id,
            'current_stock' => $product->current_stock,
            'min_stock' => $product->min_stock,
        ]);
        $editBaseResponse->assertSessionHasErrors('uom_id');

        // Hapus transaksi -> rollback 100 KG (bukan 2)
        $this->actingAs($this->user)->delete(route('stock-ins.destroy', $stockIn));
        $product->refresh();
        $this->assertEquals(100.0, (float) $product->current_stock);
    }

    public function test_stock_out_with_alternative_uom_validates_deducts_and_rollbacks_correctly(): void
    {
        $category = ProductCategory::firstOrFail();
        $block = Block::firstOrFail();
        $ltr = UnitOfMeasure::where('code', 'LTR')->firstOrFail();
        $ml = UnitOfMeasure::where('code', 'ML')->firstOrFail();

        // Stok awal: 2 LTR @ Rp 100.000/LTR
        $product = Product::create([
            'sku' => 'TEST-OUT-UOM-'.uniqid(),
            'name' => 'Pestisida Uji Multi-UOM',
            'category_id' => $category->id,
            'uom_id' => $ltr->id,
            'current_stock' => 2,
            'min_stock' => 1,
            'cost_price' => 100000,
            'last_purchase_price' => 100000,
        ]);

        $product->uomConversions()->create([
            'uom_id' => $ml->id,
            'conversion_factor' => 0.001, // 1 ML = 0.001 LTR
        ]);

        // Gagal jika total konversi melebihi 2 LTR (1 LTR + 1500 ML = 2.5 LTR)
        $overResponse = $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => 'OUT-OVER-'.uniqid(),
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Uji batas stok',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $ltr->id, 'qty' => 1],
                ['product_id' => $product->id, 'uom_id' => $ml->id, 'qty' => 1500],
            ],
        ]);
        $overResponse->assertSessionHasErrors('items');
        $this->assertEquals(2.0, (float) $product->fresh()->current_stock);

        // Berhasil mengeluarkan 500 ML (= 0.5 LTR, biaya = Rp 50.000)
        $docNo = 'OUT-UOM-'.uniqid();
        $okResponse = $this->actingAs($this->user)->post(route('stock-outs.store'), [
            'doc_no' => $docNo,
            'block_id' => $block->id,
            'date' => now()->toDateString(),
            'purpose' => 'Penyemprotan gulma',
            'items' => [
                ['product_id' => $product->id, 'uom_id' => $ml->id, 'qty' => 500],
            ],
        ]);
        $okResponse->assertRedirect(route('stock-outs.index'));

        $product->refresh();
        $this->assertEquals(1.5, (float) $product->current_stock);

        $stockOut = StockOut::where('doc_no', $docNo)->firstOrFail();
        $detail = $stockOut->details()->firstOrFail();
        $this->assertEquals($ml->id, $detail->uom_id);
        $this->assertEquals(500.0, (float) $detail->qty);
        $this->assertEquals(0.5, (float) $detail->base_qty);
        $this->assertEquals(100.0, (float) $detail->unit_cost);
        $this->assertEquals(50000.0, (float) $detail->subtotal_cost);
        $this->assertEquals(50000.0, (float) $stockOut->total_cost);

        $this->actingAs($this->user)
            ->get(route('stock-outs.show', $stockOut))
            ->assertStatus(200)
            ->assertSee('ML')
            ->assertSee('0,50 LTR');

        // Hapus transaksi -> kembalikan 0.5 LTR
        $this->actingAs($this->user)->delete(route('stock-outs.destroy', $stockOut));
        $this->assertEquals(2.0, (float) $product->fresh()->current_stock);
    }

    public function test_uom_cannot_be_deleted_when_used_in_product_conversions(): void
    {
        $category = ProductCategory::firstOrFail();
        $kg = UnitOfMeasure::where('code', 'KG')->firstOrFail();
        $tempUom = UnitOfMeasure::create(['code' => 'T'.random_int(10, 99), 'name' => 'Satuan Uji']);

        $product = Product::create([
            'sku' => 'TEST-DEL-UOM-'.uniqid(),
            'name' => 'Produk Kunci UOM',
            'category_id' => $category->id,
            'uom_id' => $kg->id,
            'current_stock' => 10,
            'min_stock' => 1,
        ]);

        $product->uomConversions()->create([
            'uom_id' => $tempUom->id,
            'conversion_factor' => 10,
        ]);

        $response = $this->actingAs($this->user)->delete(route('units-of-measure.destroy', $tempUom));
        $response->assertRedirect(route('units-of-measure.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('units_of_measure', ['id' => $tempUom->id]);
    }
}
