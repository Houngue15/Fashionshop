@extends('layouts.admin')
@section('title', $user->name)
@section('page-title', $user->name)
@section('page-subtitle','Profil client')
@section('page-actions')
<a href="{{ route('admin.customers.index') }}" class="btn-outline !text-xs !py-2 !px-4">
    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Retour
</a>
@endsection

@section('content')
@php
$totalSpent = $user->orders->where('status','!=','cancelled')->sum('total');
$ordersCount = $user->orders->count();
$lastOrder = $user->orders->sortByDesc('created_at')->first();
@endphp

<div class="grid lg:grid-cols-3 gap-5">

    {{-- Profil --}}
    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex flex-col items-center text-center mb-5">
                <div class="w-20 h-20 bg-gold/15 rounded-2xl flex items-center justify-center mb-3">
                    <span class="font-display font-bold text-gold-dark text-3xl">{{ strtoupper(substr($user->name,0,1)) }}</span>
                </div>
                <h2 class="font-bold text-gray-900 text-lg">{{ $user->name }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">Client depuis {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
            <div class="space-y-3 text-sm pt-4 border-t border-gray-100">
                <div class="flex items-center gap-2.5 text-gray-600">
                    <i data-lucide="mail" class="w-4 h-4 text-gray-400 shrink-0"></i>
                    {{ $user->email }}
                </div>
                @if($user->phone)
                <div class="flex items-center gap-2.5 text-gray-600">
                    <i data-lucide="phone" class="w-4 h-4 text-gray-400 shrink-0"></i>
                    {{ $user->phone }}
                </div>
                @endif
                @if($user->address)
                <div class="flex items-start gap-2.5 text-gray-600">
                    <i data-lucide="map-pin" class="w-4 h-4 text-gray-400 shrink-0 mt-0.5"></i>
                    {{ $user->address }}
                </div>
                @endif
            </div>
        </div>

        {{-- Stats client --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-4">
            <h3 class="font-semibold text-gray-900 text-sm">Statistiques</h3>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500">Commandes</span>
                <span class="font-bold text-gray-900">{{ $ordersCount }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-50">
                <span class="text-sm text-gray-500">Total dépensé</span>
                <span class="font-bold text-gray-900">{{ number_format($totalSpent,0,',',' ') }} F</span>
            </div>
            @if($lastOrder)
            <div class="flex justify-between items-center py-3">
                <span class="text-sm text-gray-500">Dernière commande</span>
                <span class="text-sm font-semibold text-gray-700">{{ $lastOrder->created_at->format('d/m/Y') }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Commandes --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900 flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4 h-4 text-gray-400"></i>
                    Historique des commandes ({{ $ordersCount }})
                </h2>
            </div>

            @if($user->orders->isEmpty())
            <div class="text-center py-12">
                <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-gray-200"></i>
                <p class="text-sm text-gray-400">Ce client n'a encore passé aucune commande.</p>
            </div>
            @else
            <div class="divide-y divide-gray-50">
                @foreach($user->orders->sortByDesc('created_at') as $order)
                @php
                $colors = ['pending'=>'amber','confirmed'=>'blue','processing'=>'purple','shipped'=>'indigo','delivered'=>'emerald','cancelled'=>'red'];
                $c = $colors[$order->status] ?? 'gray';
                @endphp
                <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="package" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 font-mono text-xs">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items->count() }} article(s)</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right hidden sm:block">
                            <p class="font-bold text-gray-900">{{ number_format($order->total,0,',',' ') }} F</p>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-{{ $c }}-50 text-{{ $c }}-700">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <a href="{{ route('admin.orders.show',$order->id) }}"
                            class="p-2 text-gray-400 hover:text-gold-dark hover:bg-gold/10 rounded-xl transition-colors">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

</div>
@endsection