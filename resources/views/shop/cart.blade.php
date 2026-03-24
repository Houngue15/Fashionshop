@extends('layouts.app')
@section('title','Mon panier — FashionStore')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10">

    <div class="mb-8">
        <h1 class="font-display text-4xl font-bold text-gray-900">Mon panier</h1>
        <p class="text-gray-400 text-sm mt-1">
            @if(count($cart) > 0)
                <span class="text-gray-700 font-semibold">{{ count($cart) }}</span> article{{ count($cart)>1?'s':'' }}
            @else
                Votre panier est vide
            @endif
        </p>
    </div>

    @if(empty($cart))
    <div class="text-center py-24">
        <div class="w-24 h-24 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <i data-lucide="shopping-bag" class="w-12 h-12 text-gray-300"></i>
        </div>
        <h2 class="font-display text-2xl font-bold text-gray-900 mb-3">Votre panier est vide</h2>
        <p class="text-gray-400 text-sm mb-8 max-w-sm mx-auto">Vous n'avez pas encore ajouté d'articles. Découvrez notre catalogue pour commencer.</p>
        <a href="{{ route('shop.index') }}" class="btn-gold">
            Découvrir la boutique <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
    @else
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Articles --}}
        <div class="lg:col-span-2 space-y-3">
            @foreach($cart as $id => $item)
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex gap-4 items-center hover:border-gray-200 transition-colors">
                <a href="{{ route('shop.product',$item['slug']) }}"
                   class="w-20 h-20 rounded-xl overflow-hidden bg-gray-50 shrink-0 border border-gray-100">
                    @if($item['image'] && !str_contains($item['image'],'placehold'))
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-gray-200">
                        <i data-lucide="shirt" class="w-8 h-8"></i>
                    </div>
                    @endif
                </a>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('shop.product',$item['slug']) }}"
                       class="font-semibold text-gray-900 text-sm hover:text-gold-dark truncate block">{{ $item['name'] }}</a>
                    <p class="text-xs text-gray-400 mt-0.5 mb-2">Réf. #{{ $id }}</p>
                    <p class="text-gold-dark font-bold text-sm">{{ number_format($item['price'],0,',',' ') }} FCFA</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <form action="{{ route('shop.cart.update',$id) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="quantity" onchange="this.form.submit()"
                                class="border-2 border-gray-100 rounded-xl px-2.5 py-1.5 text-sm text-gray-700 focus:outline-none focus:border-gold bg-white font-semibold">
                            @for($i=1;$i<=10;$i++)
                            <option {{ $item['quantity']==$i?'selected':'' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </form>
                    <p class="text-sm font-bold text-gray-900 w-24 text-right">
                        {{ number_format($item['price']*$item['quantity'],0,',',' ') }} F
                    </p>
                    <form action="{{ route('shop.cart.remove',$id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Résumé --}}
        <div>
            <div class="bg-white border border-gray-100 rounded-2xl p-6 sticky top-20">
                <h2 class="font-display text-xl font-bold text-gray-900 mb-5">Résumé</h2>
                @php
                    $subtotal = collect($cart)->sum(fn($i)=>$i['price']*$i['quantity']);
                    $shipping = $subtotal>=50000?0:2000;
                    $total    = $subtotal+$shipping;
                @endphp
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex justify-between text-gray-600">
                        <span>Sous-total</span>
                        <span class="font-semibold text-gray-900">{{ number_format($subtotal,0,',',' ') }} F</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Livraison</span>
                        @if($shipping === 0)
                        <span class="text-green-600 font-bold">Gratuite</span>
                        @else
                        <span class="font-semibold text-gray-900">{{ number_format($shipping,0,',',' ') }} F</span>
                        @endif
                    </div>
                    @if($shipping > 0)
                    <div class="bg-gold/8 border border-gold/20 rounded-xl px-3 py-2.5 text-xs text-gold-dark">
                        <i data-lucide="info" class="w-3.5 h-3.5 inline mr-1"></i>
                        Plus que <strong>{{ number_format(50000-$subtotal,0,',',' ') }} F</strong> pour la livraison gratuite
                    </div>
                    @endif
                    <div class="flex justify-between font-bold text-gray-900 border-t border-gray-100 pt-3 mt-1">
                        <span>Total</span>
                        <span class="text-xl">{{ number_format($total,0,',',' ') }} F</span>
                    </div>
                </div>
                <a href="{{ route('shop.checkout') }}" class="btn-gold w-full justify-center !py-3.5">
                    Commander <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('shop.index') }}" class="block text-center text-xs text-gray-400 mt-3 hover:text-gray-600 transition-colors">
                    ← Continuer mes achats
                </a>

                {{-- Paiements acceptés --}}
                <div class="mt-5 pt-5 border-t border-gray-100">
                    <p class="text-xs text-gray-400 text-center mb-2">Paiements acceptés</p>
                    <div class="flex justify-center gap-2">
                        <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-gray-600">MTN MoMo</span>
                        <span class="px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-gray-600">Moov Money</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
