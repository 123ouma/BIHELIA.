@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-purple-800">Catégories</h1>
    <a href="{{ route('admin.categories.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded-full hover:bg-pink-700">+ Nouvelle catégorie</a>
  </div>

  @if(session('success'))
    <div class="mb-4 bg-green-50 text-green-700 border border-green-200 px-4 py-2 rounded">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="mb-4 bg-red-50 text-red-700 border border-red-200 px-4 py-2 rounded">
      {{ session('error') }}
    </div>
  @endif

  <div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-left">
      <thead class="bg-purple-50 text-purple-800">
        <tr>
          <th class="p-3">Nom</th>
          <th class="p-3">Slug</th>
          <th class="p-3">Produits</th>
          <th class="p-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $c)
          <tr class="border-t">
            <td class="p-3 font-medium">{{ $c->nom }}</td>
            <td class="p-3 text-gray-600">{{ $c->slug }}</td>
            <td class="p-3">{{ $c->produits()->count() }}</td>
            <td class="p-3">
              <a href="{{ route('admin.categories.edit', $c) }}" class="text-blue-600 hover:underline mr-3">Modifier</a>
              <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="p-6 text-center text-gray-500">Aucune catégorie</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $categories->links() }}
  </div>
</div>
@endsection
