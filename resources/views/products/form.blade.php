@extends('layouts.app')
@section('title', $product->exists ? 'Modifier le produit' : 'Ajouter un produit')
@section('crumb')<a href="{{ route('products.index') }}">Produits</a> <span>/</span> {{ $product->exists ? 'Modifier' : 'Ajouter' }}@endsection
@section('content')
<div class="page-heading"><div><div class="eyebrow">CATALOGUE ET INVENTAIRE</div><h1>{{ $product->exists ? 'Modifier le produit' : 'Ajouter un produit' }}</h1><p>Les quantités au seuil ou en dessous déclenchent une alerte rouge.</p></div><a class="btn btn-secondary" href="{{ route('products.index') }}">← Retour aux produits</a></div>
<form class="form-card" method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
    @csrf @if($product->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="field"><label for="name">Nom du produit *</label><input class="field-input" id="name" name="name" required value="{{ old('name', $product->name) }}" placeholder="Ex. Café en grains"></div>
        <div class="field"><label for="reference">Référence / code produit *</label><input class="field-input" id="reference" name="reference" required value="{{ old('reference', $product->reference) }}" placeholder="Ex. CAF-001"></div>
        <div class="field"><label for="category_id">Catégorie *</label><select class="field-select" id="category_id" name="category_id" required><option value="">Choisir une catégorie</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id', $product->category_id) === (string)$category->id)>{{ $category->name }}</option>@endforeach</select>@if($categories->isEmpty())<span class="field-help">Créez d’abord une catégorie dans l’onglet Catégories.</span>@endif</div>
        <div class="field"><label for="stock_quantity">Quantité en stock *</label><input class="field-input" id="stock_quantity" type="number" min="0" step="1" name="stock_quantity" required value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"></div>
        <div class="field"><label for="low_stock_threshold">Seuil d’alerte *</label><input class="field-input" id="low_stock_threshold" type="number" min="0" step="1" name="low_stock_threshold" required value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}"><span class="field-help">Alerte lorsque le stock est égal ou inférieur à ce nombre.</span></div>
        <div class="field"><label for="purchase_price">Prix d’achat (€) *</label><input class="field-input" id="purchase_price" type="number" min="0" step="0.01" name="purchase_price" required value="{{ old('purchase_price', $product->purchase_price ?? '0.00') }}"></div>
        <div class="field"><label for="sale_price">Prix de vente (€) *</label><input class="field-input" id="sale_price" type="number" min="0" step="0.01" name="sale_price" required value="{{ old('sale_price', $product->sale_price ?? '0.00') }}"></div>
        <div class="field full"><label for="description">Description</label><textarea class="field-textarea" id="description" name="description" placeholder="Détails facultatifs sur le produit">{{ old('description', $product->description) }}</textarea></div>
    </div>
    <div class="form-actions"><a class="btn btn-secondary" href="{{ route('products.index') }}">Annuler</a><button class="btn btn-primary" type="submit">{{ $product->exists ? 'Enregistrer les modifications' : 'Créer le produit' }}</button></div>
</form>
@endsection
