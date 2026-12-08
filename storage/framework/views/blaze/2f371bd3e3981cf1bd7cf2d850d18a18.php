<?php
if (!function_exists('__2f371bd3e3981cf1bd7cf2d850d18a18')):
function __2f371bd3e3981cf1bd7cf2d850d18a18($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__livewire = $__env->shared('__livewire');
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
$__defaults = [
    'dismissible' => null,
    'escapable' => null,
    'position' => null,
    'closable' => null,
    'trigger' => null,
    'variant' => null,
    'scroll' => null,
    'flyout' => null,
    'name' => null,
];
$dismissible ??= $attributes['dismissible'] ?? $__defaults['dismissible']; unset($attributes['dismissible']);
$escapable ??= $attributes['escapable'] ?? $__defaults['escapable']; unset($attributes['escapable']);
$position ??= $attributes['position'] ?? $__defaults['position']; unset($attributes['position']);
$closable ??= $attributes['closable'] ?? $__defaults['closable']; unset($attributes['closable']);
$trigger ??= $attributes['trigger'] ?? $__defaults['trigger']; unset($attributes['trigger']);
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$scroll ??= $attributes['scroll'] ?? $__defaults['scroll']; unset($attributes['scroll']);
$flyout ??= $attributes['flyout'] ?? $__defaults['flyout']; unset($attributes['flyout']);
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php
// Blaze doesn't support View::share, this supplements it...
$__livewire = $__env->shared('__livewire');

if ($variant === 'flyout') {
    $flyout = true;
    $variant = null;
}

$closable ??= $variant === 'bare' ? false : true;
$overflow = $scroll === 'body' && ! $flyout;

if ($flyout) {
    $classes = Flux::classes()
        ->add(match ($variant) {
            default => match($position) {
                // For bottom flyout we intentionally use 100% instead of 100vw because Firefox includes scrollbar gutter in vw...
                'bottom' => 'fixed m-0 p-8 min-w-[100%] overflow-y-auto mt-auto [--flux-flyout-translate:translateY(50px)] border-t',
                'left' => 'fixed m-0 p-8 max-h-dvh min-h-dvh md:[:where(&)]:min-w-[25rem] overflow-y-auto mr-auto [--flux-flyout-translate:translateX(-50px)] border-e rtl:mr-0 rtl:ml-auto rtl:[--flux-flyout-translate:translateX(50px)]',
                default => 'fixed m-0 p-8 max-h-dvh min-h-dvh md:[:where(&)]:min-w-[25rem] overflow-y-auto ml-auto [--flux-flyout-translate:translateX(50px)] border-s rtl:ml-0 rtl:mr-auto rtl:[--flux-flyout-translate:translateX(-50px)]',
            },
            'floating' => match($position) {
                // For bottom flyout we intentionally use 100% instead of 100vw because Firefox includes scrollbar gutter in vw...
                'bottom' => 'fixed m-2 p-8 min-w-[calc(100%-1rem)] overflow-y-auto mt-auto [--flux-flyout-translate:translateY(50px)]',
                'left' => 'fixed m-2 p-8 max-h-[calc(100dvh-1rem)] min-h-[calc(100dvh-1rem)] md:[:where(&)]:min-w-[25rem] overflow-y-auto mr-auto [--flux-flyout-translate:translateX(-50px)] rtl:mr-0 rtl:ml-auto rtl:[--flux-flyout-translate:translateX(50px)]',
                default => 'fixed m-2 p-8 max-h-[calc(100dvh-1rem)] min-h-[calc(100dvh-1rem)] md:[:where(&)]:min-w-[25rem] overflow-y-auto ml-auto [--flux-flyout-translate:translateX(50px)] rtl:ml-0 rtl:mr-auto rtl:[--flux-flyout-translate:translateX(-50px)]',
            },
            'bare' => '',
        })
        ->add(match ($variant) {
            default => 'bg-white dark:bg-zinc-800 border-transparent dark:border-zinc-700',
            'floating' => 'bg-white dark:bg-zinc-800 ring ring-black/5 dark:ring-zinc-700 shadow-lg rounded-xl',
            'bare' => 'bg-transparent',
        });
} elseif ($overflow) {
    $classes = Flux::classes();

    $contentClasses = Flux::classes()
        ->add('relative')
        ->add(match ($variant) {
            default => 'p-6 [:where(&)]:max-w-xl [:where(&)]:min-w-xs shadow-lg rounded-xl',
            'bare' => '',
        })
        ->add(match ($variant) {
            default => 'bg-white dark:bg-zinc-800 ring ring-black/5 dark:ring-zinc-700 shadow-lg rounded-xl',
            'bare' => 'bg-transparent',
        });
} else {
    $classes = Flux::classes()
        ->add(match ($variant) {
            default => 'p-6 [:where(&)]:max-w-xl [:where(&)]:min-w-xs shadow-lg rounded-xl',
            'bare' => '',
        })
        ->add(match ($variant) {
            default => 'bg-white dark:bg-zinc-800 ring ring-black/5 dark:ring-zinc-700 shadow-lg rounded-xl',
            'bare' => 'bg-transparent',
        });
}

// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}

if ($attributes['@close'] ?? null) {
    $attributes['wire:close'] = $attributes['@close'];

    unset($attributes['@close']);
}

if ($attributes['@cancel'] ?? null) {
    $attributes['wire:cancel'] = $attributes['@cancel'];

    unset($attributes['@cancel']);
}

if ($dismissible === false) {
    $attributes = $attributes->merge(['disable-click-outside' => '']);
}

if ($escapable === false) {
    $attributes = $attributes->merge(['disable-escape' => '']);
}

[ $contentAttributes, $attributes ] = Flux::splitAttributes($attributes, ['autofocus', 'class', 'style']);
[ $dialogAttributes, $attributes ] = Flux::splitAttributes($attributes, ['wire:close', 'x-on:close', 'wire:cancel', 'x-on:cancel']);

if (! $overflow) {
    $dialogAttributes = $dialogAttributes->merge($contentAttributes->getAttributes());
}
?>

<ui-modal <?php echo e($attributes); ?> data-flux-modal>
    <?php if ($trigger): ?>
        <?php echo e($trigger); ?>

    <?php endif; ?>

    <dialog
        wire:ignore.self 
        <?php echo e($dialogAttributes->class($classes)); ?>

        <?php if ($name): ?> data-modal="<?php echo e($name); ?>" <?php endif; ?>
        <?php if ($flyout): ?> data-flux-flyout <?php endif; ?>
        <?php if ($overflow): ?> data-flux-modal-overflow <?php endif; ?>
        [STARTCOMPILEDUNBLAZE:3zaU4QhWl5]<?php \Livewire\Blaze\Unblaze::storeScope("3zaU4QhWl5", scope: ['name' => $name]) ?><?php \Livewire\Blaze\Unblaze::storeReplacement("3zaU4QhWl5", "CiAgICAgICAgeC1kYXRhPSJmbHV4TW9kYWwoQGpzKCRzY29wZVsnbmFtZSddKSwgQGpzKGlzc2V0KCRfX2xpdmV3aXJlKSA/ICRfX2xpdmV3aXJlLT5nZXRJZCgpIDogbnVsbCkpIgogICAgICAgIA==") ?>[ENDCOMPILEDUNBLAZE:3zaU4QhWl5]
        x-on:modal-show.document="handleShow($event)"
        x-on:modal-close.document="handleClose($event)"
    >
        <?php if ($overflow): ?>
            <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
                <div <?php echo e($contentAttributes->class($contentClasses)); ?> data-flux-modal-content>
                    <?php echo e($slot); ?>


                    <?php if ($closable): ?>
                        <div class="absolute top-0 end-0 mt-4 me-4">
                            <?php if (!function_exists('__8d61d6002dd32ac23032d9a95dbe40c9')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/modal/close.blade.php', $__blaze->compiledPath.'/8d61d6002dd32ac23032d9a95dbe40c9.php'); require $__blaze->compiledPath.'/8d61d6002dd32ac23032d9a95dbe40c9.php'; } ?>
<?php if (isset($__slots8d61d6002dd32ac23032d9a95dbe40c9)) { $__slotsStack8d61d6002dd32ac23032d9a95dbe40c9[] = $__slots8d61d6002dd32ac23032d9a95dbe40c9; } ?>
<?php if (isset($__attrs8d61d6002dd32ac23032d9a95dbe40c9)) { $__attrsStack8d61d6002dd32ac23032d9a95dbe40c9[] = $__attrs8d61d6002dd32ac23032d9a95dbe40c9; } ?>
<?php $__attrs8d61d6002dd32ac23032d9a95dbe40c9 = []; ?>
<?php $__slots8d61d6002dd32ac23032d9a95dbe40c9 = []; ?>
<?php $__blaze->pushData($__attrs8d61d6002dd32ac23032d9a95dbe40c9); ?>
<?php ob_start(); ?>
                                <?php if (!function_exists('__4d62d93b24a04188ef0b79732880057e')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'); require $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'; } ?>
<?php if (isset($__slots4d62d93b24a04188ef0b79732880057e)) { $__slotsStack4d62d93b24a04188ef0b79732880057e[] = $__slots4d62d93b24a04188ef0b79732880057e; } ?>
<?php if (isset($__attrs4d62d93b24a04188ef0b79732880057e)) { $__attrsStack4d62d93b24a04188ef0b79732880057e[] = $__attrs4d62d93b24a04188ef0b79732880057e; } ?>
<?php $__attrs4d62d93b24a04188ef0b79732880057e = ['variant' => 'ghost','icon' => 'x-mark','size' => 'sm','ariaLabel' => e(__('Close modal')),'class' => 'text-zinc-400! hover:text-zinc-800! dark:text-zinc-500! dark:hover:text-white!']; ?>
<?php $__slots4d62d93b24a04188ef0b79732880057e = []; ?>
<?php $__blaze->pushData($__attrs4d62d93b24a04188ef0b79732880057e); ?>
<?php ob_start(); ?><?php $__slots4d62d93b24a04188ef0b79732880057e['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots4d62d93b24a04188ef0b79732880057e); ?>
<?php __4d62d93b24a04188ef0b79732880057e($__blaze, $__attrs4d62d93b24a04188ef0b79732880057e, $__slots4d62d93b24a04188ef0b79732880057e, [], ['ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4d62d93b24a04188ef0b79732880057e)) { $__slots4d62d93b24a04188ef0b79732880057e = array_pop($__slotsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php if (! empty($__attrsStack4d62d93b24a04188ef0b79732880057e)) { $__attrs4d62d93b24a04188ef0b79732880057e = array_pop($__attrsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php $__blaze->popData(); ?>
                            <?php $__slots8d61d6002dd32ac23032d9a95dbe40c9['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8d61d6002dd32ac23032d9a95dbe40c9); ?>
<?php __8d61d6002dd32ac23032d9a95dbe40c9($__blaze, $__attrs8d61d6002dd32ac23032d9a95dbe40c9, $__slots8d61d6002dd32ac23032d9a95dbe40c9, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8d61d6002dd32ac23032d9a95dbe40c9)) { $__slots8d61d6002dd32ac23032d9a95dbe40c9 = array_pop($__slotsStack8d61d6002dd32ac23032d9a95dbe40c9); } ?>
<?php if (! empty($__attrsStack8d61d6002dd32ac23032d9a95dbe40c9)) { $__attrs8d61d6002dd32ac23032d9a95dbe40c9 = array_pop($__attrsStack8d61d6002dd32ac23032d9a95dbe40c9); } ?>
<?php $__blaze->popData(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php echo e($slot); ?>


            <?php if ($closable): ?>
                <div class="absolute top-0 end-0 mt-4 me-4">
                    <?php if (!function_exists('__8d61d6002dd32ac23032d9a95dbe40c9')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/modal/close.blade.php', $__blaze->compiledPath.'/8d61d6002dd32ac23032d9a95dbe40c9.php'); require $__blaze->compiledPath.'/8d61d6002dd32ac23032d9a95dbe40c9.php'; } ?>
<?php if (isset($__slots8d61d6002dd32ac23032d9a95dbe40c9)) { $__slotsStack8d61d6002dd32ac23032d9a95dbe40c9[] = $__slots8d61d6002dd32ac23032d9a95dbe40c9; } ?>
<?php if (isset($__attrs8d61d6002dd32ac23032d9a95dbe40c9)) { $__attrsStack8d61d6002dd32ac23032d9a95dbe40c9[] = $__attrs8d61d6002dd32ac23032d9a95dbe40c9; } ?>
<?php $__attrs8d61d6002dd32ac23032d9a95dbe40c9 = []; ?>
<?php $__slots8d61d6002dd32ac23032d9a95dbe40c9 = []; ?>
<?php $__blaze->pushData($__attrs8d61d6002dd32ac23032d9a95dbe40c9); ?>
<?php ob_start(); ?>
                        <?php if (!function_exists('__4d62d93b24a04188ef0b79732880057e')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'); require $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'; } ?>
<?php if (isset($__slots4d62d93b24a04188ef0b79732880057e)) { $__slotsStack4d62d93b24a04188ef0b79732880057e[] = $__slots4d62d93b24a04188ef0b79732880057e; } ?>
<?php if (isset($__attrs4d62d93b24a04188ef0b79732880057e)) { $__attrsStack4d62d93b24a04188ef0b79732880057e[] = $__attrs4d62d93b24a04188ef0b79732880057e; } ?>
<?php $__attrs4d62d93b24a04188ef0b79732880057e = ['variant' => 'ghost','icon' => 'x-mark','size' => 'sm','ariaLabel' => e(__('Close modal')),'class' => 'text-zinc-400! hover:text-zinc-800! dark:text-zinc-500! dark:hover:text-white!']; ?>
<?php $__slots4d62d93b24a04188ef0b79732880057e = []; ?>
<?php $__blaze->pushData($__attrs4d62d93b24a04188ef0b79732880057e); ?>
<?php ob_start(); ?><?php $__slots4d62d93b24a04188ef0b79732880057e['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots4d62d93b24a04188ef0b79732880057e); ?>
<?php __4d62d93b24a04188ef0b79732880057e($__blaze, $__attrs4d62d93b24a04188ef0b79732880057e, $__slots4d62d93b24a04188ef0b79732880057e, [], ['ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4d62d93b24a04188ef0b79732880057e)) { $__slots4d62d93b24a04188ef0b79732880057e = array_pop($__slotsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php if (! empty($__attrsStack4d62d93b24a04188ef0b79732880057e)) { $__attrs4d62d93b24a04188ef0b79732880057e = array_pop($__attrsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php $__blaze->popData(); ?>
                    <?php $__slots8d61d6002dd32ac23032d9a95dbe40c9['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8d61d6002dd32ac23032d9a95dbe40c9); ?>
<?php __8d61d6002dd32ac23032d9a95dbe40c9($__blaze, $__attrs8d61d6002dd32ac23032d9a95dbe40c9, $__slots8d61d6002dd32ac23032d9a95dbe40c9, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8d61d6002dd32ac23032d9a95dbe40c9)) { $__slots8d61d6002dd32ac23032d9a95dbe40c9 = array_pop($__slotsStack8d61d6002dd32ac23032d9a95dbe40c9); } ?>
<?php if (! empty($__attrsStack8d61d6002dd32ac23032d9a95dbe40c9)) { $__attrs8d61d6002dd32ac23032d9a95dbe40c9 = array_pop($__attrsStack8d61d6002dd32ac23032d9a95dbe40c9); } ?>
<?php $__blaze->popData(); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </dialog>
</ui-modal>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/modal/index.blade.php ENDPATH**/ ?>