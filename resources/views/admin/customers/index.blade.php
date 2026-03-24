@extends('layouts.admin')
@section('title','Clients')
@section('page-title','Clients')
@section('page-subtitle','Gérer votre base clients')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 gap-4 mb-6">
    <div class="stat-card">
        <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center mb-4">
            <i data-lucide="users" class="w-5 h-5 text-blue-600"></i>
        </div>
        <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['total'] }}</p>
        <p class="text-xs text-gray-500 font-medium">Clients total</p>
    </div>
    <div class="stat-card">
        <div class="w-10 h-10 rounded-2xl bg-emerald-50 flex items-center justify-center mb-4">
            <i data-lucide="user-plus" class="w-5 h-5 text-emerald-600"></i>
        </div>
        <p class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['new_week'] }}</p>
        <p class="text-xs text-gray-500 font-medium">Nouveaux cette semaine</p>
    </div>
</div>

{{-- Filtre --}}
<div class="bg-white border border-gray-100 rounded-2xl p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-52">
            <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nom, email, téléphone…" class="input pl-10 !py-2.5">
        </div>
        <button type="submit" class="btn-dark !py-2.5 !px-5 !text-xs">Rechercher</button>
        @if(request('search'))
        <a href="{{ route('admin.customers.index') }}" class="text-xs text-gray-400 hover:text-red-500 font-medium">✕ Effacer</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <p class="text-sm text-gray-500">
            <span class="font-bold text-gray-900">{{ $customers->total() }}</span> client(s)
        </p>
    </div>

    @if($customers->isEmpty())
    <div class="text-center py-16">
        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i data-lucide="users" class="w-8 h-8 text-gray-300"></i>
        </div>
        <p class="font-semibold text-gray-900 mb-1">Aucun client trouvé</p>
        <p class="text-sm text-gray-400">Les clients apparaîtront ici dès qu'ils créeront un compte.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Client</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Contact</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden md:table-cell">Commandes</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Total dépensé</th>
                    <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Inscrit le</th>
                    <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($customers as $customer)
                @php $totalSpent = $customer->orders->where('status','!=','cancelled')->sum('total'); @endphp
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gold/12 rounded-xl flex items-center justify-center shrink-0">
                                <span class="font-bold text-gold-dark text-sm">{{ strtoupper(substr($customer->name,0,1)) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $customer->name }}</p>
                                <p class="text-xs text-gray-400 sm:hidden">{{ $customer->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 hidden sm:table-cell">
                        <p class="text-gray-600">{{ $customer->email }}</p>
                        @if($customer->phone)
                        <p class="text-xs text-gray-400">{{ $customer->phone }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        @if($customer->orders_count > 0)
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full">
                            {{ $customer->orders_count }} commande(s)
                        </span>
                        @else
                        <span class="text-xs text-gray-400">Aucune</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        @if($totalSpent > 0)
                        <span class="font-bold text-gray-900">{{ number_format($totalSpent,0,',',' ') }} F</span>
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell text-xs text-gray-400">
                        {{ $customer->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.customers.show',$customer->id) }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 hover:border-gold/40 hover:text-gold-dark hover:bg-gold/5 transition-all">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">{{ $customers->links() }}</div>
    @endif
</div>
@endsection