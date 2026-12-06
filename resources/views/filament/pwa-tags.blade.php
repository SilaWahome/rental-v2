@php $settings = \App\Models\Setting::first(); @endphp

{{-- Unregister any stale service workers and register the correct one --}}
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
        const swUrl = '{{ asset("sw.js") }}?v={{ time() }}';
        navigator.serviceWorker.register(swUrl, { scope: '{{ asset("/") }}' }).then(
            (registration) => {
                console.log('[PWA] Service worker registered:', registration.scope);
            },
            (error) => {
                console.warn('[PWA] Service worker registration failed:', error);
            }
        );
    }
</script>
@pwaHead('pwa-source.png', '#F53003')
