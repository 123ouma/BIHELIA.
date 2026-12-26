

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Coupons</h1>
    <a href="<?php echo e(route('admin.coupons.create')); ?>" class="px-3 py-2 rounded bg-indigo-600 text-white">Nouveau</a>
  </div>
  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Code</th>
          <th class="px-4 py-2 text-center">Type</th>
          <th class="px-4 py-2 text-center">Valeur</th>
          <th class="px-4 py-2 text-center">Utilisations</th>
          <th class="px-4 py-2 text-center">Actif</th>
          <th class="px-4 py-2 text-center">Valide du</th>
          <th class="px-4 py-2 text-center">au</th>
          <th class="px-4 py-2 text-right"></th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="px-4 py-2 font-mono"><?php echo e($c->code); ?></td>
            <td class="px-4 py-2 text-center"><?php echo e($c->discount_type); ?></td>
            <td class="px-4 py-2 text-center">
              <?php echo e($c->discount_value); ?> <?php echo e($c->discount_type === 'percent' ? '%' : 'TND'); ?>

            </td>
            <td class="px-4 py-2 text-center">
              <?php echo e($c->used_count); ?>/<?php echo e($c->usage_limit ?? $c->max_uses ?? '∞'); ?>

            </td>
            <td class="px-4 py-2 text-center"><?php echo e($c->active ? 'Oui' : 'Non'); ?></td>
            <td class="px-4 py-2 text-center"><?php echo e($c->starts_at ? $c->starts_at->format('d/m/Y') : '-'); ?></td>
            <td class="px-4 py-2 text-center"><?php echo e($c->ends_at ? $c->ends_at->format('d/m/Y') : '-'); ?></td>
            <td class="px-4 py-2 text-right">
              <a href="<?php echo e(route('admin.coupons.edit', $c)); ?>" class="text-purple-700 hover:underline">Modifier</a>
              <form class="inline" method="POST" action="<?php echo e(route('admin.coupons.destroy', $c)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="ml-2 text-red-600 hover:underline" onclick="return confirm('Supprimer ?')">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Aucun coupon trouvé</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4"><?php echo e($coupons->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/coupons/index.blade.php ENDPATH**/ ?>