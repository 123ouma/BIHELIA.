@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-purple-50 px-4">
    <div class="max-w-md w-full bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold text-purple-800 mb-4">Vérification de l'email</h1>
        <p class="text-gray-700 mb-4">
            Merci de vous être inscrit ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous venons de vous envoyer.
            Si vous n’avez pas reçu l’e-mail, nous pouvons vous en renvoyer un.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 text-green-600 font-medium">
                Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-full transition">
                Renvoyer l'e-mail de vérification
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:underline">Se déconnecter</button>
        </form>
    </div>
</div>
@endsection
