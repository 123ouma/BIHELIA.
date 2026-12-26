 @extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-6">
    <div class="bg-white shadow-md rounded-lg max-w-md w-full p-8">
        <div class="text-center mb-6">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
            <h2 class="text-2xl font-bold text-purple-800 mt-4">Bienvenue chez BIHELIA</h2>
            <p class="text-gray-600 text-sm">Connectez-vous à votre espace</p>
        </div>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="mr-2">
                    Se souvenir de moi
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-purple-700 hover:underline">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="w-full bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition">Se connecter</button>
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
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="text-purple-700 hover:underline">S’inscrire</a>
        </p>
    </div>
</div>
@endsection 




