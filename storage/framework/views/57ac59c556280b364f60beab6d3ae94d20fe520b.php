

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Commandes</h1>
  </div>

  <?php if(session('success')): ?>
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <?php ($badge = [
      'pending'   => 'bg-yellow-100 text-yellow-800',
      'confirmed' => 'bg-blue-100 text-blue-800',
      'shipped'   => 'bg-purple-100 text-purple-800',
      'delivered' => 'bg-green-100 text-green-800',
      'cancelled' => 'bg-red-100 text-red-800',
  ]); ?>

  <div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">#</th>
          <th class="px-4 py-2 text-left">Client</th>
          <th class="px-4 py-2 text-left">Email</th>
          <th class="px-4 py-2 text-left">Téléphone</th>
          <th class="px-4 py-2 text-left">Adresse</th>
          <th class="px-4 py-2">Paiement</th>
          <th class="px-4 py-2">Total</th>
          <th class="px-4 py-2">Statut</th>
          <th class="px-4 py-2">Date</th>
          <th class="px-4 py-2 text-right">Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $commandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="px-4 py-2 font-medium">#<?php echo e($c->id); ?></td>
            <td class="px-4 py-2"><?php echo e($c->user->name ?? $c->full_name ?? '—'); ?></td>
            <td class="px-4 py-2"><?php echo e($c->email ?? $c->user->email ?? '—'); ?></td>
            <td class="px-4 py-2"><?php echo e($c->phone ?? '—'); ?></td>
            <td class="px-4 py-2 max-w-[260px] truncate" title="<?php echo e($c->address); ?>">
              <?php echo e($c->address ?? '—'); ?>

            </td>
            <td class="px-4 py-2 text-center"><?php echo e($c->payment_mode ?? '—'); ?></td>
            <td class="px-4 py-2 text-center"><?php echo e(number_format($c->total, 2)); ?> TND</td>
            <td class="px-4 py-2 text-center">
              <span class="px-2 py-1 rounded text-xs <?php echo e($badge[$c->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                <?php echo e($c->status); ?>

              </span>
            </td>
            <td class="px-4 py-2 text-center"><?php echo e($c->created_at->format('d/m/Y H:i')); ?></td>

            <td class="px-4 py-2 text-right space-x-2">
              <a href="<?php echo e(route('admin.commandes.show', $c)); ?>"
                 class="px-3 py-1 rounded bg-purple-600 text-white">
                Détails
              </a>

              <form action="<?php echo e(route('admin.commandes.destroy', $c)); ?>"
                    method="POST"
                    class="inline"
                    onsubmit="return confirm('Supprimer cette commande ?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">
                  Supprimer
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="10" class="px-4 py-8 text-center text-gray-500">
              Aucune commande
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    <?php echo e($commandes->links()); ?>

  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/commandes/index.blade.php ENDPATH**/ ?>