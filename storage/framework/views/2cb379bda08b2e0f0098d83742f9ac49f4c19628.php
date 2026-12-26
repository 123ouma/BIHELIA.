<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-purple-50 py-12 px-4">
    <!-- Carte limitée en largeur -->
    <div class="bg-white shadow-md rounded-lg w-full max-w-[520px] p-8">
        <div class="text-center mb-6">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="mx-auto h-12">
            <h2 class="text-2xl font-bold text-purple-800 mt-4">Créer un compte BIHELIA</h2>
            <p class="text-gray-600 text-sm">Rejoignez notre univers de soins naturels</p>
        </div>

      <form method="POST" action="<?php echo e(route('register')); ?>">
    <?php echo csrf_field(); ?>

            <!-- Nom -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse e-mail</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Bouton pas pleine largeur sur écrans md+ -->
            <button type="submit"
                class="w-full md:w-auto md:px-12 bg-pink-500 text-white py-2 rounded-full hover:bg-pink-600 transition block md:mx-auto">
                S’inscrire
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Déjà inscrit ?
            <a href="<?php echo e(route('login')); ?>" class="text-purple-700 hover:underline">Se connecter</a>
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/auth/register.blade.php ENDPATH**/ ?>