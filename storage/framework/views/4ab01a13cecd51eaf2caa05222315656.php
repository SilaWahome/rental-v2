<?php
    $currency = \App\Models\Setting::first()?->currency ?? 'USh';
?>


<?php $__env->startSection('title', 'Exclusive Billion-Dollar Real Estate'); ?>

<?php $__env->startSection('content'); ?>
<!-- Premium Hero Section -->
<div class="relative bg-[#070b19] overflow-hidden h-[95vh] min-h-[700px] flex items-center justify-center rounded-b-[4rem] shadow-[0_20px_50px_rgba(212,175,55,0.1)]">
    <div class="absolute inset-0">
        <!-- Using the sample house image for the hero -->
        <img src="<?php echo e(asset('storage/houses/luxury_1.png')); ?>" alt="Billion Dollar Luxury Estate" class="w-full h-full object-cover opacity-50 mix-blend-overlay scale-110 motion-safe:animate-slow-zoom">
        <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-black via-[#0a0a0a]/80 to-transparent"></div>
        <div class="absolute inset-x-0 top-0 h-1/3 bg-gradient-to-b from-black/80 to-transparent"></div>
    </div>
    
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-20 animate-fade-in-up">
        <p class="text-[#d4af37] tracking-[0.3em] text-sm md:text-md uppercase font-semibold mb-6">Welcome to Unparalleled Luxury</p>
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-extralight text-white mb-8 tracking-tight leading-tight md:leading-[1.1] font-serif">
            The Pinnacle of <br class="hidden md:block" /> <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-gray-200 to-gray-500">Modern Living</span>
        </h1>
        <p class="mt-4 max-w-2xl mx-auto text-base md:text-xl text-gray-300 font-light mb-12 leading-relaxed px-4">
            Curated selection of billion-dollar architectural masterpieces and exclusive penthouses. Experience the art of fine living with LUXEHOMES.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-6 px-4">
            <a href="#vacant" class="bg-white text-black px-8 py-4 md:px-10 md:py-5 font-semibold text-sm uppercase tracking-widest hover:bg-[#d4af37] hover:text-white transition-all duration-500 shadow-[0_0_40px_rgba(255,255,255,0.1)] hover:shadow-[0_0_40px_rgba(212,175,55,0.4)] transform hover:-translate-y-1 text-center">Explore Properties</a>
            <a href="<?php echo e(route('blog.index')); ?>" class="bg-transparent text-white border border-white/30 px-8 py-4 md:px-10 md:py-5 font-semibold text-sm uppercase tracking-widest hover:bg-white hover:text-black transition-all duration-500 text-center">Read the Journal</a>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <a href="#vacant" class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex flex-col items-center opacity-70 hover:opacity-100 transition-opacity duration-300">
        <span class="text-xs text-white uppercase tracking-[0.2em] mb-3">Scroll to Explore</span>
        <div class="w-[1px] h-12 bg-white/30 relative overflow-hidden">
            <div class="w-full h-1/2 bg-white absolute top-0 animate-scroll-down"></div>
        </div>
    </a>
</div>

<!-- Premium Floating Filter Bar -->
<div class="relative z-30 max-w-6xl mx-auto px-4 -mt-16 sm:px-6 lg:px-8">
    <div class="bg-[#0a1024]/90 backdrop-blur-xl border border-[#d4af37]/30 p-8 rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.5),0_0_30px_rgba(212,175,55,0.15)] animate-fade-in-up delay-200">
        <form action="<?php echo e(route('home')); ?>" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
            <!-- Location Filter -->
            <div class="space-y-2">
                <label for="location_id" class="block text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#d4af37]">Location</label>
                <div class="relative">
                    <select name="location_id" id="location_id" class="w-full bg-[#070b19] border border-[#d4af37]/20 text-white placeholder-gray-500 text-xs focus:outline-none focus:border-[#d4af37] transition-colors rounded-xl px-4 py-3 appearance-none cursor-pointer">
                        <option value="">All Locations</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>><?php echo e($loc->name); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#d4af37]">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Property Type Filter -->
            <div class="space-y-2">
                <label for="type" class="block text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#d4af37]">Property Type</label>
                <div class="relative">
                    <select name="type" id="type" class="w-full bg-[#070b19] border border-[#d4af37]/20 text-white placeholder-gray-500 text-xs focus:outline-none focus:border-[#d4af37] transition-colors rounded-xl px-4 py-3 appearance-none cursor-pointer">
                        <option value="">All Types</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type_opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <option value="<?php echo e($type_opt); ?>" <?php echo e(request('type') == $type_opt ? 'selected' : ''); ?>><?php echo e($type_opt); ?></option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#d4af37]">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Purpose Filter -->
            <div class="space-y-2">
                <label for="purpose" class="block text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#d4af37]">Category</label>
                <div class="relative">
                    <select name="purpose" id="purpose" class="w-full bg-[#070b19] border border-[#d4af37]/20 text-white placeholder-gray-500 text-xs focus:outline-none focus:border-[#d4af37] transition-colors rounded-xl px-4 py-3 appearance-none cursor-pointer">
                        <option value="" <?php echo e(request('purpose') == '' ? 'selected' : ''); ?>>All Listings</option>
                        <option value="rent" <?php echo e(request('purpose') == 'rent' ? 'selected' : ''); ?>>Long-term Rental</option>
                        <option value="airbnb" <?php echo e(request('purpose') == 'airbnb' ? 'selected' : ''); ?>>Airbnb / Nightly</option>
                        <option value="sale" <?php echo e(request('purpose') == 'sale' ? 'selected' : ''); ?>>For Sale</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#d4af37]">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Budget Filter -->
            <div class="space-y-2">
                <label for="max_price" class="block text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#d4af37]">Max Budget (<?php echo e($currency); ?>)</label>
                <input type="number" name="max_price" id="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="Enter max price" class="w-full bg-[#070b19] border border-[#d4af37]/20 text-white placeholder-gray-600 text-xs focus:outline-none focus:border-[#d4af37] transition-colors rounded-xl px-4 py-3 shadow-inner">
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button type="submit" class="flex-grow bg-gradient-to-r from-[#d4af37] to-[#f3e5ab] text-[#070b19] font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-xl hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all duration-300 transform hover:-translate-y-0.5 text-center cursor-pointer">
                    Filter
                </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->anyFilled(['location_id', 'type', 'purpose', 'max_price'])): ?>
                    <a href="<?php echo e(route('home')); ?>" class="bg-transparent border border-white/20 text-white text-xs uppercase tracking-widest font-semibold py-3 px-4 rounded-xl hover:bg-white hover:text-black transition-all duration-300 text-center flex items-center justify-center">
                        Clear
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Features Section (Dark Theme) -->
<div class="py-32 bg-[#070b19] selection:bg-[#d4af37] selection:text-white border-b border-[#d4af37]/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <p class="text-[#d4af37] tracking-[0.3em] text-sm uppercase font-semibold mb-4">Premium Services</p>
            <h2 class="text-4xl font-light tracking-tight text-white font-serif sm:text-5xl">Beyond Your Expectations</h2>
            <div class="w-16 h-[1px] bg-[#d4af37] mx-auto mt-8 mb-6"></div>
            <p class="text-lg text-gray-400 font-light">We redefine the billionaire rental experience with white-glove management, architectural marvels, and absolute privacy.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 lg:gap-24">
            <!-- Feature 1 -->
            <div class="text-center group bg-[#0a1024] p-10 rounded-[2.5rem] border border-[#d4af37]/10 hover:border-[#d4af37]/40 shadow-xl hover:shadow-[0_0_40px_rgba(212,175,55,0.15)] transition-all duration-700 transform hover:-translate-y-2">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-[#d4af37]/20 to-transparent border border-[#d4af37]/30 text-[#d4af37] rounded-3xl flex items-center justify-center mb-8 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-700">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-serif text-white mb-4">Curated Estates</h3>
                <p class="text-gray-400 font-light leading-relaxed">Every estate in our exclusive network is hand-selected for unparalleled quality, aesthetic dominance, and extreme luxury.</p>
            </div>
            <!-- Feature 2 -->
            <div class="text-center group bg-[#0a1024] p-10 rounded-[2.5rem] border border-[#d4af37]/10 hover:border-[#d4af37]/40 shadow-xl hover:shadow-[0_0_40px_rgba(212,175,55,0.15)] transition-all duration-700 transform hover:-translate-y-2">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-[#d4af37]/20 to-transparent border border-[#d4af37]/30 text-[#d4af37] rounded-3xl flex items-center justify-center mb-8 transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-700">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h3 class="text-2xl font-serif text-white mb-4">Absolute Discretion</h3>
                <p class="text-gray-400 font-light leading-relaxed">Enjoy peace of mind with our highly secure, confidential, and frictionless leasing process through your private portal.</p>
            </div>
            <!-- Feature 3 -->
            <div class="text-center group bg-[#0a1024] p-10 rounded-[2.5rem] border border-[#d4af37]/10 hover:border-[#d4af37]/40 shadow-xl hover:shadow-[0_0_40px_rgba(212,175,55,0.15)] transition-all duration-700 transform hover:-translate-y-2">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-[#d4af37]/20 to-transparent border border-[#d4af37]/30 text-[#d4af37] rounded-3xl flex items-center justify-center mb-8 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-700">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-serif text-white mb-4">White-Glove Concierge</h3>
                <p class="text-gray-400 font-light leading-relaxed">Our elite maintenance and lifestyle concierge teams are on standby 24/7 to resolve any request instantaneously.</p>
            </div>
        </div>
    </div>
</div>

<!-- Global Sales Portfolio Section -->
<div id="selling" class="py-32 bg-[#0a1024] selection:bg-[#d4af37] selection:text-white">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <p class="text-[#d4af37] tracking-[0.3em] text-sm uppercase font-semibold mb-4">Investment Opportunities</p>
                <h2 class="text-4xl font-serif font-light tracking-tight text-white">Properties for Sale</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-gray-500 text-xs uppercase tracking-widest">Across All Networks</span>
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            </div>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($sellingProperties) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sellingProperties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $house): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="group bg-[#070b19] overflow-hidden rounded-[2.5rem] hover:shadow-[0_15px_40px_rgba(212,175,55,0.2)] transition-all duration-700 flex flex-col border border-[#d4af37]/20 hover:border-[#d4af37]/50 relative">
                        <!-- Owner Badge -->
                        <div class="absolute top-6 right-6 z-20">
                            <span class="bg-black/60 backdrop-blur-md px-4 py-1.5 text-[0.6rem] font-bold uppercase tracking-[0.1em] text-gray-300 border border-white/10 rounded-lg">
                                By <?php echo e($house->client_name); ?>

                            </span>
                        </div>

                        <!-- Status Badge -->
                        <div class="absolute top-6 left-6 z-20 flex gap-2">
                            <span class="bg-[#d4af37] px-4 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#070b19] rounded-full shadow-lg">
                                For Sale
                            </span>
                        </div>

                        <?php
                            $images = $house->resolved_images;
                        ?>

                        <div class="relative h-[26rem] overflow-hidden bg-black group/slider" x-cloak x-data='{ 
                            active: 0, 
                            images: <?php echo e(json_encode($images)); ?>,
                            next() { this.active = (this.active + 1) % this.images.length },
                            prev() { this.active = (this.active - 1 + this.images.length) % this.images.length }
                        }'>
                            <div class="absolute inset-0 bg-black/20 z-10 group-hover:bg-transparent transition-colors duration-500"></div>
                            
                            <!-- Slides -->
                            <template x-for="(img, index) in images" :key="index">
                                <img :src="img" 
                                     x-show="active === index"
                                     x-transition:enter="transition ease-out duration-1000"
                                     x-transition:enter-start="opacity-0 scale-100"
                                     x-transition:enter-end="opacity-100 scale-110"
                                     x-transition:leave="transition ease-in duration-1000"
                                     x-transition:leave-start="opacity-100 scale-110"
                                     x-transition:leave-end="opacity-0 scale-100"
                                     alt="House <?php echo e($house->house_number); ?>" 
                                     loading="lazy"
                                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-125 transition-transform duration-[2s] ease-out">
                            </template>

                            <div class="absolute bottom-6 right-6 z-20 bg-[#d4af37] text-[#070b19] px-6 py-3 border border-[#d4af37]/30 rounded-2xl shadow-2xl">
                                <span class="block text-xs uppercase tracking-widest font-bold mb-1">Sale Price</span>
                                <span class="text-xl font-serif font-bold"><?php echo e($house->sale_currency ?? $currency); ?> <?php echo e(number_format($house->sale_price ?? $house->rent * 100, 2)); ?></span>
                            </div>
                        </div>
                        <div class="p-10 flex-grow flex flex-col justify-between bg-[#070b19]">
                            <div>
                                <h3 class="text-3xl font-serif text-white mb-4 group-hover:text-[#d4af37] transition-colors duration-300"><?php echo e($house->location->name ?? 'Premium'); ?> Residence</h3>
                                <div class="flex items-center text-gray-400 mb-6 text-sm uppercase tracking-wider font-semibold">
                                    <span class="w-8 h-[1px] bg-[#d4af37] mr-4"></span>
                                    Unit <?php echo e($house->house_number); ?> • <?php echo e($house->type); ?>

                                </div>
                                <p class="text-gray-500 line-clamp-3 text-sm leading-loose mb-8 font-light">
                                    <?php echo e($house->description ?? 'Exquisite property now available for acquisition. Experience ultimate ownership in this masterfully crafted residence.'); ?>

                                </p>
                            </div>
                            <a href="#contact" class="inline-flex items-center text-white uppercase tracking-[0.2em] text-xs font-bold hover:text-[#d4af37] transition-colors self-start pb-2 border-b border-white/20 hover:border-[#d4af37]/50">
                                Inquire for Purchase
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-[#070b19] rounded-[3rem] border border-dashed border-white/10">
                <p class="text-gray-500 font-light italic">No properties currently listed for sale across our networks.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<!-- Portfolio Section -->
<div id="vacant" class="py-32 bg-[#070b19]">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div>
                <p class="text-[#d4af37] tracking-[0.3em] text-sm uppercase font-semibold mb-4">The Collection</p>
                <h2 class="text-4xl font-serif font-light tracking-tight text-white">Exclusive Properties</h2>
            </div>
            <a href="<?php echo e(route('home')); ?>#vacant" class="text-gray-400 hover:text-white uppercase tracking-widest text-sm font-semibold border-b border-[#d4af37]/0 hover:border-[#d4af37] transition-all pb-1 duration-300">View All Listings &rarr;</a>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($houses->count() > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $houses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $house): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="group bg-[#0a1024] overflow-hidden rounded-[2.5rem] hover:shadow-[0_15px_40px_rgba(212,175,55,0.2)] transition-all duration-700 flex flex-col border border-[#d4af37]/20 hover:border-[#d4af37]/50 relative">
                        <!-- Premium Status Badge -->
                        <div class="absolute top-6 left-6 z-20 flex gap-2">
                            <span class="bg-[#070b19]/80 backdrop-blur-md px-4 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white border border-[#d4af37]/30 rounded-full shadow-lg">
                                <?php echo e($house->type); ?>

                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($house->status == 'vacant'): ?>
                                <span class="bg-gradient-to-r from-[#d4af37] to-[#f3e5ab] px-4 py-1.5 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#070b19] rounded-full shadow-lg">
                                    Available
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php
                            $images = [];
                            if ($house->image) $images[] = \Illuminate\Support\Facades\Storage::url($house->image);
                            if ($house->gallery) {
                                foreach ($house->gallery as $img) {
                                    $images[] = \Illuminate\Support\Facades\Storage::url($img);
                                }
                            }
                            if (empty($images)) {
                                $premiumImages = ['assets/luxury_1.png', 'assets/luxury_2.png', 'assets/luxury_3.png', 'assets/house_1.png'];
                                $images[] = asset($premiumImages[$loop->index % 4]);
                            }
                            $images = array_values(array_unique($images));
                        ?>

                        <div class="relative h-[26rem] overflow-hidden bg-black group/slider" x-cloak x-data='{ 
                            active: 0, 
                            images: <?php echo e(json_encode($images)); ?>,
                            next() { this.active = (this.active + 1) % this.images.length },
                            prev() { this.active = (this.active - 1 + this.images.length) % this.images.length }
                        }'>
                            <div class="absolute inset-0 bg-black/20 z-10 group-hover:bg-transparent transition-colors duration-500"></div>
                            
                            <!-- Slides -->
                            <template x-for="(img, index) in images" :key="index">
                                <img :src="img" 
                                     x-show="active === index"
                                     x-transition:enter="transition ease-out duration-1000"
                                     x-transition:enter-start="opacity-0 scale-100"
                                     x-transition:enter-end="opacity-100 scale-110"
                                     x-transition:leave="transition ease-in duration-1000"
                                     x-transition:leave-start="opacity-100 scale-110"
                                     x-transition:leave-end="opacity-0 scale-100"
                                     alt="House <?php echo e($house->house_number); ?>" 
                                     loading="lazy"
                                     class="absolute inset-0 w-full h-full object-cover group-hover:scale-125 transition-transform duration-[2s] ease-out">
                            </template>

                            <!-- Navigation Arrows (Shown on hover) -->
                            <div class="absolute inset-0 z-20 flex items-center justify-between px-4 opacity-0 group-hover/slider:opacity-100 transition-opacity duration-300" x-show="images.length > 1">
                                <button @click.stop="prev()" class="p-2 rounded-full bg-black/50 text-white hover:bg-[#d4af37] transition-colors border border-white/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <button @click.stop="next()" class="p-2 rounded-full bg-black/50 text-white hover:bg-[#d4af37] transition-colors border border-white/20">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>

                            <!-- Slide Indicators -->
                            <div class="absolute bottom-24 left-1/2 transform -translate-x-1/2 z-20 flex gap-1.5" x-show="images.length > 1">
                                <template x-for="(img, index) in images" :key="index">
                                    <div class="h-1 rounded-full transition-all duration-300" 
                                         :class="active === index ? 'w-4 bg-[#d4af37]' : 'w-2 bg-white/40'"></div>
                                </template>
                            </div>

                            <div class="absolute bottom-6 right-6 z-20 bg-[#070b19]/90 backdrop-blur-md text-white px-6 py-3 border border-[#d4af37]/30 rounded-2xl shadow-2xl">
                                <span class="block text-xs uppercase tracking-widest text-[#d4af37] mb-1">
                                    <?php echo e($house->is_airbnb ? 'Nightly Rate' : 'Monthly Leasing'); ?>

                                </span>
                                <span class="text-xl font-serif"><?php echo e($currency); ?> <?php echo e(number_format($house->rent, 2)); ?></span>
                            </div>
                        </div>
                        <div class="p-10 flex-grow flex flex-col justify-between bg-gradient-to-b from-[#0a1024] to-[#070b19]">
                            <div>
                                <h3 class="text-3xl font-serif text-white mb-4 group-hover:text-[#d4af37] transition-colors duration-300"><?php echo e($house->location->name ?? 'Premium Location'); ?> Estate</h3>
                                <div class="flex items-center text-gray-400 mb-6 text-sm uppercase tracking-wider font-semibold">
                                    <span class="w-8 h-[1px] bg-[#d4af37] mr-4"></span>
                                    Unit <?php echo e($house->house_number); ?>

                                </div>
                                
                                <!-- Amenities Icons -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($house->location && $house->location->amenities): ?>
                                    <div class="flex gap-4 mb-6 opacity-80">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $house->location->amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="text-[#d4af37] p-2 bg-[#070b19] border border-[#d4af37]/20 rounded-lg shadow-sm group-hover:border-[#d4af37]/50 transition-colors" title="<?php echo e(ucfirst($amenity)); ?>">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($amenity == 'wifi'): ?>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.345 6.347c5.858-5.857 15.356-5.857 21.213 0"></path></svg>
                                                <?php elseif($amenity == 'security'): ?>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                                <?php elseif($amenity == 'school'): ?>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                                                <?php elseif($amenity == 'church'): ?>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                <?php elseif($amenity == 'shopping'): ?>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <p class="text-gray-500 line-clamp-3 text-sm leading-loose mb-8 font-light">
                                    <?php echo e($house->description ?? 'Beautiful and spacious unit available immediately. Features modern amenities and secure living.'); ?>

                                </p>
                            </div>
                            <a href="#contact" class="inline-flex items-center text-white uppercase tracking-[0.2em] text-xs font-bold hover:text-[#d4af37] transition-colors self-start pb-2 border-b border-white/20 hover:border-[#d4af37]/50">
                                Schedule Private Viewing 
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-32 bg-[#0a1024] rounded-[3rem] border border-[#d4af37]/20 shadow-inner">
                <svg class="w-16 h-16 mx-auto text-[#d4af37] mb-6 opacity-80 drop-shadow-[0_0_15px_rgba(212,175,55,0.5)]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <h3 class="text-2xl font-serif text-white">The Collection is Fully Allocated</h3>
                <p class="text-gray-400 mt-4 max-w-md mx-auto font-light">We are currently fully booked. Please subscribe to our private mailing list for off-market opportunities.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<style>
/* Custom Keyframe Animations for the Premium Feel */
@keyframes scrollDown {
    0% { transform: translateY(-100%); }
    100% { transform: translateY(200%); }
}
@keyframes slowZoom {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const activeCount = document.getElementById('active-visitors-count');

        function updateStats() {
            fetch('/api/stats')
                .then(response => response.json())
                .then(data => {
                    activeCount.innerText = data.active;
                })
                .catch(error => console.error('Error fetching stats:', error));
        }

        updateStats();
        setInterval(updateStats, 30000);
    });
</script>

<!-- Simplified Live Traffic Widget -->
<div id="live-traffic-stats" class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 bg-[#0a1024]/90 backdrop-blur-md border border-[#d4af37]/30 px-4 py-2.5 rounded-full shadow-[0_10px_30px_rgba(0,0,0,0.5),0_0_15px_rgba(212,175,55,0.1)] hover:scale-105 transition-all duration-300 group">
    <div class="relative flex h-2 w-2">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
    </div>
    <div class="flex items-center gap-2">
        <span class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-[#d4af37] whitespace-nowrap">Live</span>
        <span id="active-visitors-count" class="text-sm font-serif text-white font-bold min-w-[12px] text-center">0</span>
    </div>
</div>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/frontend/home.blade.php ENDPATH**/ ?>