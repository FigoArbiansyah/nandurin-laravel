<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalBlocks = Block::count();
        $totalAreaHa = Block::sum('area_ha') ?? 0;

        // Total valuasi nilai aset persediaan di gudang
        $totalInventoryValue = Product::all()->sum(function ($product) {
            return (float) $product->current_stock * (float) $product->cost_price;
        });

        // Total biaya pemakaian bahan ke lahan bulan ini
        $totalStockOutCostThisMonth = StockOut::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('total_cost');

        // Produk dengan stok di bawah atau sama dengan batas minimum
        $lowStockProducts = Product::with(['category', 'uom'])
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderBy('current_stock')
            ->take(5)
            ->get();

        $totalLowStockCount = Product::whereColumn('current_stock', '<=', 'min_stock')->count();

        // 5 Transaksi Stok Masuk Terakhir
        $recentStockIns = StockIn::with(['supplier', 'details'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // 5 Transaksi Stok Keluar Terakhir
        $recentStockOuts = StockOut::with(['block', 'details'])
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        // Sebaran Nilai Persediaan per Kategori
        $categoryBreakdown = ProductCategory::with('products')->get()->map(function ($cat) {
            $totalVal = $cat->products->sum(function ($p) {
                return (float) $p->current_stock * (float) $p->cost_price;
            });
            return [
                'name' => $cat->name,
                'total_val' => $totalVal,
                'count' => $cat->products->count(),
            ];
        })->sortByDesc('total_val')->values();

        // Featured Item (Produk Unggulan / Stok Tertinggi)
        $featuredProduct = Product::with(['category', 'uom'])
            ->orderByDesc('current_stock')
            ->first();

        return view('pages.dashboard.index', compact(
            'totalProducts',
            'totalSuppliers',
            'totalBlocks',
            'totalAreaHa',
            'totalInventoryValue',
            'totalStockOutCostThisMonth',
            'lowStockProducts',
            'totalLowStockCount',
            'recentStockIns',
            'recentStockOuts',
            'categoryBreakdown',
            'featuredProduct'
        ));
    }
}
