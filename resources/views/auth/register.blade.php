@extends('layouts.app')
@section('title','Créer un compte — FashionStore')
@section('content')
<div class="min-h-[85vh] flex items-center justify-center px-4 py-16 bg-gray-50/50">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('shop.home') }}" class="inline-flex items-center gap-2.5 mb-5">
                <div class="w-12 h-12 bg-dark-DEFAULT rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="font-display font-bold text-gold text-xl">F</span>
                </div>
                <span class="font-display font-bold text-2xl text-gray-900">Fashion<span class="text-gold">Store</span></span>
            </a>
            <h1 class="font-display text-3xl font-bold text-gray-900 mb-1.5">Créez votre compte</h1>
            <p class="text-gray-500 text-sm">Rejoignez FashionStore en quelques secondes</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-gray-100/80 p-8">
            @if($errors->any())
            <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3.5 rounded-2xl mb-6">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <div>
                    @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Jean Dupont"
                           class="input @error('name') input-error @enderror" required autofocus>
                </div>
                <div>
                    <label class="label">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com"
                           class="input @error('email') input-error @enderror" required>
                </div>
                <div>
                    <label class="label">Téléphone <span class="text-gray-400 font-normal">(optionnel)</span></label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+229 97 00 00 00"
                           class="input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label">Mot de passe</label>
                        <input type="password" name="password" placeholder="8+ caractères" class="input @error('password') input-error @enderror" required>
                    </div>
                    <div>
                        <label class="label">Confirmation</label>
                        <input type="password" name="password_confirmation" placeholder="Répéter" class="input" required>
                    </div>
                </div>
                <button type="submit" class="btn-gold w-full justify-center !py-3.5 mt-2">
                    Créer mon compte <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Déjà un compte ?
            <a href="{{ route('login') }}" class="text-gold-dark font-bold hover:underline">Se connecter</a>
        </p>
    </div>
</div>
@endsection
