@extends('layouts.admin')
@section('title','Produits')
@section('page-title','Produits')
@section('page-subtitle','Gérer votre catalogue')
@section('page-actions')
<a href="{{ route('admin.products.create') }}" class="btn-gold !text-xs !py-2.5 !px-5">
    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nouveau produit
</a>
@endsection

@section('content')

{{-- Filtres --}}
<div class="bg-white border border-gray-100 rounded-2xl p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-52">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher un produit…" class="input pl-10 !py-2.5">
        </div>
        <select name="category" class="input !py-2.5 !w-auto min-w-36">
            <option value="">Toutes catégories</option>
            @foreach(\App\Models\Category::orderBy('name')->get() as $c)
            <option value="{{ $c->id }}" {{ request('category')==$c->id?'selected':'' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <select name="status" class="input !py-2.5 !w-auto min-w-32">
            <option value="">Tous statuts</option>
            <option value="active" {{ request('status')==='active'?'selected':'' }}>Actifs</option>
            <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Inactifs</option>
        </select>
        <button type="submit" class="btn-dark !py-2.5 !px-5 !text-xs">Filtrer</button>
        @if(request()->hasAny(['search','category','status']))
        <a href="{{ route('admin.products.index') }}" class="text-xs text-gray-400 hover:text-red-500 transition-colors font-medium">
            ✕ Effacer
        </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">
            <span class="font-bold text-gray-900">{{ $products->total() }}</span> produit(s)
        </p>
    </div>

    @if($products->isEmpty())
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i data-lucide="package" class="w-8 h-8 text-gray-300"></i>
        </div>
        <p class="font-semibold text-gray-900 mb-1">Aucun produit trouvé</p>
        <p class="text-sm text-gray-400 mb-5">Commencez par créer votre premier produit.</p>
        <a href="{{ route('admin.products.create') }}" class="btn-gold !text-xs !py-2.5 !px-5">+ Créer un produit</a>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Catégorie</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Prix</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden md:table-cell">Stock</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Statut</th>
                    <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gray-100 rounded-xl overflow-hidden shrink-0 border border-gray-100">
                                @if($product->main_image)
                                <img src="{{ asset('storage/'.$product->main_image) }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <i data-lucide="shirt" class="w-5 h-5"></i>
                                </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 truncate max-w-48">{{ $product->name }}</p>
                                @if($product->is_featured)
                                <span class="text-xs text-gold-dark font-semibold">★ Vedette</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden sm:table-cell">
                        <span class="text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-lg">
                            {{ $product->category->icon }} {{ $product->category->name }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div>
                            <p class="font-bold text-gray-900">{{ $product->formatted_price }}</p>
                            @if($product->is_on_sale)
                            <p class="text-xs text-gray-400 line-through">{{ $product->formatted_original_price }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        @if($product->stock === 0)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-600 bg-red-50 px-2.5 py-1 rounded-full">
                            <i data-lucide="x-circle" class="w-3 h-3"></i> Épuisé
                        </span>
                        @elseif($product->stock <= 5)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full">
                            <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $product->stock }}
                        </span>
                        @else
                        <span class="text-sm font-semibold text-gray-900">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        @if($product->is_active)
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Actif
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Inactif
                        </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('shop.product',$product->slug) }}" target="_blank"
                               class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-colors" title="Voir">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('admin.products.edit',$product->id) }}"
                               class="p-2 text-gray-400 hover:text-gold-dark hover:bg-gold/10 rounded-xl transition-colors" title="Modifier">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy',$product->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors" title="Supprimer">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
