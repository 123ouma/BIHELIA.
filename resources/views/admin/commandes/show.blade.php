@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto p-6 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Commande #{{ $commande->id }}</h1>
        <a href="{{ route('admin.commandes.index') }}" class="px-3 py-2 rounded border bg-gray-50 hover:bg-gray-100">
            Retour
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Infos client --}}
        <div class="bg-white rounded shadow p-5">
            <h2 class="font-semibold mb-3">Client</h2>
            <p class="text-sm">
                <span class="font-medium">{{ $commande->full_name ?? '—' }}</span><br>
                <span class="text-gray-600">{{ $commande->email ?? '—' }}</span><br>
                <span class="text-gray-600">{{ $commande->phone ?? '—' }}</span><br>
                <span class="text-gray-600 whitespace-pre-line">{{ $commande->address ?? '—' }}</span>
            </p>
        </div>

        {{-- Statut + total --}}
        <div class="bg-white rounded shadow p-5">
            <h2 class="font-semibold mb-3">Commande</h2>
            <p class="text-sm mb-4">
                Paiement : <span class="font-medium">{{ $commande->payment_mode ?? '—' }}</span><br>
                Total : <span class="font-medium">{{ number_format($commande->total, 2) }} TND</span><br>
                Créée le : {{ $commande->created_at->format('d/m/Y H:i') }}
            </p>

            <form method="POST" action="{{ route('admin.commandes.update', $commande) }}" class="flex items-end gap-3">
                @csrf
                @method('PUT')
                <div class="w-full">
                    <label class="block text-sm mb-1">Statut</label>
                    <select name="status" class="w-full border rounded px-3 py-2" required>
                        @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" @selected($commande->status === $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="px-4 py-2 rounded bg-purple-600 text-white hover:bg-purple-700">
                    Mettre à jour
                </button>
            </form>
        </div>
    </div>

    {{-- Détails des articles --}}
    <div class="bg-white rounded shadow p-5">
        <h2 class="font-semibold mb-3">Articles</h2>
        @if($commande->items && $commande->items->count())
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Produit</th>
                            <th class="px-4 py-2 text-center">Qté</th>
                            <th class="px-4 py-2 text-center">Prix (TND)</th>
                            <th class="px-4 py-2 text-center">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->items as $it)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $it->product_name ?? ('#'.$it->product_id) }}</td>
                                <td class="px-4 py-2 text-center">{{ $it->quantity }}</td>
                                <td class="px-4 py-2 text-center">{{ number_format($it->price, 2) }}</td>
                                <td class="px-4 py-2 text-center">{{ number_format($it->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-sm">Aucun article pour cette commande.</p>
        @endif
    </div>
</div>
@endsection
