<?php

use RadicalFormElements\FieldHelper as Field;

$value = Field::text($props['value'] ?? '', $node, 'value');
$alignTop = ($element['checkbox_align'] ?? 'center') === 'top';
$alignment = $alignTop ? 'uk-flex-top' : 'uk-flex-middle';

$checkboxAttrs = [
    'class'   => Field::classes(
        'uk-checkbox',
        'rf-checkbox',
        'uk-flex-none',
        $alignTop ? 'uk-margin-remove-top' : '',
        Field::text($props['css_classes'] ?? '', $node, 'css_classes'),
        // RadicalForm validates the "required" class for checkbox groups
        !empty($props['checkbox_required']) ? 'required' : ''
    ),
    'type'    => 'checkbox',
    'name'    => ($element['field_name'] ?? '') . '[]',
    'value'   => $value !== '' ? $value : '1',
    'checked' => !empty($props['checkbox_checked']),
];
if (isset($fieldFeedback)) {
    $checkboxAttrs = $fieldFeedback->controlAttributes($checkboxAttrs);
}

?>
<label class="uk-flex <?= $alignment ?>">
    <input<?= Field::attrs($checkboxAttrs) ?>>
    <span class="uk-margin-small-left"><?= Field::label($props, $node) ?></span>
</label>
