<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access Restricted | LUXEHOMES</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <style>
        body { background-color: #070b19; color: #f3f4f6; font-family: 'Inter', sans-serif; }
        .gold-glow { text-shadow: 0 0 20px rgba(212, 175, 55, 0.4); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center space-y-8 animate-fade-in">
        <div class="inline-block p-4 rounded-full bg-[#d4af37]/10 border border-[#d4af37]/20 mb-4">
            <svg class="w-16 h-16 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        
        <h1 class="text-3xl font-serif font-light tracking-widest text-white gold-glow">ACCESS ERROR</h1>
        
        <div class="space-y-4">
            <p class="text-gray-400 font-light leading-relaxed">
                This area of the <span class="text-[#d4af37] font-medium">LUXEHOMES</span> infrastructure is highly restricted.
            </p>
            <div class="p-4 bg-red-500/5 border border-red-500/20 rounded-xl">
                <p class="text-xs uppercase tracking-[0.2em] text-red-400 font-bold mb-1">Security Alert</p>
                <p class="text-sm text-gray-500">Your access attempt has been logged for security audit purposes.</p>
            </div>
        </div>

        <p class="text-sm text-gray-500 font-light italic">
            If you believe this is an error, please contact your system administrator or the concierge immediately.
        </p>

        <div class="pt-6">
            <a href="/" class="inline-block bg-transparent border border-[#d4af37]/40 text-[#d4af37] px-8 py-3 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-[#d4af37] hover:text-[#070b19] transition-all duration-500 rounded-full">
                Verify Identity
            </a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/errors/404.blade.php ENDPATH**/ ?>