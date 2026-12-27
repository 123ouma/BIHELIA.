@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
  <h1 class="text-2xl font-bold mb-4">Créer un nouveau coupon</h1>

  <form method="POST" action="{{ route('admin.coupons.store') }}">
    @csrf

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Code du coupon</label>
      <input type="text" name="code" value="{{ old('code') }}" class="w-full border rounded p-2" required>
      @error('code') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Type de réduction</label>
      <select name="discount_type" class="w-full border rounded p-2" required>
        <option value="">-- Choisir --</option>
        <option value="percent" {{ old('discount_type')=='percent'?'selected':'' }}>Pourcentage (%)</option>
        <option value="amount" {{ old('discount_type')=='amount'?'selected':'' }}>Montant fixe (TND)</option>
      </select>
      @error('discount_type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Valeur de la réduction</label>
      <input type="number" name="discount_value" step="0.01" value="{{ old('discount_value') }}" class="w-full border rounded p-2" required>
      @error('discount_value') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
      <div>
        <label class="block text-sm font-medium mb-1">Date de début</label>
        <input type="date" name="starts_at" value="{{ old('starts_at') }}" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Date de fin</label>
        <input type="date" name="ends_at" value="{{ old('ends_at') }}" class="w-full border rounded p-2">
      </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
      <div>
        <label class="block text-sm font-medium mb-1">Limite d'utilisation</label>
        <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" class="w-full border rounded p-2" min="1">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Nombre maximum d’utilisations (optionnel)</label>
        <input type="number" name="max_uses" value="{{ old('max_uses') }}" class="w-full border rounded p-2" min="1">
      </div>
    </div>

    <div class="mb-4 flex items-center">
      <input type="checkbox" name="active" value="1" {{ old('active') ? 'checked' : '' }} class="mr-2">
      <label class="text-sm font-medium">Coupon actif</label>
    </div>

    <div class="flex justify-end">
      <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 bg-gray-300 rounded mr-2">Annuler</a>
      <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Créer</button>
    </div>
  </form>
</div>
@endsection
