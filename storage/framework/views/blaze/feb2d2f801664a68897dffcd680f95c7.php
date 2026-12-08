<?php
if (!function_exists('__feb2d2f801664a68897dffcd680f95c7')):
function __feb2d2f801664a68897dffcd680f95c7($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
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
    'interactive' => null,
    'position' => 'top',
    'align' => 'center',
    'content' => null,
    'kbd' => null,
    'toggleable' => null,
];
$interactive ??= $attributes['interactive'] ?? $__defaults['interactive']; unset($attributes['interactive']);
$position ??= $attributes['position'] ?? $__defaults['position']; unset($attributes['position']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$content ??= $attributes['content'] ?? $__defaults['content']; unset($attributes['content']);
$kbd ??= $attributes['kbd'] ?? $__defaults['kbd']; unset($attributes['kbd']);
$toggleable ??= $attributes['toggleable'] ?? $__defaults['toggleable']; unset($attributes['toggleable']);
unset($__defaults);
?>

<?php
// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}
?>

<?php if ($toggleable): ?>
    <ui-dropdown position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__e8e58fcffcb359eb64d61da20182aac7')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/e8e58fcffcb359eb64d61da20182aac7.php'); require $__blaze->compiledPath.'/e8e58fcffcb359eb64d61da20182aac7.php'; } ?>
<?php if (isset($__slotse8e58fcffcb359eb64d61da20182aac7)) { $__slotsStacke8e58fcffcb359eb64d61da20182aac7[] = $__slotse8e58fcffcb359eb64d61da20182aac7; } ?>
<?php if (isset($__attrse8e58fcffcb359eb64d61da20182aac7)) { $__attrsStacke8e58fcffcb359eb64d61da20182aac7[] = $__attrse8e58fcffcb359eb64d61da20182aac7; } ?>
<?php $__attrse8e58fcffcb359eb64d61da20182aac7 = ['kbd' => $kbd]; ?>
<?php $__slotse8e58fcffcb359eb64d61da20182aac7 = []; ?>
<?php $__blaze->pushData($__attrse8e58fcffcb359eb64d61da20182aac7); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slotse8e58fcffcb359eb64d61da20182aac7['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotse8e58fcffcb359eb64d61da20182aac7); ?>
<?php __e8e58fcffcb359eb64d61da20182aac7($__blaze, $__attrse8e58fcffcb359eb64d61da20182aac7, $__slotse8e58fcffcb359eb64d61da20182aac7, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacke8e58fcffcb359eb64d61da20182aac7)) { $__slotse8e58fcffcb359eb64d61da20182aac7 = array_pop($__slotsStacke8e58fcffcb359eb64d61da20182aac7); } ?>
<?php if (! empty($__attrsStacke8e58fcffcb359eb64d61da20182aac7)) { $__attrse8e58fcffcb359eb64d61da20182aac7 = array_pop($__attrsStacke8e58fcffcb359eb64d61da20182aac7); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-dropdown>
<?php else: ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if($interactive): ?> interactive <?php endif; ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__e8e58fcffcb359eb64d61da20182aac7')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/e8e58fcffcb359eb64d61da20182aac7.php'); require $__blaze->compiledPath.'/e8e58fcffcb359eb64d61da20182aac7.php'; } ?>
<?php if (isset($__slotse8e58fcffcb359eb64d61da20182aac7)) { $__slotsStacke8e58fcffcb359eb64d61da20182aac7[] = $__slotse8e58fcffcb359eb64d61da20182aac7; } ?>
<?php if (isset($__attrse8e58fcffcb359eb64d61da20182aac7)) { $__attrsStacke8e58fcffcb359eb64d61da20182aac7[] = $__attrse8e58fcffcb359eb64d61da20182aac7; } ?>
<?php $__attrse8e58fcffcb359eb64d61da20182aac7 = ['kbd' => $kbd]; ?>
<?php $__slotse8e58fcffcb359eb64d61da20182aac7 = []; ?>
<?php $__blaze->pushData($__attrse8e58fcffcb359eb64d61da20182aac7); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slotse8e58fcffcb359eb64d61da20182aac7['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotse8e58fcffcb359eb64d61da20182aac7); ?>
<?php __e8e58fcffcb359eb64d61da20182aac7($__blaze, $__attrse8e58fcffcb359eb64d61da20182aac7, $__slotse8e58fcffcb359eb64d61da20182aac7, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacke8e58fcffcb359eb64d61da20182aac7)) { $__slotse8e58fcffcb359eb64d61da20182aac7 = array_pop($__slotsStacke8e58fcffcb359eb64d61da20182aac7); } ?>
<?php if (! empty($__attrsStacke8e58fcffcb359eb64d61da20182aac7)) { $__attrse8e58fcffcb359eb64d61da20182aac7 = array_pop($__attrsStacke8e58fcffcb359eb64d61da20182aac7); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-tooltip>
<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>