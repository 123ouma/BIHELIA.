

<?php $__env->startSection('content'); ?>
<div class="bg-white border rounded-2xl p-6">
  <div class="flex items-center justify-between gap-3 mb-4">
    <h1 class="text-xl font-semibold">Messages reçus</h1>

    <form class="flex gap-2" method="GET">
      <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Recherche…"
             class="border rounded px-3 py-2">
      <select name="status" class="border rounded px-3 py-2">
        <option value="">— Statut —</option>
        <?php $__currentLoopData = ['new'=>'Nouveau','read'=>'Lu','in_progress'=>'En cours','closed'=>'Clôturé']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k); ?>" <?php if(request('status')===$k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <button class="px-4 py-2 rounded bg-purple-600 text-white">Filtrer</button>
    </form>
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-3 py-2 text-left">#</th>
          <th class="px-3 py-2 text-left">Nom</th>
          <th class="px-3 py-2 text-left">Email</th>
          <th class="px-3 py-2 text-left">Sujet</th>
          <th class="px-3 py-2 text-left">Statut</th>
          <th class="px-3 py-2 text-left">Reçu</th>
          <th class="px-3 py-2"></th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="border-t">
            <td class="px-3 py-2">#<?php echo e($m->id); ?></td>
            <td class="px-3 py-2"><?php echo e($m->name); ?></td>
            <td class="px-3 py-2"><?php echo e($m->email); ?></td>
            <td class="px-3 py-2 truncate max-w-[260px]"><?php echo e($m->subject); ?></td>
            <td class="px-3 py-2">
              <span class="inline-flex px-2 py-0.5 rounded-full text-xs
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                  'bg-yellow-100 text-yellow-800' => $m->status==='new',
                  'bg-blue-100 text-blue-800'     => $m->status==='read',
                  'bg-indigo-100 text-indigo-800' => $m->status==='in_progress',
                  'bg-green-100 text-green-800'   => $m->status==='closed',
                ]) ?>"">
                <?php echo e([
                  'new'=>'Nouveau','read'=>'Lu',
                  'in_progress'=>'En cours','closed'=>'Clôturé'
                ][$m->status] ?? $m->status); ?>

              </span>
            </td>
            <td class="px-3 py-2"><?php echo e($m->created_at?->format('d/m/Y H:i')); ?></td>
            <td class="px-3 py-2 text-right">
              <a href="<?php echo e(route('admin.messages.show',$m)); ?>" class="text-purple-700 hover:underline">Ouvrir</a>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">Aucun message.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="mt-4"><?php echo e($messages->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>