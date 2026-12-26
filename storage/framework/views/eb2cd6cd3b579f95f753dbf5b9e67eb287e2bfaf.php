

<?php $__env->startSection('content'); ?>
<section class="text-center py-12 bg-white">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-4xl font-extrabold text-pink-500 mb-4">Contactez-nous</h1>
        <p class="text-gray-600 text-lg">
            Nous sommes là pour répondre à toutes vos questions et vous accompagner.<br>
            N'hésitez pas à nous contacter !
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8">
    
    <div class="bg-white shadow-lg rounded-xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Envoyez-nous un message</h2>
        <form id="contact-form"  method="POST" action="<?php echo e(route('contact.store')); ?>">>
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Nom Complet</label>
                <input type="text" id="name" name="name" placeholder="Votre nom" required
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" placeholder="Votre email" required
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            </div>
            <div class="mb-4">
                <label for="subject" class="block text-sm font-medium text-gray-700">Sujet</label>
                <input type="text" id="subject" name="subject" placeholder="Sujet de votre message" required
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none">
            </div>
            <div class="mb-6">
                <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Votre message..." required
                    class="mt-1 w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none"></textarea>
            </div>
            <button type="submit"
                class="w-full bg-pink-500 text-white py-2 px-4 rounded-md hover:bg-pink-600 transition">
                Envoyer le message
            </button>
        </form>
    </div>

    
    <div class="bg-white shadow-lg rounded-xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Nos Coordonnées</h2>
        <div class="space-y-4 text-gray-700">
            <div class="flex items-start gap-3">
                <span class="text-pink-500 text-xl">📍</span>
                <div>
                    <h3 class="font-semibold">Adresse</h3>
                    <p>123 Rue de la Beauté, 75001 Paris, France</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-pink-500 text-xl">📞</span>
                <div>
                    <h3 class="font-semibold">Téléphone</h3>
                    <p>+33 1 23 45 67 89</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-pink-500 text-xl">📧</span>
                <div>
                    <h3 class="font-semibold">Email</h3>
                    <p>contact@bihelia.com</p>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold text-gray-800 mb-2">Suivez-nous</h3>
          <div class="flex gap-4 text-pink-500 text-2xl">
    <a href="https://www.instagram.com/laboratoires.bihelia/" aria-label="Instagram">
        <img src="/images/insta.png" alt="Instagram" class="w-6 h-6">
    </a>
    <a href="https://www.facebook.com/profile.php?id=61566980278482#" aria-label="Facebook">
        <img src="/images/fb.png" alt="Facebook" class="w-6 h-6">
    </a>
</div>

        </div>

        <div class="mt-2">
            <img src="\images\logo3.jpeg" alt="logo" class="rounded-md shadow">
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/contact.blade.php ENDPATH**/ ?>