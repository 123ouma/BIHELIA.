@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-purple-50 px-4">
    <div class="max-w-md w-full bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold text-purple-800 mb-4">Confirmez votre mot de passe</h1>
        <p class="text-gray-600 mb-4">
            Cette zone est sécurisée. Veuillez confirmer votre mot de passe avant de continuer.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <input type="password" name="password" required class="mt-1 w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" autocomplete="current-password">
                @error('password')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-pink-500 text-white px-4 py-2 rounded-full hover:bg-pink-600">
                    Confirmer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
