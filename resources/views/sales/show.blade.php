@extends('layouts.app')
@section('title', 'Détail de la vente')
@section('crumb')<a href="{{ route('sales.index') }}">Ventes</a> <span>/</span> {{ $sale->reference }}@endsection
@section('content')
<div class="page-heading"><div><div class="eyebrow">DÉTAIL DE LA TRANSACTION</div><h1>{{ $sale->reference }}</h1><p>Enregistrée le {{ $sale->created_at->format('d/m/Y à H:i') }}</p></div><a class="btn btn-secondary" href="{{ route('sales.index') }}">← Retour aux ventes</a></div>
<div class="table-card"><div class="table-scroll"><table><thead><tr><th>Produit</th><th>Référence</th><th>Quantité</th><th>Prix unitaire</th><th>Total ligne</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td class="product-name">{{ $item->product->name }}</td><td>{{ $item->product->reference }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float)$item->unit_price, 2, ',', ' ') }} €</td><td><strong>{{ number_format((float)$item->line_total, 2, ',', ' ') }} €</strong></td></tr>@endforeach</tbody></table></div><div class="panel-body" style="display:flex;justify-content:space-between;align-items:center"><span style="color:var(--muted)">{{ $sale->note ?: 'Aucune note' }}</span><strong style="font:800 22px Manrope,sans-serif">Total : {{ number_format((float)$sale->total, 2, ',', ' ') }} €</strong></div></div>
@endsection
