@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    {{-- Titre --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-purple-900">
                Bonjour, {{ auth()->user()->name }} 👋
            </h1>
            <p class="text-gray-600">Voici l’aperçu de votre activité BIHELIA.</p>
        </div>
        <a href="{{ route('profile.edit') }}"
           class="hidden sm:inline-block px-4 py-2 rounded-full bg-pink-500 text-white hover:bg-pink-600 transition">
            Modifier mon profil
        </a>
    </div>

    {{-- KPIs --}}
    <div class="grid gap-4 sm:grid-cols-3 mb-10">
        <div class="bg-white rounded-2xl shadow p-5 border border-purple-100">
            <p class="text-sm text-gray-500">Commandes</p>
            <p class="text-2xl font-bold text-purple-800">{{ $totalOrders ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow p-5 border border-purple-100">
            <p class="text-sm text-gray-500">Total dépensé</p>
            <p class="text-2xl font-bold text-purple-800">
                {{ number_format($totalSpent ?? 0, 2, ',', ' ') }} TND
            </p>
        </div>
        <div class="bg-white rounded-2xl shadow p-5 border border-purple-100">
            <p class="text-sm text-gray-500">Commandes en cours</p>
            <p class="text-2xl font-bold text-purple-800">{{ $openOrders ?? 0 }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Mes commandes --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow border border-purple-100 overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h2 class="text-lg font-semibold text-purple-900">Mes dernières commandes</h2>
                </div>

                @if($orders->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-purple-50 text-purple-800">
                                <tr>
                                    <th class="text-left px-6 py-3">Référence</th>
                                    <th class="text-left px-6 py-3">Date</th>
                                    <th class="text-left px-6 py-3">Statut</th>
                                    <th class="text-right px-6 py-3">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-purple-50/40 transition">
                                        <td class="px-6 py-3 font-medium">#{{ $order->reference ?? $order->id }}</td>
                                        <td class="px-6 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-3">
                                            @php
                                                $status = $order->status ?? 'en_attente';
                                                $badge = match($status) {
                                                    'en_attente' => 'bg-yellow-100 text-yellow-800',
                                                    'confirmee'  => 'bg-blue-100 text-blue-800',
                                                    'expediee'   => 'bg-purple-100 text-purple-800',
                                                    'livree'     => 'bg-green-100 text-green-800',
                                                    'annulee'    => 'bg-red-100 text-red-800',
                                                    default      => 'bg-gray-100 text-gray-700',
                                                };
                                            @endphp
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-right font-semibold">
                                            {{ number_format($order->total ?? 0, 2, ',', ' ') }} TND
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="px-6 py-10 text-center text-gray-600">
                        Aucune commande pour le moment.
                        <a href="{{ route('products.index') }}" class="text-pink-600 underline">Commencer mes achats</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Détails du compte --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow border border-purple-100 p-6">
                <h3 class="text-lg font-semibold text-purple-900 mb-4">Détails du compte</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nom</span>
                        <span class="font-medium text-gray-900">{{ $user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">E-mail</span>
                        <span class="font-medium text-gray-900">{{ $user->email }}</span>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}"
                   class="mt-4 inline-block w-full text-center px-4 py-2 rounded-full bg-pink-500 text-white hover:bg-pink-600 transition">
                    Mettre à jour
                </a>
            </div>

            {{-- Astuces / aide --}}
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl border border-purple-100 p-6">
                <h4 class="font-semibold text-purple-900 mb-2">Besoin d’aide ?</h4>
                <ul class="text-sm text-gray-700 list-disc list-inside space-y-1">
                    <li>Suivi de commande via votre historique.</li>
                    <li>Adresse de livraison modifiable depuis “Mettre à jour”.</li>
                    <li>Pour toute question, passez par <a class="text-pink-600 underline" href="{{ route('contact') }}">Contact</a>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
