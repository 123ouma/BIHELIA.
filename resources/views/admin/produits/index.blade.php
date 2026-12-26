@extends('layouts.admin')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
    <div>
      <h1 class="text-2xl font-extrabold text-purple-800">Produits • Administration</h1>
      <p class="text-gray-600">Gérez votre catalogue ({{ $countAll }} au total, {{ $countStock }} en stock).</p>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('admin.produits.create') }}"
         class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700">+ Nouveau produit</a>
      {{-- place-holder: import/export si تحب --}}
      {{-- <a href="#" class="px-4 py-2 rounded-full border">Importer</a> --}}
    </div>
  </div>

  {{-- Filtres / Recherche --}}
  <form method="GET" class="bg-white border rounded-2xl p-4 grid md:grid-cols-12 gap-3">
    <div class="md:col-span-4">
      <input type="text" name="q" value="{{ request('q') }}"
             placeholder="Rechercher: nom, description…"
             class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
    </div>

    <div class="md:col-span-3">
      <select name="categorie_id"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Toutes les catégories</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" @selected(request('categorie_id')==$cat->id)>{{ $cat->nom }}</option>
        @endforeach
      </select>
    </div>

    <div class="md:col-span-3">
      <select name="type_id"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Tous les types</option>
        @foreach($types as $t)
          <option value="{{ $t->id }}" @selected(request('type_id')==$t->id)>{{ $t->nom }}</option>
        @endforeach
      </select>
    </div>

    <div class="md:col-span-2">
      <select name="disponible"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Stock: Tous</option>
        <option value="1" @selected(request('disponible')==='1')>En stock</option>
        <option value="0" @selected(request('disponible')==='0')>Rupture</option>
      </select>
    </div>

    <div class="md:col-span-3">
      <select name="tri"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Trier par: Plus récents</option>
        <option value="nom_asc"  @selected($tri==='nom_asc')>Nom (A→Z)</option>
        <option value="nom_desc" @selected($tri==='nom_desc')>Nom (Z→A)</option>
        <option value="prix_asc"  @selected($tri==='prix_asc')>Prix croissant</option>
        <option value="prix_desc" @selected($tri==='prix_desc')>Prix décroissant</option>
      </select>
    </div>

    <div class="md:col-span-2">
      <button class="w-full rounded-xl bg-pink-500 text-white px-4 py-2.5 hover:bg-pink-600">Filtrer</button>
    </div>

    @if(collect(request()->only(['q','categorie_id','type_id','disponible','tri']))->filter()->isNotEmpty())
      <div class="md:col-span-12 text-right">
        <a href="{{ route('admin.produits.index') }}" class="text-sm text-gray-500 hover:underline">Réinitialiser</a>
      </div>
    @endif
  </form>

  {{-- Tableau --}}
  <div class="bg-white border rounded-2xl">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
          <tr>
            <th class="px-3 py-2 text-left">#</th>
            <th class="px-3 py-2 text-left">Produit</th>
            <th class="px-3 py-2 text-left">Catégorie</th>
            <th class="px-3 py-2 text-left">Type</th>
            <th class="px-3 py-2 text-left">Prix</th>
            <th class="px-3 py-2 text-left">Statut</th>
            <th class="px-3 py-2 text-left">Créé le</th>
            <th class="px-3 py-2 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($produits as $p)
            @php
              $img = $p->image_url;
              $prixBase = (float)$p->prix;
              $promo    = $p->final_price;
            @endphp
            <tr class="border-t">
              <td class="px-3 py-2 align-middle">{{ $p->id }}</td>

              <td class="px-3 py-2">
                <div class="flex items-center gap-3">
                  <img src="{{ $img }}" class="w-12 h-12 object-contain border rounded" alt="">
                  <div>
                    <div class="font-medium text-purple-900">{{ $p->nom }}</div>
                    <div class="text-xs text-gray-500 line-clamp-1">{{ $p->description }}</div>
                    <div class="mt-1 flex gap-2">
                      @if(!empty($p->is_nouveau))
                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Nouveau</span>
                      @endif
                      @if(!empty($p->is_populaire))
                        <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">Populaire</span>
                      @endif
                      @if($p->promo_badge)
                        <span class="text-[10px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full">{{ $p->promo_badge }}</span>
                      @endif
                    </div>
                  </div>
                </div>
              </td>

              <td class="px-3 py-2">{{ $p->category->nom ?? '—' }}</td>

              <td class="px-3 py-2">
                {{-- إذا عندك علاقة type() --}}
                {{ optional($p->type)->nom ?? ($p->type ?? '—') }}
              </td>

       <td class="px-3 py-2">
    @if($p->final_price < $p->prix)
        <div class="flex items-baseline gap-2">
            <span class="text-pink-600 font-semibold">
                {{ number_format($p->final_price, 2, ',', ' ') }} TND
            </span>
            <span class="text-xs line-through text-gray-500">
                {{ number_format($p->prix, 2, ',', ' ') }} TND
            </span>
        </div>
    @else
        <span class="font-semibold">
            {{ number_format($p->prix, 2, ',', ' ') }} TND
        </span>
    @endif
</td>

              <td class="px-3 py-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs
                  {{ $p->disponible ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                  {{ $p->disponible ? 'En stock' : 'Rupture' }}
                </span>
              </td>

              <td class="px-3 py-2">{{ $p->created_at?->format('d/m/Y') }}</td>

              <td class="px-3 py-2 text-right">
                <div class="inline-flex items-center gap-2">
                  <a href="{{ route('admin.produits.edit', $p) }}"
                     class="text-purple-700 hover:underline">Modifier</a>
                  <form method="POST" action="{{ route('admin.produits.destroy', $p) }}"
                        onsubmit="return confirm('Supprimer ce produit ?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline">Supprimer</button>
                  </form>
                  {{-- Lien public facultatif --}}
                  <a href="{{ route('products.show', $p->id) }}" target="_blank"
                     class="text-gray-500 hover:underline">Voir</a>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="px-3 py-10 text-center text-gray-500">Aucun produit.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-3 border-t">
      {{ $produits->links() }}
    </div>
  </div>

</div>
@endsection
