{{-- resources/views/shop/order-confirmation.blade.php --}}
@extends('layouts.app')
@section('title','Commande confirmée')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i data-lucide="check" class="w-10 h-10 text-green-600"></i>
    </div>
    <h1 class="font-display text-3xl font-bold text-gray-900 mb-2">Commande confirmée !</h1>
    <p class="text-gray-500 mb-1">Merci pour votre achat, {{ $order->customer_name }}.</p>
    <p class="text-sm font-bold text-gray-700 mb-8">Référence : {{ $order->order_number }}</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-6 text-left mb-6">
        <h2 class="font-semibold text-gray-900 mb-4">Détail de la commande</h2>
        <div class="space-y-3 mb-4">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <span class="text-gray-700">{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span class="font-medium">{{ number_format($item->total,0,',',' ') }} F</span>
            </div>
            @endforeach
        </div>
        <div class="border-t pt-3 flex justify-between font-bold text-gray-900">
            <span>Total payé</span>
            <span>{{ number_format($order->total,0,',',' ') }} FCFA</span>
        </div>
    </div>

    <div class="bg-yellow-50 border border-yellow-100 text-yellow-800 text-sm px-5 py-4 rounded-2xl mb-8 text-left">
        <p class="font-semibold mb-1">📦 Prochaines étapes</p>
        <p>Notre équipe vous contactera au <strong>{{ $order->customer_phone }}</strong> pour confirmer la livraison sous 24h.</p>
    </div>

    <a href="{{ route('shop.home') }}" class="btn-dark">← Retour à la boutique</a>
</div>
@endsection
