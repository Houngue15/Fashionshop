@extends('layouts.app')
@section('title','FashionStore — Mode Premium au Bénin')
@section('content')

{{-- ══════ HERO ══════ --}}
<section class="bg-dark-pattern text-white py-24 sm:py-36 relative overflow-hidden">
    {{-- Décoration --}}
    <div class="absolute top-10 right-0 w-64 h-64 rounded-full opacity-5 blur-3xl" style="background:radial-gradient(circle,#C8A96E,transparent)"></div>
    <div class="absolute bottom-0 left-1/3 w-96 h-48 opacity-5 blur-3xl" style="background:radial-gradient(circle,#C8A96E,transparent)"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
        <div class="max-w-2xl animate-fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-gold/30 text-gold text-xs font-semibold tracking-widest uppercase mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-gold inline-block animate-pulse"></span>
                Nouvelle collection
            </span>
            <h1 class="font-display text-5xl sm:text-7xl font-bold leading-[1.05] mb-6">
                La mode qui<br><span class="text-gold-gradient italic">vous définit.</span>
            </h1>
            <p class="text-gray-400 text-lg mb-10 max-w-lg leading-relaxed">
                Vêtements, chaussures et accessoires premium. Livraison rapide partout au Bénin.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('shop.index') }}" class="btn-gold text-sm px-7 py-3.5">
                    Découvrir la collection <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('shop.index') }}?sale=1" class="btn-outline border-white/20 text-gray-300 hover:border-gold hover:text-gold text-sm px-7 py-3.5">
                    Voir les promos
                </a>
            </div>

            {{-- Social proof --}}
            <div class="flex items-center gap-6 mt-10 pt-10 border-t border-white/10">
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">500+</p>
                    <p class="text-xs text-gray-500 mt-0.5">Références</p>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">4.9★</p>
                    <p class="text-xs text-gray-500 mt-0.5">Note clients</p>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">2j</p>
                    <p class="text-xs text-gray-500 mt-0.5">Livraison</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════ CATÉGORIES ══════ --}}
<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="section-label">Parcourir</p>
            <h2 class="font-display text-4xl font-bold text-gray-900">Catégories</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="hidden sm:flex items-center gap-1.5 text-sm text-gray-400 hover:text-gold transition-colors font-medium">
            Tout voir <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        @foreach($categories as $cat)
        <a href="{{ route('shop.category',$cat->slug) }}"
           class="group relative bg-white border-2 border-gray-100 rounded-2xl p-6 text-center hover:border-gold/40 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-gold/0 to-gold/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="text-4xl mb-3 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-3 relative">{{ $cat->icon }}</div>
            <p class="font-semibold text-sm text-gray-900 group-hover:text-gold-dark transition-colors relative">{{ $cat->name }}</p>
            <p class="text-xs text-gray-400 mt-1 relative">{{ $cat->active_products_count }} articles</p>
        </a>
        @endforeach
    </div>
</section>

{{-- ══════ PRODUITS VEDETTES ══════ --}}
<section class="py-14 bg-gray-50/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="section-label">Sélection</p>
                <h2 class="font-display text-4xl font-bold text-gray-900">Coups de cœur</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden sm:flex items-center gap-1.5 text-sm text-gray-400 hover:text-gold transition-colors font-medium">
                Tout voir <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @forelse($featuredProducts as $product)
                @include('components.product-card',['product'=>$product])
            @empty
                <div class="col-span-4 text-center py-20 text-gray-400">
                    <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="package" class="w-8 h-8 text-gray-300"></i>
                    </div>
                    <p class="text-sm font-medium">Aucun produit vedette pour l'instant.</p>
                    @auth @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.products.create') }}" class="btn-gold mt-5 text-xs">+ Ajouter un produit</a>
                    @endif @endauth
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════ BANNIÈRE AVANTAGES ══════ --}}
<section class="py-12 bg-dark-DEFAULT">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid sm:grid-cols-3 gap-1 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
            @foreach([
                ['icon'=>'truck','title'=>'Livraison rapide','desc'=>'Gratuite dès 50 000 FCFA d\'achat'],
                ['icon'=>'shield-check','title'=>'Paiement sécurisé','desc'=>'MTN MoMo & Moov Money acceptés'],
                ['icon'=>'refresh-ccw','title'=>'Retours faciles','desc'=>'30 jours pour changer d\'avis'],
            ] as $f)
            <div class="flex items-center gap-4 px-8 py-4">
                <div class="w-12 h-12 bg-gold/10 rounded-xl flex items-center justify-center shrink-0 border border-gold/20">
                    <i data-lucide="{{ $f['icon'] }}" class="w-5 h-5 text-gold"></i>
                </div>
                <div>
                    <p class="text-white font-semibold text-sm">{{ $f['title'] }}</p>
                    <p class="text-gray-500 text-xs mt-0.5 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════ NOUVELLES ARRIVÉES ══════ --}}
<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="section-label">Récent</p>
            <h2 class="font-display text-4xl font-bold text-gray-900">Nouvelles arrivées</h2>
        </div>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
        @foreach($newArrivals as $product)
            @include('components.product-card',['product'=>$product])
        @endforeach
    </div>
    <div class="text-center mt-12">
        <a href="{{ route('shop.index') }}" class="btn-outline">
            Voir tous les articles <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
</section>

{{-- ══════ NEWSLETTER ══════ --}}
<section class="py-20 bg-dark-DEFAULT relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background:radial-gradient(ellipse 60% 80% at 50% 50%, #C8A96E, transparent)"></div>
    <div class="max-w-2xl mx-auto px-4 text-center relative">
        <p class="section-label text-gold mb-2">Restez informé</p>
        <h2 class="font-display text-4xl font-bold text-white mb-4">
            Soyez le premier informé
        </h2>
        <p class="text-gray-400 mb-8">Recevez nos nouvelles collections et offres exclusives directement dans votre boîte mail.</p>
        <div class="flex gap-2 max-w-md mx-auto">
            <input type="email" placeholder="Votre adresse email"
                   class="flex-1 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-gold/60 transition-colors">
            <button class="btn-gold px-6 py-3.5 shrink-0">S'inscrire</button>
        </div>
    </div>
</section>

@endsection
