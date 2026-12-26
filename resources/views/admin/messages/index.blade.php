@extends('layouts.admin')

@section('content')
<div class="bg-white border rounded-2xl p-6">
  <div class="flex items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Messages reçus</h1>

    <form class="flex gap-2" method="GET">
      <input name="q" value="{{ request('q') }}" placeholder="Recherche…"
             class="border rounded px-3 py-2">
      <select name="status" class="border rounded px-3 py-2">
        <option value="">— Statut —</option>
        @foreach(['new'=>'Nouveau','read'=>'Lu','in_progress'=>'En cours','closed'=>'Clôturé'] as $k=>$v)
          <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
        @endforeach
      </select>
      <button class="px-4 py-2 rounded bg-purple-600 text-white">Filtrer</button>
    </form>
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-3 py-2 text-left">#</th>
          <th class="px-3 py-2 text-left">Nom</th>
          <th class="px-3 py-2 text-left">Email</th>
          <th class="px-3 py-2 text-left">Sujet</th>
          <th class="px-3 py-2 text-left">Statut</th>
          <th class="px-3 py-2 text-left">Reçu</th>
          <th class="px-3 py-2"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($messages as $m)
          <tr class="border-t">
            <td class="px-3 py-2">#{{ $m->id }}</td>
            <td class="px-3 py-2">{{ $m->name }}</td>
            <td class="px-3 py-2">{{ $m->email }}</td>
            <td class="px-3 py-2 truncate max-w-[260px]">{{ $m->subject }}</td>
            <td class="px-3 py-2">
              <span class="inline-flex px-2 py-0.5 rounded-full text-xs
                @class([
                  'bg-yellow-100 text-yellow-800' => $m->status==='new',
                  'bg-blue-100 text-blue-800'     => $m->status==='read',
                  'bg-indigo-100 text-indigo-800' => $m->status==='in_progress',
                  'bg-green-100 text-green-800'   => $m->status==='closed',
                ])">
                {{ [
                  'new'=>'Nouveau','read'=>'Lu',
                  'in_progress'=>'En cours','closed'=>'Clôturé'
                ][$m->status] ?? $m->status }}
              </span>
            </td>
            <td class="px-3 py-2">{{ $m->created_at?->format('d/m/Y H:i') }}</td>
            <td class="px-3 py-2 text-right">
              <a href="{{ route('admin.messages.show',$m) }}" class="text-purple-700 hover:underline">Ouvrir</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">Aucun message.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $messages->links() }}</div>
</div>
@endsection
