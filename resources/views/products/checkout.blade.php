@extends('layouts.app')

@section('content')
{{-- Section Hero --}}
<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Paiement</h1>
    <p class="mt-2 text-gray-600">Renseignez vos informations pour finaliser la commande.</p>
  </div>
</section>

<section class="py-10 bg-white px-6">
  <div class="max-w-7xl mx-auto grid gap-8 lg:grid-cols-3">
    
    {{-- Colonne Formulaire --}}
    <div class="lg:col-span-2">
      {{-- Messages d’erreurs --}}
      @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
          <div class="font-semibold mb-1">Veuillez corriger les champs suivants :</div>
          <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('payer') }}" class="bg-white rounded-2xl shadow-sm border p-6 space-y-6">
        @csrf

        {{-- Informations client --}}
        <div>
          <h2 class="text-lg font-semibold text-purple-900">Informations de livraison</h2>
          <p class="text-sm text-gray-500">Ces informations nous permettent de livrer votre commande.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input type="text" name="full_name"
                   value="{{ old('full_name', Auth::user()->name ?? '') }}"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
            <input type="tel" name="phone" value="{{ old('phone') }}"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email"
                   value="{{ old('email', Auth::user()->email ?? '') }}"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement *</label>
            <select name="payment_mode" id="payment_mode"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
              <option value="cash" @selected(old('payment_mode') === 'cash')>Paiement à la livraison</option>
              <option value="carte" @selected(old('payment_mode') === 'carte')>Carte bancaire</option>
            </select>

            {{-- Compatibilité si ton contrôleur attend "mode" --}}
            <input type="hidden" name="mode" id="mode_compat" value="{{ old('payment_mode', 'cash') }}">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Adresse de livraison *</label>
          <textarea name="address" rows="4"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500"
                    placeholder="Rue, numéro, immeuble, ville, code postal"
                    required>{{ old('address') }}</textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Note (optionnel)</label>
          <textarea name="note" rows="3"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500"
                    placeholder="Précisions sur la livraison, code interphone, etc.">{{ old('note') }}</textarea>
        </div>

        <div class="pt-2">
          <button type="submit"
                  class="w-full sm:w-auto inline-flex items-center gap-2 rounded-full bg-pink-600 text-white px-6 py-3 font-medium hover:bg-pink-700">
            Confirmer et payer
          </button>
          <a href="{{ route('panier') }}" class="ml-3 text-sm text-gray-600 hover:underline">Retour au panier</a>
        </div>
      </form>
    </div>

    {{-- Colonne Récapitulatif --}}
    <aside>
      <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h2 class="text-lg font-semibold text-purple-900 mb-4">Votre commande</h2>

        @php
          $totalProduits = 0;
        @endphp

        <ul class="space-y-4">
          @foreach($produits as $p)
            @php
              $qte = (int) ($panier[$p->id] ?? 0);
              if ($qte <= 0) continue;
              $unit = $p->final_price;
              $subtotal = $unit * $qte;
              $totalProduits += $subtotal;
            @endphp

            <li class="flex items-center gap-3">
              <img src="{{ $p->image_url ?? asset('images/default.png') }}"
                   alt="{{ $p->nom }}" class="w-14 h-14 object-contain rounded border">
              <div class="flex-1">
                <div class="font-medium text-sm text-gray-900">
                  {{ $p->nom }}
                  @if($p->promo_badge)
                    <span class="ml-2 bg-pink-200 text-pink-800 text-xs px-2 py-1 rounded">
                      {{ $p->promo_badge }}
                    </span>
                  @endif
                </div>
                <div class="text-xs text-gray-500">Qté : {{ $qte }}</div>
              </div>
              <div class="text-sm text-gray-800">
                {{ number_format($subtotal, 2, ',', ' ') }} TND
              </div>
            </li>
          @endforeach
        </ul>

        <div class="my-5 border-t"></div>

        @php
          $totalAvantCoupon = $totalProduits;
          // Application du coupon
          if(session()->has('coupon')) {
              $coupon = session('coupon');
              if ($coupon['discount_type'] === 'percent') {
                  $totalProduits -= ($totalProduits * $coupon['discount_value'] / 100);
              } elseif ($coupon['discount_type'] === 'fixed') {
                  $totalProduits -= $coupon['discount_value'];
              }
              $totalProduits = max($totalProduits, 0);
          }
          $totalFinal = $totalProduits + ($fraisLivraison ?? 0);
        @endphp

        <dl class="space-y-2 text-sm">
          <div class="flex justify-between">
            <dt class="text-gray-600">Sous-total</dt>
            <dd class="font-medium">{{ number_format($totalAvantCoupon, 2, ',', ' ') }} TND</dd>
          </div>

          @if(session()->has('coupon'))
            <div class="flex justify-between text-green-700">
              <dt>Coupon ({{ $coupon['code'] }})</dt>
              <dd>
                -@if($coupon['discount_type'] === 'percent')
                  {{ $coupon['discount_value'] }}%
                @else
                  {{ number_format($coupon['discount_value'], 2, ',', ' ') }} TND
                @endif
              </dd>
            </div>
          @endif

          <div class="flex justify-between">
            <dt class="text-gray-600">Frais de livraison</dt>
            <dd class="font-medium">{{ number_format($fraisLivraison ?? 0, 2, ',', ' ') }} TND</dd>
          </div>

          <div class="flex justify-between text-base pt-2 border-t">
            <dt class="font-semibold text-gray-900">Total</dt>
            <dd class="font-semibold text-gray-900">{{ number_format($totalFinal, 2, ',', ' ') }} TND</dd>
          </div>
        </dl>

        <p class="text-xs text-gray-500 mt-4">
          En validant, vous acceptez nos conditions générales de vente.
        </p>
      </div>
    </aside>
  </div>
</section>

{{-- Script pour synchroniser "mode" et "payment_mode" --}}
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('payment_mode');
    const hidden = document.getElementById('mode_compat');
    if (sel && hidden) {
      const sync = () => hidden.value = sel.value;
      sel.addEventListener('change', sync);
      sync();
    }
  });
</script>
@endsection
