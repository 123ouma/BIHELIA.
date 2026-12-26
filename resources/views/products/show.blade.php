@extends('layouts.app')

@section('content')
<section class="py-16 bg-white px-6">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10">

    {{-- Galerie --}}
    <div>
      @php
        // Normaliser images -> tableau
        $imgs = is_array($produit->images)
                  ? $produit->images
                  : (empty($produit->images) ? [] : [$produit->images]);
      @endphp

      <div class="swiper">
        <div class="swiper-wrapper">
          @if(count($imgs))
            @foreach($imgs as $image)
              <div class="swiper-slide">
                {{-- si tu stockes les fichiers dans storage/app/public/produits --}}
                <img src="{{ asset('storage/produits/'.$image) }}" alt="{{ $produit->nom }}" class="rounded-lg shadow mx-auto">
              </div>
            @endforeach
          @else
            <div class="swiper-slide">
              <img src="{{ $produit->image_url }}" alt="{{ $produit->nom }}" class="rounded-lg shadow mx-auto">
            </div>
          @endif
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>

    {{-- Infos produit --}}
    <div class="space-y-6">
      <h1 class="text-3xl font-bold text-purple-800">{{ $produit->nom }}</h1>

      <p class="text-gray-700 text-lg">{{ $produit->description }}</p>

      <div>
        <h2 class="font-semibold text-purple-700 mb-2">Ingrédients & conseils</h2>
        <ul class="list-disc list-inside text-gray-600 space-y-1">
          @if(!empty($produit->ingredients)) <li>{{ $produit->ingredients }}</li> @endif
          @if(!empty($produit->conseils))    <li>{{ $produit->conseils }}</li> @endif
        </ul>
      </div>

      @php
        $prixBase    = (float) $produit->prix;
        $promoPrix   = $produit->promo_price;   // null s'il n'y a pas de promo
        $promoBadge  = $produit->promo_badge;   // ex: -20% / -5 TND
        $enPromo     = !is_null($promoPrix);
      @endphp

      <div class="flex items-center gap-3">
        @if($enPromo)
          <span class="text-2xl text-pink-600 font-bold">{{ number_format($promoPrix, 2, ',', ' ') }} TND</span>
          <span class="text-gray-500 line-through">{{ number_format($prixBase, 2, ',', ' ') }} TND</span>
          @if($promoBadge)
            <span class="text-sm bg-red-100 text-red-600 px-2 py-0.5 rounded-full">{{ $promoBadge }}</span>
          @endif
        @else
          <span class="text-2xl text-pink-600 font-bold">{{ number_format($prixBase, 2, ',', ' ') }} TND</span>
        @endif
      </div>

      <p class="text-sm {{ $produit->disponible ? 'text-green-600' : 'text-red-600' }}">
        {{ $produit->disponible ? 'En stock' : 'Rupture de stock' }}
      </p>

      <form method="POST" action="{{ route('panier.ajouter', $produit->id) }}">
        @csrf
        <button type="submit" class="bg-pink-500 text-white px-6 py-3 rounded-full hover:bg-pink-600 transition">
          Ajouter au panier
        </button>
      </form>
    </div>
  </div>
</section>

{{-- SwiperJS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper('.swiper', {
    loop: true,
    pagination: { el: '.swiper-pagination' },
  });
</script>
@endsection
