@extends('layouts.app')
@section('title', 'Notifications')
@section('crumb', 'Notifications')
@section('content')
<div class="page-heading"><div><div class="eyebrow">SURVEILLANCE DU STOCK</div><h1>Notifications de stock bas</h1><p>Produits dont la quantité est au seuil ou en dessous de leur seuil d’alerte.</p></div><span class="badge badge-red" style="font-size:12px;padding:8px 12px">{{ $products->total() }} alerte(s)</span></div>
<div class="flash flash-error"><strong>Réapprovisionnement conseillé.</strong> Ces produits restent également signalés en rouge dans la liste des produits jusqu’à ce que leur stock dépasse le seuil défini.</div>
<div class="table-card"><div class="table-toolbar"><div class="toolbar-left"><span style="font-weight:700;color:#3e4c63">Produits à surveiller</span></div><div class="toolbar-right"><a class="btn btn-secondary btn-sm" href="{{ route('products.index') }}">Voir tout l’inventaire</a></div></div>
<div class="table-scroll"><table><thead><tr><th>Produit</th><th>Catégorie</th><th>Stock actuel</th><th>Seuil défini</th><th>À commander pour atteindre le seuil</th><th>Action</th></tr></thead><tbody>
@forelse($products as $product)
<tr class="low-row"><td><div class="product-name">{{ $product->name }}</div><div class="product-ref">{{ $product->reference }}</div></td><td>{{ $product->category->name }}</td><td><span class="stock-cell">{{ $product->stock_quantity }} unité(s)</span></td><td>{{ $product->low_stock_threshold }}</td><td><strong style="color:var(--red)">{{ max(0, $product->low_stock_threshold + 1 - $product->stock_quantity) }}</strong> unité(s) minimum</td><td><a class="action-link" href="{{ route('products.edit', $product) }}">Mettre à jour le stock →</a></td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><strong>Aucune alerte de stock</strong>Tous vos produits sont au-dessus de leur seuil.</div></td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $products->links() }}</div></div>
@endsection
