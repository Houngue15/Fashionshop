@extends('layouts.app')
@section('title','Connexion — FashionStore')
@section('content')
<div class="min-h-[85vh] flex items-center justify-center px-4 py-16 bg-gray-50/50">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('shop.home') }}" class="inline-flex items-center gap-2.5 mb-5">
                <div class="w-12 h-12 bg-dark-DEFAULT rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="font-display font-bold text-gold text-xl">F</span>
                </div>
                <span class="font-display font-bold text-2xl text-gray-900">Fashion<span class="text-gold">Store</span></span>
            </a>
            <h1 class="font-display text-3xl font-bold text-gray-900 mb-1.5">Bon retour !</h1>
            <p class="text-gray-500 text-sm">Connectez-vous à votre compte pour continuer</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-gray-100/80 p-8">
            @if($errors->any())
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3.5 rounded-2xl mb-6">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label">Adresse email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="vous@exemple.com"
                           class="input @error('email') input-error @enderror" required autofocus>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="label !mb-0">Mot de passe</label>
                        <a href="#" class="text-xs text-gold-dark hover:underline font-medium">Mot de passe oublié ?</a>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" class="input" required>
                </div>
                <div class="flex items-center gap-2.5">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-gray-300 text-gold focus:ring-gold/30 cursor-pointer">
                    <label for="remember" class="text-sm text-gray-600 cursor-pointer select-none">Se souvenir de moi</label>
                </div>
                <button type="submit" class="btn-dark w-full justify-center !py-3.5 !text-sm mt-2">
                    Se connecter <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-gold-dark font-bold hover:underline">Créer un compte</a>
        </p>
    </div>
</div>
@endsection
