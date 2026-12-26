

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto p-6 space-y-8">

  
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6">
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Produits','value' => $stats['produits']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Produits','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['produits'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Catégories','value' => $stats['categories']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Catégories','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['categories'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Types','value' => $stats['types']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Types','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['types'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Commandes','value' => $stats['commandes']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Commandes','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['commandes'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Ventes (mois)','value' => number_format($stats['ventesMois'], 2).' TND']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Ventes (mois)','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format($stats['ventesMois'], 2).' TND')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.kpi','data' => ['label' => 'Msgs non lus','value' => $stats['messages_non_lus']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('kpi'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Msgs non lus','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['messages_non_lus'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
  </div>

  
  <div class="bg-white border rounded-2xl p-5 shadow-sm">
    <h2 class="text-lg font-semibold mb-4">Raccourcis</h2>
    <div class="flex flex-wrap gap-3">
      <a href="<?php echo e(route('admin.produits.index')); ?>" class="px-4 py-2 rounded-full bg-purple-600 text-white hover:bg-purple-700">Produits</a>
      <a href="<?php echo e(route('admin.categories.index')); ?>" class="px-4 py-2 rounded-full bg-gray-900 text-white hover:bg-black/90">Catégories</a>
      <a href="<?php echo e(route('admin.types.index')); ?>" class="px-4 py-2 rounded-full bg-gray-700 text-white hover:bg-gray-800">Types</a>
      <a href="<?php echo e(route('admin.commandes.index')); ?>" class="px-4 py-2 rounded-full bg-pink-500 text-white hover:bg-pink-600">Commandes</a>
      <a href="<?php echo e(route('admin.coupons.index')); ?>" class="px-4 py-2 rounded-full bg-indigo-500 text-white hover:bg-indigo-600">Coupons</a>
      <a href="<?php echo e(route('admin.messages.index')); ?>" class="px-4 py-2 rounded-full bg-teal-600 text-white hover:bg-teal-700">Messages</a>
    </div>
  </div>

  
  <div class="bg-white border rounded-2xl p-5 shadow-sm">
    <h2 class="text-lg font-semibold mb-4">Commandes par statut</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
      <?php $__currentLoopData = $labelsStatut; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="border rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500"><?php echo e($label); ?></p>
          <p class="mt-1 text-2xl font-bold"><?php echo e($parStatut[$key] ?? 0); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Dernières commandes</h2>
        <a href="<?php echo e(route('admin.commandes.index')); ?>" class="text-sm text-purple-700 hover:underline">Tout voir</a>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left">#</th>
              <th class="px-4 py-2 text-left">Client</th>
              <th class="px-4 py-2 text-left">Total</th>
              <th class="px-4 py-2 text-left">Statut</th>
              <th class="px-4 py-2 text-left">Date</th>
              <th class="px-4 py-2"></th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dernieresCommandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr class="border-t">
                <td class="px-4 py-2 font-medium">#<?php echo e($c->id); ?></td>
                <td class="px-4 py-2"><?php echo e($c->user->name ?? '—'); ?></td>
                <td class="px-4 py-2 font-semibold"><?php echo e(number_format($c->total,2)); ?> TND</td>
                <td class="px-4 py-2">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs
                  class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'bg-yellow-100 text-yellow-800' => $c->status === 'pending',
                    'bg-blue-100 text-blue-800'     => $c->status === 'confirmed',
                    'bg-indigo-100 text-indigo-800' => $c->status === 'shipped',
                    'bg-green-100 text-green-800'   => $c->status === 'delivered',
                    'bg-red-100 text-red-800'       => $c->status === 'cancelled',
                  ]) ?>""><?php echo e($labelsStatut[$c->status] ?? $c->status); ?></span>
                </td>
                <td class="px-4 py-2"><?php echo e($c->created_at?->format('d/m/Y H:i')); ?></td>
                <td class="px-4 py-2 text-right">
                  <a class="text-purple-700 hover:underline" href="<?php echo e(route('admin.commandes.show', $c)); ?>">Détails</a>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune commande</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers messages de contact</h2>
        <a href="<?php echo e(route('admin.messages.index')); ?>" class="text-sm text-purple-700 hover:underline">Tout voir</a>
      </div>
      <ul class="divide-y">
        <?php $__empty_1 = true; $__currentLoopData = $derniersMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <li class="py-3 flex items-start justify-between">
            <div>
              <p class="font-medium"><?php echo e($m->name); ?> <span class="text-xs text-gray-500">&lt;<?php echo e($m->email); ?>&gt;</span></p>
              <p class="text-sm text-gray-600 line-clamp-1"><?php echo e($m->subject ?? '—'); ?> — <?php echo e($m->message); ?></p>
            </div>
            <a href="<?php echo e(route('admin.messages.show', $m)); ?>" class="text-sm text-purple-700 hover:underline">Ouvrir</a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <li class="py-6 text-center text-gray-500">Aucun message</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers produits</h2>
        <a href="<?php echo e(route('admin.produits.index')); ?>" class="text-sm text-purple-700 hover:underline">Gérer</a>
      </div>
      <div class="grid sm:grid-cols-2 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $produitsRecents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="border rounded-xl p-4">
            <p class="font-medium"><?php echo e($p->nom); ?></p>
            <p class="text-sm text-gray-500"><?php echo e(number_format($p->prix,2)); ?> TND</p>
            <p class="text-xs text-gray-400 mt-1">Ajouté le <?php echo e($p->created_at?->format('d/m/Y')); ?></p>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="text-gray-500">Aucun produit récent.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="bg-white border rounded-2xl p-5 shadow-sm">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Derniers coupons</h2>
        <a href="<?php echo e(route('admin.coupons.index')); ?>" class="text-sm text-purple-700 hover:underline">Gérer</a>
      </div>
      <ul class="divide-y">
        <?php $__empty_1 = true; $__currentLoopData = $couponsRecents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <li class="py-3 flex items-center justify-between">
            <div>
              <p class="font-mono font-semibold"><?php echo e($c->code); ?></p>
              <p class="text-xs text-gray-500">
                <?php echo e(strtoupper($c->type)); ?> : <?php echo e($c->value); ?>

                <?php if($c->type === 'percent'): ?> %
                <?php else: ?> TND
                <?php endif; ?>
                — <?php echo e($c->active ? 'Actif' : 'Inactif'); ?>

              </p>
            </div>
            <a href="<?php echo e(route('admin.coupons.edit', $c)); ?>" class="text-sm text-purple-700 hover:underline">Modifier</a>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <li class="py-6 text-center text-gray-500">Aucun coupon</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php if (! $__env->hasRenderedOnce('05a9fba7-c1ad-4fd2-958c-5b5f5b0813dd')): $__env->markAsRenderedOnce('05a9fba7-c1ad-4fd2-958c-5b5f5b0813dd'); ?>
  <?php $__env->startPush('components'); ?>
  <?php $__env->stopPush(); ?>
<?php endif; ?>

<?php
  // Si tu n’utilises pas les components Blade, remplace ce bloc par un simple partial.
?>

<?php $__env->startComponent('components.kpi', ['label' => '', 'value' => '']); ?> <?php echo $__env->renderComponent(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>