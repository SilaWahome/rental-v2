<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — <?php echo e(config('app.name')); ?></title>
    <meta name="description" content="Sign in to your <?php echo e(config('app.name')); ?> management dashboard.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #d4af37;
            --gold-light: #f3e5ab;
            --dark: #0f172a;
            --dark-card: #1e293b;
            --dark-border: #334155;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
        }

        html, body { height: 100%; font-family: 'Outfit', sans-serif; }

        body {
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(ellipse at 20% 20%, rgba(212,175,55,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(212,175,55,0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1.25rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5), 0 0 0 1px rgba(212,175,55,0.05);
            position: relative;
        }

        .logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
            gap: 0.75rem;
        }

        .logo-wrap img {
            height: 56px;
            width: auto;
            object-fit: contain;
        }

        .logo-wrap .app-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: -0.025em;
        }

        .logo-wrap .subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--dark-border);
            border-radius: 0.625rem;
            padding: 0.75rem 1rem;
            color: var(--text);
            font-size: 0.9375rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212,175,55,0.15);
        }

        input[type="email"].error,
        input[type="password"].error {
            border-color: #f87171;
        }

        .error-msg {
            margin-top: 0.375rem;
            font-size: 0.8125rem;
            color: #f87171;
            font-weight: 500;
        }

        .password-wrap {
            position: relative;
        }

        .toggle-pw {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0.25rem;
            display: flex;
            align-items: center;
        }

        .toggle-pw:hover { color: var(--gold); }

        .password-wrap input { padding-right: 2.5rem; }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .remember-row input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            accent-color: var(--gold);
            cursor: pointer;
        }

        .remember-row label {
            margin: 0;
            font-size: 0.875rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            background: var(--gold);
            color: #0f172a;
            border: none;
            border-radius: 0.625rem;
            padding: 0.875rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            letter-spacing: 0.025em;
        }

        .btn-login:hover {
            background: var(--gold-light);
            box-shadow: 0 4px 20px rgba(212,175,55,0.3);
        }

        .btn-login:active { transform: scale(0.98); }

        .btn-login:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .alert-error {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.3);
            border-radius: 0.625rem;
            padding: 0.875rem 1rem;
            color: #fca5a5;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .divider {
            border: none;
            border-top: 1px solid var(--dark-border);
            margin: 1.5rem 0;
        }

        .panel-badge {
            text-align: center;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .panel-badge span {
            background: rgba(212,175,55,0.15);
            color: var(--gold);
            border-radius: 9999px;
            padding: 0.2rem 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <?php
            $settings = \App\Models\Setting::first();
            $logoUrl  = null;
            if ($settings?->logo)    $logoUrl = asset('storage/' . $settings->logo);
            elseif ($settings?->favicon) $logoUrl = asset('storage/' . $settings->favicon);
            $companyName = $settings?->company_name ?? config('app.name');
        ?>

        <div class="logo-wrap">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($companyName); ?>">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="app-name"><?php echo e($companyName); ?></div>
            <div class="subtitle">Management Portal</div>
        </div>

        <div class="panel-badge">
            Signing in to <span><?php echo e(strtoupper($panel ?? 'admin')); ?> Panel</span>
        </div>

        <hr class="divider">

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert-error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(url('auth/login')); ?>" id="loginForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="panel" value="<?php echo e($panel ?? 'admin'); ?>">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?php echo e(old('email')); ?>"
                    required
                    autocomplete="email"
                    autofocus
                    class="<?php echo e($errors->has('email') ? 'error' : ''); ?>"
                    placeholder="admin@example.com"
                >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error-msg"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="<?php echo e($errors->has('password') ? 'error' : ''); ?>"
                        placeholder="••••••••"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword()" title="Toggle password visibility">
                        <svg id="eye-show" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="eye-hide" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.106 0 2.15.176 3.125.498"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="error-msg"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-login" id="submitBtn">
                Sign In
            </button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const pw  = document.getElementById('password');
            const s   = document.getElementById('eye-show');
            const h   = document.getElementById('eye-hide');
            if (pw.type === 'password') {
                pw.type = 'text';
                s.style.display = 'none';
                h.style.display = 'block';
            } else {
                pw.type = 'password';
                s.style.display = 'block';
                h.style.display = 'none';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.textContent = 'Signing in…';
        });
    </script>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/auth/admin-login.blade.php ENDPATH**/ ?>