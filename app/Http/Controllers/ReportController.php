<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $start = $request->input('start_date', now()->startOfMonth()->toDateString());
        $end = $request->input('end_date', now()->toDateString());

        $salesQuery = Sale::query()->whereBetween(DB::raw('date(sale_date)'), [$start, $end]);
        $movementsQuery = StockMovement::query()->whereBetween(DB::raw('date(movement_date)'), [$start, $end]);

        return view('reports.index', [
            'filters' => compact('start', 'end'),
            'summary' => [
                'salesCount' => (clone $salesQuery)->count(),
                'salesTotal' => (clone $salesQuery)->sum('total'),
                'discountTotal' => (clone $salesQuery)->sum('discount'),
                'entries' => (clone $movementsQuery)->where('type', 'entrada')->sum('quantity'),
                'outputs' => (clone $movementsQuery)->where('type', 'saida')->sum('quantity'),
                'lowStock' => Product::query()->whereColumn('stock', '<=', 'minimum_stock')->count(),
            ],
            'topProducts' => Product::query()
                ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_quantity'), DB::raw('SUM(sale_items.subtotal) as total_revenue'))
                ->join('sale_items', 'sale_items.product_id', '=', 'products.id')
                ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
                ->whereBetween(DB::raw('date(sales.sale_date)'), [$start, $end])
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('total_quantity')
                ->limit(10)
                ->get(),
            'lowStockProducts' => Product::query()
                ->with('category')
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->orderBy('stock')
                ->limit(10)
                ->get(),
            'recentSales' => Sale::query()
                ->with(['items.product', 'user'])
                ->whereBetween(DB::raw('date(sale_date)'), [$start, $end])
                ->latest('sale_date')
                ->limit(10)
                ->get(),
        ]);
    }
}
