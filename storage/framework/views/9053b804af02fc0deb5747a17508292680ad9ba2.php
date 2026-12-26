<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['label' => '', 'value' => '']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['label' => '', 'value' => '']); ?>
<?php foreach (array_filter((['label' => '', 'value' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<div class="bg-white border rounded-2xl p-5 shadow-sm">
  <p class="text-sm text-gray-500"><?php echo e($label); ?></p>
  <p class="mt-1 text-3xl font-bold text-purple-800"><?php echo e($value); ?></p>
</div>
<?php /**PATH C:\xampp82\htdocs\bihelia\resources\views/components/kpi.blade.php ENDPATH**/ ?>