<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sidebar' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'sidebar' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebar): ?>
    <?php if (!function_exists('_7bf0c3746733da27c5f5bb9356bbf664')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/sidebar/brand.blade.php', $__blaze->compiledPath.'/7bf0c3746733da27c5f5bb9356bbf664.php'); require $__blaze->compiledPath.'/7bf0c3746733da27c5f5bb9356bbf664.php'; } ?>
<?php if (isset($__slots7bf0c3746733da27c5f5bb9356bbf664)) { $__slotsStack7bf0c3746733da27c5f5bb9356bbf664[] = $__slots7bf0c3746733da27c5f5bb9356bbf664; } ?>
<?php if (isset($__attrs7bf0c3746733da27c5f5bb9356bbf664)) { $__attrsStack7bf0c3746733da27c5f5bb9356bbf664[] = $__attrs7bf0c3746733da27c5f5bb9356bbf664; } ?>
<?php $__attrs7bf0c3746733da27c5f5bb9356bbf664 = ['name' => 'SIE SMS A2P','attributes' => $attributes]; ?>
<?php $__slots7bf0c3746733da27c5f5bb9356bbf664 = []; ?>
<?php $__blaze->pushData($__attrs7bf0c3746733da27c5f5bb9356bbf664); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'chart-bar-square', 'class' => 'size-4 text-white']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_483a523019d8846287a9a5fc2631c7e8')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/483a523019d8846287a9a5fc2631c7e8.php'); require $__blaze->compiledPath.'/483a523019d8846287a9a5fc2631c7e8.php'; } ?>
<?php $__blaze->pushData(['name' => 'chart-bar-square','class' => 'size-4 text-white']); ?>
<?php _483a523019d8846287a9a5fc2631c7e8($__blaze, ['name' => 'chart-bar-square','class' => 'size-4 text-white'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
        <?php $__slots7bf0c3746733da27c5f5bb9356bbf664['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-xl bg-gradient-to-br from-royal-600 to-blue-500 text-white shadow-sm shadow-royal-600/25']); ?>
    <?php $__slots7bf0c3746733da27c5f5bb9356bbf664['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7bf0c3746733da27c5f5bb9356bbf664); ?>
<?php _7bf0c3746733da27c5f5bb9356bbf664($__blaze, $__attrs7bf0c3746733da27c5f5bb9356bbf664, $__slots7bf0c3746733da27c5f5bb9356bbf664, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7bf0c3746733da27c5f5bb9356bbf664)) { $__slots7bf0c3746733da27c5f5bb9356bbf664 = array_pop($__slotsStack7bf0c3746733da27c5f5bb9356bbf664); } ?>
<?php if (! empty($__attrsStack7bf0c3746733da27c5f5bb9356bbf664)) { $__attrs7bf0c3746733da27c5f5bb9356bbf664 = array_pop($__attrsStack7bf0c3746733da27c5f5bb9356bbf664); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_f8d436d42b40184b10a336c22f68c8df')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/brand.blade.php', $__blaze->compiledPath.'/f8d436d42b40184b10a336c22f68c8df.php'); require $__blaze->compiledPath.'/f8d436d42b40184b10a336c22f68c8df.php'; } ?>
<?php if (isset($__slotsf8d436d42b40184b10a336c22f68c8df)) { $__slotsStackf8d436d42b40184b10a336c22f68c8df[] = $__slotsf8d436d42b40184b10a336c22f68c8df; } ?>
<?php if (isset($__attrsf8d436d42b40184b10a336c22f68c8df)) { $__attrsStackf8d436d42b40184b10a336c22f68c8df[] = $__attrsf8d436d42b40184b10a336c22f68c8df; } ?>
<?php $__attrsf8d436d42b40184b10a336c22f68c8df = ['name' => 'SIE SMS A2P','attributes' => $attributes]; ?>
<?php $__slotsf8d436d42b40184b10a336c22f68c8df = []; ?>
<?php $__blaze->pushData($__attrsf8d436d42b40184b10a336c22f68c8df); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'chart-bar-square', 'class' => 'size-4 text-white']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_483a523019d8846287a9a5fc2631c7e8')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/483a523019d8846287a9a5fc2631c7e8.php'); require $__blaze->compiledPath.'/483a523019d8846287a9a5fc2631c7e8.php'; } ?>
<?php $__blaze->pushData(['name' => 'chart-bar-square','class' => 'size-4 text-white']); ?>
<?php _483a523019d8846287a9a5fc2631c7e8($__blaze, ['name' => 'chart-bar-square','class' => 'size-4 text-white'], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
        <?php $__slotsf8d436d42b40184b10a336c22f68c8df['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-xl bg-gradient-to-br from-royal-600 to-blue-500 text-white shadow-sm shadow-royal-600/25']); ?>
    <?php $__slotsf8d436d42b40184b10a336c22f68c8df['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf8d436d42b40184b10a336c22f68c8df); ?>
<?php _f8d436d42b40184b10a336c22f68c8df($__blaze, $__attrsf8d436d42b40184b10a336c22f68c8df, $__slotsf8d436d42b40184b10a336c22f68c8df, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf8d436d42b40184b10a336c22f68c8df)) { $__slotsf8d436d42b40184b10a336c22f68c8df = array_pop($__slotsStackf8d436d42b40184b10a336c22f68c8df); } ?>
<?php if (! empty($__attrsStackf8d436d42b40184b10a336c22f68c8df)) { $__attrsf8d436d42b40184b10a336c22f68c8df = array_pop($__attrsStackf8d436d42b40184b10a336c22f68c8df); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\resources\views/components/app-logo.blade.php ENDPATH**/ ?>