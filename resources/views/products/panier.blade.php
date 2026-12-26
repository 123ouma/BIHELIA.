@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-6">
  <h2 class="text-3xl font-bold text-purple-800 mb-6">Mon panier</h2>

  @if(session('success'))
    <div class="mb-4 rounded bg-green-50 text-green-800 px-4 py-3">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="mb-4 rounded bg-red-50 text-red-800 px-4 py-3">
      {{ session('error') }}
    </div>
  @endif

  @if($produits->count())
    <table class="w-full mb-6 text-left border rounded overflow-hidden">
      <thead>
        <tr class="bg-purple-100 text-purple-800">
          <th class="p-3">Produit</th>
          <th class="p-3">Prix</th>
          <th class="p-3">Quantité</th>
          <th class="p-3">Total</th>
          <th class="p-3">Actions</th>
        </tr>
      </thead>
      <tbody class="bg-white">
        @foreach($produits as $produit)
          @php
            $qte = max((int) ($panier[$produit->id] ?? 1), 1);
            $prixUnitaire = $produit->final_price;
            $totalLigne = $prixUnitaire * $qte;
          @endphp

          <tr class="border-b last:border-0">
            <td class="p-3 font-medium text-gray-900">
              {{ $produit->nom }}
              @if($produit->promo_badge)
                <span class="ml-2 bg-pink-200 text-pink-800 text-xs px-2 py-1 rounded">
                  {{ $produit->promo_badge }}
                </span>
              @endif
            </td>

            <td class="p-3 text-gray-700">
              @if($produit->promo_price && $produit->promo_price < $produit->prix)
                <span class="line-through text-gray-400 mr-2">
                  {{ number_format($produit->prix, 2, ',', ' ') }} TND
                </span>
                <span class="text-pink-600 font-bold">
                  {{ number_format($produit->promo_price, 2, ',', ' ') }} TND
                </span>
              @else
                <span class="text-gray-800 font-bold">
                  {{ number_format($produit->prix, 2, ',', ' ') }} TND
                </span>
              @endif
            </td>

            <td class="p-3">
              <form action="{{ route('panier.modifier', $produit->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="number" name="quantite"
                       value="{{ $qte }}" min="1"
                       class="w-20 border rounded px-2 py-1 text-center">
                <button class="text-blue-600 hover:underline text-sm">Mettre à jour</button>
              </form>
            </td>

            <td class="p-3 font-semibold text-purple-800">
              {{ number_format($totalLigne, 2, ',', ' ') }} TND
            </td>

            <td class="p-3">
              <form action="{{ route('panier.supprimer', $produit->id) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                @csrf
                <button class="text-red-600 hover:underline text-sm">Supprimer</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <!-- ✅ Bloc coupon corrigé -->
    <div class="bg-purple-50 border border-purple-200 p-4 rounded mb-6 w-full max-w-md ml-auto">
      <form action="{{ route('appliquer.coupon') }}" method="POST" class="flex items-center gap-2">
        @csrf
        <input type="text" name="code"
               placeholder="Code promo"
               value="{{ session('coupon.code') ?? '' }}"
               class="flex-1 border rounded px-3 py-2 focus:ring focus:ring-purple-200"
               required>
        <button type="submit"
                class="bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-800">
          Appliquer
        </button>
      </form>

      @if(session()->has('coupon'))
        @php $coupon = session('coupon'); @endphp
        <div class="mt-2 text-sm text-green-700">
          ✅ Coupon <strong>{{ $coupon['code'] }}</strong> appliqué :
          @if($coupon['discount_type'] === 'percent')
            -{{ $coupon['discount_value'] }}%
          @else
            -{{ number_format($coupon['discount_value'], 2, ',', ' ') }} TND
          @endif
        </div>
      @endif
    </div>

    <div class="flex items-center justify-between">
      <div class="text-lg">
        <span class="text-gray-600 mr-2">Total :</span>
        <span class="font-bold text-purple-800">{{ number_format($total, 2, ',', ' ') }} TND</span>
      </div>

      <div class="flex items-center gap-3">
        <form action="{{ route('panier.vider') }}" method="POST" onsubmit="return confirm('Vider le panier ?')">
          @csrf
          <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
            Vider le panier
          </button>
        </form>

        <a href="{{ route('checkout') }}"
           class="bg-pink-600 text-white px-6 py-2 rounded-full hover:bg-pink-700 shadow">
          Passer au paiement
        </a>
      </div>
    </div>

  @else
    <p class="text-gray-600">Votre panier est vide.</p>
    <a href="{{ route('products.index') }}" class="text-purple-700 underline mt-4 inline-block">
      ← Retour aux produits
    </a>
  @endif
</div>
@endsection
