<?php

use RadicalFormElements\FieldHelper as Field;

$value = Field::text($props['value'] ?? '', $node, 'value');

$radioAttrs = [
    'class'    => 'uk-radio rf-radio',
    'type'     => 'radio',
    'name'     => $element['field_name'] ?? '',
    'value'    => $value !== '' ? $value : ($i ?? ''),
    'required' => !empty($element['radio_required']),
    'checked'  => !empty($props['radio_checked']),
];
if (isset($fieldFeedback)) {
    $radioAttrs = $fieldFeedback->controlAttributes($radioAttrs);
}

?>
<label class="uk-flex uk-flex-middle"><input<?= Field::attrs($radioAttrs) ?>><span class="uk-margin-small-left"><?= Field::label($props, $node) ?></span></label>
