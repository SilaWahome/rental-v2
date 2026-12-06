<div
    <?php echo e($attributes
            ->merge([
                'id' => $getId(),
            ], escape: false)
            ->merge($getExtraAttributes(), escape: false)); ?>

>
    <?php echo e($getChildSchema()); ?>

</div>
<?php /**PATH C:\wamp64\wamp64\www\rental-website\rental-website\vendor\filament\schemas\resources\views/components/grid.blade.php ENDPATH**/ ?>