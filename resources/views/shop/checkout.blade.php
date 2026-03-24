{{-- resources/views/shop/checkout.blade.php --}}
@extends('layouts.app')
@section('title','Commander')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10">
    <h1 class="font-display text-3xl font-bold text-gray-900 mb-8">Finaliser la commande</h1>
    @php
        $subtotal = collect($cart)->sum(fn($i)=>$i['price']*$i['quantity']);
        $shipping = $subtotal>=50000?0:2000;
        $total    = $subtotal+$shipping;
    @endphp
    <form method="POST" action="{{ route('shop.order.place') }}">
        @csrf
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white border border-gray-100 rounded-2xl p-6">
                    <h2 class="font-semibold text-gray-900 mb-5">Vos informations</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="label">Nom complet *</label>
                            <input type="text" name="name" value="{{ old('name',auth()->user()->name??'') }}" class="input @error('name') input-error @enderror" required>
                            @error('name')<p class="error-msg">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label">Email *</label>
                            <input type="email" name="email" value="{{ old('email',auth()->user()->email??'') }}" class="input @error('email') input-error @enderror" required>
                        </div>
                        <div>
                            <label class="label">Téléphone *</label>
                            <input type="tel" name="phone" value="{{ old('phone',auth()->user()->phone??'') }}" placeholder="+229 97 00 00 00" class="input @error('phone') input-error @enderror" required>
                        </div>
                        <div>
                            <label class="label">Ville *</label>
                            <input type="text" name="city" value="{{ old('city') }}" placeholder="Cotonou" class="input @error('city') input-error @enderror" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label">Adresse de livraison *</label>
                            <input type="text" name="address" value="{{ old('address',auth()->user()->address??'') }}" placeholder="Quartier, rue, numéro…" class="input @error('address') input-error @enderror" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label">Notes <span class="text-xs text-gray-400 font-normal">(optionnel)</span></label>
                            <textarea name="notes" rows="2" placeholder="Instructions spéciales pour la livraison…" class="input resize-none">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                @guest
                <div class="bg-blue-50 border border-blue-100 text-blue-700 text-sm px-5 py-4 rounded-2xl">
                    <p class="font-semibold mb-1">Vous commandez en tant qu'invité</p>
                    <p><a href="{{ route('login') }}" class="underline">Connectez-vous</a> pour suivre vos commandes facilement.</p>
                </div>
                @endguest
            </div>
            <div>
                <div class="bg-white border border-gray-100 rounded-2xl p-5 sticky top-20">
                    <h2 class="font-semibold text-gray-900 mb-4">Ma commande</h2>
                    <div class="space-y-3 mb-4">
                        @foreach($cart as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-gray-100 shrink-0">
                                <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-900 truncate">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-400">× {{ $item['quantity'] }}</p>
                            </div>
                            <p class="text-xs font-bold text-gray-900 shrink-0">{{ number_format($item['price']*$item['quantity'],0,',',' ') }} F</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t pt-3 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-500"><span>Sous-total</span><span>{{ number_format($subtotal,0,',',' ') }} F</span></div>
                        <div class="flex justify-between text-gray-500"><span>Livraison</span><span>{{ $shipping?number_format($shipping,0,',',' ').' F':'Gratuite' }}</span></div>
                        <div class="flex justify-between font-bold text-gray-900 border-t pt-2">
                            <span>Total</span><span>{{ number_format($total,0,',',' ') }} F</span>
                        </div>
                    </div>
                    <button type="submit" class="btn-gold w-full justify-center mt-5">
                        Confirmer la commande <i data-lucide="check" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
