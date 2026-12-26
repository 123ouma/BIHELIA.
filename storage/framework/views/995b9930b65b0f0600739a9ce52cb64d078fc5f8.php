

<?php $__env->startSection('content'); ?>


<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Nos produits</h1>
    <p class="mt-2 text-gray-600">Trouvez le soin idéal pour vos cheveux.</p>
  </div>
</section>


<section class="bg-white/70 backdrop-blur py-6 px-6 border-b">
  <form method="GET" action="<?php echo e(route('products.index')); ?>" class="max-w-7xl mx-auto grid gap-3 md:grid-cols-12">
    <div class="md:col-span-4">
      <input name="q" value="<?php echo e(request('q')); ?>" type="text" placeholder="Rechercher un produit…"
             class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
    </div>

    <div class="md:col-span-2">
      <?php $types = $types ?? ['Huile','Sérum','Masque','Shampooing']; ?>
      <select name="type" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Tous les types</option>
        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($t); ?>" <?php if(request('type')===$t): echo 'selected'; endif; ?>><?php echo e($t); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="md:col-span-3">
      <?php if(isset($categories) && $categories instanceof \Illuminate\Support\Collection && $categories->count()): ?>
        <select name="categorie_id" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
          <option value="">Toutes les catégories</option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>" <?php if((string)request('categorie_id')===(string)$cat->id): echo 'selected'; endif; ?>>
              <?php echo e($cat->nom); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      <?php else: ?>
        <?php $fallbackCats = ['Cheveux secs','Cheveux gras','Cheveux abîmés','Bouclés']; ?>
        <select name="categorie" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
          <option value="">Toutes les catégories</option>
          <?php $__currentLoopData = $fallbackCats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c); ?>" <?php if(request('categorie')===$c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      <?php endif; ?>
    </div>

    <div class="md:col-span-2">
      <select name="tri" class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Plus récents</option>
        <option value="prix_asc"  <?php if(request('tri')==='prix_asc'): echo 'selected'; endif; ?>>Prix croissant</option>
        <option value="prix_desc" <?php if(request('tri')==='prix_desc'): echo 'selected'; endif; ?>>Prix décroissant</option>
      </select>
    </div>

    <div class="md:col-span-1">
      <button class="w-full rounded-xl bg-pink-500 text-white px-4 py-2.5 hover:bg-pink-600">Filtrer</button>
    </div>
  </form>
</section>


<section class="py-10 bg-purple-50 px-6">
  <div class="max-w-7xl mx-auto">
    <?php if($produits->count() === 0): ?>
      <div class="bg-white border rounded-2xl p-10 text-center">
        <p class="text-gray-600">Aucun produit ne correspond à votre recherche.</p>
        <a href="<?php echo e(route('products.index')); ?>" class="mt-3 inline-block text-purple-700 hover:underline">Voir tous les produits</a>
      </div>
    <?php else: ?>
      <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $prixBase    = (float) $produit->prix;
            $promoPrix   = $produit->promo_price;
            $enPromo     = !is_null($promoPrix);
            $promoBadge  = $produit->promo_badge;
          ?>

          <div class="bg-white rounded-2xl shadow-sm border hover:shadow-md transition p-4 flex flex-col">
            <a href="<?php echo e(route('products.show', $produit->id)); ?>" class="block relative">

              
              <div class="absolute top-2 left-2 flex gap-2 z-10">
                <?php if($promoBadge): ?>
                  <span class="text-[11px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full"><?php echo e($promoBadge); ?></span>
                <?php endif; ?>
                <?php if(!empty($produit->is_nouveau)): ?>
                  <span class="text-[11px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Nouveau</span>
                <?php endif; ?>
                <?php if(!empty($produit->is_populaire)): ?>
                  <span class="text-[11px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">Populaire</span>
                <?php endif; ?>
              </div>

              
              <div class="relative">
                <img
                  src="<?php echo e($produit->image_url); ?>"
                  alt="<?php echo e(e($produit->nom)); ?>"
                  class="h-52 w-full object-contain mb-3 <?php echo e(!$produit->disponible ? 'opacity-50 grayscale' : ''); ?>">
                
                <?php if(!$produit->disponible): ?>
                  <div class="absolute inset-0 flex items-center justify-center bg-white/60 backdrop-blur-sm rounded-xl">
                    <span class="text-red-600 font-semibold text-sm">En rupture de stock</span>
                  </div>
                <?php endif; ?>
              </div>

              <h3 class="font-semibold text-purple-900 line-clamp-2 min-h-[3.2rem]"><?php echo e($produit->nom); ?></h3>
            </a>

            <div class="mt-3 flex items-center justify-between">
              <?php if($enPromo): ?>
                <div class="flex items-baseline gap-2">
                  <span class="text-pink-600 font-bold"><?php echo e(number_format($promoPrix, 2, ',', ' ')); ?> TND</span>
                  <span class="text-xs text-gray-500 line-through"><?php echo e(number_format($prixBase, 2, ',', ' ')); ?> TND</span>
                </div>
              <?php else: ?>
                <span class="text-pink-600 font-bold"><?php echo e(number_format($prixBase, 2, ',', ' ')); ?> TND</span>
              <?php endif; ?>
              <span class="text-xs text-yellow-500">★★★★★</span>
            </div>

            
            <div class="mt-4 grid grid-cols-2 gap-2">
              <a href="<?php echo e(route('products.show', $produit->id)); ?>"
                 class="text-center rounded-full border px-3 py-2 text-sm hover:bg-gray-50">Détails</a>

              <?php if($produit->disponible): ?>
                <form method="POST" action="<?php echo e(route('panier.ajouter', $produit->id)); ?>">
                  <?php echo csrf_field(); ?>
                  <button class="w-full rounded-full bg-pink-500 text-white px-3 py-2 text-sm hover:bg-pink-600">
                    Ajouter
                  </button>
                </form>
              <?php else: ?>
                <button disabled
                        class="w-full rounded-full bg-gray-300 text-gray-500 px-3 py-2 text-sm cursor-not-allowed">
                  Indisponible
                </button>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

      <div class="mt-8">
        <?php echo e($produits->withQueryString()->links()); ?>

      </div>
    <?php endif; ?>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/products/index.blade.php ENDPATH**/ ?>