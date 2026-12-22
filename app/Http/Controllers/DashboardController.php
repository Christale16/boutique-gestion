<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $lowStock = Product::query()->lowStock()->with('category')->orderBy('stock_quantity')->limit(8)->get();

        return view('dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'lowStockCount' => Product::query()->lowStock()->count(),
            'inventoryValue' => Product::query()->selectRaw('COALESCE(SUM(stock_quantity * purchase_price), 0) as value')->value('value'),
            'todaySales' => Sale::whereDate('created_at', today())->sum('total'),
            'todaySaleCount' => Sale::whereDate('created_at', today())->count(),
            'lowStock' => $lowStock,
            'recentSales' => Sale::latest()->limit(6)->get(),
        ]);
    }
}
