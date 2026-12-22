<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · {{ config('app.name', 'Gestion Boutique') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#2855d9">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><img class="brand-logo" src="{{ asset('images/logo.svg') }}" alt="Logo Boutique"><span><strong>Boutique</strong><small>GESTION DE STOCK</small></span></a>
        <div class="nav-caption">MENU PRINCIPAL</div>
        <nav class="main-nav">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-ico">⌂</span>Vue d’ensemble</a>
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><span class="nav-ico">▤</span>Produits</a>
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><span class="nav-ico">▦</span>Catégories</a>
            <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}"><span class="nav-ico">↗</span>Ventes</a>
            <a class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}"><span class="nav-ico">⇄</span>Mouvements</a>
            <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}"><span class="nav-ico">◉</span>Notifications @if(($lowStockCount ?? 0) > 0)<span class="nav-badge">{{ $lowStockCount }}</span>@endif</a>
        </nav>
        <div class="sidebar-bottom"><div class="store-card"><span class="store-dot"></span><div><strong>Votre boutique</strong><small>Gestion locale</small></div></div><p class="sidebar-foot">© {{ date('Y') }} · Gestion Boutique</p></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div class="crumb">Gestion <span>/</span> @yield('crumb', 'Vue d’ensemble')</div><div class="topbar-right"><span class="today">{{ now()->translatedFormat('l j F Y') }}</span><a class="top-alert" href="{{ route('notifications.index') }}" aria-label="Notifications">◉ @if(($lowStockCount ?? 0) > 0)<span>{{ $lowStockCount }}</span>@endif</a><div class="avatar">GB</div></div></header>
        <div class="page-wrap">
            @if(session('success'))<div class="flash flash-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash flash-error">{{ session('error') }}</div>@endif
            @if(isset($errors) && $errors->any())<div class="flash flash-error"><strong>Vérifiez les informations saisies.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
