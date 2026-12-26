@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Coupons</h1>
    <a href="{{ route('admin.coupons.create') }}" class="px-3 py-2 rounded bg-indigo-600 text-white">Nouveau</a>
  </div>
  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Code</th>
          <th class="px-4 py-2 text-center">Type</th>
          <th class="px-4 py-2 text-center">Valeur</th>
          <th class="px-4 py-2 text-center">Utilisations</th>
          <th class="px-4 py-2 text-center">Actif</th>
          <th class="px-4 py-2 text-center">Valide du</th>
          <th class="px-4 py-2 text-center">au</th>
          <th class="px-4 py-2 text-right"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($coupons as $c)
          <tr class="border-t">
            <td class="px-4 py-2 font-mono">{{ $c->code }}</td>
            <td class="px-4 py-2 text-center">{{ $c->discount_type }}</td>
            <td class="px-4 py-2 text-center">
              {{ $c->discount_value }} {{ $c->discount_type === 'percent' ? '%' : 'TND' }}
            </td>
            <td class="px-4 py-2 text-center">
              {{ $c->used_count }}/{{ $c->usage_limit ?? $c->max_uses ?? '∞' }}
            </td>
            <td class="px-4 py-2 text-center">{{ $c->active ? 'Oui' : 'Non' }}</td>
            <td class="px-4 py-2 text-center">{{ $c->starts_at ? $c->starts_at->format('d/m/Y') : '-' }}</td>
            <td class="px-4 py-2 text-center">{{ $c->ends_at ? $c->ends_at->format('d/m/Y') : '-' }}</td>
            <td class="px-4 py-2 text-right">
              <a href="{{ route('admin.coupons.edit', $c) }}" class="text-purple-700 hover:underline">Modifier</a>
              <form class="inline" method="POST" action="{{ route('admin.coupons.destroy', $c) }}">
                @csrf
                @method('DELETE')
                <button class="ml-2 text-red-600 hover:underline" onclick="return confirm('Supprimer ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Aucun coupon trouvé</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $coupons->links() }}</div>
</div>
@endsection
