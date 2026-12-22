<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->lowStock()->with('category')->orderBy('stock_quantity')->paginate(15);
        return view('notifications.index', compact('products'));
    }
}
