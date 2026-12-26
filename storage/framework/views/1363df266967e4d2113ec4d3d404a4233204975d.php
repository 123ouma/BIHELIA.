
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • BIHELIA</title>
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
</head>
<body class="bg-gray-100 text-gray-900">

  
  <header class="bg-white border-b sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2">
        <img src="/images/logo1.jpeg" class="h-8" alt="BIHELIA">
        <span class="font-bold text-purple-800">BIHELIA • Admin</span>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm">
        <a href="<?php echo e(route('admin.produits.index')); ?>" class="hover:text-purple-700">Produits</a>
        <a href="<?php echo e(route('admin.categories.index')); ?>" class="hover:text-purple-700">Catégories</a>
        <a href="<?php echo e(route('admin.types.index')); ?>" class="hover:text-purple-700">Types</a>
        <a href="<?php echo e(route('admin.commandes.index')); ?>" class="hover:text-purple-700">Commandes</a>
        <a href="<?php echo e(route('admin.coupons.index')); ?>" class="hover:text-purple-700">Coupons</a>
        <a href="<?php echo e(route('admin.messages.index')); ?>" class="hover:text-purple-700">Messages</a>
        <?php if(Route::has('admin.promotions.index')): ?>
          <a href="<?php echo e(route('admin.promotions.index')); ?>" class="hover:text-purple-700">Promotions</a>
        <?php endif; ?>
      </nav>

      <div class="flex items-center gap-3">
        <a href="<?php echo e(route('home')); ?>" class="text-sm text-gray-600 hover:text-gray-900">↩ Site</a>
        <?php if(auth()->guard()->check()): ?>
          <span class="text-sm text-gray-500 hidden sm:inline"><?php echo e(auth()->user()->name); ?></span>
          <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?>
            <button class="px-3 py-1.5 rounded bg-red-500 text-white text-sm hover:bg-red-600">Déconnexion</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-6">
    <?php if(session('success')): ?>
      <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-800"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
      <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-800">
        <ul class="list-disc pl-4"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
      </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
  </div>

  <footer class="py-8 text-center text-xs text-gray-500">
    &copy; <?php echo e(date('Y')); ?> BIHELIA — Admin.
  </footer>
</body>
</html>
<?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/layouts/admin.blade.php ENDPATH**/ ?>