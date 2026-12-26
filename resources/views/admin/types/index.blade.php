@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Types de produits</h1>
    <a href="{{ route('admin.types.create') }}" class="px-3 py-2 rounded bg-purple-600 text-white">Nouveau type</a>
  </div>

  @if(session('success'))
    <div class="mb-3 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
  @endif

  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Nom</th>
          <th class="px-4 py-2">Slug</th>
          <th class="px-4 py-2"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($types as $t)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $t->nom }}</td>
            <td class="px-4 py-2 text-center">{{ $t->slug }}</td>
            <td class="px-4 py-2 text-right">
              <a href="{{ route('admin.types.edit', $t) }}" class="text-purple-700 hover:underline">Modifier</a>
              <form method="POST" action="{{ route('admin.types.destroy', $t) }}" class="inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Supprimer ?')" class="ml-2 text-red-600 hover:underline">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Aucun type</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $types->links() }}</div>
</div>
@endsection
