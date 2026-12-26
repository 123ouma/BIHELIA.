@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-6">
  <div class="bg-white shadow-md rounded-lg max-w-md w-full p-8">

    <div class="text-center mb-6">
      <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
      <h2 class="text-2xl font-bold text-purple-800 mt-4">Réinitialiser le mot de passe</h2>
      <p class="text-sm text-gray-600">
        Choisissez un nouveau mot de passe pour votre compte.
      </p>
    </div>

    @if ($errors->any())
      <div class="mb-4 text-red-600 text-sm">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
      @csrf

      {{-- token nécessaire --}}
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      {{-- Email (prérempli depuis la query) --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
        <input
          type="email"
          name="email"
          value="{{ old('email', $request->email) }}"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
          autocomplete="username"
        >
      </div>

      {{-- Nouveau mot de passe --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label>
        <input
          type="password"
          name="password"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
          autocomplete="new-password"
        >
      </div>

      {{-- Confirmation --}}
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
        <input
          type="password"
          name="password_confirmation"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
          autocomplete="new-password"
        >
      </div>

      <button
        type="submit"
        class="w-full bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition"
      >
        Mettre à jour le mot de passe
      </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
      <a href="{{ route('login') }}" class="text-purple-700 hover:underline">Retour à la connexion</a>
    </p>
  </div>
</div>
@endsection
