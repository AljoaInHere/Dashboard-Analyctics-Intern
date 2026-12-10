<?php # [BlazeFolded]:{flux::icon}:{C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php}:{1788748426} ?>
<?php # [BlazeFolded]:{flux::icon}:{C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php}:{1788748426} ?>
<?php if (isset($component)) { $__componentOriginal81a506f898233b9e7d58286e6bea3c18 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal81a506f898233b9e7d58286e6bea3c18 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'f4ac99e09542ff494432bc959d4fee61::app','data' => ['title' => __('Dashboard Analitik SMS A2P')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts::app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Dashboard Analitik SMS A2P'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php
        $user = auth()->user();
        $isAdmin = $user?->hasRole('admin') ?? false;
        $roleLabel = $isAdmin ? 'Administrator' : 'User';
        $hourWib = (int) now('Asia/Jakarta')->format('H');
        $greeting = $hourWib < 11 ? 'Selamat Pagi' : ($hourWib < 15 ? 'Selamat Siang' : ($hourWib < 18 ? 'Selamat Sore' : 'Selamat Malam'));
    ?>

    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-5 max-w-[1600px] mx-auto">
        
        <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/90 dark:border-zinc-800 p-6 shadow-xs">
            <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #4f46e5 0%, #06b6d4 50%, #10b981 100%);"></div>

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300 border border-indigo-200/70 dark:border-indigo-500/30">
                            <span style="width: 6px; height: 6px; border-radius: 9999px; background-color: #4f46e5;"></span>
                            PT Triple One Global
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold <?php echo e($isAdmin ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-500/30' : 'bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-zinc-300'); ?>">
                            <?php echo e($roleLabel); ?>

                        </span>
                        <span class="text-xs text-slate-400 dark:text-zinc-500">
                            • <?php echo e(now('Asia/Jakarta')->translatedFormat('l, d F Y')); ?>

                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Sistem Informasi Eksekutif — Analitik SMS A2P
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 max-w-3xl">
                        <?php echo e($greeting); ?>, <span class="font-semibold text-slate-700 dark:text-zinc-200"><?php echo e($user?->name); ?></span>. Ringkasan performa pengiriman SMS A2P, sebaran geografis, rasio keberhasilan SLA supplier, dan deteksi anomali.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center print:hidden" x-data>
                    <div class="px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-zinc-950 border border-slate-200/80 dark:border-zinc-800 text-xs">
                        <div class="text-[11px] text-slate-400 dark:text-zinc-500">Status Basis Data</div>
                        <div class="font-semibold text-slate-700 dark:text-zinc-200 flex items-center gap-1.5 mt-0.5">
                            <span style="width: 7px; height: 7px; border-radius: 9999px; background-color: #10b981;"></span>
                            PostgreSQL Aktif (627.913 Log)
                        </div>
                    </div>

                    <button
                        type="button"
                        x-on:click="$flux.dark = ! $flux.dark"
                        class="px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 hover:bg-slate-50 dark:hover:bg-zinc-800 text-xs font-semibold text-slate-700 dark:text-zinc-200 shadow-xs transition cursor-pointer inline-flex items-center gap-2"
                    >
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 hidden dark:block text-amber-400" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 block dark:hidden text-slate-700" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <span x-text="$flux.dark ? 'Light Mode' : 'Dark Mode'"></span>
                    </button>
                </div>
            </div>
        </div>

        
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('dashboard-analytics', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-952290382-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $attributes = $__attributesOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__attributesOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal81a506f898233b9e7d58286e6bea3c18)): ?>
<?php $component = $__componentOriginal81a506f898233b9e7d58286e6bea3c18; ?>
<?php unset($__componentOriginal81a506f898233b9e7d58286e6bea3c18); ?>
<?php endif; ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/dashboard.blade.php ENDPATH**/ ?>