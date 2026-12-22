@extends('layouts.app')
@section('title', 'Produits')
@section('crumb', 'Produits')
@section('content')
<div class="page-heading"><div><div class="eyebrow">CATALOGUE ET INVENTAIRE</div><h1>Produits</h1><p>Consultez les quantités et les seuils de réapprovisionnement.</p></div><a class="btn btn-primary" href="{{ route('products.create') }}">＋ Ajouter un produit</a></div>
<div class="table-card">
    <form class="table-toolbar" method="GET" action="{{ route('products.index') }}"><div class="toolbar-left"><input class="search-input" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit ou une référence…"><select class="select-input" name="category"><option value="">Toutes les catégories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)request('category') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select><button class="btn btn-secondary btn-sm" type="submit">Filtrer</button></div><div class="toolbar-right"><span class="field-help">{{ $products->total() }} produit(s)</span></div></form>
    <div class="table-scroll"><table><thead><tr><th>Produit</th><th>Catégorie</th><th>Prix de vente</th><th>Quantité</th><th>Seuil d’alerte</th><th>État</th><th>Actions</th></tr></thead><tbody>
    @forelse($products as $product)
        <tr class="{{ $product->isLowStock() ? 'low-row' : '' }}"><td><div class="product-name">{{ $product->name }}</div><div class="product-ref">{{ $product->reference }}</div></td><td><span class="category-pill">{{ $product->category->name }}</span></td><td>{{ number_format((float)$product->sale_price, 2, ',', ' ') }} €</td><td><div class="stock-wrap"><span class="stock-cell">{{ $product->stock_quantity }}</span><span class="stock-meter"><i style="width:{{ min(100, $product->stock_quantity * 10) }}%"></i></span></div></td><td>{{ $product->low_stock_threshold }} unités</td><td>@if($product->isLowStock())<span class="badge badge-red">Stock bas</span>@else<span class="badge badge-green">Disponible</span>@endif</td><td><div class="action-links"><a class="action-link" href="{{ route('products.edit', $product) }}">Modifier</a><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="action-link" style="border:0;background:none;cursor:pointer;color:#b33740" type="submit">Supprimer</button></form></div></td></tr>
    @empty<tr><td colspan="7"><div class="empty-state"><strong>Aucun produit trouvé</strong>Ajoutez un produit ou modifiez vos filtres.</div></td></tr>@endforelse
    </tbody></table></div><div class="pagination-wrap">{{ $products->links() }}</div>
</div>
@endsection
