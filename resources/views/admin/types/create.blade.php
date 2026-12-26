@extends('layouts.admin')

@section('content')
<div class="max-w-md mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Nouveau type</h1>

  <form method="POST" action="{{ route('admin.types.store') }}" class="space-y-4">
    @csrf
    <div>
      <label class="block text-sm mb-1">Nom</label>
      <input name="nom" value="{{ old('nom') }}" class="w-full border rounded px-3 py-2">
      @error('nom')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <button class="px-4 py-2 rounded bg-purple-600 text-white">Enregistrer</button>
    <a href="{{ route('admin.types.index') }}" class="ml-2 text-gray-600">Annuler</a>
  </form>
</div>
@endsection
