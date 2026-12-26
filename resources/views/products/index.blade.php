@extends('layouts.app')

@section('content')

{{-- Hero --}}
<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Nos produits</h1>
    <p class="mt-2 text-gray-600">Trouvez le soin idéal pour vos cheveux.</p>
  </div>
</section>

{{-- Barre de recherche + filtres --}}
<section class="bg-white/70 backdrop-blur py-6 px-6 border-b">
  <form method="GET" action="{{ route('products.index') }}" class="max-w-7xl mx-auto grid gap-3 md:grid-cols-12">
    <div class="md:col-span-4">
      <input name="q" value="{{ request('q') }}" type="text" placeholder="Rechercher un produit…"
             class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
    </div>

    <div class="md:col-span-2">
      @php $types = $types ?? ['Huile','Sérum','Masque','Shampooing']; @endphp
      <select name="type" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Tous les types</option>
        @foreach($types as $t)
          <option value="{{ $t }}" @selected(request('type')===$t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>

    <div class="md:col-span-3">
      @if(isset($categories) && $categories instanceof \Illuminate\Support\Collection && $categories->count())
        <select name="categorie_id" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
          <option value="">Toutes les catégories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string)request('categorie_id')===(string)$cat->id)>
              {{ $cat->nom }}
            </option>
          @endforeach
        </select>
      @else
        @php $fallbackCats = ['Cheveux secs','Cheveux gras','Cheveux abîmés','Bouclés']; @endphp
        <select name="categorie" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
          <option value="">Toutes les catégories</option>
          @foreach($fallbackCats as $c)
            <option value="{{ $c }}" @selected(request('categorie')===$c)>{{ $c }}</option>
          @endforeach
        </select>
      @endif
    </div>

    <div class="md:col-span-2">
      <select name="tri" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Plus récents</option>
        <option value="prix_asc"  @selected(request('tri')==='prix_asc')>Prix croissant</option>
        <option value="prix_desc" @selected(request('tri')==='prix_desc')>Prix décroissant</option>
      </select>
    </div>

    <div class="md:col-span-1">
      <button class="w-full rounded-xl bg-pink-500 text-white px-4 py-2.5 hover:bg-pink-600">Filtrer</button>
    </div>
  </form>
</section>

{{-- Grille de produits --}}
<section class="py-10 bg-purple-50 px-6">
  <div class="max-w-7xl mx-auto">
    @if($produits->count() === 0)
      <div class="bg-white border rounded-2xl p-10 text-center">
        <p class="text-gray-600">Aucun produit ne correspond à votre recherche.</p>
        <a href="{{ route('products.index') }}" class="mt-3 inline-block text-purple-700 hover:underline">Voir tous les produits</a>
      </div>
    @else
      <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($produits as $produit)
          @php
            $prixBase    = (float) $produit->prix;
            $promoPrix   = $produit->promo_price;
            $enPromo     = !is_null($promoPrix);
            $promoBadge  = $produit->promo_badge;
          @endphp

          <div class="bg-white rounded-2xl shadow-sm border hover:shadow-md transition p-4 flex flex-col">
            <a href="{{ route('products.show', $produit->id) }}" class="block relative">

              {{-- Badges --}}
              <div class="absolute top-2 left-2 flex gap-2 z-10">
                @if($promoBadge)
                  <span class="text-[11px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full">{{ $promoBadge }}</span>
                @endif
                @if(!empty($produit->is_nouveau))
                  <span class="text-[11px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Nouveau</span>
                @endif
                @if(!empty($produit->is_populaire))
                  <span class="text-[11px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">Populaire</span>
                @endif
              </div>

              {{-- Image avec état de stock --}}
              <div class="relative">
                <img
                  src="{{ $produit->image_url }}"
                  alt="{{ e($produit->nom) }}"
                  class="h-52 w-full object-contain mb-3 {{ !$produit->disponible ? 'opacity-50 grayscale' : '' }}">
                
                @if(!$produit->disponible)
                  <div class="absolute inset-0 flex items-center justify-center bg-white/60 backdrop-blur-sm rounded-xl">
                    <span class="text-red-600 font-semibold text-sm">En rupture de stock</span>
                  </div>
                @endif
              </div>

              <h3 class="font-semibold text-purple-900 line-clamp-2 min-h-[3.2rem]">{{ $produit->nom }}</h3>
            </a>

            <div class="mt-3 flex items-center justify-between">
              @if($enPromo)
                <div class="flex items-baseline gap-2">
                  <span class="text-pink-600 font-bold">{{ number_format($promoPrix, 2, ',', ' ') }} TND</span>
                  <span class="text-xs text-gray-500 line-through">{{ number_format($prixBase, 2, ',', ' ') }} TND</span>
                </div>
              @else
                <span class="text-pink-600 font-bold">{{ number_format($prixBase, 2, ',', ' ') }} TND</span>
              @endif
              <span class="text-xs text-yellow-500">★★★★★</span>
            </div>

            {{-- Boutons --}}
            <div class="mt-4 grid grid-cols-2 gap-2">
              <a href="{{ route('products.show', $produit->id) }}"
                 class="text-center rounded-full border px-3 py-2 text-sm hover:bg-gray-50">Détails</a>

              @if($produit->disponible)
                <form method="POST" action="{{ route('panier.ajouter', $produit->id) }}">
                  @csrf
                  <button class="w-full rounded-full bg-pink-500 text-white px-3 py-2 text-sm hover:bg-pink-600">
                    Ajouter
                  </button>
                </form>
              @else
                <button disabled
                        class="w-full rounded-full bg-gray-300 text-gray-500 px-3 py-2 text-sm cursor-not-allowed">
                  Indisponible
                </button>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-8">
        {{ $produits->withQueryString()->links() }}
      </div>
    @endif
  </div>
</section>

@endsection
