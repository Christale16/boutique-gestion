@extends('layouts.app')
@section('title', 'Ventes')
@section('crumb', 'Ventes')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ENCAISSEMENTS ET HISTORIQUE</div><h1>Ventes</h1><p>Consultez les transactions enregistrées et le chiffre d’affaires.</p></div><a class="btn btn-primary" href="{{ route('sales.create') }}">＋ Enregistrer une vente</a></div>
<div class="table-card"><div class="table-scroll"><table><thead><tr><th>Référence</th><th>Date et heure</th><th>Articles</th><th>Montant</th><th></th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td class="product-name">{{ $sale->reference }}</td><td>{{ $sale->created_at->format('d/m/Y à H:i') }}</td><td>{{ $sale->items_count }}</td><td><strong>{{ number_format((float)$sale->total, 2, ',', ' ') }} €</strong></td><td><a class="action-link" href="{{ route('sales.show', $sale) }}">Détails →</a></td></tr>@empty<tr><td colspan="5"><div class="empty-state"><strong>Aucune vente enregistrée</strong>Enregistrez une vente pour suivre votre activité.</div></td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $sales->links() }}</div></div>
@endsection
