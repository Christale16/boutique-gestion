<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index(): View
    {
        return view('sales.index', ['sales' => Sale::withCount('items')->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('sales.create', ['products' => Product::where('stock_quantity', '>', 0)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $sale = DB::transaction(function () use ($data) {
            $sale = Sale::create([
                'reference' => 'VTE-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(4)),
                'note' => $data['note'] ?? null,
                'total' => 0,
            ]);
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();
                $quantity = (int) $item['quantity'];
                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages(['items' => "Stock insuffisant pour {$product->name} (disponible : {$product->stock_quantity})."]);
                }
                $lineTotal = round((float) $product->sale_price * $quantity, 2);
                $sale->items()->create([
                    'product_id' => $product->id, 'quantity' => $quantity,
                    'unit_price' => $product->sale_price, 'line_total' => $lineTotal,
                ]);
                $product->decrement('stock_quantity', $quantity);
                $product->stockMovements()->create([
                    'type' => 'sale', 'quantity_change' => -$quantity,
                    'quantity_after' => $product->fresh()->stock_quantity, 'note' => 'Vente '.$sale->reference,
                ]);
                $total += $lineTotal;
            }

            $sale->update(['total' => $total]);
            return $sale;
        });

        return to_route('sales.show', $sale)->with('success', 'Vente enregistrée et stock mis à jour.');
    }

    public function show(Sale $sale): View
    {
        return view('sales.show', ['sale' => $sale->load('items.product')]);
    }
}
