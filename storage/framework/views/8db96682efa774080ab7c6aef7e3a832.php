<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            body { font-family: 'Inter', sans-serif; margin: 0; }
            .login-page {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            }
            .login-right {
                width: 100%;
                max-width: 440px;
                padding: 2rem;
            }
            .login-card {
                width: 100%;
                max-width: 400px;
            }
            .login-logo {
                text-align: center;
                margin-bottom: 2rem;
            }
            .login-logo img {
                width: 250px;
                height: auto;
                margin: 0 auto 0.5rem;
                display: block;
                filter: brightness(1.1) contrast(1.1) drop-shadow(0 0 15px rgba(255, 215, 0, 0.3));
            }
            .login-logo .brand-sub {
                font-size: 0.85rem;
                color: #ffffff;
                font-weight: 700;
                margin-top: 6px;
                letter-spacing: 0.15em;
                text-transform: uppercase;
                text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            }
            .login-subtitle {
                font-size: 0.875rem;
                color: #64748b;
                text-align: center;
                margin-bottom: 2rem;
            }
            .form-group {
                margin-bottom: 1.25rem;
            }
            .form-label {
                display: block;
                font-size: 0.8rem;
                font-weight: 500;
                color: #94a3b8;
                margin-bottom: 0.5rem;
            }
            .form-input {
                width: 100%;
                padding: 12px 16px;
                background: #1e293b;
                border: 1px solid #334155;
                border-radius: 10px;
                color: #e2e8f0;
                font-size: 0.95rem;
                outline: none;
                transition: border-color 0.2s, box-shadow 0.2s;
                box-sizing: border-box;
            }
            .form-input:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            }
            .form-input::placeholder { color: #475569; }
            .form-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1.5rem;
            }
            .remember-label {
                display: flex;
                align-items: center;
                gap: 8px;
                cursor: pointer;
                font-size: 0.85rem;
                color: #94a3b8;
            }
            .remember-label input[type="checkbox"] {
                width: 16px;
                height: 16px;
                border-radius: 4px;
                border: 1px solid #475569;
                background: #1e293b;
                accent-color: #3b82f6;
                cursor: pointer;
            }
            .forgot-link {
                font-size: 0.85rem;
                color: #60a5fa;
                text-decoration: none;
                transition: color 0.2s;
            }
            .forgot-link:hover { color: #93bbfc; }
            .login-btn {
                width: 100%;
                padding: 13px 24px;
                background: linear-gradient(135deg, #2563eb, #7c3aed);
                border: none;
                border-radius: 10px;
                color: #fff;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: transform 0.15s, box-shadow 0.2s;
                box-shadow: 0 4px 20px rgba(37,99,235,0.3);
                letter-spacing: 0.02em;
            }
            .login-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 25px rgba(37,99,235,0.4);
            }
            .login-btn:active {
                transform: translateY(0);
            }
            .error-text {
                color: #f87171;
                font-size: 0.8rem;
                margin-top: 0.4rem;
            }
            .status-msg {
                background: rgba(34,197,94,0.1);
                border: 1px solid rgba(34,197,94,0.3);
                color: #4ade80;
                padding: 12px 16px;
                border-radius: 10px;
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
                text-align: center;
            }
            /* Icon inside inputs */
            .input-wrapper {
                position: relative;
            }
            .input-wrapper .input-icon {
                position: absolute;
                left: 14px;
                top: 50%;
                transform: translateY(-50%);
                color: #475569;
                width: 18px;
                height: 18px;
            }
            .input-wrapper .form-input {
                padding-left: 44px;
                padding-right: 44px;
            }
            .password-toggle {
                position: absolute;
                right: 14px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                padding: 0;
                margin: 0;
                color: #475569;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: color 0.2s;
            }
            .password-toggle:hover {
                color: #94a3b8;
            }
            .password-toggle svg {
                width: 20px;
                height: 20px;
            }
        </style>
    </head>
    <body>
        <div class="login-page">

            <!-- Login Form -->
            <div class="login-right">
                <div class="login-card">
                    <div class="login-logo">
                        <img src="<?php echo e(asset('images/LOGO3.png')); ?>" alt="Logo">
                        <div class="brand-sub">SISTEMA DE GESTIÓN</div>
                    </div>

                    <!-- Session Status -->
                    <?php if(session('status')): ?>
                        <div class="status-msg"><?php echo e(session('status')); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('login')); ?>">
                        <?php echo csrf_field(); ?>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label" for="email">Correo Electrónico</label>
                            <div class="input-wrapper">
                                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <input id="email" class="form-input" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username" placeholder="tu@correo.com">
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-text"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label" for="password">Contraseña</label>
                            <div class="input-wrapper" x-data="{ show: false }">
                                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <input id="password" class="form-input" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="••••••••">
                                <button type="button" class="password-toggle" @click="show = !show" tabindex="-1">
                                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-text"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Remember / Forgot -->
                        <div class="form-row">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" id="remember_me">
                                Recordarme
                            </label>
                            <?php if(Route::has('password.request')): ?>
                                <a class="forgot-link" href="<?php echo e(route('password.request')); ?>">¿Olvidaste tu contraseña?</a>
                            <?php endif; ?>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="login-btn">
                            Iniciar Sesión
                        </button>
                    </form>

                    <p style="text-align:center;margin-top:2rem;font-size:0.75rem;color:#475569;">
                        © <?php echo e(date('Y')); ?> Reparaciones NoA. Todos los derechos reservados.
                    </p>
                </div>
            </div>

        </div>
    </body>
</html>
<?php /**PATH C:\Users\samuel\reparaciones-noa\resources\views/auth/login.blade.php ENDPATH**/ ?>