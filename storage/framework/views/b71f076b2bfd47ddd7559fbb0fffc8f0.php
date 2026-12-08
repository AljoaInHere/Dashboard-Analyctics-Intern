<?php
if (!function_exists('_b71f076b2bfd47ddd7559fbb0fffc8f0')):
function _b71f076b2bfd47ddd7559fbb0fffc8f0($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
$__defaults = [
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_4d62d93b24a04188ef0b79732880057e')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'); require $__blaze->compiledPath.'/4d62d93b24a04188ef0b79732880057e.php'; } ?>
<?php if (isset($__slots4d62d93b24a04188ef0b79732880057e)) { $__slotsStack4d62d93b24a04188ef0b79732880057e[] = $__slots4d62d93b24a04188ef0b79732880057e; } ?>
<?php if (isset($__attrs4d62d93b24a04188ef0b79732880057e)) { $__attrsStack4d62d93b24a04188ef0b79732880057e[] = $__attrs4d62d93b24a04188ef0b79732880057e; } ?>
<?php $__attrs4d62d93b24a04188ef0b79732880057e = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots4d62d93b24a04188ef0b79732880057e = []; ?>
<?php $__blaze->pushData($__attrs4d62d93b24a04188ef0b79732880057e); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_5b0fca7131770a7b7a55397e4a45ea2f')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/5b0fca7131770a7b7a55397e4a45ea2f.php'); require $__blaze->compiledPath.'/5b0fca7131770a7b7a55397e4a45ea2f.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _5b0fca7131770a7b7a55397e4a45ea2f($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_d4cbe1b839a75293fa9089df91ce28e8')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/d4cbe1b839a75293fa9089df91ce28e8.php'); require $__blaze->compiledPath.'/d4cbe1b839a75293fa9089df91ce28e8.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _d4cbe1b839a75293fa9089df91ce28e8($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots4d62d93b24a04188ef0b79732880057e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4d62d93b24a04188ef0b79732880057e); ?>
<?php _4d62d93b24a04188ef0b79732880057e($__blaze, $__attrs4d62d93b24a04188ef0b79732880057e, $__slots4d62d93b24a04188ef0b79732880057e, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4d62d93b24a04188ef0b79732880057e)) { $__slots4d62d93b24a04188ef0b79732880057e = array_pop($__slotsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php if (! empty($__attrsStack4d62d93b24a04188ef0b79732880057e)) { $__attrs4d62d93b24a04188ef0b79732880057e = array_pop($__attrsStack4d62d93b24a04188ef0b79732880057e); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>