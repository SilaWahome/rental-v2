<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unauthorized Access | LUXEHOMES</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <style>
        body { background-color: #070b19; color: #f3f4f6; font-family: 'Inter', sans-serif; }
        .gold-glow { text-shadow: 0 0 20px rgba(212, 175, 55, 0.4); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center space-y-8 animate-fade-in">
        <div class="inline-block p-4 rounded-full bg-red-500/10 border border-red-500/20 mb-4">
            <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        
        <h1 class="text-3xl font-serif font-light tracking-widest text-white gold-glow uppercase">Unauthorized</h1>
        
        <div class="space-y-4">
            <p class="text-gray-400 font-light leading-relaxed">
                You do not have the required clearance to view this resource within the <span class="text-[#d4af37] font-medium">LUXEHOMES</span> network.
            </p>
            <div class="p-4 bg-red-500/5 border border-red-500/20 rounded-xl">
                <p class="text-xs uppercase tracking-[0.2em] text-red-400 font-bold mb-1">Clearance Denied</p>
                <p class="text-sm text-gray-500">Security protocols prevent access to this sensitive data.</p>
            </div>
        </div>

        <p class="text-sm text-gray-500 font-light italic">
            Please report this incident to the system security officer if you require assistance.
        </p>

        <div class="pt-6">
            <a href="/" class="inline-block bg-transparent border border-[#d4af37]/40 text-[#d4af37] px-8 py-3 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-[#d4af37] hover:text-[#070b19] transition-all duration-500 rounded-full">
                Return to Security Gate
            </a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/errors/403.blade.php ENDPATH**/ ?>