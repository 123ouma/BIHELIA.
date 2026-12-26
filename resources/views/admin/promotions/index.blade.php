@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Promotions</h1>
    <a href="{{ route('admin.promotions.create') }}" class="px-4 py-2 rounded bg-purple-600 text-white">Ajouter</a>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Nom</th>
          <th class="px-4 py-2">Type</th>
          <th class="px-4 py-2">Valeur</th>
          <th class="px-4 py-2">Cible</th>
          <th class="px-4 py-2">Période</th>
          <th class="px-4 py-2">Active</th>
          <th class="px-4 py-2 text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($promotions as $p)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $p->nom }}</td>
            <td class="px-4 py-2">{{ $p->discount_type }}</td>
            <td class="px-4 py-2">
              @if($p->discount_type==='percent') {{ rtrim(rtrim($p->discount_value,'0'),'.') }}% @else {{ number_format($p->discount_value,2) }} TND @endif
            </td>
            <td class="px-4 py-2">{{ $p->scope }}</td>
            <td class="px-4 py-2 text-gray-500">
              {{ $p->starts_at? $p->starts_at->format('d/m/Y'): '—' }} → {{ $p->ends_at? $p->ends_at->format('d/m/Y'): '—' }}
            </td>
            <td class="px-4 py-2">{{ $p->active ? 'Oui' : 'Non' }}</td>
            <td class="px-4 py-2 text-right space-x-2">
              <a href="{{ route('admin.promotions.edit',$p) }}" class="px-3 py-1 rounded bg-yellow-500 text-white">Éditer</a>
              <form action="{{ route('admin.promotions.destroy',$p) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Supprimer ?')" class="px-3 py-1 rounded bg-red-600 text-white">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td class="px-4 py-6 text-center text-gray-500" colspan="7">Aucune promotion</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $promotions->links() }}</div>
</div>
@endsection
