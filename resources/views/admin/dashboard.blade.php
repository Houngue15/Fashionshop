@extends('layouts.admin')
@section('title','Dashboard')
@section('page-title','Tableau de bord')
@section('page-subtitle','Vue d\'ensemble de votre boutique')
@section('page-actions')
<a href="{{ route('admin.products.create') }}" class="btn-gold !text-xs !py-2.5 !px-5">
    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nouveau produit
</a>
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
    ['label'=>'Produits actifs', 'value'=>$stats['products'], 'icon'=>'package', 'color'=>'blue', 'change'=>'+12%'],
    ['label'=>'Commandes totales','value'=>$stats['orders'], 'icon'=>'shopping-cart', 'color'=>'purple', 'change'=>'+5%'],
    ['label'=>'En attente', 'value'=>$stats['pending'], 'icon'=>'clock', 'color'=>'amber', 'change'=>null],
    ['label'=>'Revenus', 'value'=>number_format($stats['revenue'],0,',',' ').' F','icon'=>'trending-up','color'=>'emerald','change'=>'+18%'],
    ] as $s)
    <div class="stat-card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-2xl bg-{{ $s['color'] }}-50 flex items-center justify-center">
                <i data-lucide="{{ $s['icon'] }}" class="w-5 h-5 text-{{ $s['color'] }}-600"></i>
            </div>
            @if($s['change'])
            <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">{{ $s['change'] }}</span>
            @endif
        </div>
        <p class="text-2xl font-bold text-gray-900 mb-1">{{ $s['value'] }}</p>
        <p class="text-xs text-gray-500 font-medium">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Alertes stock --}}
@if($stats['out_of_stock'] > 0 || $stats['low_stock'] > 0)
<div class="flex flex-wrap gap-3 mb-6">
    @if($stats['out_of_stock'] > 0)
    <a href="{{ route('admin.products.index') }}?stock=0"
        class="flex items-center gap-2.5 bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-2xl hover:bg-red-100 transition-colors font-medium">
        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
        <strong>{{ $stats['out_of_stock'] }}</strong> produit(s) épuisé(s)
        <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1"></i>
    </a>
    @endif
    @if($stats['low_stock'] > 0)
    <div class="flex items-center gap-2.5 bg-amber-50 border border-amber-200 text-amber-700 text-sm px-5 py-3 rounded-2xl font-medium">
        <i data-lucide="alert-circle" class="w-4 h-4"></i>
        <strong>{{ $stats['low_stock'] }}</strong> produit(s) en stock faible
    </div>
    @endif
</div>
@endif

<div class="grid lg:grid-cols-2 gap-5">

    {{-- Commandes récentes --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-semibold text-gray-900 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-gray-400"></i> Commandes récentes
            </h2>
            <a href="#" class="text-xs text-gold-dark font-semibold hover:underline">Voir tout</a>
        </div>
        <div class="space-y-2">
            @forelse($recentOrders as $order)
            <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i data-lucide="package" class="w-3.5 h-3.5 text-gray-400"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-400">{{ $order->customer_name }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">{{ number_format($order->total,0,',',' ') }} F</p>
                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700 font-semibold">
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-gray-200"></i>
                <p class="text-sm text-gray-400">Aucune commande pour l'instant</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
            <i data-lucide="zap" class="w-4 h-4 text-gray-400"></i> Actions rapides
        </h2>
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('admin.products.create') }}"
                class="flex flex-col items-center gap-3 p-6 bg-gold/6 border-2 border-gold/20 rounded-2xl hover:bg-gold/12 hover:border-gold/40 transition-all text-center group">
                <div class="w-10 h-10 bg-gold/15 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="plus-circle" class="w-5 h-5 text-gold-dark"></i>
                </div>
                <span class="text-sm font-bold text-gray-900">Nouveau produit</span>
            </a>
            <a href="{{ route('admin.products.index') }}"
                class="flex flex-col items-center gap-3 p-6 bg-gray-50 border-2 border-gray-100 rounded-2xl hover:bg-gray-100 hover:border-gray-200 transition-all text-center group">
                <div class="w-10 h-10 bg-gray-200 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="package" class="w-5 h-5 text-gray-600"></i>
                </div>
                <span class="text-sm font-bold text-gray-900">Voir produits</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
                class="flex flex-col items-center gap-3 p-6 bg-purple-50 border-2 border-purple-100 rounded-2xl hover:bg-purple-100 transition-all text-center group">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="shopping-cart" class="w-5 h-5 text-purple-600"></i>
                </div>
                <span class="text-sm font-bold text-gray-900">Commandes</span>
            </a>
            <a href="{{ route('admin.customers.index') }}"
                class="flex flex-col items-center gap-3 p-6 bg-blue-50 border-2 border-blue-100 rounded-2xl hover:bg-blue-100 transition-all text-center group">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-5 h-5 text-blue-600"></i>
                </div>
                <span class="text-sm font-bold text-gray-900">Clients</span>
            </a>
            <a href="{{ route('shop.home') }}" target="_blank"
                class="flex flex-col items-center gap-3 p-6 bg-gray-50 border-2 border-gray-100 rounded-2xl hover:bg-gray-100 transition-all text-center group col-span-2">
                <div class="w-10 h-10 bg-gray-200 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="external-link" class="w-5 h-5 text-gray-600"></i>
                </div>
                <span class="text-sm font-bold text-gray-900">Voir la boutique</span>
            </a>
        </div>
    </div>

</div>
@endsection