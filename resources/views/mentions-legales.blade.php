@extends('layouts.app')

@section('content')
<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-12 text-center">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Mentions légales</h1>
    <p class="mt-3 text-gray-600">Informations sur l’éditeur, l’hébergement et la responsabilité.</p>
  </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-10 space-y-8">
  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">Éditeur</h2>
    <p class="mt-2 text-gray-700">
      BIHELIA — Adresse : … — Email : <a href="mailto:contact@bihelia.tn" class="text-purple-700 hover:underline">contact@bihelia.tn</a>
    </p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">Hébergement</h2>
    <p class="mt-2 text-gray-700">
      Hébergeur : … — Adresse : … — Tél : …
    </p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">Propriété intellectuelle</h2>
    <p class="mt-2 text-gray-700">Tous les contenus (textes, images, logos) sont protégés. Toute reproduction est interdite sans autorisation.</p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">Responsabilité</h2>
    <p class="mt-2 text-gray-700">L’éditeur ne saurait être tenu responsable d’un dysfonctionnement, d’erreurs ou d’indisponibilités temporaires.</p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">Contact</h2>
    <p class="mt-2 text-gray-700">Pour toute question légale : <a href="mailto:legal@bihelia.tn" class="text-purple-700 hover:underline">legal@bihelia.tn</a></p>
  </div>
</section>
@endsection

