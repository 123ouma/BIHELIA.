@php
  $currentScope = old('scope', $promotion->scope ?? 'global');

  $selectedProducts = old(
      'product_ids',
      (method_exists($promotion,'produits') && $promotion->relationLoaded('produits') ? $promotion->produits : $promotion->produits ?? collect())->pluck('id')->all()
  );

  $selectedCategories = old(
      'category_ids',
      (method_exists($promotion,'categories') && $promotion->relationLoaded('categories') ? $promotion->categories : $promotion->categories ?? collect())->pluck('id')->all()
  );
@endphp

<form method="POST" action="{{ $action }}">
  @csrf
  @if(($method ?? 'POST') !== 'POST')
    @method($method)
  @endif

  <div class="grid md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm mb-1">Nom</label>
      <input name="nom"
             value="{{ old('nom', $promotion->nom) }}"
             class="w-full border rounded px-3 py-2">
      @error('nom') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm mb-1">Type de remise</label>
      <select name="discount_type" class="w-full border rounded px-3 py-2">
        <option value="percent" @selected(old('discount_type', $promotion->discount_type) === 'percent')>%</option>
        <option value="amount"  @selected(old('discount_type', $promotion->discount_type) === 'amount')>Montant</option>
      </select>
      @error('discount_type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm mb-1">Valeur</label>
      <input type="number" step="0.01" name="discount_value"
             value="{{ old('discount_value', $promotion->discount_value) }}"
             class="w-full border rounded px-3 py-2">
      @error('discount_value') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm mb-1">Portée</label>
      <select id="scope" name="scope" class="w-full border rounded px-3 py-2">
        <option value="global"   @selected($currentScope === 'global')>Globale</option>
        <option value="product"  @selected($currentScope === 'product')>Par produit</option>
        <option value="category" @selected($currentScope === 'category')>Par catégorie</option>
      </select>
      @error('scope') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm mb-1">Début</label>
      <input type="datetime-local" name="starts_at"
             value="{{ old('starts_at', optional($promotion->starts_at)->format('Y-m-d\TH:i')) }}"
             class="w-full border rounded px-3 py-2">
      @error('starts_at') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm mb-1">Fin</label>
      <input type="datetime-local" name="ends_at"
             value="{{ old('ends_at', optional($promotion->ends_at)->format('Y-m-d\TH:i')) }}"
             class="w-full border rounded px-3 py-2">
      @error('ends_at') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
      <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="active" value="1" @checked(old('active', $promotion->active))>
        <span>Active</span>
      </label>
    </div>
  </div>

  {{-- Bloc PRODUITS --}}
  <div id="block-products" class="mt-5" style="{{ $currentScope==='product' ? '' : 'display:none' }}">
    <label class="block text-sm mb-1">Produits</label>

    @if(isset($produits) && $produits->count())
      <select name="product_ids[]" id="product_ids" multiple size="8"
              class="w-full border rounded px-3 py-2">
        @foreach($produits as $p)
          <option value="{{ $p->id }}" @selected(in_array($p->id, (array)$selectedProducts, true))>
            {{ $p->nom }} — {{ number_format($p->prix, 2, ',', ' ') }} TND
          </option>
        @endforeach
      </select>
      <p class="text-xs text-gray-500 mt-1">Astuce : maintenez Ctrl/Cmd pour sélectionner plusieurs éléments.</p>
    @else
      <div class="text-sm text-gray-600">Aucun produit disponible.</div>
    @endif

    @error('product_ids') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
  </div>

  {{-- Bloc CATÉGORIES --}}
  <div id="block-categories" class="mt-5" style="{{ $currentScope==='category' ? '' : 'display:none' }}">
    <label class="block text-sm mb-1">Catégories</label>

    @if(isset($categories) && $categories->count())
      <select name="category_ids[]" id="category_ids" multiple size="6"
              class="w-full border rounded px-3 py-2">
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(in_array($c->id, (array)$selectedCategories, true))>
            {{ $c->nom }}
          </option>
        @endforeach
      </select>
      <p class="text-xs text-gray-500 mt-1">Astuce : maintenez Ctrl/Cmd pour sélectionner plusieurs éléments.</p>
    @else
      <div class="text-sm text-gray-600">Aucune catégorie disponible.</div>
    @endif

    @error('category_ids') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
  </div>

  <div class="mt-6">
    <button class="px-5 py-2 rounded bg-pink-600 text-white hover:bg-pink-700">
      Enregistrer
    </button>
  </div>
</form>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const scope = document.getElementById('scope');
    const blockProducts   = document.getElementById('block-products');
    const blockCategories = document.getElementById('block-categories');
    const selectProducts  = document.getElementById('product_ids');
    const selectCategories= document.getElementById('category_ids');

    function toggleBlocks() {
      const v = scope.value;

      // Affichage
      blockProducts.style.display   = (v === 'product')  ? '' : 'none';
      blockCategories.style.display = (v === 'category') ? '' : 'none';

      // Activation / required
      if (selectProducts) {
        selectProducts.disabled = (v !== 'product');
        selectProducts.required = (v === 'product');
      }
      if (selectCategories) {
        selectCategories.disabled = (v !== 'category');
        selectCategories.required = (v === 'category');
      }
    }

    scope.addEventListener('change', toggleBlocks);
    toggleBlocks(); // init au chargement
  });
</script>
