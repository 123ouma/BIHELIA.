

<?php $__env->startSection('content'); ?>

<!-- HERO Banner -->
<section class="flex flex-col md:flex-row items-center justify-center bg-gradient-to-br from-purple-50 via-white to-pink-50 px-6 md:px-20 py-16 gap-10 overflow-hidden">

  <!-- Image Produits -->
  <div class="w-full md:w-1/2 flex justify-center">
    <img src="/images/produits/hero.jpeg"
         alt="Produits BIHELIA"
         class="max-h-[500px] rounded-2xl shadow-lg border-4 border-purple-200 object-contain transform hover:scale-105 transition duration-500">
  </div>

  <!-- Texte -->
  <div class="w-full md:w-1/2 text-center md:text-left space-y-6">
    <h1 class="text-4xl md:text-5xl font-extrabold text-purple-800 leading-tight">
      Révélez votre beauté<br>
      <span class="text-pink-600">naturelle</span>, en toute confiance
    </h1>
    <p class="text-lg text-gray-600 max-w-xl mx-auto md:mx-0 leading-relaxed">
      Des soins capillaires <strong>naturels, éthiques et délicats</strong>, pensés pour sublimer chaque chevelure avec
      <span class="text-purple-700 font-medium">amour</span>,
      <span class="text-purple-700 font-medium">science</span> et
      <span class="text-purple-700 font-medium">bienveillance</span>.
    </p>
    <a href="/produits" 
       class="inline-block px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
      Découvrir les produits
    </a>
  </div>
</section>

<!-- Moteur de recherche (fonctionnel) -->
<section class="bg-white py-16 px-6">
  <div class="max-w-5xl mx-auto text-center">
    <h2 class="text-3xl font-bold text-purple-800 mb-6">Rechercher un produit</h2>

    <form method="GET" action="<?php echo e(route('products.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
      <!-- Nom -->
      <input name="q" type="text" placeholder="Nom du produit..."
             value="<?php echo e(request('q')); ?>"
             class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
      <!-- Type -->
      <select name="type" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
        <option value="">Tous les types</option>
        <option <?php if(request('type')==='Huile'): echo 'selected'; endif; ?>>Huile</option>
        <option <?php if(request('type')==='Sérum'): echo 'selected'; endif; ?>>Sérum</option>
        <option <?php if(request('type')==='Masque'): echo 'selected'; endif; ?>>Masque</option>
      </select>
      <!-- Catégorie -->
      <select name="categorie" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
        <option value="">Toutes les catégories</option>
        <option <?php if(request('categorie')==='Cheveux secs'): echo 'selected'; endif; ?>>Cheveux secs</option>
        <option <?php if(request('categorie')==='Cheveux gras'): echo 'selected'; endif; ?>>Cheveux gras</option>
        <option <?php if(request('categorie')==='Cheveux abîmés'): echo 'selected'; endif; ?>>Cheveux abîmés</option>
      </select>
      <!-- Bouton -->
      <button class="bg-pink-500 text-white py-2 px-6 rounded-full hover:bg-pink-600">
        Rechercher
      </button>
    </form>
  </div>
</section>

<!-- Nos produits populaires (dynamiques) -->
<section class="py-20 bg-purple-50">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl md:text-4xl font-bold text-purple-900 mb-2">Nos coups de cœur</h2>
    <p class="text-gray-600 mb-10">Une sélection de produits naturels approuvés par notre communauté</p>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php $__empty_1 = true; $__currentLoopData = ($populaires ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-lg p-6 shadow hover:shadow-md transition relative">
          <!-- Badges -->
          <div class="absolute left-3 top-3 flex flex-col gap-2">
            <?php if(!empty($produit->is_populaire)): ?>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-purple-100 text-purple-800">Populaire</span>
            <?php endif; ?>
            <?php if(!empty($produit->prix_promo) && ($produit->prix ?? 0) > 0): ?>
              <?php $remise = 100 - round(($produit->prix_promo / $produit->prix)*100); ?>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-pink-100 text-pink-700">-<?php echo e($remise); ?>%</span>
            <?php endif; ?>
          </div>

          <a href="<?php echo e(route('products.show', $produit->id)); ?>" class="block">
           <img src="<?php echo e($produit->image_url); ?>"
     alt="<?php echo e($produit->nom); ?>"
     class="w-full h-60 object-contain mb-4">

                 
            <h3 class="font-semibold text-lg text-purple-900"><?php echo e($produit->nom); ?></h3>
          </a>

          <div class="mt-1">
            <?php if(!empty($produit->prix_promo)): ?>
              <div class="flex items-baseline gap-2">
                <span class="text-pink-600 font-bold"><?php echo e(number_format($produit->prix_promo,2,',',' ')); ?> TND</span>
                <span class="text-gray-400 line-through text-sm"><?php echo e(number_format($produit->prix,2,',',' ')); ?> TND</span>
              </div>
            <?php else: ?>
              <span class="text-pink-600 font-bold"><?php echo e(number_format($produit->prix,2,',',' ')); ?> TND</span>
            <?php endif; ?>
          </div>

          <div class="mt-3 flex gap-2">
            <a href="<?php echo e(route('products.show', $produit->id)); ?>"
               class="flex-1 text-center rounded-full border px-3 py-2 text-sm hover:bg-gray-50">Détails</a>
            <form method="POST" action="<?php echo e(route('panier.ajouter', $produit->id)); ?>" class="flex-1">
              <?php echo csrf_field(); ?>
              <button class="w-full rounded-full bg-pink-500 text-white px-3 py-2 text-sm hover:bg-pink-600">Ajouter</button>
            </form>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500">Aucun produit populaire pour le moment.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Nouveautés -->
<section class="py-12 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-purple-900 mb-2">Nouveautés</h2>
    <p class="text-gray-600 mb-8">Les derniers ajouts à notre catalogue</p>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php $__empty_1 = true; $__currentLoopData = ($nouveautes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-lg p-6 shadow hover:shadow-md transition relative">
          <a href="<?php echo e(route('products.show', $produit->id)); ?>" class="block">
          <img src="<?php echo e($produit->image_url); ?>"
     alt="<?php echo e($produit->nom); ?>"
     class="w-full h-60 object-contain mb-4">

               
            <h3 class="font-semibold text-lg text-purple-900"><?php echo e($produit->nom); ?></h3>
          </a>
          <div class="mt-1">
            <span class="text-pink-600 font-bold">
              <?php echo e(number_format($produit->prix,2,',',' ')); ?> TND
            </span>
          </div>
          <div class="mt-3 flex gap-2">
            <a href="<?php echo e(route('products.show', $produit->id)); ?>"
               class="flex-1 text-center rounded-full border px-3 py-2 text-sm hover:bg-gray-50">Détails</a>
            <form method="POST" action="<?php echo e(route('panier.ajouter', $produit->id)); ?>" class="flex-1">
              <?php echo csrf_field(); ?>
              <button class="w-full rounded-full bg-pink-500 text-white px-3 py-2 text-sm hover:bg-pink-600">Ajouter</button>
            </form>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500">Pas encore de nouveautés.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Promotions -->
<section class="py-12 bg-pink-50">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-2xl md:text-3xl font-bold text-purple-900 mb-2">Promotions</h2>
    <p class="text-gray-600 mb-8">Bons plans en cours</p>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <?php $__empty_1 = true; $__currentLoopData = ($promotions ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-lg p-6 shadow hover:shadow-md transition relative">
          <div class="absolute left-3 top-3">
            <?php if(!empty($produit->prix_promo) && ($produit->prix ?? 0) > 0): ?>
              <?php $remise = 100 - round(($produit->prix_promo / $produit->prix) * 100); ?>
              <span class="text-[11px] px-2 py-0.5 rounded-full bg-pink-100 text-pink-700">-<?php echo e($remise); ?>%</span>
            <?php endif; ?>
          </div>

          <a href="<?php echo e(route('products.show', $produit->id)); ?>" class="block">
           <img src="<?php echo e($produit->image_url); ?>"
     alt="<?php echo e($produit->nom); ?>"
     class="w-full h-60 object-contain mb-4">

                 
            <h3 class="font-semibold text-lg text-purple-900"><?php echo e($produit->nom); ?></h3>
          </a>

          <div class="mt-1">
            <?php if(!empty($produit->prix_promo)): ?>
              <div class="flex items-baseline gap-2">
                <span class="text-pink-600 font-bold"><?php echo e(number_format($produit->prix_promo,2,',',' ')); ?> TND</span>
                <span class="text-gray-400 line-through text-sm"><?php echo e(number_format($produit->prix,2,',',' ')); ?> TND</span>
              </div>
            <?php else: ?>
              <span class="text-pink-600 font-bold"><?php echo e(number_format($produit->prix,2,',',' ')); ?> TND</span>
            <?php endif; ?>
          </div>

          <div class="mt-3 flex gap-2">
            <a href="<?php echo e(route('products.show', $produit->id)); ?>"
               class="flex-1 text-center rounded-full border px-3 py-2 text-sm hover:bg-gray-50">Détails</a>
            <form method="POST" action="<?php echo e(route('panier.ajouter', $produit->id)); ?>" class="flex-1">
              <?php echo csrf_field(); ?>
              <button class="w-full rounded-full bg-pink-500 text-white px-3 py-2 text-sm hover:bg-pink-600">Ajouter</button>
            </form>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500">Aucune promotion pour le moment.</p>
      <?php endif; ?>
    </div>
  </div>
</section> 

<div class="relative isolate">
    
    <section class="relative w-full h-[550px] overflow-hidden">

        <img src="/images/philo3.jpeg"
             class="absolute inset-0 w-full h-full object-cover brightness-110"
             style="mix-blend-mode:normal !important;">

        <div class="absolute inset-0 bg-transparent"></div>

        <div class="relative z-10 flex flex-col items-center justify-center text-center h-full px-4">
            <h2 class="text-3xl font-bold text-purple-800 mb-4">Notre philosophie</h2>
            <p class="text-purple-900 text-lg max-w-2xl">
                Chez BIHELIA, nous croyons que la beauté commence par le respect de soi et de la nature.
                Nos produits sont conçus avec des ingrédients naturels, pour une expérience de soin authentique et sensorielle.
            </p>
        </div>

    </section>
</div>




<section class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 items-center gap-10">
        <div>
            <h2 class="text-3xl font-bold text-purple-800 mb-4">Qui sommes-nous ?</h2>
            <p class="text-gray-700 mb-6 leading-relaxed">
                BIHELIA est une marque tunisienne spécialisée dans les soins capillaires naturels, élégants et respectueux de votre beauté. 
                Chaque produit est conçu avec amour, pour révéler la douceur et la force de vos cheveux tout en respectant votre cuir chevelu.
            </p>
            <p class="text-gray-700">
                Nos formules sont enrichies en ingrédients naturels, fabriquées localement et testées dermatologiquement. 
                Rejoignez notre communauté de femmes fières, naturelles et rayonnantes ✨
            </p>
        </div>
        <div>
            <img src="/images/teamwork.svg" alt="Qui sommes-nous" class="rounded-2xl shadow-md w-full object-cover h-72">
        </div>
    </div>
</section>
<!-- Conseil personnalisé -->
<section class="bg-purple-100 py-20 px-6">
  <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h2 class="text-3xl font-bold text-purple-900 mb-4">Besoin d’un conseil personnalisé ?</h2>
      <p class="text-gray-700 mb-4">Notre équipe est à votre écoute pour vous guider vers les soins les plus adaptés à vos besoins capillaires.</p>
      <a href="/contact" class="inline-block bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600">Contactez-nous</a>
    </div>
    <div>
      <img src="/images/contact.svg" alt="Conseil" class="rounded-lg shadow">
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/home.blade.php ENDPATH**/ ?>