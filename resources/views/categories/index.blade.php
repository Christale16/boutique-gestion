@extends('layouts.app')
@section('title', 'Catégories')
@section('crumb', 'Catégories')
@section('content')
<div class="page-heading"><div><div class="eyebrow">ORGANISATION DU CATALOGUE</div><h1>Catégories</h1><p>Classez vos produits pour retrouver rapidement votre stock.</p></div></div>
<div class="category-layout">
    <section class="panel"><div class="panel-head"><div><h2>Nouvelle catégorie</h2><p>Ajoutez un groupe de produits.</p></div></div><div class="panel-body"><form method="POST" action="{{ route('categories.store') }}" class="form-grid">@csrf<div class="field full"><label for="name">Nom de la catégorie *</label><input class="field-input" id="name" name="name" required value="{{ old('name') }}" placeholder="Ex. Boissons"></div><div class="field full"><label for="description">Description</label><textarea class="field-textarea" id="description" name="description" placeholder="Description facultative">{{ old('description') }}</textarea></div><div class="field full"><button class="btn btn-primary" type="submit">＋ Ajouter la catégorie</button></div></form></div></section>
    <section class="panel"><div class="panel-head"><div><h2>Catégories enregistrées</h2><p>{{ $categories->count() }} catégorie(s)</p></div></div><div class="panel-body"><div class="category-list">
    @forelse($categories as $category)
        <div class="category-item"><div style="flex:1;min-width:160px"><form method="POST" action="{{ route('categories.update', $category) }}" class="inline-form">@csrf @method('PUT')<input class="field-input" style="max-width:250px" name="name" value="{{ $category->name }}" required><button class="btn btn-secondary btn-sm" type="submit">Enregistrer</button></form><small>{{ $category->products_count }} produit(s) · {{ $category->description ?: 'Sans description' }}</small></div><form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit" {{ $category->products_count ? 'disabled title=Cette catégorie contient des produits' : '' }}>Supprimer</button></form></div>
    @empty<div class="empty-state"><strong>Aucune catégorie</strong>Créez une catégorie pour organiser vos produits.</div>@endforelse
    </div></div></section>
</div>
@endsection
