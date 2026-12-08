<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — <?php echo e(config('app.name', 'AnalyticsHub')); ?></title>
    <!-- Cek tema tersimpan sebelum halaman dirender agar tidak berkedip -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        .bg-analytics-grid {
            background-size: 36px 36px;
            background-image:
                linear-gradient(to right, rgba(99, 102, 241, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(99, 102, 241, 0.08) 1px, transparent 1px);
        }
    </style>
</head>
<body class="min-h-screen bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased relative overflow-x-hidden flex flex-col justify-between transition-colors duration-300 selection:bg-indigo-500 selection:text-white">

    <!-- Latar Belakang Grid & Glow -->
    <div class="fixed inset-0 bg-analytics-grid pointer-events-none"></div>
    <div class="fixed -top-32 left-1/4 w-[480px] h-[480px] rounded-full bg-indigo-500/15 dark:bg-indigo-600/15 blur-[120px] pointer-events-none"></div>
    <div class="fixed -bottom-32 right-1/4 w-[420px] h-[420px] rounded-full bg-emerald-500/15 dark:bg-emerald-500/10 blur-[120px] pointer-events-none"></div>

    <!-- Canvas Partikel Trafik Interaktif -->
    <canvas id="traffic-canvas" class="fixed inset-0 w-full h-full pointer-events-none z-0"></canvas>

    <!-- Topbar dengan Tombol Day / Night Mode -->
    <header class="relative z-10 w-full max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
        <a href="<?php echo e(url('/')); ?>" class="inline-flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/25 group-hover:bg-indigo-500 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
            </div>
            <span class="font-bold text-lg tracking-tight text-zinc-900 dark:text-white">Analytics<span class="text-indigo-600 dark:text-indigo-400">Hub</span></span>
        </a>

        <div class="flex items-center gap-2.5 sm:gap-3">
            <!-- Tombol Toggle Day/Night Mode -->
            <button
                type="button"
                onclick="toggleTheme()"
                aria-label="Ganti Tema Terang/Gelap"
                class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/80 dark:bg-zinc-900/90 hover:bg-zinc-100 dark:hover:bg-zinc-800 border border-zinc-200 dark:border-zinc-700/80 text-xs font-medium text-zinc-700 dark:text-zinc-200 shadow-xs transition cursor-pointer"
            >
                <!-- Ikon Matahari (Muncul saat Night Mode untuk pindah ke Day Mode) -->
                <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
                <!-- Ikon Bulan (Muncul saat Day Mode untuk pindah ke Night Mode) -->
                <svg class="w-4 h-4 block dark:hidden text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
                <span class="hidden sm:inline dark:hidden">Night Mode</span>
                <span class="hidden sm:dark:inline">Day Mode</span>
            </button>

            <a href="<?php echo e(url('/')); ?>" class="hidden sm:inline-block text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition px-2.5 py-1.5">
                Beranda
            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                <a href="<?php echo e(route('register')); ?>" class="text-xs font-semibold px-4 py-2 rounded-xl bg-zinc-900 dark:bg-zinc-800 hover:bg-zinc-800 dark:hover:bg-zinc-700 text-white border border-transparent dark:border-zinc-700/80 transition">
                    Daftar Akun
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="relative z-10 w-full max-w-5xl mx-auto px-4 sm:px-6 my-auto py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 bg-white/85 dark:bg-zinc-900/75 backdrop-blur-xl border border-zinc-200/90 dark:border-zinc-800/90 rounded-3xl shadow-xl shadow-zinc-200/60 dark:shadow-2xl dark:shadow-black/50 overflow-hidden transition-colors duration-300">

            <!-- Panel Kiri: Preview Metrik Dashboard -->
            <div class="hidden lg:flex lg:col-span-5 flex-col justify-between p-8 bg-zinc-100/80 dark:bg-zinc-900/90 border-r border-zinc-200/80 dark:border-zinc-800/80">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                        Live Telemetry & SMS Analytics
                    </div>

                    <h1 class="mt-5 text-2xl font-bold tracking-tight text-zinc-900 dark:text-white leading-snug">
                        Pantau Performa Trafik & Operator dalam Satu Layar.
                    </h1>
                    <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Akses ringkasan metrik harian, tren volume pengiriman, dan rasio keberhasilan tiap operator secara real-time.
                    </p>
                </div>

                <!-- Mini Widget Ala Dashboard -->
                <div class="space-y-3 my-6">
                    <div class="p-4 rounded-2xl bg-white dark:bg-zinc-950/80 border border-zinc-200 dark:border-zinc-800 shadow-xs">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-zinc-500 dark:text-zinc-400">Delivery Rate Hari Ini</span>
                            <span class="text-emerald-600 dark:text-emerald-400 font-semibold">+14.2%</span>
                        </div>
                        <div class="mt-1.5 flex items-baseline justify-between">
                            <span class="text-2xl font-bold text-zinc-900 dark:text-white">98.6%</span>
                            <span class="text-xs text-zinc-500">128.4K trafik</span>
                        </div>
                        <div class="mt-3 grid grid-cols-6 gap-1.5 items-end h-10">
                            <div class="bg-indigo-500/30 rounded h-4"></div>
                            <div class="bg-indigo-500/50 rounded h-6"></div>
                            <div class="bg-indigo-500/40 rounded h-5"></div>
                            <div class="bg-indigo-500/75 rounded h-8"></div>
                            <div class="bg-indigo-600 dark:bg-indigo-500 rounded h-9"></div>
                            <div class="bg-emerald-500 dark:bg-emerald-400 rounded h-10"></div>
                        </div>
                    </div>
                </div>

                <div class="text-xs text-zinc-500">
                    © <?php echo e(date('Y')); ?> Dashboard Analytics. Seluruh hak cipta dilindungi.
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="lg:col-span-7 p-8 sm:p-11 flex flex-col justify-center">
                <div class="max-w-md w-full mx-auto">
                    <h2 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Selamat datang kembali</h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Masukkan email dan kata sandi untuk membuka dashboard.</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                        <div class="mt-5 p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-xs text-emerald-700 dark:text-emerald-300">
                            <?php echo e(session('status')); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="mt-5 p-3.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-xs text-rose-600 dark:text-rose-300">
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-6 space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="<?php echo e(old('email')); ?>"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@perusahaan.com"
                                class="w-full px-4 py-2.5 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-800 text-sm text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                                    Kata Sandi
                                </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                                    <a href="<?php echo e(route('password.request')); ?>" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline transition">
                                        Lupa kata sandi?
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="relative">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full px-4 py-2.5 pr-11 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-800 text-sm text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-zinc-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                                >
                                <button type="button" onclick="togglePass('password')" class="absolute inset-y-0 right-3 flex items-center text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 cursor-pointer" title="Lihat/Sembunyikan Sandi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label for="remember" class="inline-flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400 cursor-pointer select-none">
                                <input id="remember" type="checkbox" name="remember" class="rounded bg-zinc-50 dark:bg-zinc-950 border-zinc-300 dark:border-zinc-700 text-indigo-600 focus:ring-indigo-500/30">
                                <span>Ingat sesi saya</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold shadow-lg shadow-indigo-600/25 transition cursor-pointer"
                        >
                            Masuk ke Dashboard
                        </button>
                    </form>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('register')): ?>
                        <div class="mt-6 pt-5 border-t border-zinc-200 dark:border-zinc-800 text-center text-xs text-zinc-500 dark:text-zinc-400">
                            Belum pernah login atau belum punya akun?
                            <a href="<?php echo e(route('register')); ?>" class="text-indigo-600 dark:text-indigo-400 hover:underline font-semibold ml-1">
                                Daftar sekarang →
                            </a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <footer class="relative z-10 py-4 text-center text-xs text-zinc-500 dark:text-zinc-600">
        Powered by Laravel • Real-Time Traffic Monitoring
    </footer>

    <script>
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }

        function togglePass(id) {
            const el = document.getElementById(id);
            el.type = el.type === 'password' ? 'text' : 'password';
        }

        // Latar belakang jaringan interaktif adaptif (Day & Night Mode)
        const canvas = document.getElementById('traffic-canvas');
        const ctx = canvas.getContext('2d');
        let dots = [];
        const mouse = { x: null, y: null, radius: 140 };

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();
        window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });

        for (let i = 0; i < 55; i++) {
            dots.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                r: Math.random() * 1.8 + 0.8
            });
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const isDark = document.documentElement.classList.contains('dark');
            const dotColor = isDark ? 'rgba(129, 140, 248, 0.55)' : 'rgba(79, 70, 229, 0.45)';
            const lineBase = isDark ? '99, 102, 241' : '79, 70, 229';
            const mouseBase = isDark ? '52, 211, 153' : '16, 185, 129';

            for (let i = 0; i < dots.length; i++) {
                const d = dots[i];
                d.x += d.vx;
                d.y += d.vy;
                if (d.x < 0 || d.x > canvas.width) d.vx *= -1;
                if (d.y < 0 || d.y > canvas.height) d.vy *= -1;

                ctx.beginPath();
                ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
                ctx.fillStyle = dotColor;
                ctx.fill();

                for (let j = i + 1; j < dots.length; j++) {
                    const dx = d.x - dots[j].x;
                    const dy = d.y - dots[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 125) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(${lineBase}, ${0.18 * (1 - dist / 125)})`;
                        ctx.lineWidth = 0.8;
                        ctx.moveTo(d.x, d.y);
                        ctx.lineTo(dots[j].x, dots[j].y);
                        ctx.stroke();
                    }
                }

                if (mouse.x !== null) {
                    const dx = d.x - mouse.x;
                    const dy = d.y - mouse.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < mouse.radius) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(${mouseBase}, ${0.38 * (1 - dist / mouse.radius)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(d.x, d.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(draw);
        }
        draw();
    </script>
</body>
</html><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/pages/auth/login.blade.php ENDPATH**/ ?>