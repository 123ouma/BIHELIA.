

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

  
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
    <div>
      <h1 class="text-2xl font-extrabold text-purple-800">Produits • Administration</h1>
      <p class="text-gray-600">Gérez votre catalogue (<?php echo e($countAll); ?> au total, <?php echo e($countStock); ?> en stock).</p>
    </div>
    <div class="flex gap-2">
      <a href="<?php echo e(route('admin.produits.create')); ?>"
         class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700">+ Nouveau produit</a>
      
      
    </div>
  </div>

  
  <form method="GET" class="bg-white border rounded-2xl p-4 grid md:grid-cols-12 gap-3">
    <div class="md:col-span-4">
      <input type="text" name="q" value="<?php echo e(request('q')); ?>"
             placeholder="Rechercher: nom, description…"
             class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
    </div>

    <div class="md:col-span-3">
      <select name="categorie_id"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Toutes les catégories</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($cat->id); ?>" <?php if(request('categorie_id')==$cat->id): echo 'selected'; endif; ?>><?php echo e($cat->nom); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="md:col-span-3">
      <select name="type_id"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Tous les types</option>
        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($t->id); ?>" <?php if(request('type_id')==$t->id): echo 'selected'; endif; ?>><?php echo e($t->nom); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div class="md:col-span-2">
      <select name="disponible"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Stock: Tous</option>
        <option value="1" <?php if(request('disponible')==='1'): echo 'selected'; endif; ?>>En stock</option>
        <option value="0" <?php if(request('disponible')==='0'): echo 'selected'; endif; ?>>Rupture</option>
      </select>
    </div>

    <div class="md:col-span-3">
      <select name="tri"
              class="w-full rounded-xl border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-purple-500">
        <option value="">Trier par: Plus récents</option>
        <option value="nom_asc"  <?php if($tri==='nom_asc'): echo 'selected'; endif; ?>>Nom (A→Z)</option>
        <option value="nom_desc" <?php if($tri==='nom_desc'): echo 'selected'; endif; ?>>Nom (Z→A)</option>
        <option value="prix_asc"  <?php if($tri==='prix_asc'): echo 'selected'; endif; ?>>Prix croissant</option>
        <option value="prix_desc" <?php if($tri==='prix_desc'): echo 'selected'; endif; ?>>Prix décroissant</option>
      </select>
    </div>

    <div class="md:col-span-2">
      <button class="w-full rounded-xl bg-pink-500 text-white px-4 py-2.5 hover:bg-pink-600">Filtrer</button>
    </div>

    <?php if(collect(request()->only(['q','categorie_id','type_id','disponible','tri']))->filter()->isNotEmpty()): ?>
      <div class="md:col-span-12 text-right">
        <a href="<?php echo e(route('admin.produits.index')); ?>" class="text-sm text-gray-500 hover:underline">Réinitialiser</a>
      </div>
    <?php endif; ?>
  </form>

  
  <div class="bg-white border rounded-2xl">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
          <tr>
            <th class="px-3 py-2 text-left">#</th>
            <th class="px-3 py-2 text-left">Produit</th>
            <th class="px-3 py-2 text-left">Catégorie</th>
            <th class="px-3 py-2 text-left">Type</th>
            <th class="px-3 py-2 text-left">Prix</th>
            <th class="px-3 py-2 text-left">Statut</th>
            <th class="px-3 py-2 text-left">Créé le</th>
            <th class="px-3 py-2 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
              $img = $p->image_url;
              $prixBase = (float)$p->prix;
              $promo    = $p->final_price;
            ?>
            <tr class="border-t">
              <td class="px-3 py-2 align-middle"><?php echo e($p->id); ?></td>

              <td class="px-3 py-2">
                <div class="flex items-center gap-3">
                  <img src="<?php echo e($img); ?>" class="w-12 h-12 object-contain border rounded" alt="">
                  <div>
                    <div class="font-medium text-purple-900"><?php echo e($p->nom); ?></div>
                    <div class="text-xs text-gray-500 line-clamp-1"><?php echo e($p->description); ?></div>
                    <div class="mt-1 flex gap-2">
                      <?php if(!empty($p->is_nouveau)): ?>
                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Nouveau</span>
                      <?php endif; ?>
                      <?php if(!empty($p->is_populaire)): ?>
                        <span class="text-[10px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full">Populaire</span>
                      <?php endif; ?>
                      <?php if($p->promo_badge): ?>
                        <span class="text-[10px] bg-red-100 text-red-600 px-2 py-0.5 rounded-full"><?php echo e($p->promo_badge); ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </td>

              <td class="px-3 py-2"><?php echo e($p->category->nom ?? '—'); ?></td>

              <td class="px-3 py-2">
                
                <?php echo e(optional($p->type)->nom ?? ($p->type ?? '—')); ?>

              </td>

       <td class="px-3 py-2">
    <?php if($p->final_price < $p->prix): ?>
        <div class="flex items-baseline gap-2">
            <span class="text-pink-600 font-semibold">
                <?php echo e(number_format($p->final_price, 2, ',', ' ')); ?> TND
            </span>
            <span class="text-xs line-through text-gray-500">
                <?php echo e(number_format($p->prix, 2, ',', ' ')); ?> TND
            </span>
        </div>
    <?php else: ?>
        <span class="font-semibold">
            <?php echo e(number_format($p->prix, 2, ',', ' ')); ?> TND
        </span>
    <?php endif; ?>
</td>

              <td class="px-3 py-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs
                  <?php echo e($p->disponible ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'); ?>">
                  <?php echo e($p->disponible ? 'En stock' : 'Rupture'); ?>

                </span>
              </td>

              <td class="px-3 py-2"><?php echo e($p->created_at?->format('d/m/Y')); ?></td>

              <td class="px-3 py-2 text-right">
                <div class="inline-flex items-center gap-2">
                  <a href="<?php echo e(route('admin.produits.edit', $p)); ?>"
                     class="text-purple-700 hover:underline">Modifier</a>
                  <form method="POST" action="<?php echo e(route('admin.produits.destroy', $p)); ?>"
                        onsubmit="return confirm('Supprimer ce produit ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="text-red-600 hover:underline">Supprimer</button>
                  </form>
                  
                  <a href="<?php echo e(route('products.show', $p->id)); ?>" target="_blank"
                     class="text-gray-500 hover:underline">Voir</a>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="px-3 py-10 text-center text-gray-500">Aucun produit.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="p-3 border-t">
      <?php echo e($produits->links()); ?>

    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/produits/index.blade.php ENDPATH**/ ?>