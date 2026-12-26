

<?php $__env->startSection('content'); ?>

<section class="bg-purple-50 border-b">
  <div class="max-w-7xl mx-auto px-6 py-10">
    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Paiement</h1>
    <p class="mt-2 text-gray-600">Renseignez vos informations pour finaliser la commande.</p>
  </div>
</section>

<section class="py-10 bg-white px-6">
  <div class="max-w-7xl mx-auto grid gap-8 lg:grid-cols-3">
    
    
    <div class="lg:col-span-2">
      
      <?php if($errors->any()): ?>
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
          <div class="font-semibold mb-1">Veuillez corriger les champs suivants :</div>
          <ul class="list-disc list-inside text-sm">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST" action="<?php echo e(route('payer')); ?>" class="bg-white rounded-2xl shadow-sm border p-6 space-y-6">
        <?php echo csrf_field(); ?>

        
        <div>
          <h2 class="text-lg font-semibold text-purple-900">Informations de livraison</h2>
          <p class="text-sm text-gray-500">Ces informations nous permettent de livrer votre commande.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input type="text" name="full_name"
                   value="<?php echo e(old('full_name', Auth::user()->name ?? '')); ?>"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
            <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email"
                   value="<?php echo e(old('email', Auth::user()->email ?? '')); ?>"
                   class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement *</label>
            <select name="payment_mode" id="payment_mode"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500" required>
              <option value="cash" <?php if(old('payment_mode') === 'cash'): echo 'selected'; endif; ?>>Paiement à la livraison</option>
              <option value="carte" <?php if(old('payment_mode') === 'carte'): echo 'selected'; endif; ?>>Carte bancaire</option>
            </select>

            
            <input type="hidden" name="mode" id="mode_compat" value="<?php echo e(old('payment_mode', 'cash')); ?>">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Adresse de livraison *</label>
          <textarea name="address" rows="4"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500"
                    placeholder="Rue, numéro, immeuble, ville, code postal"
                    required><?php echo e(old('address')); ?></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Note (optionnel)</label>
          <textarea name="note" rows="3"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500"
                    placeholder="Précisions sur la livraison, code interphone, etc."><?php echo e(old('note')); ?></textarea>
        </div>

        <div class="pt-2">
          <button type="submit"
                  class="w-full sm:w-auto inline-flex items-center gap-2 rounded-full bg-pink-600 text-white px-6 py-3 font-medium hover:bg-pink-700">
            Confirmer et payer
          </button>
          <a href="<?php echo e(route('panier')); ?>" class="ml-3 text-sm text-gray-600 hover:underline">Retour au panier</a>
        </div>
      </form>
    </div>

    
    <aside>
      <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h2 class="text-lg font-semibold text-purple-900 mb-4">Votre commande</h2>

        <?php
          $totalProduits = 0;
        ?>

        <ul class="space-y-4">
          <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $qte = (int) ($panier[$p->id] ?? 0);
              if ($qte <= 0) continue;
              $unit = $p->final_price;
              $subtotal = $unit * $qte;
              $totalProduits += $subtotal;
            ?>

            <li class="flex items-center gap-3">
              <img src="<?php echo e($p->image_url ?? asset('images/default.png')); ?>"
                   alt="<?php echo e($p->nom); ?>" class="w-14 h-14 object-contain rounded border">
              <div class="flex-1">
                <div class="font-medium text-sm text-gray-900">
                  <?php echo e($p->nom); ?>

                  <?php if($p->promo_badge): ?>
                    <span class="ml-2 bg-pink-200 text-pink-800 text-xs px-2 py-1 rounded">
                      <?php echo e($p->promo_badge); ?>

                    </span>
                  <?php endif; ?>
                </div>
                <div class="text-xs text-gray-500">Qté : <?php echo e($qte); ?></div>
              </div>
              <div class="text-sm text-gray-800">
                <?php echo e(number_format($subtotal, 2, ',', ' ')); ?> TND
              </div>
            </li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div class="my-5 border-t"></div>

        <?php
          $totalAvantCoupon = $totalProduits;
          // Application du coupon
          if(session()->has('coupon')) {
              $coupon = session('coupon');
              if ($coupon['discount_type'] === 'percent') {
                  $totalProduits -= ($totalProduits * $coupon['discount_value'] / 100);
              } elseif ($coupon['discount_type'] === 'fixed') {
                  $totalProduits -= $coupon['discount_value'];
              }
              $totalProduits = max($totalProduits, 0);
          }
          $totalFinal = $totalProduits + ($fraisLivraison ?? 0);
        ?>

        <dl class="space-y-2 text-sm">
          <div class="flex justify-between">
            <dt class="text-gray-600">Sous-total</dt>
            <dd class="font-medium"><?php echo e(number_format($totalAvantCoupon, 2, ',', ' ')); ?> TND</dd>
          </div>

          <?php if(session()->has('coupon')): ?>
            <div class="flex justify-between text-green-700">
              <dt>Coupon (<?php echo e($coupon['code']); ?>)</dt>
              <dd>
                -<?php if($coupon['discount_type'] === 'percent'): ?>
                  <?php echo e($coupon['discount_value']); ?>%
                <?php else: ?>
                  <?php echo e(number_format($coupon['discount_value'], 2, ',', ' ')); ?> TND
                <?php endif; ?>
              </dd>
            </div>
          <?php endif; ?>

          <div class="flex justify-between">
            <dt class="text-gray-600">Frais de livraison</dt>
            <dd class="font-medium"><?php echo e(number_format($fraisLivraison ?? 0, 2, ',', ' ')); ?> TND</dd>
          </div>

          <div class="flex justify-between text-base pt-2 border-t">
            <dt class="font-semibold text-gray-900">Total</dt>
            <dd class="font-semibold text-gray-900"><?php echo e(number_format($totalFinal, 2, ',', ' ')); ?> TND</dd>
          </div>
        </dl>

        <p class="text-xs text-gray-500 mt-4">
          En validant, vous acceptez nos conditions générales de vente.
        </p>
      </div>
    </aside>
  </div>
</section>


<script>
  document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('payment_mode');
    const hidden = document.getElementById('mode_compat');
    if (sel && hidden) {
      const sync = () => hidden.value = sel.value;
      sel.addEventListener('change', sync);
      sync();
    }
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/products/checkout.blade.php ENDPATH**/ ?>