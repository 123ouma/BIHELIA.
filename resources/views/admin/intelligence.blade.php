@extends('layouts.admin')

@section('content')
<h1 class="text-3xl font-bold text-purple-900 mb-2">Intelligence commerciale</h1>
<p class="text-gray-600 mb-6">Évaluation 2 — outils de démonstration sur la base indépendante.</p>
<div class="grid md:grid-cols-2 gap-6">
  <section class="bg-white rounded-xl border p-6">
    <h2 class="text-xl font-semibold mb-3">Risque de rupture à 7 jours</h2>
    <p class="text-sm text-gray-600 mb-4">Modèle entraîné sur données synthétiques. Les ventes récentes et le stock sont calculés à partir du catalogue ; les quantités entrantes et délais doivent être renseignés.</p>
    <form method="POST" action="{{ route('admin.intelligence.stock') }}" class="space-y-4">
      @csrf
      <label class="block">Produit
        <select name="product_id" class="block w-full rounded border-gray-300" required>
          @foreach($products as $product)
            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->nom }} — {{ $product->stock }} unités</option>
          @endforeach
        </select>
      </label>
      <label class="block">Délai de réapprovisionnement (jours)
        <input type="number" name="delai_reappro" min="1" max="365" value="{{ old('delai_reappro', 3) }}" required class="block w-full rounded border-gray-300">
      </label>
      <label class="block">Unités de réapprovisionnement en cours
        <input type="number" name="commandes_en_cours" min="0" max="1000000" value="{{ old('commandes_en_cours', 0) }}" required class="block w-full rounded border-gray-300">
      </label>
      <button class="rounded bg-purple-800 px-4 py-2 text-white">Estimer le risque</button>
    </form>
    @if(session('stock_result'))
      @php($r = session('stock_result'))
      <div class="mt-5 border rounded p-4">
        <h3 class="font-semibold">{{ $r['product'] }}</h3>
        <p class="text-2xl font-bold {{ $r['risk'] ? 'text-red-700' : 'text-green-700' }}">{{ number_format($r['probability'] * 100, 1) }} %</p>
        <p>{{ $r['risk'] ? 'Risque estimé élevé' : 'Risque estimé faible' }}</p>
        <p class="text-sm text-gray-600">Stock : {{ $r['inputs']['stock'] }} ; ventes/jour : {{ $r['inputs']['ventes_moyennes'] }}</p>
        @if($r['out_of_training_range'])<p class="text-amber-700">Attention : valeurs hors plage d'entraînement.</p>@endif
        <p class="text-xs mt-2">Score simulé non calibré sur les ruptures réelles de BIHELIA.</p>
      </div>
    @endif
  </section>
  <section class="bg-white rounded-xl border p-6">
    <h2 class="text-xl font-semibold mb-3">Assistant Text-to-SQL</h2>
    <p class="text-sm text-gray-600 mb-3">Consultations uniquement : top ventes du mois, stocks faibles, tous les stocks, chiffre d'affaires, statut des commandes et catalogue disponible. Aucun accès aux données personnelles.</p>
    <form method="POST" action="{{ route('admin.intelligence.sql') }}" class="space-y-4">
      @csrf
      <label class="block">Question
        <textarea name="question" maxlength="350" required rows="3" placeholder="Quels produits ont moins de 10 unités en stock ?" class="block w-full rounded border-gray-300">{{ old('question') }}</textarea>
      </label>
      <button class="rounded bg-purple-800 px-4 py-2 text-white">Interroger les données</button>
    </form>
    @if(session('sql_result'))
      @php($r = session('sql_result'))
      <div class="mt-5">
        <h3 class="font-semibold">SELECT validé</h3>
        <pre class="text-xs whitespace-pre-wrap break-words bg-gray-100 p-3 rounded">{{ $r['sql'] }}</pre>
        @if(count($r['rows']))
          <div class="overflow-x-auto mt-3"><table class="w-full text-sm">
            <thead><tr>@foreach(array_keys($r['rows'][0]) as $column)<th class="text-left border-b p-2">{{ $column }}</th>@endforeach</tr></thead>
            <tbody>@foreach($r['rows'] as $row)<tr>@foreach($row as $value)<td class="border-b p-2">{{ $value }}</td>@endforeach</tr>@endforeach</tbody>
          </table></div>
        @else
          <p class="mt-3">Aucun résultat.</p>
        @endif
      </div>
    @endif
  </section>
</div>
@endsection
