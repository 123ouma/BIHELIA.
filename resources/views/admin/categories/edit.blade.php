@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-6">
  <h1 class="text-2xl font-bold text-purple-800 mb-6">Modifier une catégorie</h1>

  @if ($errors->any())
    <div class="mb-4 bg-red-50 text-red-700 border border-red-200 px-4 py-2 rounded">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.categories.update', $categorie) }}" method="POST" class="bg-white border rounded-xl p-6 space-y-4">
    @csrf
    @method('PUT')
    <div>
      <label class="block text-sm mb-1">Nom</label>
      <input name="nom" value="{{ old('nom', $categorie->nom) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm mb-1">Description (optionnelle)</label>
      <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description', $categorie->description) }}</textarea>
    </div>
    <div class="flex gap-3">
      <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 border rounded">Annuler</a>
      <button class="px-4 py-2 bg-pink-600 text-white rounded hover:bg-pink-700">Enregistrer</button>
    </div>
  </form>
</div>
@endsection
