<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUXEHOMES - <?php echo $__env->yieldContent('title', 'Exclusive Real Estate'); ?></title>

    <!-- SEO & AdSense -->
    <meta name="google-adsense-account" content="ca-pub-2517709274801893">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2517709274801893" crossorigin="anonymous"></script>
    
    <!-- Meta Tags -->
    <?php echo $__env->yieldContent('seo_tags'); ?>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:200,300,400,500,600,700|playfair-display:400,500,600,700&display=swap" rel="stylesheet" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased text-gray-200 bg-[#070b19] flex flex-col min-h-screen selection:bg-[#d4af37] selection:text-white">
    
    <!-- Navigation -->
    <nav x-data="{ open: false }" class="sticky top-0 z-50 bg-[#070b19]/90 backdrop-blur-md border-b border-[#d4af37]/20 transition-all duration-300 shadow-[0_4px_30px_rgba(212,175,55,0.05)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer" onclick="window.location.href='<?php echo e(route('home')); ?>'">
                    <svg class="w-8 h-8 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-serif font-light text-2xl tracking-widest text-white">LUXEHOMES</span>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden sm:ml-8 sm:flex sm:space-x-10">
                    <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'border-[#d4af37] text-white' : 'border-transparent text-gray-400 hover:border-[#d4af37] hover:text-[#d4af37]'); ?> uppercase tracking-[0.2em] inline-flex items-center px-1 pt-1 border-b text-xs font-semibold transition-colors duration-300">Estates</a>
                    <a href="#selling" class="border-transparent text-gray-400 hover:border-[#d4af37] hover:text-[#d4af37] uppercase tracking-[0.2em] inline-flex items-center px-1 pt-1 border-b text-xs font-semibold transition-colors duration-300">Sales</a>
                    <a href="<?php echo e(route('blog.index')); ?>" class="<?php echo e(request()->routeIs('blog.*') ? 'border-[#d4af37] text-white' : 'border-transparent text-gray-400 hover:border-[#d4af37] hover:text-[#d4af37]'); ?> uppercase tracking-[0.2em] inline-flex items-center px-1 pt-1 border-b text-xs font-semibold transition-colors duration-300">Journal</a>
                    <a href="<?php echo e(route('demo')); ?>" class="<?php echo e(request()->routeIs('demo') ? 'border-[#d4af37] text-white' : 'border-transparent text-gray-400 hover:border-[#d4af37] hover:text-[#d4af37]'); ?> uppercase tracking-[0.2em] inline-flex items-center px-1 pt-1 border-b text-xs font-semibold transition-colors duration-300">Demo</a>
                    <a href="#contact" class="border-transparent text-gray-400 hover:border-[#d4af37] hover:text-[#d4af37] uppercase tracking-[0.2em] inline-flex items-center px-1 pt-1 border-b text-xs font-semibold transition-colors duration-300">Contact</a>
                </div>

                <!-- Auth / Portal Links (Desktop) -->
                <div class="hidden md:flex items-center space-x-6">
                    <?php
                        $currentHost = request()->getHost();
                        $centralDomains = config('tenancy.central_domains', []);
                        $isCentral = in_array($currentHost, $centralDomains);
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isCentral): ?>
                        <a href="/tenant/login" class="text-xs uppercase tracking-widest font-semibold text-gray-400 hover:text-white transition-colors border-b border-transparent hover:border-white pb-1">Client Portal</a>
                        <a href="/admin/login" class="border border-white/20 text-white px-6 py-2.5 text-xs uppercase tracking-widest font-semibold hover:bg-white hover:text-black transition-all duration-500">Concierge Login</a>
                    <?php else: ?>
                        <a href="/saas/login" class="text-xs uppercase tracking-widest font-semibold text-gray-400 hover:text-white transition-colors border-b border-transparent hover:border-white pb-1">Client Portal</a>
                        <a href="/saas/login" class="border border-white/20 text-white px-6 py-2.5 text-xs uppercase tracking-widest font-semibold hover:bg-white hover:text-black transition-all duration-500">Concierge Login</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center sm:hidden">
                    <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none transition-colors">
                        <svg class="h-6 w-6" :class="{'hidden': open, 'block': !open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg class="h-6 w-6" :class="{'block': open, 'hidden': !open }" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu, show/hide based on menu state. -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="sm:hidden bg-[#070b19] border-b border-[#d4af37]/20" style="display: none;">
            <div class="pt-2 pb-3 space-y-1 px-4">
                <a href="<?php echo e(route('home')); ?>" class="block px-3 py-4 text-base font-semibold text-white uppercase tracking-widest border-l-4 border-[#d4af37] bg-[#d4af37]/10">Estates</a>
                <a href="#selling" @click="open = false" class="block px-3 py-4 text-base font-semibold text-gray-400 uppercase tracking-widest hover:text-[#d4af37] hover:bg-gray-800 border-l-4 border-transparent">Sales</a>
                <a href="<?php echo e(route('blog.index')); ?>" class="block px-3 py-4 text-base font-semibold text-gray-400 uppercase tracking-widest hover:text-[#d4af37] hover:bg-gray-800 border-l-4 border-transparent">Journal</a>
                <a href="<?php echo e(route('demo')); ?>" class="block px-3 py-4 text-base font-semibold text-gray-400 uppercase tracking-widest hover:text-[#d4af37] hover:bg-gray-800 border-l-4 border-transparent">Demo</a>
                
                <div class="pt-4 pb-2 border-t border-white/10">
                    <div class="flex flex-col gap-4 px-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isCentral): ?>
                            <a href="/tenant/login" class="text-xs uppercase tracking-widest font-semibold text-[#d4af37]">Client Portal</a>
                            <a href="/admin/login" class="text-xs uppercase tracking-widest font-semibold text-white">Concierge Login</a>
                        <?php else: ?>
                            <a href="/saas/login" class="text-xs uppercase tracking-widest font-semibold text-[#d4af37]">Client Portal</a>
                            <a href="/saas/login" class="text-xs uppercase tracking-widest font-semibold text-white">Concierge Login</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-[#d4af37]/10 border border-[#d4af37]/30 p-4 rounded-sm animate-fade-in-down">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-[#d4af37]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-[#d4af37] font-medium tracking-wide">
                                <?php echo e(session('success')); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer id="contact" class="bg-[#04060d] border-t border-[#d4af37]/20 rounded-t-[3rem] mt-10 shadow-[0_-10px_40px_rgba(212,175,55,0.05)]">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 lg:gap-12">
                <div>
                    <div class="flex items-center gap-3 cursor-pointer mb-6">
                        <svg class="w-8 h-8 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="font-serif font-light text-2xl tracking-widest text-white">LUXEHOMES</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-loose max-w-sm font-light">Exclusive billionaire real estate and white-glove property management. The absolute pinnacle of modern luxury living.</p>
                </div>
                
                <div>
                    <h3 class="text-xs font-bold text-white tracking-[0.2em] uppercase mb-6">Private Inquiries</h3>
                    <form action="<?php echo e(route('contact.submit')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="name" placeholder="Name" required class="w-full px-5 py-4 bg-[#0a1024] border border-[#d4af37]/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#d4af37] transition-colors rounded-2xl shadow-inner">
                            <input type="email" name="email" placeholder="Email" required class="w-full px-5 py-4 bg-[#0a1024] border border-[#d4af37]/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#d4af37] transition-colors rounded-2xl shadow-inner">
                        </div>
                        <input type="text" name="phone" placeholder="Phone (Optional)" class="w-full px-5 py-4 bg-[#0a1024] border border-[#d4af37]/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#d4af37] transition-colors rounded-2xl shadow-inner">
                        <textarea name="message" rows="3" placeholder="How may we assist you?" required class="w-full px-5 py-4 bg-[#0a1024] border border-[#d4af37]/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#d4af37] transition-colors rounded-2xl shadow-inner"></textarea>
                        <button type="submit" class="w-full bg-gradient-to-r from-[#d4af37] to-[#f3e5ab] text-[#070b19] px-4 py-4 text-xs uppercase tracking-[0.2em] font-bold hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all duration-300 rounded-2xl transform hover:-translate-y-1">Submit Inquiry</button>
                    </form>
                </div>

                <div>
                    <h3 class="text-xs font-bold text-white tracking-[0.2em] uppercase mb-6">The Private List</h3>
                    <p class="text-gray-500 text-sm mb-6 leading-loose font-light">Subscribe to our confidential mailing list for off-market properties and exclusive opportunities.</p>
                    <form action="<?php echo e(route('newsletter.subscribe')); ?>" method="POST" class="flex flex-col gap-3">
                        <?php echo csrf_field(); ?>
                        <input type="email" name="email" placeholder="Email address" required class="w-full px-5 py-4 bg-[#0a1024] border border-[#d4af37]/20 text-white placeholder-gray-500 text-sm focus:outline-none focus:border-[#d4af37] transition-colors rounded-2xl shadow-inner">
                        <button type="submit" class="w-full bg-transparent border border-[#d4af37] text-[#d4af37] px-4 py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-[#d4af37] hover:text-[#070b19] transition-all duration-300 rounded-2xl">Request Access</button>
                    </form>
                </div>
            </div>
            <div class="mt-20 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-xs text-gray-600 tracking-wider uppercase font-medium">
                    &copy; <?php echo e(date('Y')); ?> LUXEHOMES. All rights reserved. 
                    <span class="mx-4 text-gray-800">|</span> 
                    Developed & Managed by <a href="https://www.luxenetworks.co.ke/" target="_blank" class="text-[#d4af37] hover:text-[#f3e5ab] transition-colors lowercase font-semibold">luxenetworks.co.ke</a>
                </p>
                <div class="flex space-x-8 text-xs text-gray-600 tracking-wider uppercase font-semibold">
                    <a href="javascript:void(0)" class="hover:text-white transition-colors cursor-not-allowed" onclick="alert('Our legal policies are being finalized for the billion-dollar portfolio.')">Privacy Policy</a>
                    <a href="javascript:void(0)" class="hover:text-white transition-colors cursor-not-allowed" onclick="alert('Our legal policies are being finalized for the billion-dollar portfolio.')">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/layouts/frontend.blade.php ENDPATH**/ ?>