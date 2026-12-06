<?php $settings = \App\Models\Setting::first(); ?>


<script>
    if ('serviceWorker' in navigator) {
        // Unregister ALL existing service workers first (in case old ones are cached at wrong scope)
        navigator.serviceWorker.getRegistrations().then(function(registrations) {
            for (let registration of registrations) {
                registration.unregister();
                console.log('[PWA] Unregistered stale service worker:', registration.scope);
            }
        });

        // Register service worker at the correct app sub-path
        const swUrl = '<?php echo e(asset("sw.js")); ?>?v=<?php echo e(time()); ?>';
        navigator.serviceWorker.register(swUrl, { scope: '<?php echo e(asset("/")); ?>' }).then(
            (registration) => {
                console.log('[PWA] Service worker registered:', registration.scope);
            },
            (error) => {
                console.warn('[PWA] Service worker registration failed:', error);
            }
        );
    }
</script>
<?php
                $logo = asset('pwa-source.png');
                $themeColor = '#F53003';
                $manifest = asset('manifest.json');
                echo '<meta name="theme-color" content="' . $themeColor . '"/>' . PHP_EOL;
                echo '<link rel="apple-touch-icon" href="' . $logo . '">' . PHP_EOL;
                echo '<link rel="manifest" href="' . $manifest . '">';
            ?>
<?php /**PATH C:\wamp64\wamp64\www\rental-website\rental-website\resources\views/filament/pwa-tags.blade.php ENDPATH**/ ?>