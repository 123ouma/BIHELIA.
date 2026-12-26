@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-8">

  {{-- KPI --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6">
    <x-kpi label="Produits"  :value="$stats['produits']"  />
    <x-kpi label="Catégories" :value="$stats['categories']" />
    <x-kpi label="Types"      :value="$stats['types']" />
    <x-kpi label="Commandes"  :value="$stats['commandes']" />
    <x-kpi label="Ventes (mois)" :value="number_format($stats['ventesMois'], 2).' TND'" />
    <x-kpi label="Msgs non lus" :value="$stats['messages_non_lus']" />
  </div>

  {{-- Raccourcis --}}
  <div class="bg-white border rounded-2xl p-5 shadow-sm">
    <h2 class="text-lg font-semibold mb-4">Raccourcis</h2>
    <div class="flex flex-wrap gap-3">
      <a href="{{ route('admin.produits.index') }}" class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700">Produits</a>
      <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-full bg-gray-900 text-white hover:bg-black/90">Catégories</a>
      <a href="{{ route('admin.types.index') }}" class="px-4 py-2 rounded-full bg-gray-700 text-white hover:bg-gray-800">Types</a>
      <a href="{{ route('admin.commandes.index') }}" class="px-4 py-2 rounded-full bg-pink-500 text-white hover:bg-pink-600">Commandes</a>
      <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 rounded-full bg-indigo-500 text-white hover:bg-indigo-600">Coupons</a>
      <a href="{{ route('admin.messages.index') }}" class="px-4 py-2 rounded-full bg-teal-600 text-white hover:bg-teal-700">Messages</a>
    </div>
  </div>

  {{-- Commandes par statut --}}
  <div class="bg-white border rounded-2xl p-5 shadow-sm">
    <h2 class="text-lg font-semibold mb-4">Commandes par statut</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
      @foreach($labelsStatut as $key => $label)
        <div class="border rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500">{{ $label }}</p>
          <p class="mt-1 text-2xl font-bold">{{ $parStatut[$key] ?? 0 }}</p>
        </div>
      @endforeach
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Dernières commandes --}}
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Dernières commandes</h2>
        <a href="{{ route('admin.commandes.index') }}" class="text-sm text-purple-700 hover:underline">Tout voir</a>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left">#</th>
              <th class="px-4 py-2 text-left">Client</th>
              <th class="px-4 py-2 text-left">Total</th>
              <th class="px-4 py-2 text-left">Statut</th>
              <th class="px-4 py-2 text-left">Date</th>
              <th class="px-4 py-2"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($dernieresCommandes as $c)
              <tr class="border-t">
                <td class="px-4 py-2 font-medium">#{{ $c->id }}</td>
                <td class="px-4 py-2">{{ $c->user->name ?? '—' }}</td>
                <td class="px-4 py-2 font-semibold">{{ number_format($c->total,2) }} TND</td>
                <td class="px-4 py-2">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs
                  @class([
                    'bg-yellow-100 text-yellow-800' => $c->status === 'pending',
                    'bg-blue-100 text-blue-800'     => $c->status === 'confirmed',
                    'bg-indigo-100 text-indigo-800' => $c->status === 'shipped',
                    'bg-green-100 text-green-800'   => $c->status === 'delivered',
                    'bg-red-100 text-red-800'       => $c->status === 'cancelled',
                  ])">{{ $labelsStatut[$c->status] ?? $c->status }}</span>
                </td>
                <td class="px-4 py-2">{{ $c->created_at?->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-2 text-right">
                  <a class="text-purple-700 hover:underline" href="{{ route('admin.commandes.show', $c) }}">Détails</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune commande</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- Derniers messages de contact --}}
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers messages de contact</h2>
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-purple-700 hover:underline">Tout voir</a>
      </div>
      <ul class="divide-y">
        @forelse($derniersMessages as $m)
          <li class="py-3 flex items-start justify-between">
            <div>
              <p class="font-medium">{{ $m->name }} <span class="text-xs text-gray-500">&lt;{{ $m->email }}&gt;</span></p>
              <p class="text-sm text-gray-600 line-clamp-1">{{ $m->subject ?? '—' }} — {{ $m->message }}</p>
            </div>
            <a href="{{ route('admin.messages.show', $m) }}" class="text-sm text-purple-700 hover:underline">Ouvrir</a>
          </li>
        @empty
          <li class="py-6 text-center text-gray-500">Aucun message</li>
        @endforelse
      </ul>
    </div>
  </div>

  {{-- Derniers produits + Derniers coupons --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers produits</h2>
        <a href="{{ route('admin.produits.index') }}" class="text-sm text-purple-700 hover:underline">Gérer</a>
      </div>
      <div class="grid sm:grid-cols-2 gap-4">
        @forelse($produitsRecents as $p)
          <div class="border rounded-xl p-4">
            <p class="font-medium">{{ $p->nom }}</p>
            <p class="text-sm text-gray-500">{{ number_format($p->prix,2) }} TND</p>
            <p class="text-xs text-gray-400 mt-1">Ajouté le {{ $p->created_at?->format('d/m/Y') }}</p>
          </div>
        @empty
          <p class="text-gray-500">Aucun produit récent.</p>
        @endforelse
      </div>
    </div>

    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers coupons</h2>
        <a href="{{ route('admin.coupons.index') }}" class="text-sm text-purple-700 hover:underline">Gérer</a>
      </div>
      <ul class="divide-y">
        @forelse($couponsRecents as $c)
          <li class="py-3 flex items-center justify-between">
            <div>
              <p class="font-mono font-semibold">{{ $c->code }}</p>
              <p class="text-xs text-gray-500">
                {{ strtoupper($c->type) }} : {{ $c->value }}
                @if($c->type === 'percent') %
                @else TND
                @endif
                — {{ $c->active ? 'Actif' : 'Inactif' }}
              </p>
            </div>
            <a href="{{ route('admin.coupons.edit', $c) }}" class="text-sm text-purple-700 hover:underline">Modifier</a>
          </li>
        @empty
          <li class="py-6 text-center text-gray-500">Aucun coupon</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

{{-- Petit composant Blade inline pour les KPI (place-le en bas du fichier ou dans resources/views/components/kpi.blade.php) --}}
@once
  @push('components')
  @endpush
@endonce

@php
  // Si tu n’utilises pas les components Blade, remplace ce bloc par un simple partial.
@endphp

@component('components.kpi', ['label' => '', 'value' => '']) @endcomponent
