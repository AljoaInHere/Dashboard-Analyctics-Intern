<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <title>Verifikasi OTP — SIE SMS A2P</title>
</head>
<body class="min-h-screen bg-[#090b14] text-white flex items-center justify-center p-4">
    <div style="background: linear-gradient(145deg, #131833 0%, #0d1124 100%);" class="w-full max-w-md rounded-3xl p-8 border border-indigo-500/25 shadow-2xl">
        <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 border border-indigo-400/30 flex items-center justify-center mb-5">
            <svg class="w-6 h-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>

        <h1 class="text-xl font-extrabold tracking-tight">Verifikasi Kode OTP</h1>
        <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
            Kami telah mengirimkan 6 digit kode verifikasi ke <span class="font-bold text-cyan-300"><?php echo e($email); ?></span>. Masukkan kode tersebut di bawah ini.
        </p>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
            <div class="mt-4 p-3 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-semibold">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['otp_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="mt-4 p-3 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-300 text-xs font-semibold">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(route('otp.verify')); ?>" class="mt-6 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-indigo-300 mb-2">Kode OTP (6 Angka)</label>
                <input
                    type="text"
                    name="otp_code"
                    maxlength="6"
                    inputmode="numeric"
                    placeholder="••••••"
                    required
                    autofocus
                    class="w-full text-center text-2xl font-extrabold tracking-[0.5em] py-3.5 px-4 rounded-2xl bg-white/5 border border-indigo-400/30 text-white focus:outline-none focus:border-cyan-400"
                />
            </div>

            <button type="submit" style="background: linear-gradient(90deg, #4f46e5, #06b6d4);" class="w-full py-3 rounded-2xl text-sm font-extrabold text-white shadow-lg shadow-indigo-500/30 hover:opacity-95 transition cursor-pointer">
                Verifikasi & Masuk Dashboard
            </button>
        </form>

        <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
            <form method="POST" action="<?php echo e(route('otp.resend')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-cyan-400 hover:underline font-semibold cursor-pointer">Kirim Ulang Kode OTP</button>
            </form>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-slate-400 hover:text-white cursor-pointer">Keluar</button>
            </form>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/auth/verify-otp.blade.php ENDPATH**/ ?>