<?php

use RadicalFormElements\FieldHelper as Field;

$value = Field::text($props['value'] ?? '', $node, 'value');
$label = Field::text($props['label'] ?? '', $node, 'label', stripMarkup: true);

?>
<option value="<?= Field::esc($value) ?>"><?= Field::esc($label) ?></option>
