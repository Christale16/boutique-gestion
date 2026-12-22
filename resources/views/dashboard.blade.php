@extends('layouts.app')
@section('title', 'Vue d’ensemble')
@section('crumb', 'Vue d’ensemble')
@section('content')
<div class="page-heading"><div><div class="eyebrow">APERÇU DE L’ACTIVITÉ</div><h1>Bonjour, bienvenue dans votre boutique</h1><p>Voici le résumé de votre stock et de vos ventes.</p></div><a class="btn btn-primary" href="{{ route('sales.create') }}">＋ Nouvelle vente</a></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-top">Produits au catalogue <span class="stat-icon">▤</span></div><div class="stat-value">{{ number_format($productCount, 0, ',', ' ') }}</div><div class="stat-note">Références actives</div></div>
    <div class="stat-card"><div class="stat-top">Valeur du stock <span class="stat-icon green">◈</span></div><div class="stat-value">{{ number_format((float)$inventoryValue, 2, ',', ' ') }} €</div><div class="stat-note">Calculée au prix d’achat</div></div>
    <div class="stat-card"><div class="stat-top">Ventes du jour <span class="stat-icon gold">↗</span></div><div class="stat-value">{{ number_format((float)$todaySales, 2, ',', ' ') }} €</div><div class="stat-note">{{ $todaySaleCount }} vente(s) enregistrée(s)</div></div>
    <div class="stat-card"><div class="stat-top">Stock bas <span class="stat-icon red">!</span></div><div class="stat-value" style="color:{{ $lowStock->count() ? 'var(--red)' : 'var(--ink)' }}">{{ number_format($lowStockCount, 0, ',', ' ') }}</div><div class="stat-note">Au seuil ou sous le seuil</div></div>
</div>
<div class="dashboard-grid">
    <section class="panel"><div class="panel-head"><div><h2>Produits à réapprovisionner</h2><p>Les produits sous le seuil apparaissent en rouge.</p></div><a class="text-link" href="{{ route('notifications.index') }}">Voir les alertes →</a></div>
        <div class="panel-body">
            @forelse($lowStock as $product)
                <div class="alert-row"><span class="alert-mark">!</span><div><div class="alert-title">{{ $product->name }}</div><div class="alert-detail">{{ $product->reference }} · {{ $product->category->name }} · seuil {{ $product->low_stock_threshold }}</div></div><div class="alert-qty">{{ $product->stock_quantity }} en stock</div></div>
            @empty
                <div class="empty-state"><strong>Tout va bien</strong>Aucun produit n’a atteint son seuil d’alerte.</div>
            @endforelse
        </div>
    </section>
    <section class="panel"><div class="panel-head"><div><h2>Ventes récentes</h2><p>Dernières transactions enregistrées</p></div><a class="text-link" href="{{ route('sales.index') }}">Tout voir →</a></div>
        <div class="panel-body">
            @forelse($recentSales as $sale)
                <a class="sale-row" href="{{ route('sales.show', $sale) }}"><div><div class="sale-ref">{{ $sale->reference }}</div><div class="sale-date">{{ $sale->created_at->format('d/m/Y à H:i') }}</div></div><div class="sale-total">{{ number_format((float)$sale->total, 2, ',', ' ') }} €</div></a>
            @empty
                <div class="empty-state"><strong>Pas encore de vente</strong>Vos ventes enregistrées apparaîtront ici.</div>
            @endforelse
        </div>
    </section>
</div>
<div class="panel" style="margin-top:16px"><div class="panel-head"><div><h2>Démarrage rapide</h2><p>Configurez le catalogue avant d’enregistrer votre première vente.</p></div></div><div class="panel-body" style="display:flex;gap:9px;flex-wrap:wrap"><a class="btn btn-secondary" href="{{ route('products.create') }}">＋ Ajouter un produit</a><a class="btn btn-secondary" href="{{ route('categories.index') }}">▦ Gérer les catégories</a><a class="btn btn-secondary" href="{{ route('products.index') }}">▤ Consulter le stock</a></div></div>
@endsection
