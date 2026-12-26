

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto py-10 px-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-purple-800">Catégories</h1>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="bg-pink-600 text-white px-4 py-2 rounded-full hover:bg-pink-700">+ Nouvelle catégorie</a>
  </div>

  <?php if(session('success')): ?>
    <div class="mb-4 bg-green-50 text-green-700 border border-green-200 px-4 py-2 rounded">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>
  <?php if(session('error')): ?>
    <div class="mb-4 bg-red-50 text-red-700 border border-red-200 px-4 py-2 rounded">
      <?php echo e(session('error')); ?>

    </div>
  <?php endif; ?>

  <div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-left">
      <thead class="bg-purple-50 text-purple-800">
        <tr>
          <th class="p-3">Nom</th>
          <th class="p-3">Slug</th>
          <th class="p-3">Produits</th>
          <th class="p-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="p-3 font-medium"><?php echo e($c->nom); ?></td>
            <td class="p-3 text-gray-600"><?php echo e($c->slug); ?></td>
            <td class="p-3"><?php echo e($c->produits()->count()); ?></td>
            <td class="p-3">
              <a href="<?php echo e(route('admin.categories.edit', $c)); ?>" class="text-blue-600 hover:underline mr-3">Modifier</a>
              <form action="<?php echo e(route('admin.categories.destroy', $c)); ?>" method="POST" class="inline" onsubmit="return confirm('Supprimer cette catégorie ?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="text-red-600 hover:underline">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="4" class="p-6 text-center text-gray-500">Aucune catégorie</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    <?php echo e($categories->links()); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>