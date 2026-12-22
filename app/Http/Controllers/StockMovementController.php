<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(): View
    {
        return view('stock-movements.index', [
            'movements' => StockMovement::with('product')->latest()->paginate(20),
        ]);
    }
}
