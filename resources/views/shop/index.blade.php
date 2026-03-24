{{-- resources/views/shop/index.blade.php --}}
@extends('layouts.app')
@section('title', isset($category) ? $category->name.' — FashionStore' : 'Boutique — FashionStore')
@section('content')

{{-- Header page --}}
<div class="bg-gray-50/80 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-3">
            <a href="{{ route('shop.home') }}" class="hover:text-gold-dark transition-colors">Accueil</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            @if(isset($category))
            <a href="{{ route('shop.index') }}" class="hover:text-gold-dark transition-colors">Boutique</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-gray-700 font-medium">{{ $category->name }}</span>
            @else
            <span class="text-gray-700 font-medium">Toute la boutique</span>
            @endif
        </nav>
        <div class="flex items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-gray-900">
                    {{ isset($category) ? $category->name : 'Toute la boutique' }}
                </h1>
                <p class="text-gray-400 text-sm mt-1">
                    <span class="font-semibold text-gray-700">{{ $products->total() }}</span> article{{ $products->total()>1?'s':'' }}
                </p>
            </div>
            {{-- Tri --}}
            <form method="GET" class="flex items-center gap-2 shrink-0">
                @if(isset($category)) <input type="hidden" name="category" value="{{ $category->slug }}"> @endif
                @foreach(request()->except(['sort','page']) as $k=>$v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="sort" onchange="this.form.submit()"
                        class="input !py-2 !text-sm !w-auto border-gray-200 rounded-xl bg-white">
                    <option value="latest" {{ request('sort','latest')==='latest'?'selected':'' }}>Plus récents</option>
                    <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>Prix ↑</option>
                    <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Prix ↓</option>
                    <option value="name_asc" {{ request('sort')==='name_asc'?'selected':'' }}>A → Z</option>
                </select>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex gap-8">

        {{-- ══ Sidebar filtres ══ --}}
        <aside class="hidden lg:block w-56 shrink-0 space-y-4">

            {{-- Catégories --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-5">
                <h3 class="font-semibold text-sm text-gray-900 mb-4 flex items-center gap-2">
                    <i data-lucide="grid-2x2" class="w-4 h-4 text-gray-400"></i> Catégories
                </h3>
                <div class="space-y-1">
                    <a href="{{ route('shop.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-colors {{ !isset($category)?'bg-gold/10 text-gold-dark font-semibold':'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <span>Tout voir</span>
                        @if(!isset($category)) <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    @foreach($categories as $c)
                    <a href="{{ route('shop.category',$c->slug) }}"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-sm transition-colors {{ (isset($category)&&$category->id===$c->id)?'bg-gold/10 text-gold-dark font-semibold':'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <span>{{ $c->icon }} {{ $c->name }}</span>
                        @if(isset($category)&&$category->id===$c->id) <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Filtres prix + promo --}}
            <form method="GET" id="filterForm" class="bg-white border border-gray-100 rounded-2xl p-5 space-y-5">
                @if(isset($category)) <input type="hidden" name="category" value="{{ $category->slug }}"> @endif
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <div>
                    <h3 class="font-semibold text-sm text-gray-900 mb-3 flex items-center gap-2">
                        <i data-lucide="banknote" class="w-4 h-4 text-gray-400"></i> Prix (FCFA)
                    </h3>
                    <div class="space-y-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                               class="input !py-2 !text-xs !rounded-xl">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                               class="input !py-2 !text-xs !rounded-xl">
                    </div>
                </div>

                <div class="pt-1 border-t border-gray-100">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative shrink-0">
                            <input type="checkbox" name="sale" value="1"
                                   {{ request('sale')?'checked':'' }}
                                   onchange="document.getElementById('filterForm').submit()"
                                   class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-200 rounded-full peer-checked:bg-gold transition-colors"></div>
                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-4"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Promotions</span>
                    </label>
                </div>

                <div class="flex gap-2 pt-1 border-t border-gray-100">
                    <button type="submit" class="btn-dark text-xs flex-1 justify-center !py-2.5 !px-4">
                        Appliquer
                    </button>
                    @if(request()->hasAny(['min_price','max_price','sale','search']))
                    <a href="{{ isset($category)?route('shop.category',$category->slug):route('shop.index') }}"
                       class="flex items-center justify-center w-10 h-10 border border-gray-200 rounded-xl text-gray-400 hover:text-red-500 hover:border-red-200 transition-colors text-xs shrink-0">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </a>
                    @endif
                </div>
            </form>

        </aside>

        {{-- ══ Grille produits ══ --}}
        <div class="flex-1 min-w-0">
            {{-- Recherche --}}
            <form method="GET" class="mb-6">
                @if(isset($category)) <input type="hidden" name="category" value="{{ $category->slug }}"> @endif
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Rechercher un article, une marque…"
                               class="input pl-10">
                    </div>
                    <button type="submit" class="btn-dark !px-5">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                    {{-- Filtre mobile --}}
                    <button type="button" onclick="document.getElementById('mobFilter').classList.toggle('hidden')"
                            class="lg:hidden btn-outline !px-4">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            {{-- Filtres actifs --}}
            @if(request()->hasAny(['min_price','max_price','sale','search']))
            <div class="flex flex-wrap gap-2 mb-4">
                @if(request('search'))
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gold/10 text-gold-dark rounded-full text-xs font-semibold">
                    "{{ request('search') }}"
                    <a href="{{ request()->fullUrlWithoutQuery('search') }}" class="hover:text-red-500"><i data-lucide="x" class="w-3 h-3"></i></a>
                </span>
                @endif
                @if(request('sale'))
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gold/10 text-gold-dark rounded-full text-xs font-semibold">
                    En promo
                    <a href="{{ request()->fullUrlWithoutQuery('sale') }}" class="hover:text-red-500"><i data-lucide="x" class="w-3 h-3"></i></a>
                </span>
                @endif
            </div>
            @endif

            @if($products->isEmpty())
            <div class="text-center py-24">
                <div class="w-20 h-20 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <i data-lucide="search-x" class="w-10 h-10 text-gray-300"></i>
                </div>
                <p class="font-display text-2xl font-bold text-gray-900 mb-2">Aucun résultat</p>
                <p class="text-gray-400 text-sm mb-6">Essayez d'autres termes ou retirez les filtres.</p>
                <a href="{{ route('shop.index') }}" class="btn-dark">Voir tout le catalogue</a>
            </div>
            @else
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-5">
                @foreach($products as $product)
                    @include('components.product-card',['product'=>$product])
                @endforeach
            </div>
            <div class="mt-10 flex justify-center">{{ $products->links() }}</div>
            @endif
        </div>

    </div>
</div>
@endsection
