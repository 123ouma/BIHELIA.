@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-6">
    <div class="bg-white shadow-md rounded-lg max-w-md w-full p-8">
        <div class="text-center mb-6">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
            <h2 class="text-2xl font-bold text-purple-800 mt-4">Modifier le profil</h2>
            <p class="text-gray-600 text-sm">Mettez à jour vos informations</p>
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <!-- Nom -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Mot de passe -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe (optionnel)</label>
                <input type="password" name="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Confirmation mot de passe -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <button type="submit" class="w-full bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition">
                Mettre à jour
            </button>
        </form>

        @if ($errors->any())
            <div class="mb-4 text-red-600">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="mt-6 text-center text-sm text-gray-600">
            <a href="{{ route('dashboard') }}" class="text-purple-700 hover:underline">← Retour au tableau de bord</a>
        </p>
    </div>
</div>
@endsection




