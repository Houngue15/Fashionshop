<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FashionStore')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
    @stack('styles')
</head>
<body class="font-body bg-white text-gray-900 antialiased">

{{-- Flash --}}
@if(session('success') || session('error') || session('info'))
<div id="flash" class="fixed top-4 right-4 z-50 max-w-sm animate-fade-in">
    <div class="flex items-start gap-3 px-5 py-4 rounded-2xl shadow-xl border text-sm
        {{ session('success') ? 'bg-green-50 border-green-200 text-green-800' : '' }}
        {{ session('error')   ? 'bg-red-50 border-red-200 text-red-800'     : '' }}
        {{ session('info')    ? 'bg-blue-50 border-blue-200 text-blue-800'  : '' }}">
        <span>{{ session('success') ?? session('error') ?? session('info') }}</span>
        <button onclick="this.closest('#flash').remove()" class="ml-2 opacity-50 hover:opacity-100 shrink-0">✕</button>
    </div>
</div>
<script>setTimeout(()=>{const f=document.getElementById('flash');if(f){f.style.transition='opacity .5s';f.style.opacity='0';setTimeout(()=>f.remove(),500)}},4000)</script>
@endif

{{-- ═══════════════════ NAVBAR ═══════════════════ --}}
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16 gap-4">

        {{-- Logo --}}
        <a href="{{ route('shop.home') }}" class="flex items-center gap-2 shrink-0">
            <div class="w-8 h-8 bg-dark-DEFAULT rounded-full flex items-center justify-center">
                <span class="font-display font-bold text-gold text-sm leading-none">F</span>
            </div>
            <span class="font-display font-bold text-lg text-gray-900 hidden sm:block">
                Fashion<span class="text-gold">Store</span>
            </span>
        </a>

        {{-- Nav desktop --}}
        <nav class="hidden md:flex items-center gap-1 flex-1 justify-center">
            <a href="{{ route('shop.home') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ request()->routeIs('shop.home') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Accueil
            </a>
            <a href="{{ route('shop.index') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ request()->routeIs('shop.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                Boutique
            </a>
            {{-- Catégories dropdown --}}
            <div class="relative group">
                <button class="flex items-center gap-1 px-4 py-2 rounded-full text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-colors">
                    Catégories <i data-lucide="chevron-down" class="w-3 h-3"></i>
                </button>
                <div class="absolute top-full left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 p-2
                            invisible opacity-0 group-hover:visible group-hover:opacity-100
                            translate-y-1 group-hover:translate-y-0 transition-all duration-200 z-50">
                    @foreach(\App\Models\Category::where('is_active',true)->orderBy('sort_order')->get() as $c)
                    <a href="{{ route('shop.category',$c->slug) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-700 hover:bg-gold/10 hover:text-gold-dark transition-colors">
                        <span>{{ $c->icon }}</span>{{ $c->name }}
                    </a>
                    @endforeach
                </div>
            </div>
        </nav>

        {{-- Actions --}}
        <div class="flex items-center gap-1">
            {{-- Search --}}
            <button onclick="document.getElementById('sModal').classList.toggle('hidden')"
                    class="p-2 rounded-full text-gray-600 hover:bg-gray-100 transition-colors hidden sm:flex">
                <i data-lucide="search" class="w-5 h-5"></i>
            </button>
            {{-- Cart --}}
            <a href="{{ route('shop.cart') }}" class="relative p-2 rounded-full text-gray-600 hover:bg-gray-100 transition-colors">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                @php $cartCount = collect(session('cart',[])) ->sum('quantity') @endphp
                @if($cartCount > 0)
                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-gold text-dark-DEFAULT text-xs font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                @endif
            </a>
            {{-- User --}}
            @auth
            <div class="relative group">
                <button class="flex items-center gap-1.5 pl-2 pr-3 py-1.5 rounded-full border border-gray-200 hover:border-gray-300 transition-colors">
                    <div class="w-6 h-6 bg-gold rounded-full flex items-center justify-center">
                        <span class="text-xs font-bold text-dark-DEFAULT">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                    </div>
                    <span class="text-sm font-medium text-gray-700 hidden sm:block max-w-20 truncate">{{ auth()->user()->name }}</span>
                    <i data-lucide="chevron-down" class="w-3 h-3 text-gray-400"></i>
                </button>
                <div class="absolute right-0 top-full mt-2 w-44 bg-white rounded-2xl shadow-xl border border-gray-100 p-2
                            invisible opacity-0 group-hover:visible group-hover:opacity-100
                            translate-y-1 group-hover:translate-y-0 transition-all duration-200 z-50">
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold text-gold-dark bg-gold/10 hover:bg-gold/20 transition-colors mb-1">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Administration
                    </a>
                    @endif
                    <a href="#" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <i data-lucide="user" class="w-4 h-4"></i> Mon compte
                    </a>
                    <div class="my-1 border-t border-gray-100"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-red-600 hover:bg-red-50 w-full transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </div>
            @else
            <a href="{{ route('login') }}" class="hidden sm:flex btn-dark text-xs px-4 py-2">Connexion</a>
            @endauth
            {{-- Mobile menu btn --}}
            <button id="mobBtn" class="md:hidden p-2 rounded-full text-gray-600 hover:bg-gray-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobMenu" class="hidden md:hidden border-t border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-3 space-y-1">
            <a href="{{ route('shop.home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-50">
                <i data-lucide="home" class="w-4 h-4"></i> Accueil
            </a>
            <a href="{{ route('shop.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-50">
                <i data-lucide="shopping-bag" class="w-4 h-4"></i> Boutique
            </a>
            <a href="{{ route('shop.cart') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-50">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i> Panier @if($cartCount>0) <span class="ml-auto bg-gold text-dark-DEFAULT text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartCount }}</span> @endif
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gold-dark bg-gold/10">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Administration
                </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-red-600 hover:bg-red-50 w-full">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-gray-700 hover:bg-gray-50">
                    <i data-lucide="log-in" class="w-4 h-4"></i> Connexion
                </a>
                <a href="{{ route('register') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-dark-DEFAULT bg-gold hover:bg-gold-light">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Créer un compte
                </a>
            @endauth
        </div>
    </div>
</header>

{{-- Modal recherche --}}
<div id="sModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-start justify-center pt-20 px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-4">
        <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-3">
            <i data-lucide="search" class="w-5 h-5 text-gray-400 shrink-0"></i>
            <input type="text" name="search" placeholder="Rechercher un vêtement, chaussure…"
                   class="flex-1 text-sm outline-none placeholder-gray-400" autofocus>
            <button type="button" onclick="document.getElementById('sModal').classList.add('hidden')" class="p-1 hover:bg-gray-100 rounded-full">
                <i data-lucide="x" class="w-4 h-4 text-gray-500"></i>
            </button>
        </form>
    </div>
</div>

<main>@yield('content')</main>

{{-- ═══════════════════ FOOTER ═══════════════════ --}}
<footer class="bg-dark-DEFAULT text-gray-400 pt-14 pb-8 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-10">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-gold rounded-full flex items-center justify-center">
                        <span class="font-display font-bold text-dark-DEFAULT text-sm">F</span>
                    </div>
                    <span class="font-display font-bold text-lg text-white">Fashion<span class="text-gold">Store</span></span>
                </div>
                <p class="text-sm leading-relaxed">Votre boutique mode premium au Bénin. Style, qualité et livraison rapide.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Boutique</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-gold transition-colors">Tous les articles</a></li>
                    @foreach(\App\Models\Category::where('is_active',true)->take(4)->get() as $c)
                    <li><a href="{{ route('shop.category',$c->slug) }}" class="hover:text-gold transition-colors">{{ $c->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Aide</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="hover:text-gold transition-colors">Livraison & retours</a></li>
                    <li><a href="#" class="hover:text-gold transition-colors">Tailles & guide</a></li>
                    <li><a href="#" class="hover:text-gold transition-colors">FAQ</a></li>
                    <li><a href="#" class="hover:text-gold transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Contact</h4>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-gold shrink-0"></i> Cotonou, Bénin</li>
                    <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-gold shrink-0"></i> +229 97 00 00 00</li>
                    <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-gold shrink-0"></i> contact@fashionstore.bj</li>
                </ul>
                <div class="flex gap-2 mt-4">
                    @foreach(['MTN MoMo','Moov Money'] as $m)
                    <span class="px-2.5 py-1 bg-dark-3 border border-dark-4 rounded-full text-xs">{{ $m }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="border-t border-dark-4 pt-6 text-xs text-gray-600 flex justify-between items-center flex-wrap gap-2">
            <span>© {{ date('Y') }} FashionStore. Tous droits réservés.</span>
            <div class="flex gap-4">
                <a href="#" class="hover:text-gray-400 transition-colors">CGV</a>
                <a href="#" class="hover:text-gray-400 transition-colors">Confidentialité</a>
            </div>
        </div>
    </div>
</footer>

<script>
    document.getElementById('mobBtn')?.addEventListener('click',()=>document.getElementById('mobMenu').classList.toggle('hidden'));
    document.addEventListener('keydown',e=>{ if(e.key==='Escape') document.getElementById('sModal')?.classList.add('hidden') });
    document.addEventListener('DOMContentLoaded',()=>{ if(window.lucide) lucide.createIcons() });
</script>
@stack('scripts')
</body>
</html>
