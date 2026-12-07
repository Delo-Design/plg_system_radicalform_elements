<?php

use RadicalFormElements\FieldHelper as Field;

// Wrapper
$wrap = $this->el('div');

// Which of the plugin JavaScript hooks (#0 to #3) run for this button
$rfCall = '';

foreach (['js0' => '0', 'js1' => '1', 'js2' => '2', 'js3' => '3'] as $key => $number) {
    if (!empty($props[$key])) {
        $rfCall .= $number;
    }
}

$buttonAttrs = [
    'id'    => $props['button_id'] ?? '',
    'class' => Field::classes(
        'el-content',
        'rf-button-send',
        Field::buttonClasses($props['button_style'] ?? '', $props['button_size'] ?? '', !empty($props['fullwidth'])),
        $props['button_class'] ?? ''
    ),
];

// Hook #2 (message output) is the plugin default and needs no attribute
if ($rfCall !== '2') {
    $buttonAttrs['data-rf-call'] = $rfCall;
}

$customAttrs = Field::parseAttributes($props['button_attributes'] ?? null);
if (isset($customAttrs['class'])) {
    $customAttrs['class'] = Field::classes($buttonAttrs['class'], (string) $customAttrs['class']);
}
$buttonAttrs = array_merge($buttonAttrs, $customAttrs);

$icon = $props['icon'] ?? '';
$left = ($props['icon_align'] ?? '') === 'left';

?>

<?= $wrap($props, $attrs) ?>

    <button<?= Field::attrs($buttonAttrs) ?>>
        <?php if ($icon) : ?>
            <?php if ($left) : ?>
                <span uk-icon="<?= Field::esc($icon) ?>" aria-hidden="true"></span>
            <?php endif ?>

            <span class="uk-text-middle"><?= Field::label($props, $node) ?></span>

            <?php if (!$left) : ?>
                <span uk-icon="<?= Field::esc($icon) ?>" aria-hidden="true"></span>
            <?php endif ?>
        <?php else : ?>
            <?= Field::label($props, $node) ?>
        <?php endif ?>
    </button>

<?= $wrap->end() ?>
