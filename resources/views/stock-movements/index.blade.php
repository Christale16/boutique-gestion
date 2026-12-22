@extends('layouts.app')
@section('title', 'Mouvements de stock')
@section('crumb', 'Mouvements')
@section('content')
<div class="page-heading"><div><div class="eyebrow">TRAÇABILITÉ DU STOCK</div><h1>Mouvements de stock</h1><p>Historique des entrées initiales, ventes et corrections manuelles.</p></div></div>
<div class="table-card"><div class="table-scroll"><table><thead><tr><th>Date</th><th>Produit</th><th>Type</th><th>Variation</th><th>Stock après mouvement</th><th>Note</th></tr></thead><tbody>
@forelse($movements as $movement)<tr><td>{{ $movement->created_at->format('d/m/Y H:i') }}</td><td><div class="product-name">{{ $movement->product->name }}</div><div class="product-ref">{{ $movement->product->reference }}</div></td><td>{{ match($movement->type) {'initial' => 'Stock initial', 'sale' => 'Vente', 'adjustment' => 'Correction', default => $movement->type} }}</td><td class="movement-type {{ $movement->quantity_change < 0 ? 'movement-minus' : 'movement-plus' }}">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</td><td>{{ $movement->quantity_after }}</td><td>{{ $movement->note ?: '—' }}</td></tr>@empty<tr><td colspan="6"><div class="empty-state"><strong>Aucun mouvement</strong>Les changements de stock apparaîtront ici.</div></td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $movements->links() }}</div></div>
@endsection
