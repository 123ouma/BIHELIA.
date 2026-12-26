@extends('layouts.app')

@section('content')
<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-12 text-center">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Politique de confidentialité</h1>
    <p class="mt-3 text-gray-600">Comment nous collectons, utilisons et protégeons vos données.</p>
  </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-10 space-y-8">
  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">1. Responsable du traitement</h2>
    <p class="mt-2 text-gray-700">BIHELIA – contact&nbsp;: <a href="mailto:contact@bihelia.tn" class="text-purple-700 hover:underline">contact@bihelia.tn</a></p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">2. Données collectées</h2>
    <ul class="mt-2 list-disc list-inside text-gray-700 space-y-1">
      <li>Données de compte (nom, email, mot de passe chiffré)</li>
      <li>Données de commande et de livraison</li>
      <li>Données de navigation (cookies, pages visitées)</li>
    </ul>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">3. Finalités & bases légales</h2>
    <p class="mt-2 text-gray-700">Fournir le service, exécuter les commandes, support client, sécurité, obligations légales.</p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">4. Partage des données</h2>
    <p class="mt-2 text-gray-700">Prestataires (paiement, livraison) et autorités si la loi l’exige. Pas de vente de données.</p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">5. Durées de conservation</h2>
    <p class="mt-2 text-gray-700">Le temps nécessaire à la finalité ou selon les obligations légales (ex. facturation).</p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">6. Vos droits</h2>
    <p class="mt-2 text-gray-700">Accès, rectification, suppression, opposition, portabilité. Écrivez-nous à
      <a href="mailto:privacy@bihelia.tn" class="text-purple-700 hover:underline">privacy@bihelia.tn</a>.
    </p>
  </div>

  <div class="bg-white border rounded-2xl p-6 shadow-sm">
    <h2 class="text-xl font-semibold">7. Cookies</h2>
    <p class="mt-2 text-gray-700">Mesure d’audience et fonctionnalités. Vous pouvez gérer vos préférences via votre navigateur.</p>
  </div>
</section>
@endsection
