<?php

use RadicalFormElements\FieldHelper as Field;

$name = Field::fieldName($props['inputname'] ?? null, $node, $props);

$hiddenAttrs = [
    'type' => 'hidden',
    'name' => $name,
];
$presentation = array_filter(
    [
        'id'    => Field::text($props['id'] ?? '', $node, 'id'),
        'class' => Field::text(Field::classes($props['class'] ?? ''), $node, 'class'),
    ],
    static fn ($value): bool => $value !== ''
);
// The old markup printed the core attributes first and the default value last.
$hiddenAttrs += $presentation
    + Field::parseAttributes($props['attributes'] ?? null, true)
    + ['value' => Field::text($props['inputvalue'] ?? '', $node, 'inputvalue')];

?>
<input<?= Field::attrs($hiddenAttrs) ?>>
