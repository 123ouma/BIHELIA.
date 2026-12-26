

<?php $__env->startSection('content'); ?>
<section class="py-16 bg-white px-6">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10">

    
    <div>
      <?php
        // Normaliser images -> tableau
        $imgs = is_array($produit->images)
                  ? $produit->images
                  : (empty($produit->images) ? [] : [$produit->images]);
      ?>

      <div class="swiper">
        <div class="swiper-wrapper">
          <?php if(count($imgs)): ?>
            <?php $__currentLoopData = $imgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="swiper-slide">
                
                <img src="<?php echo e(asset('storage/produits/'.$image)); ?>" alt="<?php echo e($produit->nom); ?>" class="rounded-lg shadow mx-auto">
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php else: ?>
            <div class="swiper-slide">
              <img src="<?php echo e($produit->image_url); ?>" alt="<?php echo e($produit->nom); ?>" class="rounded-lg shadow mx-auto">
            </div>
          <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>

    
    <div class="space-y-6">
      <h1 class="text-3xl font-bold text-purple-800"><?php echo e($produit->nom); ?></h1>

      <p class="text-gray-700 text-lg"><?php echo e($produit->description); ?></p>

      <div>
        <h2 class="font-semibold text-purple-700 mb-2">Ingrédients & conseils</h2>
        <ul class="list-disc list-inside text-gray-600 space-y-1">
          <?php if(!empty($produit->ingredients)): ?> <li><?php echo e($produit->ingredients); ?></li> <?php endif; ?>
          <?php if(!empty($produit->conseils)): ?>    <li><?php echo e($produit->conseils); ?></li> <?php endif; ?>
        </ul>
      </div>

      <?php
        $prixBase    = (float) $produit->prix;
        $promoPrix   = $produit->promo_price;   // null s'il n'y a pas de promo
        $promoBadge  = $produit->promo_badge;   // ex: -20% / -5 TND
        $enPromo     = !is_null($promoPrix);
      ?>

      <div class="flex items-center gap-3">
        <?php if($enPromo): ?>
          <span class="text-2xl text-pink-600 font-bold"><?php echo e(number_format($promoPrix, 2, ',', ' ')); ?> TND</span>
          <span class="text-gray-500 line-through"><?php echo e(number_format($prixBase, 2, ',', ' ')); ?> TND</span>
          <?php if($promoBadge): ?>
            <span class="text-sm bg-red-100 text-red-600 px-2 py-0.5 rounded-full"><?php echo e($promoBadge); ?></span>
          <?php endif; ?>
        <?php else: ?>
          <span class="text-2xl text-pink-600 font-bold"><?php echo e(number_format($prixBase, 2, ',', ' ')); ?> TND</span>
        <?php endif; ?>
      </div>

      <p class="text-sm <?php echo e($produit->disponible ? 'text-green-600' : 'text-red-600'); ?>">
        <?php echo e($produit->disponible ? 'En stock' : 'Rupture de stock'); ?>

      </p>

      <form method="POST" action="<?php echo e(route('panier.ajouter', $produit->id)); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="bg-pink-500 text-white px-6 py-3 rounded-full hover:bg-pink-600 transition">
          Ajouter au panier
        </button>
      </form>
    </div>
  </div>
</section>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper('.swiper', {
    loop: true,
    pagination: { el: '.swiper-pagination' },
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/products/show.blade.php ENDPATH**/ ?>