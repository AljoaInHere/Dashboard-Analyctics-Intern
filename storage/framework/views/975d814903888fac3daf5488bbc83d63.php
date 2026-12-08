<?php # [BlazeFolded]:{flux::icon}:{C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php}:{1788748426} ?>
<?php # [BlazeFolded]:{flux::icon}:{C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php}:{1788748426} ?>
<?php # [BlazeFolded]:{flux::button}:{C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php}:{1788748426} ?>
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
        $roleLabel = $user?->hasRole('admin') ? 'Administrator' : 'User';
        $roleColor = $user?->hasRole('admin') ? 'blue' : 'zinc';
    ?>

    <div class="py-6 px-4 sm:px-6 lg:px-8 space-y-6 max-w-7xl mx-auto">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white leading-tight">
                        Sistem Informasi Eksekutif &mdash; Analitik SMS A2P
                    </h1>
                    <?php if (!function_exists('_4e67333ec53b65fd0e375342691c15d3')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/badge/index.blade.php', $__blaze->compiledPath.'/4e67333ec53b65fd0e375342691c15d3.php'); require $__blaze->compiledPath.'/4e67333ec53b65fd0e375342691c15d3.php'; } ?>
<?php if (isset($__slots4e67333ec53b65fd0e375342691c15d3)) { $__slotsStack4e67333ec53b65fd0e375342691c15d3[] = $__slots4e67333ec53b65fd0e375342691c15d3; } ?>
<?php if (isset($__attrs4e67333ec53b65fd0e375342691c15d3)) { $__attrsStack4e67333ec53b65fd0e375342691c15d3[] = $__attrs4e67333ec53b65fd0e375342691c15d3; } ?>
<?php $__attrs4e67333ec53b65fd0e375342691c15d3 = ['size' => 'sm','color' => $roleColor,'icon' => 'shield-check']; ?>
<?php $__slots4e67333ec53b65fd0e375342691c15d3 = []; ?>
<?php $__blaze->pushData($__attrs4e67333ec53b65fd0e375342691c15d3); ?>
<?php ob_start(); ?>
                        <?php echo e($roleLabel); ?>

                    <?php $__slots4e67333ec53b65fd0e375342691c15d3['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4e67333ec53b65fd0e375342691c15d3); ?>
<?php _4e67333ec53b65fd0e375342691c15d3($__blaze, $__attrs4e67333ec53b65fd0e375342691c15d3, $__slots4e67333ec53b65fd0e375342691c15d3, ['color'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4e67333ec53b65fd0e375342691c15d3)) { $__slots4e67333ec53b65fd0e375342691c15d3 = array_pop($__slotsStack4e67333ec53b65fd0e375342691c15d3); } ?>
<?php if (! empty($__attrsStack4e67333ec53b65fd0e375342691c15d3)) { $__attrs4e67333ec53b65fd0e375342691c15d3 = array_pop($__attrsStack4e67333ec53b65fd0e375342691c15d3); } ?>
<?php $__blaze->popData(); ?>
                </div>
                <p class="text-sm text-slate-500 dark:text-zinc-400">
                    Ringkasan trafik pengiriman SMS A2P dan performa operator telekomunikasi PT Triple One Global.
                </p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto print:hidden" x-data>
                <?php ob_start(); ?><button type="button" class="relative items-center font-medium justify-center whitespace-nowrap disabled:opacity-50 dark:disabled:opacity-50 disabled:cursor-default disabled:pointer-events-none disabled:shadow-none justify-center h-8 text-sm rounded-md gap-2 ps-3 pe-3 inline-flex  bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white       border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 shadow-xs" data-flux-button="data-flux-button" x-on:click="$flux.dark = ! $flux.dark" aria-label="Ubah tema Light/Dark">
        <?php ob_start(); ?>
                    <span class="inline-flex items-center gap-2">
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 hidden dark:block text-amber-400" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <?php ob_start(); ?><svg class="shrink-0 [:where(&amp;)]:size-6 size-4 block dark:hidden text-slate-700" data-flux-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
</svg>

        <?php echo ltrim(ob_get_clean()); ?>
                        <span class="text-xs font-medium text-slate-700 dark:text-zinc-200" x-text="$flux.dark ? 'Light Mode' : 'Dark Mode'"></span>
                    </span>
                <?php echo trim(ob_get_clean()); ?>

    </button>
<?php echo ltrim(ob_get_clean()); ?>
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
<?php endif; ?>
<?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/dashboard.blade.php ENDPATH**/ ?>