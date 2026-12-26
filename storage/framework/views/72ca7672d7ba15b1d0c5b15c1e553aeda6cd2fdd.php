 

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-6">
    <div class="bg-white shadow-md rounded-lg max-w-md w-full p-8">
        <div class="text-center mb-6">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
            <h2 class="text-2xl font-bold text-purple-800 mt-4">Bienvenue chez BIHELIA</h2>
            <p class="text-gray-600 text-sm">Connectez-vous à votre espace</p>
        </div>

        <?php if(session('status')): ?>
            <div class="mb-4 text-sm text-green-600">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="mr-2">
                    Se souvenir de moi
                </label>
                <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-purple-700 hover:underline">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="w-full bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition">Se connecter</button>
        </form>
        <?php if($errors->any()): ?>
    <div class="mb-4 text-red-600">
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>


        <p class="mt-6 text-center text-sm text-gray-600">
            Pas encore de compte ?
            <a href="<?php echo e(route('register')); ?>" class="text-purple-700 hover:underline">S’inscrire</a>
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?> 





<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/auth/login.blade.php ENDPATH**/ ?>