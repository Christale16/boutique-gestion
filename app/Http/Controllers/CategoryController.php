<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', ['categories' => Category::withCount('products')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120', 'unique:categories,name'], 'description' => ['nullable', 'string', 'max:500']]);
        Category::create($data);
        return to_route('categories.index')->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120', 'unique:categories,name,'.$category->id], 'description' => ['nullable', 'string', 'max:500']]);
        $category->update($data);
        return to_route('categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Cette catégorie contient encore des produits.');
        }
        $category->delete();
        return to_route('categories.index')->with('success', 'Catégorie supprimée.');
    }
}
