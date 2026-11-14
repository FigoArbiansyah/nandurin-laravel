<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\StockOutDetail;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalBlocks = Block::count();
        $totalAreaHa = Block::sum('area_ha') ?? 0;

        // Total valuasi nilai aset persediaan di gudang (real)
        $totalInventoryValue = Product::all()->sum(function ($product) {
            return (float) $product->current_stock * (float) $product->cost_price;
        });

        // Total biaya pemakaian bahan ke lahan bulan ini vs bulan lalu (real)
        $now = now();
        $lastMonth = $now->copy()->subMonth();

        $totalStockOutCostThisMonth = (float) StockOut::whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->sum('total_cost');

        $totalStockOutCostLastMonth = (float) StockOut::whereMonth('date', $lastMonth->month)
            ->whereYear('date', $lastMonth->year)
            ->sum('total_cost');

        $stockOutCostDeltaPct = $totalStockOutCostLastMonth > 0
            ? (($totalStockOutCostThisMonth - $totalStockOutCostLastMonth) / $totalStockOutCostLastMonth) * 100
            : null;

        // Total pembelian (Stok Masuk) bulan ini (real)
        $totalStockInAmountThisMonth = (float) StockIn::whereMonth('date', $now->month)
            ->whereYear('date', $now->year)
            ->sum('total_amount');

        // Tren 6 bulan terakhir (real data dari DB)
        $monthlyTrends = collect();
        for ($i = 5; $i >= 0; $i--) {
            $targetDate = $now->copy()->subMonths($i);
            $inSum = (float) StockIn::whereMonth('date', $targetDate->month)
                ->whereYear('date', $targetDate->year)
                ->sum('total_amount');
            $outSum = (float) StockOut::whereMonth('date', $targetDate->month)
                ->whereYear('date', $targetDate->year)
                ->sum('total_cost');

            $monthlyTrends->push([
                'label' => $targetDate->translatedFormat('M'),
                'full_label' => $targetDate->translatedFormat('F Y'),
                'stock_in' => $inSum,
                'stock_out' => $outSum,
            ]);
        }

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

        // Sebaran Nilai Persediaan per Kategori (dengan persentase real)
        $categoryBreakdown = ProductCategory::with('products')->get()->map(function ($cat) use ($totalInventoryValue) {
            $totalVal = (float) $cat->products->sum(function ($p) {
                return (float) $p->current_stock * (float) $p->cost_price;
            });
            $pct = $totalInventoryValue > 0 ? ($totalVal / $totalInventoryValue) * 100 : 0;

            return [
                'name' => $cat->name,
                'total_val' => $totalVal,
                'count' => $cat->products->count(),
                'pct' => round($pct, 1),
            ];
        })->sortByDesc('total_val')->values();

        // Produk dengan serapan biaya/pemakaian tertinggi (real dari StockOutDetail), fallback ke nilai aset tertinggi
        $topUsedProductId = StockOutDetail::select('product_id', DB::raw('SUM(subtotal_cost) as total_used_cost'))
            ->groupBy('product_id')
            ->orderByDesc('total_used_cost')
            ->value('product_id');

        $featuredProduct = $topUsedProductId
            ? Product::with(['category', 'uom'])->find($topUsedProductId)
            : Product::with(['category', 'uom'])->orderByDesc(DB::raw('current_stock * cost_price'))->first();

        $featuredProductUsedCost = $topUsedProductId
            ? (float) StockOutDetail::where('product_id', $topUsedProductId)->sum('subtotal_cost')
            : 0;

        $featuredProductUsedQty = $topUsedProductId
            ? (float) StockOutDetail::where('product_id', $topUsedProductId)->sum('qty')
            : 0;

        return view('pages.dashboard.index', compact(
            'totalProducts',
            'totalSuppliers',
            'totalBlocks',
            'totalAreaHa',
            'totalInventoryValue',
            'totalStockOutCostThisMonth',
            'totalStockOutCostLastMonth',
            'stockOutCostDeltaPct',
            'totalStockInAmountThisMonth',
            'monthlyTrends',
            'lowStockProducts',
            'totalLowStockCount',
            'recentStockIns',
            'recentStockOuts',
            'categoryBreakdown',
            'featuredProduct',
            'featuredProductUsedCost',
            'featuredProductUsedQty'
        ));
    }
}
