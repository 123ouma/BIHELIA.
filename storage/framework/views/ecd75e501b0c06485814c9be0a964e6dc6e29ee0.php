

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto py-12 px-6">
  <h2 class="text-3xl font-bold text-purple-800 mb-6">Mon panier</h2>

  <?php if(session('success')): ?>
    <div class="mb-4 rounded bg-green-50 text-green-800 px-4 py-3">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <?php if(session('error')): ?>
    <div class="mb-4 rounded bg-red-50 text-red-800 px-4 py-3">
      <?php echo e(session('error')); ?>

    </div>
  <?php endif; ?>

  <?php if($produits->count()): ?>
    <table class="w-full mb-6 text-left border rounded overflow-hidden">
      <thead>
        <tr class="bg-purple-100 text-purple-800">
          <th class="p-3">Produit</th>
          <th class="p-3">Prix</th>
          <th class="p-3">Quantité</th>
          <th class="p-3">Total</th>
          <th class="p-3">Actions</th>
        </tr>
      </thead>
      <tbody class="bg-white">
        <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $qte = max((int) ($panier[$produit->id] ?? 1), 1);
            $prixUnitaire = $produit->final_price;
            $totalLigne = $prixUnitaire * $qte;
          ?>

          <tr class="border-b last:border-0">
            <td class="p-3 font-medium text-gray-900">
              <?php echo e($produit->nom); ?>

              <?php if($produit->promo_badge): ?>
                <span class="ml-2 bg-pink-200 text-pink-800 text-xs px-2 py-1 rounded">
                  <?php echo e($produit->promo_badge); ?>

                </span>
              <?php endif; ?>
            </td>

            <td class="p-3 text-gray-700">
              <?php if($produit->promo_price && $produit->promo_price < $produit->prix): ?>
                <span class="line-through text-gray-400 mr-2">
                  <?php echo e(number_format($produit->prix, 2, ',', ' ')); ?> TND
                </span>
                <span class="text-pink-600 font-bold">
                  <?php echo e(number_format($produit->promo_price, 2, ',', ' ')); ?> TND
                </span>
              <?php else: ?>
                <span class="text-gray-800 font-bold">
                  <?php echo e(number_format($produit->prix, 2, ',', ' ')); ?> TND
                </span>
              <?php endif; ?>
            </td>

            <td class="p-3">
              <form action="<?php echo e(route('panier.modifier', $produit->id)); ?>" method="POST" class="flex items-center gap-2">
                <?php echo csrf_field(); ?>
                <input type="number" name="quantite"
                       value="<?php echo e($qte); ?>" min="1"
                       class="w-20 border rounded px-2 py-1 text-center">
                <button class="text-blue-600 hover:underline text-sm">Mettre à jour</button>
              </form>
            </td>

            <td class="p-3 font-semibold text-purple-800">
              <?php echo e(number_format($totalLigne, 2, ',', ' ')); ?> TND
            </td>

            <td class="p-3">
              <form action="<?php echo e(route('panier.supprimer', $produit->id)); ?>" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                <?php echo csrf_field(); ?>
                <button class="text-red-600 hover:underline text-sm">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>

    <!-- ✅ Bloc coupon corrigé -->
    <div class="bg-purple-50 border border-purple-200 p-4 rounded mb-6 w-full max-w-md ml-auto">
      <form action="<?php echo e(route('appliquer.coupon')); ?>" method="POST" class="flex items-center gap-2">
        <?php echo csrf_field(); ?>
        <input type="text" name="code"
               placeholder="Code promo"
               value="<?php echo e(session('coupon.code') ?? ''); ?>"
               class="flex-1 border rounded px-3 py-2 focus:ring focus:ring-purple-200"
               required>
        <button type="submit"
                class="bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-800">
          Appliquer
        </button>
      </form>

      <?php if(session()->has('coupon')): ?>
        <?php $coupon = session('coupon'); ?>
        <div class="mt-2 text-sm text-green-700">
          ✅ Coupon <strong><?php echo e($coupon['code']); ?></strong> appliqué :
          <?php if($coupon['discount_type'] === 'percent'): ?>
            -<?php echo e($coupon['discount_value']); ?>%
          <?php else: ?>
            -<?php echo e(number_format($coupon['discount_value'], 2, ',', ' ')); ?> TND
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="flex items-center justify-between">
      <div class="text-lg">
        <span class="text-gray-600 mr-2">Total :</span>
        <span class="font-bold text-purple-800"><?php echo e(number_format($total, 2, ',', ' ')); ?> TND</span>
      </div>

      <div class="flex items-center gap-3">
        <form action="<?php echo e(route('panier.vider')); ?>" method="POST" onsubmit="return confirm('Vider le panier ?')">
          <?php echo csrf_field(); ?>
          <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
            Vider le panier
          </button>
        </form>

        <a href="<?php echo e(route('checkout')); ?>"
           class="bg-pink-600 text-white px-6 py-2 rounded-full hover:bg-pink-700 shadow">
          Passer au paiement
        </a>
      </div>
    </div>

  <?php else: ?>
    <p class="text-gray-600">Votre panier est vide.</p>
    <a href="<?php echo e(route('products.index')); ?>" class="text-purple-700 underline mt-4 inline-block">
      ← Retour aux produits
    </a>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/products/panier.blade.php ENDPATH**/ ?>