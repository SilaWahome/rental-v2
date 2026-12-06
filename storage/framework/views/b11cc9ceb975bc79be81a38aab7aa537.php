<?php
    $record = $getRecord();
    $settings = \App\Models\Setting::first();
    
    // 1. Convert photo to Base64 for 100% Canvas Support (Bypasses CORS)
    $photoBase64 = null;
    if ($record->photo) {
        $photoPath = storage_path('app/public/' . $record->photo);
        if (file_exists($photoPath)) {
            $type = pathinfo($photoPath, PATHINFO_EXTENSION);
            $data = @file_get_contents($photoPath);
            if ($data) {
                $photoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }
    }
    
    // Fallback to UI Avatar as Base64
    if (!$photoBase64) {
        $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&color=d4af37&background=070b19';
        $photoBase64 = $avatarUrl; // Default to URL if local conversion fails
        try {
            $avatarData = @file_get_contents($avatarUrl);
            if ($avatarData) {
                $photoBase64 = 'data:image/png;base64,' . base64_encode($avatarData);
            }
        } catch (\Exception $e) {}
    }
    
    // 2. Convert Logo to Base64
    $logoBase64 = null;
    if ($settings && $settings->logo) {
        $logoPath = storage_path('app/public/' . $settings->logo);
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $logoData = @file_get_contents($logoPath);
            if ($logoData) {
                $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
            }
        }
    }
    
    if (!$logoBase64) {
        $logoPath = public_path('assets/images/luxe_homes_logo.png');
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $logoData = @file_get_contents($logoPath);
            if ($logoData) {
                $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
            }
        }
    }

    $photoUrl = $photoBase64;
    $companyLogo = $logoBase64;
    $admissionDate = $record->created_at ? $record->created_at->format('M Y') : 'Unknown';
    $whatsappUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $record->phone);
?>

<div class="px-4 py-12 dark:bg-[#070b19] bg-slate-50 rounded-3xl min-h-[700px] flex items-center justify-center font-sans tracking-tight">
    <!-- Zero Gravity Inspired Card -->
    <div id="tenant-final-card" class="max-w-md w-full mx-auto bg-white dark:bg-[#0a1024] rounded-2xl px-8 py-10 shadow-2xl ring-1 ring-slate-900/5 dark:ring-white/10 transition-all duration-500 hover:ring-[#d4af37]/30 border-0">
        
        <!-- Header: Icon Wrapper Style -->
        <div class="flex justify-between items-start mb-10">
            <span class="inline-flex items-center justify-center rounded-2xl bg-[#d4af37] p-3 shadow-lg shadow-[#d4af37]/20">
                 <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-s-user-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-8 w-8 text-[#0a1024]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
            </span>
            <div class="text-right">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-400 uppercase tracking-widest border border-emerald-200/50 dark:border-emerald-500/20">
                    <?php echo e($record->status ?? 'Active'); ?>

                </span>
            </div>
        </div>

        <!-- Identity Section -->
        <div class="space-y-6">
            <div class="flex items-center gap-6">
                <div class="relative">
                    <img id="tenant-photo" class="h-32 w-24 rounded-2xl object-cover ring-4 ring-slate-50 dark:ring-white/5 shadow-xl"
                        src="<?php echo e($photoUrl); ?>" alt="<?php echo e($record->name); ?>">
                    <div class="absolute -bottom-2 -right-2 bg-white dark:bg-[#0a1024] p-1 rounded-lg border border-slate-100 dark:border-white/10 shadow-sm">
                         <img id="company-logo" src="<?php echo e($companyLogo); ?>" class="h-6 w-6 object-contain filter contrast-125">
                    </div>
                </div>
                <div>
                    <h3 class="text-slate-900 dark:text-white text-3xl font-bold tracking-tighter uppercase leading-none"><?php echo e($record->name); ?></h3>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm font-semibold flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-home-modern'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4 text-[#d4af37]']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        <?php echo e($record->house->location->name ?? 'Global Portfolio'); ?>

                    </p>
                </div>
            </div>

            <div class="py-6 border-y border-slate-100 dark:border-white/5 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-500 text-xs font-bold uppercase tracking-widest">Portfolio ID</span>
                    <span class="text-slate-900 dark:text-white font-mono font-bold">#<?php echo e(str_pad($record->id, 3, '0', STR_PAD_LEFT)); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-500 text-xs font-bold uppercase tracking-widest">Assigned Unit</span>
                    <span class="text-slate-900 dark:text-white font-bold tracking-tight uppercase">Suite <?php echo e($record->house->house_number ?? 'N/A'); ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-500 text-xs font-bold uppercase tracking-widest">Member Since</span>
                    <span class="text-slate-900 dark:text-white font-bold tracking-tight"><?php echo e($admissionDate); ?></span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-slate-500 dark:text-slate-500 text-xs font-bold uppercase tracking-widest">Resident Ref</span>
                    <span class="text-[10px] font-mono font-bold text-[#d4af37]"><?php echo e(strtoupper(substr($record->id_number ?: $record->id, 0, 16))); ?></span>
                </div>
            </div>

            <!-- Utilities Overview -->
            <?php
                $currentUtilities = \App\Models\WaterGarbage::where('tenant_id', $record->id)
                    ->where('month', now()->format('m'))
                    ->where('year', now()->year)
                    ->first();
            ?>
            <div class="py-6 border-b border-slate-100 dark:border-white/5 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 dark:text-slate-500 text-xs font-bold uppercase tracking-widest text-[#d4af37]">Active Utilities (<?php echo e(now()->format('F Y')); ?>)</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentUtilities): ?>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Garbage Fee</span>
                        <span class="text-slate-900 dark:text-white font-semibold"><?php echo e($settings->currency ?? 'USh'); ?> <?php echo e(number_format($currentUtilities->garbage_fee, 2)); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Water Charge (<?php echo e(max(0, $currentUtilities->water_end_units - $currentUtilities->water_start_units)); ?> units)</span>
                        <span class="text-slate-900 dark:text-white font-semibold"><?php echo e($settings->currency ?? 'USh'); ?> <?php echo e(number_format($currentUtilities->total_amount - $currentUtilities->garbage_fee, 2)); ?></span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-dashed border-slate-100 dark:border-white/5">
                        <span class="text-slate-500 dark:text-slate-400 text-xs font-bold">Total Utilities due</span>
                        <span class="text-slate-950 dark:text-white font-extrabold"><?php echo e($settings->currency ?? 'USh'); ?> <?php echo e(number_format($currentUtilities->total_amount, 2)); ?></span>
                    </div>
                <?php else: ?>
                    <div class="text-slate-400 dark:text-slate-500 text-xs italic">
                        No active utilities recorded for this month.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Call to Actions -->
        <div class="mt-10 grid grid-cols-2 gap-4">
            <a href="<?php echo e($whatsappUrl); ?>" target="_blank"
                class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-3.5 transition-all text-[10px] uppercase tracking-widest shadow-xl shadow-emerald-600/10">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chat-bubble-left-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                WhatsApp
            </a>
            <a href="tel:<?php echo e($record->phone); ?>"
                class="flex items-center justify-center gap-2 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-bold px-4 py-3.5 transition-all text-[10px] uppercase tracking-widest shadow-xl hover:opacity-90 active:scale-95">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-phone'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Contact
            </a>
        </div>

        <button id="download-zero-card" class="mt-4 w-full flex items-center justify-center gap-3 rounded-xl border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-white/5 font-bold px-4 py-3.5 transition-all text-[10px] uppercase tracking-[0.2em]">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-arrow-down-tray'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
            Download Digital ID (PNG)
        </button>

        <a href="<?php echo e(route('tenant.download-id', $record)); ?>" target="_blank" class="mt-2 w-full flex items-center justify-center gap-3 rounded-xl bg-slate-100 dark:bg-white/5 border border-transparent text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10 font-bold px-4 py-3.5 transition-all text-[10px] uppercase tracking-[0.2em]">
            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-arrow-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
            Download ID (PDF Fallback)
        </a>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
    document.getElementById('download-zero-card').addEventListener('click', async function() {
        const btn = this;
        const originalContent = btn.innerHTML;
        const card = document.getElementById('tenant-final-card');
        
        if (typeof html2canvas === 'undefined') {
            alert('Error: Digital ID library failed to load.');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin h-4 w-4 mr-2" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Generating ID...';

        try {
            const originalShadow = card.style.boxShadow;
            card.style.boxShadow = 'none';
            
            const canvas = await html2canvas(card, {
                scale: 3, 
                backgroundColor: null,
                useCORS: true,
                allowTaint: true,
                logging: true,
                onclone: (clonedDoc) => {
                    const clonedCard = clonedDoc.getElementById('tenant-final-card');
                    if (clonedCard) {
                        clonedCard.style.margin = '0';
                        clonedCard.style.borderRadius = '0';
                        clonedCard.classList.remove('ring-1', 'ring-slate-900/5', 'dark:ring-white/10');
                    }
                }
            });

            const link = document.createElement('a');
            link.download = 'LUXEHOMES_ID_<?php echo e(str_replace(' ', '_', $record->name)); ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();

            card.style.boxShadow = originalShadow;

        } catch (err) {
            console.error('Generation error:', err);
            alert('Error: Digital ID generation failed. This is often due to browser memory limits. Please try the PDF Fallback!');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }
    });

    (function() {
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();
</script>

<style>
    /* Custom font import for higher quality look */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    #tenant-final-card {
        font-family: 'Inter', sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    @media (prefers-color-scheme: dark) {
        .dark {
            color-scheme: dark;
        }
    }
</style>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/filament/resources/tenants/profile-card.blade.php ENDPATH**/ ?>