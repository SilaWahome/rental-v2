<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="py-12 px-6">
        <div class="flex flex-col items-start space-y-4 animate-in fade-in slide-in-from-bottom-8 duration-1000">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 bg-primary-500/10 text-primary-600 dark:text-primary-400 text-[10px] font-black uppercase tracking-[0.3em] rounded-full ring-1 ring-inset ring-primary-500/20">
                    Portfolio Overview
                </span>
                <div class="h-1 w-1 rounded-full bg-gray-300 dark:bg-gray-700"></div>
                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                    <?php echo e(now()->format('F d, Y')); ?>

                </span>
            </div>

            <h1 class="text-7xl sm:text-8xl font-black tracking-[-(0.06em)] text-gray-950 dark:text-white leading-[0.9] transition-all">
                <?php echo e($this->getGreeting()); ?>,<br/>
                <span class="bg-gradient-to-r from-gray-950 to-gray-600 dark:from-white dark:to-gray-400 bg-clip-text text-transparent">
                    <?php echo e($this->getUserName()); ?>.
                </span>
            </h1>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($holiday = $this->getHolidayMessage()): ?>
                <div class="flex items-center gap-3 px-5 py-3 bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5 mt-4">
                    <span class="text-2xl animate-bounce"><?php echo e(explode('! ', $holiday)[1] ?? '🎊'); ?></span>
                    <span class="text-sm font-bold text-gray-600 dark:text-gray-300"><?php echo e(explode('! ', $holiday)[0] ?? $holiday); ?></span>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/filament/widgets/greeting-widget.blade.php ENDPATH**/ ?>