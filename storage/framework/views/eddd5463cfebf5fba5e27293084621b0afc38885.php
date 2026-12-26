<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIHELIA</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gray-50 font-sans leading-relaxed tracking-wide">

<?php
    $panier = session('panier', []);
    $totalProduits = array_sum($panier);
?>

<nav class="bg-white shadow-sm py-4 px-6">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-2">
            <img src="/images/logo1.jpeg" alt="BIHELIA" class="h-10">
            <span class="text-2xl font-bold text-purple-800">BIHELIA</span>
        </div>

        <ul class="hidden md:flex gap-6 font-medium text-gray-700">
            <li><a href="/" class="hover:text-purple-700">Accueil</a></li>
            <li><a href="/produits" class="hover:text-purple-700">Produits</a></li>
            <li><a href="/about" class="hover:text-purple-700">Qui sommes-nous</a></li>
            <li><a href="/contact" class="hover:text-purple-700">Contact</a></li>
        </ul>

        <div class="flex items-center gap-4">
            <a href="/panier" class="relative">
                <svg class="w-6 h-6 text-purple-600 hover:text-purple-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6m1.2-6L5.4 5M17 13l1.2 6M6 19a2 2 0 100 4 2 2 0 000-4zm12 0a2 2 0 100 4 2 2 0 000-4z" />
                </svg>
                <?php if($totalProduits > 0): ?>
                    <span class="absolute -top-1 -right-1 text-xs bg-pink-600 text-white rounded-full w-5 h-5 flex items-center justify-center">
                        <?php echo e($totalProduits); ?>

                    </span>
                <?php endif; ?>
            </a>

            <?php if(auth()->guard()->check()): ?>
                <a href="/dashboard" class="text-sm text-purple-700 hover:text-purple-900">Mon Profil</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/login" class="text-sm text-purple-700 hover:text-purple-900">Connexion</a>
                <a href="/register" class="px-4 py-1.5 rounded-full bg-pink-500 text-white text-sm hover:bg-pink-600">Inscription</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="min-h-screen">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="bg-white border-t py-10 px-6 text-sm text-gray-700">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <h3 class="text-lg font-bold text-purple-800 mb-2">BIHELIA</h3>
            <p>Soins capillaires naturels et élégants pour révéler votre beauté, en douceur et avec respect.</p>
        </div>
        <div>
            <h4 class="font-semibold text-purple-700 mb-2">Navigation</h4>
            <ul class="space-y-1">
                <li><a href="/home" class="hover:underline">Accueil</a></li>
                <li><a href="/produits" class="hover:underline">Catalogue</a></li>
                <li><a href="/contact" class="hover:underline">Contact</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold text-purple-700 mb-2">Nous suivre</h4>
            <div class="flex gap-4">
                <a href="https://www.instagram.com/laboratoires.bihelia/"><img src="/images/insta.png" class="h-6"></a>
                <a href="https://www.facebook.com/profile.php?id=61566980278482#"><img src="/images/fb.png" class="h-6"></a>
            </div>
        </div>
        <div>
            <h4 class="font-semibold text-purple-700 mb-2">Légal</h4>
            <ul class="space-y-1">
                <li><a href="/politique-confidentialite" class="hover:underline">Politique de confidentialité</a></li>
                <li><a href="/mentions-legales" class="hover:underline">Mentions légales</a></li>
            </ul>
        </div>
    </div>
    <div class="text-center text-xs text-gray-400 mt-8">&copy; 2025 BIHELIA. Tous droits réservés.</div>
</footer>

</body>
</html>
<?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/layouts/app.blade.php ENDPATH**/ ?>