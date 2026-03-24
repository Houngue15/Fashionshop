@extends('layouts.admin')
@section('title', isset($product) ? 'Modifier '.$product->name : 'Nouveau produit')
@section('page-title', isset($product) ? 'Modifier le produit' : 'Ajouter un produit')
@section('content')

@php $isEdit = isset($product); @endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.products.update',$product) : route('admin.products.store') }}"
      enctype="multipart/form-data" id="productForm">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Colonne principale --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Infos de base --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-5">Informations générales</h2>

                <div class="mb-4">
                    <label class="label">Nom du produit *</label>
                    <input type="text" name="name" value="{{ old('name',$product->name??'') }}"
                           class="input @error('name') input-error @enderror" placeholder="Ex: Chemise Lin Blanc" required>
                    @error('name')<p class="error-msg"><i data-lucide="alert-circle" class="w-3 h-3"></i>{{ $message }}</p>@enderror
                </div>

                <div class="mb-4">
                    <label class="label">Catégorie *</label>
                    <select name="category_id" id="categorySelect"
                            class="input @error('category_id') input-error @enderror" required>
                        <option value="">Choisir une catégorie</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id??'')==$cat->id?'selected':'' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="label">Description courte</label>
                    <textarea name="short_description" rows="2" placeholder="Brève description visible dans les listes…"
                              class="input resize-none">{{ old('short_description',$product->short_description??'') }}</textarea>
                </div>

                <div>
                    <label class="label">Description complète</label>
                    <textarea name="description" rows="5" placeholder="Description détaillée du produit…"
                              class="input resize-none">{{ old('description',$product->description??'') }}</textarea>
                </div>
            </div>

            {{-- PRIX & RÉDUCTION ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-1">Prix & Réduction</h2>
                <p class="text-xs text-gray-400 mb-5">Remplissez le "Prix soldé" pour activer une promotion.</p>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="label">Prix normal (FCFA) *</label>
                        <input type="number" name="price" id="priceInput"
                               value="{{ old('price',$product->price??'') }}"
                               min="0" step="100" placeholder="Ex: 35000"
                               class="input @error('price') input-error @enderror" required>
                        @error('price')<p class="error-msg">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label">
                            Prix soldé (FCFA)
                            <span class="text-xs text-gray-400 font-normal ml-1">— optionnel</span>
                        </label>
                        <input type="number" name="sale_price" id="salePriceInput"
                               value="{{ old('sale_price',$product->sale_price??'') }}"
                               min="0" step="100" placeholder="Laisser vide = pas de promo"
                               class="input @error('sale_price') input-error @enderror">
                        @error('sale_price')<p class="error-msg">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Aperçu de la réduction --}}
                <div id="discountPreview" class="hidden bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-xl flex items-center gap-2">
                    <i data-lucide="tag" class="w-4 h-4 shrink-0"></i>
                    <span id="discountText"></span>
                </div>
            </div>

            {{-- Attributs dynamiques --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-1">Caractéristiques</h2>
                <p class="text-xs text-gray-400 mb-5">Les champs changent selon la catégorie choisie.</p>
                <div id="attributeFields" class="grid grid-cols-2 gap-4">
                    @if($isEdit && $product->category)
                        @foreach($product->category->getAttributeFields() as $field)
                        <div>
                            <label class="label">{{ $field['label'] }}</label>
                            @if($field['type'] === 'select')
                            <select name="attr_{{ $field['name'] }}" class="input">
                                <option value="">Choisir…</option>
                                @foreach($field['options'] as $opt)
                                <option value="{{ $opt }}" {{ ($product->attributes[$field['name']]??'')===$opt?'selected':'' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                            @else
                            <input type="text" name="attr_{{ $field['name'] }}"
                                   value="{{ old('attr_'.$field['name'],$product->attributes[$field['name']]??'') }}"
                                   placeholder="{{ $field['label'] }}" class="input">
                            @endif
                        </div>
                        @endforeach
                    @else
                        <p class="col-span-2 text-sm text-gray-400 italic">Choisissez une catégorie pour voir les champs.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Colonne latérale --}}
        <div class="space-y-5">

            {{-- Image principale --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Image principale</h2>
                <label for="mainImageInput" class="block cursor-pointer">
                    <div id="imagePreview"
                         class="w-full aspect-square rounded-xl border-2 border-dashed border-gray-200
                                flex flex-col items-center justify-center gap-2 text-gray-400
                                hover:border-gold/50 hover:bg-gold/5 transition-all overflow-hidden">
                        @if($isEdit && $product->main_image)
                            <img src="{{ asset('storage/'.$product->main_image) }}" class="w-full h-full object-cover" id="previewImg">
                        @else
                            <i data-lucide="image-plus" class="w-8 h-8" id="previewIcon"></i>
                            <span class="text-xs">Cliquer pour choisir</span>
                        @endif
                    </div>
                </label>
                <input type="file" name="main_image" id="mainImageInput" accept="image/*" class="hidden">
                <p class="text-xs text-gray-400 mt-2 text-center">JPG, PNG, WebP — Max 2 Mo</p>
            </div>

            {{-- Stock & SKU --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Stock & Référence</h2>
                <div class="mb-4">
                    <label class="label">Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock',$product->stock??0) }}"
                           min="0" class="input" required>
                </div>
                <div>
                    <label class="label">SKU <span class="text-xs text-gray-400 font-normal">(optionnel)</span></label>
                    <input type="text" name="sku" value="{{ old('sku',$product->sku??'') }}"
                           placeholder="Référence interne" class="input @error('sku') input-error @enderror">
                    @error('sku')<p class="error-msg">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Paramètres --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Paramètres</h2>
                <div class="space-y-3">
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">Produit actif</span>
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" role="switch"
                               {{ old('is_active', $product->is_active??true) ? 'checked' : '' }}
                               class="w-10 h-5 rounded-full bg-gray-200 checked:bg-gold cursor-pointer appearance-none relative
                                      after:content-[''] after:absolute after:w-4 after:h-4 after:rounded-full after:bg-white
                                      after:top-0.5 after:left-0.5 after:transition-all checked:after:translate-x-5
                                      transition-colors">
                    </label>
                    <label class="flex items-center justify-between cursor-pointer">
                        <span class="text-sm font-medium text-gray-700">Produit vedette ★</span>
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" role="switch"
                               {{ old('is_featured', $product->is_featured??false) ? 'checked' : '' }}
                               class="w-10 h-5 rounded-full bg-gray-200 checked:bg-gold cursor-pointer appearance-none relative
                                      after:content-[''] after:absolute after:w-4 after:h-4 after:rounded-full after:bg-white
                                      after:top-0.5 after:left-0.5 after:transition-all checked:after:translate-x-5
                                      transition-colors">
                    </label>
                </div>
            </div>

            {{-- Boutons --}}
            <div class="flex gap-3">
                <a href="{{ route('admin.products.index') }}" class="btn-outline flex-1 justify-center">Annuler</a>
                <button type="submit" class="btn-gold flex-1 justify-center">
                    <i data-lucide="{{ $isEdit ? 'save' : 'plus-circle' }}" class="w-4 h-4"></i>
                    {{ $isEdit ? 'Enregistrer' : 'Créer' }}
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
// ── Preview image ──────────────────────────────────────────────────
document.getElementById('mainImageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
    };
    reader.readAsDataURL(file);
});

// ── Calcul réduction en temps réel ────────────────────────────────
function updateDiscount() {
    const price     = parseFloat(document.getElementById('priceInput').value) || 0;
    const salePrice = parseFloat(document.getElementById('salePriceInput').value) || 0;
    const preview   = document.getElementById('discountPreview');
    const text      = document.getElementById('discountText');

    if (salePrice > 0 && salePrice < price) {
        const pct     = Math.round(((price - salePrice) / price) * 100);
        const economy = Math.round(price - salePrice);
        text.textContent = `Réduction de ${pct}% — Économie : ${economy.toLocaleString('fr')} FCFA`;
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}
document.getElementById('priceInput').addEventListener('input', updateDiscount);
document.getElementById('salePriceInput').addEventListener('input', updateDiscount);
updateDiscount();

// ── Chargement des attributs dynamiques (AJAX) ────────────────────
document.getElementById('categorySelect').addEventListener('change', function() {
    const catId = this.value;
    if (!catId) {
        document.getElementById('attributeFields').innerHTML =
            '<p class="col-span-2 text-sm text-gray-400 italic">Choisissez une catégorie pour voir les champs.</p>';
        return;
    }
    fetch(`{{ route('admin.products.attributes') }}?category_id=${catId}`)
        .then(r => r.json())
        .then(fields => {
            const container = document.getElementById('attributeFields');
            if (!fields.length) {
                container.innerHTML = '<p class="col-span-2 text-sm text-gray-400 italic">Aucun attribut pour cette catégorie.</p>';
                return;
            }
            container.innerHTML = fields.map(f => {
                if (f.type === 'select') {
                    const opts = f.options.map(o => `<option value="${o}">${o}</option>`).join('');
                    return `<div><label class="label">${f.label}</label>
                        <select name="attr_${f.name}" class="input"><option value="">Choisir…</option>${opts}</select></div>`;
                }
                return `<div><label class="label">${f.label}</label>
                    <input type="text" name="attr_${f.name}" placeholder="${f.label}" class="input"></div>`;
            }).join('');
            if (window.lucide) lucide.createIcons();
        });
});
</script>
@endpush
@endsection
