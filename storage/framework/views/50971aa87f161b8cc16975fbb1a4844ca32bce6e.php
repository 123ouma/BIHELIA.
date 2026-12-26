

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Promotions</h1>
    <a href="<?php echo e(route('admin.promotions.create')); ?>" class="px-4 py-2 rounded bg-purple-600 text-white">Ajouter</a>
  </div>

  <?php if(session('success')): ?>
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800"><?php echo e(session('success')); ?></div>
  <?php endif; ?>

  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Nom</th>
          <th class="px-4 py-2">Type</th>
          <th class="px-4 py-2">Valeur</th>
          <th class="px-4 py-2">Cible</th>
          <th class="px-4 py-2">Période</th>
          <th class="px-4 py-2">Active</th>
          <th class="px-4 py-2 text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="px-4 py-2"><?php echo e($p->nom); ?></td>
            <td class="px-4 py-2"><?php echo e($p->discount_type); ?></td>
            <td class="px-4 py-2">
              <?php if($p->discount_type==='percent'): ?> <?php echo e(rtrim(rtrim($p->discount_value,'0'),'.')); ?>% <?php else: ?> <?php echo e(number_format($p->discount_value,2)); ?> TND <?php endif; ?>
            </td>
            <td class="px-4 py-2"><?php echo e($p->scope); ?></td>
            <td class="px-4 py-2 text-gray-500">
              <?php echo e($p->starts_at? $p->starts_at->format('d/m/Y'): '—'); ?> → <?php echo e($p->ends_at? $p->ends_at->format('d/m/Y'): '—'); ?>

            </td>
            <td class="px-4 py-2"><?php echo e($p->active ? 'Oui' : 'Non'); ?></td>
            <td class="px-4 py-2 text-right space-x-2">
              <a href="<?php echo e(route('admin.promotions.edit',$p)); ?>" class="px-3 py-1 rounded bg-yellow-500 text-white">Éditer</a>
              <form action="<?php echo e(route('admin.promotions.destroy',$p)); ?>" method="POST" class="inline">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button onclick="return confirm('Supprimer ?')" class="px-3 py-1 rounded bg-red-600 text-white">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td class="px-4 py-6 text-center text-gray-500" colspan="7">Aucune promotion</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4"><?php echo e($promotions->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/promotions/index.blade.php ENDPATH**/ ?>