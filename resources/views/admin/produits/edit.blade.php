{{-- Admin > Produits > Éditer --}}
@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">

  <div class="mb-6 flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold text-purple-800">Modifier : {{ $produit->nom }}</h1>
      <p class="text-sm text-gray-500">ID #{{ $produit->id }}</p>
    </div>
    <a href="{{ route('admin.produits.index') }}"
       class="rounded-full border px-4 py-2 text-sm hover:bg-gray-50">← Retour</a>
  </div>

  @if ($errors->any())
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
      <p class="font-semibold mb-2">Veuillez corriger les champs ci-dessous :</p>
      <ul class="list-disc pl-5 space-y-1">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.produits.update', $produit) }}" method="POST" enctype="multipart/form-data"
        class="bg-white border rounded-2xl p-6 shadow-sm">
    @csrf @method('PUT')

    {{-- Onglets --}}
    <div class="border-b mb-6 flex gap-2" id="tabs">
      <button type="button" data-tab="tab-infos"
              class="tab-btn active px-4 py-2 text-sm rounded-t-xl bg-purple-50 text-purple-700 border border-b-0">Informations</button>
      <button type="button" data-tab="tab-medias"
              class="tab-btn px-4 py-2 text-sm rounded-t-xl hover:bg-gray-50 border border-b-0">Médias</button>
      <button type="button" data-tab="tab-seo"
              class="tab-btn px-4 py-2 text-sm rounded-t-xl hover:bg-gray-50 border border-b-0">Options</button>
    </div>

    {{-- Infos --}}
    <div id="tab-infos" class="tab-panel grid grid-cols-1 md:grid-cols-2 gap-5">
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium">Nom du produit</label>
          <input name="nom" value="{{ old('nom', $produit->nom) }}" required
                 class="mt-1 w-full rounded-xl border px-4 py-2.5">
          @error('nom') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Catégorie</label>
          <select name="categorie_id"
                  class="mt-1 w-full rounded-xl border px-4 py-2.5">
            <option value="">— Aucune —</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" @selected(old('categorie_id', $produit->categorie_id)==$cat->id)>
                {{ $cat->nom }}
              </option>
            @endforeach
          </select>
          @error('categorie_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Type (liste)</label>
          <select name="type_id" class="mt-1 w-full rounded-xl border px-4 py-2.5">
            <option value="">— Aucun —</option>
            @foreach($types as $t)
              <option value="{{ $t->id }}" @selected(old('type_id', $produit->type_id)==$t->id)>{{ $t->nom }}</option>
            @endforeach
          </select>
          @error('type_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Type (texte libre)</label>
          <input name="type" value="{{ old('type', $produit->type) }}"
                 class="mt-1 w-full rounded-xl border px-4 py-2.5">
          @error('type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium">Prix (TND)</label>
            <input type="number" step="0.01" name="prix" value="{{ old('prix', $produit->prix) }}" required
                   class="mt-1 w-full rounded-xl border px-4 py-2.5">
            @error('prix') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm font-medium">Prix promo (TND)</label>
            <input type="number" step="0.01" name="prix_promo" value="{{ old('prix_promo', $produit->prix_promo) }}"
                   class="mt-1 w-full rounded-xl border px-4 py-2.5">
            @error('prix_promo') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium">Description</label>
          <textarea name="description" rows="4"
                    class="mt-1 w-full rounded-xl border px-4 py-2.5">{{ old('description', $produit->description) }}</textarea>
          @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium">Ingrédients</label>
            <textarea name="ingredients" rows="3"
                      class="mt-1 w-full rounded-xl border px-4 py-2.5">{{ old('ingredients', $produit->ingredients) }}</textarea>
            @error('ingredients') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm font-medium">Conseils d'utilisation</label>
            <textarea name="conseils" rows="3"
                      class="mt-1 w-full rounded-xl border px-4 py-2.5">{{ old('conseils', $produit->conseils) }}</textarea>
            @error('conseils') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          @php
            $checks = [
              'disponible' => 'Disponible',
              'is_populaire' => 'Populaire',
              'is_nouveau' => 'Nouveauté',
              'is_promo' => 'En promo',
            ];
          @endphp
          @foreach($checks as $name => $label)
            <label class="inline-flex items-center gap-2 text-sm">
              <input type="checkbox" name="{{ $name }}" value="1"
                     @checked(old($name, (bool)$produit->{$name})) class="rounded">
              <span>{{ $label }}</span>
            </label>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Médias --}}
    <div id="tab-medias" class="tab-panel hidden">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Images actuelles</label>
        <div class="flex flex-wrap gap-3">
          @php
            $imgs = is_array($produit->images) ? $produit->images : ($produit->images ? [$produit->images] : []);
          @endphp
          @forelse($imgs as $img)
            <img src="{{ asset('storage/produits/'.$img) }}" class="h-24 w-24 object-cover rounded-xl border" alt="">
          @empty
            <p class="text-sm text-gray-500">Aucune image</p>
          @endforelse
        </div>
        <p class="text-xs text-gray-500 mt-2">Si tu ajoutes des images ci-dessous, elles <b>remplaceront</b> les actuelles.</p>
      </div>

      <div class="rounded-xl border border-dashed p-6">
        <div id="dropzone" class="rounded-xl border-2 border-dashed border-purple-300 bg-purple-50/50 p-8 text-center cursor-pointer hover:bg-purple-50">
          <p class="text-sm text-gray-600">Glisser-déposer des images ici, ou</p>
          <span class="inline-block mt-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 text-sm">
            Choisir des fichiers
          </span>
          <input id="file-input" type="file" name="images[]" accept="image/*" multiple class="hidden">
          <p class="text-xs text-gray-500 mt-2">PNG/JPG jusqu’à 4 Mo par fichier.</p>
        </div>
        <div id="preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
        @error('images.*') <p class="text-sm text-red-600 mt-3">{{ $message }}</p> @enderror
      </div>
    </div>

    {{-- Options --}}
    <div id="tab-seo" class="tab-panel hidden">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
          <label class="block text-sm font-medium">Stock</label>
          <input type="number" name="stock" min="0" required value="{{ old('stock', $produit->stock) }}"
                 class="mt-1 w-full rounded-xl border px-4 py-2.5">
        </div>
        <div>
          <label class="block text-sm font-medium">Référence interne (SKU)</label>
          <input type="text" name="sku" value="{{ old('sku', $produit->sku ?? '') }}"
                 class="mt-1 w-full rounded-xl border px-4 py-2.5">
        </div>
      </div>
    </div>

    <div class="mt-6 flex items-center justify-between">
      <a href="{{ route('admin.produits.index') }}" class="rounded-full border px-4 py-2 hover:bg-gray-50">Annuler</a>
      <button class="rounded-full bg-purple-600 text-white px-6 py-2.5 hover:bg-purple-700">
        Enregistrer les modifications
      </button>
    </div>
  </form>
</div>

<script>
  // Tabs
  const tabBtns = document.querySelectorAll('.tab-btn');
  const panels  = document.querySelectorAll('.tab-panel');
  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      tabBtns.forEach(b => b.classList.remove('active','bg-purple-50','text-purple-700'));
      btn.classList.add('active','bg-purple-50','text-purple-700');
      panels.forEach(p => p.classList.add('hidden'));
      document.getElementById(btn.dataset.tab).classList.remove('hidden');
    });
  });

  // Dropzone & preview
  const dz = document.getElementById('dropzone');
  const input = document.getElementById('file-input');
  const preview = document.getElementById('preview');

  if (dz && input) {
    dz.addEventListener('click', () => input.click());
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('bg-purple-50'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('bg-purple-50'));
    dz.addEventListener('drop', e => {
      e.preventDefault();
      dz.classList.remove('bg-purple-50');
      input.files = e.dataTransfer.files;
      renderPreview(input.files);
    });
    input.addEventListener('change', () => renderPreview(input.files));
  }

  function renderPreview(files) {
    preview.innerHTML = '';
    [...files].forEach(file => {
      const reader = new FileReader();
      reader.onload = e => {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'h-28 w-full object-cover rounded-xl border';
        preview.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  }
</script>
@endsection
