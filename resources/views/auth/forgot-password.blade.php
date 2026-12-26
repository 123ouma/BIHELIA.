@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-6">
    <div class="bg-white shadow-md rounded-lg max-w-md w-full p-8">
        <div class="text-center mb-6">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
            <h2 class="text-2xl font-bold text-purple-800 mt-4">Mot de passe oublié ?</h2>
            <p class="text-sm text-gray-600">Entrez votre adresse email pour recevoir un lien de réinitialisation.</p>
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <button type="submit"
                class="w-full bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition">
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            <a href="{{ route('login') }}" class="text-purple-700 hover:underline">Retour à la connexion</a>
        </p>
    </div>
</div>
@error('email')
  <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
@enderror

@endsection
