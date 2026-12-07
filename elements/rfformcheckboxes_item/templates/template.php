<?php

use RadicalFormElements\FieldHelper as Field;

$value = Field::text($props['value'] ?? '', $node, 'value');

$checkboxAttrs = [
    'class'   => Field::classes(
        'uk-checkbox',
        'rf-checkbox',
        'uk-flex-none',
        Field::text($props['css_classes'] ?? '', $node, 'css_classes'),
        // RadicalForm validates the "required" class for checkbox groups
        !empty($props['checkbox_required']) ? 'required' : ''
    ),
    'type'    => 'checkbox',
    'name'    => ($element['field_name'] ?? '') . '[]',
    'value'   => $value !== '' ? $value : '1',
    'checked' => !empty($props['checkbox_checked']),
];

?>
<label class="uk-flex uk-flex-middle"><input<?= Field::attrs($checkboxAttrs) ?>><span class="uk-margin-small-left"><?= Field::label($props, $node) ?></span></label>
