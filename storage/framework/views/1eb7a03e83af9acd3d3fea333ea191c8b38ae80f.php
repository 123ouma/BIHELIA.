

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Types de produits</h1>
    <a href="<?php echo e(route('admin.types.create')); ?>" class="px-3 py-2 rounded bg-purple-600 text-white">Nouveau type</a>
  </div>

  <?php if(session('success')): ?>
    <div class="mb-3 p-3 bg-green-100 text-green-700 rounded"><?php echo e(session('success')); ?></div>
  <?php endif; ?>

  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Nom</th>
          <th class="px-4 py-2">Slug</th>
          <th class="px-4 py-2"></th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="px-4 py-2"><?php echo e($t->nom); ?></td>
            <td class="px-4 py-2 text-center"><?php echo e($t->slug); ?></td>
            <td class="px-4 py-2 text-right">
              <a href="<?php echo e(route('admin.types.edit', $t)); ?>" class="text-purple-700 hover:underline">Modifier</a>
              <form method="POST" action="<?php echo e(route('admin.types.destroy', $t)); ?>" class="inline">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button onclick="return confirm('Supprimer ?')" class="ml-2 text-red-600 hover:underline">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Aucun type</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4"><?php echo e($types->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/types/index.blade.php ENDPATH**/ ?>