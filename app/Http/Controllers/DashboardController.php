<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Product;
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

        return view('pages.dashboard.index', compact(
            'totalProducts',
            'totalSuppliers',
            'totalBlocks',
            'totalAreaHa',
            'lowStockProducts',
            'totalLowStockCount',
            'recentStockIns',
            'recentStockOuts'
        ));
    }
}
