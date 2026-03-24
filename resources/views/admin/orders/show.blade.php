@extends('layouts.admin')
@section('title','Commandes')
@section('page-title','Commandes')
@section('page-subtitle','Gérer et suivre les commandes')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
    ['label'=>'Total commandes', 'value'=>$stats['total'], 'icon'=>'shopping-cart', 'color'=>'blue'],
    ['label'=>'En attente', 'value'=>$stats['pending'], 'icon'=>'clock', 'color'=>'amber'],
    ['label'=>'En cours', 'value'=>$stats['processing'], 'icon'=>'truck', 'color'=>'purple'],
    ['label'=>'Livrées', 'value'=>$stats['delivered'], 'icon'=>'check-circle', 'color'=>'emerald'],
    ] as $s)
    <div class="stat-card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-2xl bg-{{ $s['color'] }}-50 flex items-center justify-center">
                <i data-lucide="{{ $s['icon'] }}" class="w-5 h-5 text-{{ $s['color'] }}-600"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900 mb-1">{{ $s['value'] }}</p>
        <p class="text-xs text-gray-500 font-medium">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filtres --}}
<div class="bg-white border border-gray-100 rounded-2xl p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-52">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="N° commande, nom, email…" class="input pl-10 !py-2.5">
        </div>
        <select name="status" class="input !py-2.5 !w-auto min-w-40">
            <option value="">Tous les statuts</option>
            @foreach(['pending'=>'En attente','confirmed'=>'Confirmé','processing'=>'En préparation','shipped'=>'Expédié','delivered'=>'Livré','cancelled'=>'Annulé'] as $val => $label)
            <option value="{{ $val }}" {{ request('status')===$val?'selected':'' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-dark !py-2.5 !px-5 !text-xs">Filtrer</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-400 hover:text-red-500 font-medium">✕ Effacer</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">
            <span class="font-bold text-gray-900">{{ $orders->total() }}</span> commande(s)
        </p>
        <p class="text-sm font-bold text-gray-900">
            Revenus : {{ number_format($stats['revenue'],0,',',' ') }} FCFA
        </p>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i data-lucide="shopping-cart" class="w-8 h-8 text-gray-300"></i>
        </div>
        <p class="font-semibold text-gray-900 mb-1">Aucune commande trouvée</p>
        <p class="text-sm text-gray-400">Les commandes apparaîtront ici dès qu'un client passera commande.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Commande</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Client</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden md:table-cell">Articles</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Statut</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Date</th>
                    <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4">
                        <p class="font-bold text-gray-900 font-mono text-xs">{{ $order->order_number }}</p>
                    </td>
                    <td class="px-5 py-4 hidden sm:table-cell">
                        <p class="font-semibold text-gray-900 text-sm">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->customer_email }}</p>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <span class="text-xs font-semibold text-gray-600 bg-gray-100 px-2.5 py-1 rounded-lg">
                            {{ $order->items->count() }} article(s)
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-bold text-gray-900">{{ number_format($order->total,0,',',' ') }} F</p>
                    </td>
                    <td class="px-5 py-4">
                        @php
                        $colors = ['pending'=>'amber','confirmed'=>'blue','processing'=>'purple','shipped'=>'indigo','delivered'=>'emerald','cancelled'=>'red'];
                        $c = $colors[$order->status] ?? 'gray';
                        @endphp
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-{{ $c }}-50 text-{{ $c }}-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-{{ $c }}-500"></span>
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell text-xs text-gray-400">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.orders.show',$order->id) }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 hover:border-gold/40 hover:text-gold-dark hover:bg-gold/5 transition-all">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $orders->links() }}</div>
    @endif
</div>
@endsection