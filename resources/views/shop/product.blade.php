@extends('layouts.app')
@section('title', $product->name.' — FashionStore')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

    {{-- Fil d'Ariane --}}
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8 flex-wrap">
        <a href="{{ route('shop.home') }}" class="hover:text-gold-dark transition-colors">Accueil</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="{{ route('shop.index') }}" class="hover:text-gold-dark transition-colors">Boutique</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="{{ route('shop.category',$product->category->slug) }}" class="hover:text-gold-dark transition-colors">{{ $product->category->name }}</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-gray-600 font-medium truncate max-w-48">{{ $product->name }}</span>
    </nav>

    <div class="grid md:grid-cols-2 gap-12 mb-16">

        {{-- ══ Galerie ══ --}}
        <div class="space-y-3">
            <div class="aspect-[4/5] bg-gray-50 rounded-3xl overflow-hidden border border-gray-100 relative">
                @if($product->main_image)
                <img id="mainImg" src="{{ asset('storage/'.$product->main_image) }}" alt="{{ $product->name }}"
                     class="w-full h-full object-cover transition-opacity duration-300">
                @else
                <div class="w-full h-full flex flex-col items-center justify-center text-gray-200 bg-gradient-to-br from-gray-50 to-gray-100">
                    <i data-lucide="shirt" class="w-24 h-24 mb-3"></i>
                    <p class="text-sm text-gray-300">Pas d'image</p>
                </div>
                @endif
                @if($product->is_on_sale)
                <div class="absolute top-4 left-4">
                    <span class="badge-sale text-sm px-4 py-1.5">-{{ $product->discount_percent }}%</span>
                </div>
                @endif
            </div>
            @if($product->images->count())
            <div class="flex gap-2 overflow-x-auto pb-1">
                @if($product->main_image)
                <img onclick="document.getElementById('mainImg').src='{{ asset('storage/'.$product->main_image) }}'"
                     src="{{ asset('storage/'.$product->main_image) }}"
                     class="w-16 h-16 rounded-xl object-cover border-2 border-gold cursor-pointer flex-shrink-0">
                @endif
                @foreach($product->images as $img)
                <img onclick="document.getElementById('mainImg').src='{{ asset('storage/'.$img->image) }}'"
                     src="{{ asset('storage/'.$img->image) }}"
                     class="w-16 h-16 rounded-xl object-cover border-2 border-transparent hover:border-gold cursor-pointer flex-shrink-0 transition-all">
                @endforeach
            </div>
            @endif
        </div>

        {{-- ══ Infos produit ══ --}}
        <div class="py-2">
            <p class="text-xs font-bold uppercase tracking-widest text-gold-dark mb-3">{{ $product->category->name }}</p>
            <h1 class="font-display text-4xl font-bold text-gray-900 mb-5 leading-tight">{{ $product->name }}</h1>

            {{-- Prix --}}
            <div class="flex items-center gap-4 mb-7 p-4 bg-gray-50 rounded-2xl">
                <span class="text-3xl font-bold text-gray-900">{{ $product->formatted_price }}</span>
                @if($product->is_on_sale)
                <div>
                    <p class="text-sm text-gray-400 line-through">{{ $product->formatted_original_price }}</p>
                    <p class="text-xs text-green-600 font-semibold">Économisez {{ number_format(($product->price - $product->sale_price),0,',',' ') }} FCFA</p>
                </div>
                @endif
            </div>

            {{-- Description courte --}}
            @if($product->short_description)
            <p class="text-gray-600 text-sm leading-relaxed mb-7 border-l-2 border-gold/30 pl-4">{{ $product->short_description }}</p>
            @endif

            {{-- Attributs --}}
            @if($product->attributes && count($product->attributes))
            <div class="grid grid-cols-2 gap-2.5 mb-7">
                @foreach($product->attributes as $key => $value)
                @if($value)
                <div class="bg-white border border-gray-100 rounded-xl px-4 py-3">
                    <p class="text-xs text-gray-400 capitalize mb-0.5">{{ $key }}</p>
                    <p class="text-sm font-bold text-gray-900">{{ $value }}</p>
                </div>
                @endif
                @endforeach
            </div>
            @endif

            {{-- Stock --}}
            <div class="mb-7">
                @if($product->stock === 0)
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 border border-red-200 text-red-700 rounded-full text-sm font-semibold">
                    <i data-lucide="x-circle" class="w-4 h-4"></i> Rupture de stock
                </div>
                @elseif($product->stock <= 5)
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-orange-50 border border-orange-200 text-orange-700 rounded-full text-sm font-semibold">
                    <i data-lucide="zap" class="w-4 h-4"></i> Plus que {{ $product->stock }} en stock !
                </div>
                @else
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 border border-green-200 text-green-700 rounded-full text-sm font-semibold">
                    <i data-lucide="check-circle" class="w-4 h-4"></i> En stock ({{ $product->stock }} disponibles)
                </div>
                @endif
            </div>

            {{-- Ajouter au panier --}}
            @if($product->is_available)
            <form action="{{ route('shop.cart.add',$product->id) }}" method="POST" class="flex gap-3 mb-6">
                @csrf
                <div class="flex items-center border-2 border-gray-200 rounded-2xl overflow-hidden hover:border-gray-300 transition-colors">
                    <button type="button" onclick="const i=this.nextElementSibling;if(i.value>1)i.value--"
                            class="px-4 py-3.5 hover:bg-gray-50 transition-colors text-gray-600">
                        <i data-lucide="minus" class="w-4 h-4"></i>
                    </button>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                           class="w-14 text-center border-0 outline-none text-sm font-bold bg-transparent">
                    <button type="button" onclick="const i=this.previousElementSibling;if(i.value<{{ $product->stock }})i.value++"
                            class="px-4 py-3.5 hover:bg-gray-50 transition-colors text-gray-600">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                    </button>
                </div>
                <button type="submit" class="btn-gold flex-1 justify-center !py-3.5">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i> Ajouter au panier
                </button>
            </form>
            @else
            <button disabled class="btn-dark w-full opacity-40 cursor-not-allowed justify-center !py-3.5 mb-6">
                <i data-lucide="x" class="w-4 h-4"></i> Indisponible
            </button>
            @endif

            {{-- Infos livraison --}}
            <div class="space-y-2.5 border border-gray-100 rounded-2xl p-4">
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <i data-lucide="truck" class="w-4 h-4 text-gold shrink-0"></i>
                    <span>Livraison <strong class="text-gray-900">2-3 jours</strong> au Bénin</span>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <i data-lucide="shield-check" class="w-4 h-4 text-gold shrink-0"></i>
                    <span>Paiement sécurisé <strong class="text-gray-900">MTN & Moov Money</strong></span>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <i data-lucide="refresh-ccw" class="w-4 h-4 text-gold shrink-0"></i>
                    <span>Retours acceptés sous <strong class="text-gray-900">30 jours</strong></span>
                </div>
            </div>

            {{-- Description complète --}}
            @if($product->description)
            <div class="mt-8 pt-8 border-t border-gray-100">
                <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-gray-400"></i> Description
                </h3>
                <div class="text-sm text-gray-600 leading-relaxed prose">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Produits similaires --}}
    @if($related->count())
    <div class="border-t border-gray-100 pt-14">
        <div class="mb-8">
            <p class="section-label">Sélection</p>
            <h2 class="font-display text-3xl font-bold text-gray-900">Vous aimerez aussi</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
            @foreach($related as $p)
                @include('components.product-card',['product'=>$p])
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
