<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Admin') — FashionStore</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
</head>
<body class="font-body bg-gray-50 text-gray-900 antialiased">

<div class="flex min-h-screen">

    {{-- ══ Sidebar ══ --}}
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col shrink-0 fixed top-0 left-0 h-full z-30">
        {{-- Logo --}}
        <div class="px-5 py-5 border-b border-gray-100">
            <a href="{{ route('shop.home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-dark-DEFAULT rounded-xl flex items-center justify-center">
                    <span class="font-display font-bold text-gold text-base">F</span>
                </div>
                <div>
                    <p class="font-display font-bold text-base text-gray-900 leading-tight">FashionStore</p>
                    <p class="text-xs text-gray-400">Administration</p>
                </div>
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Menu</p>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*')?'active':'' }}">
                <i data-lucide="package" class="w-4 h-4 shrink-0"></i> Produits
            </a>
            <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*')?'active':'' }}">
                <i data-lucide="shopping-cart" class="w-4 h-4 shrink-0"></i> Commandes
            </a>
            <a href="{{ route('admin.customers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.customers.*')?'active':'' }}">
                <i data-lucide="users" class="w-4 h-4 shrink-0"></i> Clients
            </a>
            <div class="pt-3 mt-3 border-t border-gray-100">
                <p class="px-3 text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Autre</p>
                <a href="{{ route('shop.home') }}" class="admin-nav-link">
                    <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i> Voir la boutique
                </a>
            </div>
        </nav>

        {{-- User --}}
        <div class="px-4 py-4 border-t border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gold/15 rounded-xl flex items-center justify-center shrink-0">
                    <span class="text-sm font-bold text-gold-dark">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">Administrateur</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Déconnexion">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ══ Main ══ --}}
    <div class="flex-1 ml-64">
        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between sticky top-0 z-20">
            <div>
                <h1 class="font-semibold text-gray-900">@yield('page-title','Dashboard')</h1>
                <p class="text-xs text-gray-400 mt-0.5">@yield('page-subtitle',date('l d F Y'))</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('page-actions')
            </div>
        </header>

        {{-- Flash --}}
        @if(session('success') || session('error'))
        <div class="px-6 pt-4">
            <div class="flex items-center gap-3 px-5 py-3.5 rounded-2xl text-sm
                {{ session('success') ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800' }}">
                <i data-lucide="{{ session('success')?'check-circle':'alert-circle' }}" class="w-4 h-4 shrink-0"></i>
                <span>{{ session('success') ?? session('error') }}</span>
            </div>
        </div>
        @endif

        {{-- Content --}}
        <main class="p-6">
            @yield('content')
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded',()=>{ if(window.lucide) lucide.createIcons() });
</script>
@stack('scripts')
</body>
</html>
