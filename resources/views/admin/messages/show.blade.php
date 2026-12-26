@extends('layouts.admin')

@section('content')
<div class="bg-white border rounded-2xl p-6 space-y-4">
  <div class="flex items-center justify-between">
    <h1 class="text-xl font-semibold">Message #{{ $message->id }}</h1>
    <form method="POST" action="{{ route('admin.messages.destroy',$message) }}"
          onsubmit="return confirm('Supprimer ce message ?')">
      @csrf @method('DELETE')
      <button class="px-3 py-2 rounded bg-red-500 text-white">Supprimer</button>
    </form>
  </div>

  <dl class="grid sm:grid-cols-2 gap-4">
    <div><dt class="text-xs text-gray-500">Nom</dt><dd class="font-medium">{{ $message->name }}</dd></div>
    <div><dt class="text-xs text-gray-500">Email</dt><dd class="font-medium">{{ $message->email }}</dd></div>
    @if($message->phone)
      <div><dt class="text-xs text-gray-500">Téléphone</dt><dd class="font-medium">{{ $message->phone }}</dd></div>
    @endif
    <div><dt class="text-xs text-gray-500">Sujet</dt><dd class="font-medium">{{ $message->subject }}</dd></div>
    <div><dt class="text-xs text-gray-500">Reçu</dt><dd class="font-medium">{{ $message->created_at?->format('d/m/Y H:i') }}</dd></div>
    <div><dt class="text-xs text-gray-500">Lu le</dt><dd class="font-medium">{{ $message->read_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
  </dl>

  <div class="p-4 bg-gray-50 rounded-md whitespace-pre-wrap">{{ $message->message }}</div>

  <form method="POST" action="{{ route('admin.messages.update',$message) }}" class="flex items-center gap-3">
    @csrf @method('PUT')
    <label class="text-sm">Statut:</label>
    <select name="status" class="border rounded px-3 py-2">
      @foreach(['new'=>'Nouveau','read'=>'Lu','in_progress'=>'En cours','closed'=>'Clôturé'] as $k=>$v)
        <option value="{{ $k }}" @selected($message->status===$k)>{{ $v }}</option>
      @endforeach
    </select>
    <button class="px-4 py-2 rounded bg-purple-600 text-white">Enregistrer</button>
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-600 hover:underline">Retour</a>
  </form>
</div>
@endsection
