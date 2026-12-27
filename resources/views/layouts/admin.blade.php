{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • BIHELIA</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

  {{-- Topbar --}}
  <header class="bg-white border-b sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
        <img src="/images/logo1.jpeg" class="h-8" alt="BIHELIA">
        <span class="font-bold text-purple-800">BIHELIA • Admin</span>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm">
        <a href="{{ route('admin.produits.index') }}" class="hover:text-purple-700">Produits</a>
        <a href="{{ route('admin.categories.index') }}" class="hover:text-purple-700">Catégories</a>
        <a href="{{ route('admin.types.index') }}" class="hover:text-purple-700">Types</a>
        <a href="{{ route('admin.commandes.index') }}" class="hover:text-purple-700">Commandes</a>
        <a href="{{ route('admin.coupons.index') }}" class="hover:text-purple-700">Coupons</a>
        <a href="{{ route('admin.messages.index') }}" class="hover:text-purple-700">Messages</a>
        @if(Route::has('admin.promotions.index'))
          <a href="{{ route('admin.promotions.index') }}" class="hover:text-purple-700">Promotions</a>
        @endif
      </nav>

      <div class="flex items-center gap-3">
        <a href="{{ route('admin.intelligence.index') }}" class="text-sm font-semibold text-purple-700">Intelligence IA</a>
        <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-900">↩ Site</a>
        @auth
          <span class="text-sm text-gray-500 hidden sm:inline">{{ auth()->user()->name }}</span>
          <form action="{{ route('logout') }}" method="POST">@csrf
            <button class="px-3 py-1.5 rounded bg-red-500 text-white text-sm hover:bg-red-600">Déconnexion</button>
          </form>
        @endauth
      </div>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-6">
    @if(session('success'))
      <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-800">
        <ul class="list-disc pl-4">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    @yield('content')
  </div>

  <footer class="py-8 text-center text-xs text-gray-500">
    &copy; {{ date('Y') }} BIHELIA — Admin.
  </footer>
</body>
</html>
