<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::query();

        return view('dashboard', [
            'stats' => [
                'products' => $products->count(),
                'activeProducts' => (clone $products)->where('status', true)->count(),
                'lowStock' => Product::query()->whereColumn('stock', '<=', 'minimum_stock')->count(),
                'stockValue' => Product::query()->sum(DB::raw('stock * purchase_price')),
                'salesToday' => Sale::query()->whereDate('sale_date', now()->toDateString())->sum('total'),
            ],
            'lowStockProducts' => Product::query()
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->orderBy('stock')
                ->limit(5)
                ->get(),
            'recentMovements' => StockMovement::query()
                ->with('product')
                ->latest('movement_date')
                ->limit(8)
                ->get(),
            'recentSales' => Sale::query()
                ->with(['items.product', 'user'])
                ->latest('sale_date')
                ->limit(5)
                ->get(),
        ]);
    }
}
