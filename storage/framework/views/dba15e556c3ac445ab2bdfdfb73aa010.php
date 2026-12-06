<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'state' => 'gray',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'state' => 'gray',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $color = match($state) {
        'vacant' => 'success',
        'occupied' => 'danger',
        'booked' => 'info',
        'partial' => 'warning',
        'paid' => 'success',
        'unpaid' => 'danger',
        default => 'gray',
    };
?>

<span class="status-glow-dot <?php echo e($color); ?>"></span>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/filament/status-dot.blade.php ENDPATH**/ ?>