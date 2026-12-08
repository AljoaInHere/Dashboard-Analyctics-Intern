<?php
if (!function_exists('_8469b0fb768fd0960b56d4d697461ba4')):
function _8469b0fb768fd0960b56d4d697461ba4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
extract(Flux::forwardedAttributes($attributes, [
    'name',
    'descriptionTrailing',
    'description',
    'label',
    'badge',
]));
?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'descriptionTrailing' => null,
    'description' => null,
    'label' => null,
    'badge' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing']; unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)): ?>
    <?php

        $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
        $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
        $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
        $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php if (!function_exists('_7de79a4a0ad4fde51dbd40edf83c3c84')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/7de79a4a0ad4fde51dbd40edf83c3c84.php'); require $__blaze->compiledPath.'/7de79a4a0ad4fde51dbd40edf83c3c84.php'; } ?>
<?php if (isset($__slots7de79a4a0ad4fde51dbd40edf83c3c84)) { $__slotsStack7de79a4a0ad4fde51dbd40edf83c3c84[] = $__slots7de79a4a0ad4fde51dbd40edf83c3c84; } ?>
<?php if (isset($__attrs7de79a4a0ad4fde51dbd40edf83c3c84)) { $__attrsStack7de79a4a0ad4fde51dbd40edf83c3c84[] = $__attrs7de79a4a0ad4fde51dbd40edf83c3c84; } ?>
<?php $__attrs7de79a4a0ad4fde51dbd40edf83c3c84 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots7de79a4a0ad4fde51dbd40edf83c3c84 = []; ?>
<?php $__blaze->pushData($__attrs7de79a4a0ad4fde51dbd40edf83c3c84); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_00b213a76f0e3fad521167f52bfc3e20')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/00b213a76f0e3fad521167f52bfc3e20.php'); require $__blaze->compiledPath.'/00b213a76f0e3fad521167f52bfc3e20.php'; } ?>
<?php if (isset($__slots00b213a76f0e3fad521167f52bfc3e20)) { $__slotsStack00b213a76f0e3fad521167f52bfc3e20[] = $__slots00b213a76f0e3fad521167f52bfc3e20; } ?>
<?php if (isset($__attrs00b213a76f0e3fad521167f52bfc3e20)) { $__attrsStack00b213a76f0e3fad521167f52bfc3e20[] = $__attrs00b213a76f0e3fad521167f52bfc3e20; } ?>
<?php $__attrs00b213a76f0e3fad521167f52bfc3e20 = ['attributes' => $labelAttributes]; ?>
<?php $__slots00b213a76f0e3fad521167f52bfc3e20 = []; ?>
<?php $__blaze->pushData($__attrs00b213a76f0e3fad521167f52bfc3e20); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots00b213a76f0e3fad521167f52bfc3e20['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots00b213a76f0e3fad521167f52bfc3e20); ?>
<?php _00b213a76f0e3fad521167f52bfc3e20($__blaze, $__attrs00b213a76f0e3fad521167f52bfc3e20, $__slots00b213a76f0e3fad521167f52bfc3e20, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack00b213a76f0e3fad521167f52bfc3e20)) { $__slots00b213a76f0e3fad521167f52bfc3e20 = array_pop($__slotsStack00b213a76f0e3fad521167f52bfc3e20); } ?>
<?php if (! empty($__attrsStack00b213a76f0e3fad521167f52bfc3e20)) { $__attrs00b213a76f0e3fad521167f52bfc3e20 = array_pop($__attrsStack00b213a76f0e3fad521167f52bfc3e20); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_ef242e4cea01eb58aafd3ab11969d983')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/ef242e4cea01eb58aafd3ab11969d983.php'); require $__blaze->compiledPath.'/ef242e4cea01eb58aafd3ab11969d983.php'; } ?>
<?php if (isset($__slotsef242e4cea01eb58aafd3ab11969d983)) { $__slotsStackef242e4cea01eb58aafd3ab11969d983[] = $__slotsef242e4cea01eb58aafd3ab11969d983; } ?>
<?php if (isset($__attrsef242e4cea01eb58aafd3ab11969d983)) { $__attrsStackef242e4cea01eb58aafd3ab11969d983[] = $__attrsef242e4cea01eb58aafd3ab11969d983; } ?>
<?php $__attrsef242e4cea01eb58aafd3ab11969d983 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsef242e4cea01eb58aafd3ab11969d983 = []; ?>
<?php $__blaze->pushData($__attrsef242e4cea01eb58aafd3ab11969d983); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsef242e4cea01eb58aafd3ab11969d983['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsef242e4cea01eb58aafd3ab11969d983); ?>
<?php _ef242e4cea01eb58aafd3ab11969d983($__blaze, $__attrsef242e4cea01eb58aafd3ab11969d983, $__slotsef242e4cea01eb58aafd3ab11969d983, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackef242e4cea01eb58aafd3ab11969d983)) { $__slotsef242e4cea01eb58aafd3ab11969d983 = array_pop($__slotsStackef242e4cea01eb58aafd3ab11969d983); } ?>
<?php if (! empty($__attrsStackef242e4cea01eb58aafd3ab11969d983)) { $__attrsef242e4cea01eb58aafd3ab11969d983 = array_pop($__attrsStackef242e4cea01eb58aafd3ab11969d983); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_2cd9e214dffc437f374546772a01d81f')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/2cd9e214dffc437f374546772a01d81f.php'); require $__blaze->compiledPath.'/2cd9e214dffc437f374546772a01d81f.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _2cd9e214dffc437f374546772a01d81f($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_ef242e4cea01eb58aafd3ab11969d983')) { $__blaze->compile('C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/ef242e4cea01eb58aafd3ab11969d983.php'); require $__blaze->compiledPath.'/ef242e4cea01eb58aafd3ab11969d983.php'; } ?>
<?php if (isset($__slotsef242e4cea01eb58aafd3ab11969d983)) { $__slotsStackef242e4cea01eb58aafd3ab11969d983[] = $__slotsef242e4cea01eb58aafd3ab11969d983; } ?>
<?php if (isset($__attrsef242e4cea01eb58aafd3ab11969d983)) { $__attrsStackef242e4cea01eb58aafd3ab11969d983[] = $__attrsef242e4cea01eb58aafd3ab11969d983; } ?>
<?php $__attrsef242e4cea01eb58aafd3ab11969d983 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsef242e4cea01eb58aafd3ab11969d983 = []; ?>
<?php $__blaze->pushData($__attrsef242e4cea01eb58aafd3ab11969d983); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsef242e4cea01eb58aafd3ab11969d983['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsef242e4cea01eb58aafd3ab11969d983); ?>
<?php _ef242e4cea01eb58aafd3ab11969d983($__blaze, $__attrsef242e4cea01eb58aafd3ab11969d983, $__slotsef242e4cea01eb58aafd3ab11969d983, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackef242e4cea01eb58aafd3ab11969d983)) { $__slotsef242e4cea01eb58aafd3ab11969d983 = array_pop($__slotsStackef242e4cea01eb58aafd3ab11969d983); } ?>
<?php if (! empty($__attrsStackef242e4cea01eb58aafd3ab11969d983)) { $__attrsef242e4cea01eb58aafd3ab11969d983 = array_pop($__attrsStackef242e4cea01eb58aafd3ab11969d983); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots7de79a4a0ad4fde51dbd40edf83c3c84['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots7de79a4a0ad4fde51dbd40edf83c3c84); ?>
<?php _7de79a4a0ad4fde51dbd40edf83c3c84($__blaze, $__attrs7de79a4a0ad4fde51dbd40edf83c3c84, $__slots7de79a4a0ad4fde51dbd40edf83c3c84, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack7de79a4a0ad4fde51dbd40edf83c3c84)) { $__slots7de79a4a0ad4fde51dbd40edf83c3c84 = array_pop($__slotsStack7de79a4a0ad4fde51dbd40edf83c3c84); } ?>
<?php if (! empty($__attrsStack7de79a4a0ad4fde51dbd40edf83c3c84)) { $__attrs7de79a4a0ad4fde51dbd40edf83c3c84 = array_pop($__attrsStack7de79a4a0ad4fde51dbd40edf83c3c84); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\ACER USER\INTERNSHIP TOG\Dashboard-Analyctics-Intern\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>