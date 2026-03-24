{{-- resources/views/components/product-card.blade.php --}}
<div class="product-card group">
    <a href="{{ route('shop.product',$product->slug) }}" class="block relative overflow-hidden aspect-[3/4] bg-gray-50">
        @if($product->main_image)
            <img src="{{ asset('storage/'.$product->main_image) }}" alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-108">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-gray-200 bg-gradient-to-br from-gray-50 to-gray-100">
                <i data-lucide="shirt" class="w-14 h-14 mb-2"></i>
                <span class="text-xs text-gray-300">Pas d'image</span>
            </div>
        @endif

        {{-- Overlay au survol --}}
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300"></div>

        {{-- Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($product->is_on_sale)
                <span class="badge-sale">-{{ $product->discount_percent }}%</span>
            @endif
            @if($product->stock === 0)
                <span class="badge-out">Épuisé</span>
            @elseif($product->stock <= 3)
                <span class="badge-sale" style="background:linear-gradient(135deg,#f97316,#fb923c)">{{ $product->stock }} restants</span>
            @endif
        </div>

        {{-- Bouton ajout rapide --}}
        @if($product->is_available)
        <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
            <form action="{{ route('shop.cart.add',$product->id) }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full bg-dark-DEFAULT text-white text-xs font-bold py-3 rounded-2xl hover:bg-dark-3 transition-colors backdrop-blur-sm shadow-lg tracking-wide">
                    + Ajouter au panier
                </button>
            </form>
        </div>
        @endif
    </a>

    <div class="p-4">
        <p class="text-xs text-gold-dark font-semibold mb-1 tracking-wide uppercase" style="font-size:.68rem">{{ $product->category->name }}</p>
        <a href="{{ route('shop.product',$product->slug) }}"
           class="font-semibold text-sm text-gray-900 hover:text-gold-dark line-clamp-2 leading-snug block mb-2">{{ $product->name }}</a>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="font-bold text-gray-900 text-sm">{{ $product->formatted_price }}</span>
                @if($product->is_on_sale)
                <span class="text-xs text-gray-400 line-through">{{ $product->formatted_original_price }}</span>
                @endif
            </div>
            @if($product->stock > 0 && $product->stock <= 5)
            <span class="text-xs text-orange-500 font-medium">⚡{{ $product->stock }}pcs</span>
            @endif
        </div>
    </div>
</div>
