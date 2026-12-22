<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->string('q').'%')
                    ->orWhere('reference', 'like', '%'.$request->string('q').'%');
            }))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->orderByRaw('stock_quantity <= low_stock_threshold DESC')
            ->orderBy('name')
            ->paginate(12)->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('products.form', ['product' => new Product(['low_stock_threshold' => 5]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        DB::transaction(function () use ($data) {
            $product = Product::create($data);
            if ($product->stock_quantity > 0) {
                $product->stockMovements()->create([
                    'type' => 'initial', 'quantity_change' => $product->stock_quantity,
                    'quantity_after' => $product->stock_quantity, 'note' => 'Stock initial',
                ]);
            }
        });

        return to_route('products.index')->with('success', 'Produit ajouté au catalogue.');
    }

    public function edit(Product $product): View
    {
        return view('products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);
        DB::transaction(function () use ($data, $product) {
            $before = $product->stock_quantity;
            $product->update($data);
            $difference = $product->stock_quantity - $before;
            if ($difference !== 0) {
                $product->stockMovements()->create([
                    'type' => 'adjustment', 'quantity_change' => $difference,
                    'quantity_after' => $product->stock_quantity, 'note' => 'Correction manuelle du stock',
                ]);
            }
        });

        return to_route('products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->saleItems()->exists() || $product->stockMovements()->exists()) {
            return back()->with('error', 'Ce produit possède un historique. Modifiez son stock à zéro au lieu de le supprimer.');
        }
        $product->delete();

        return to_route('products.index')->with('success', 'Produit supprimé.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'reference' => ['required', 'string', 'max:80', Rule::unique('products', 'reference')->ignore($product?->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'category_id' => 'catégorie', 'stock_quantity' => 'quantité en stock',
            'low_stock_threshold' => 'seuil d’alerte', 'purchase_price' => 'prix d’achat', 'sale_price' => 'prix de vente',
        ]);
    }
}
