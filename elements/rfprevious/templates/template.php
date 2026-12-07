<?php

use RadicalFormElements\FieldHelper as Field;

// Wrapper
$wrap = $this->el('div');
$stepClass = $node->rfLegacyStepSelector ?? $props['step_class'] ?? '';

$buttonAttrs = [
    'type'    => 'button',
    'class'   => Field::classes(
        'el-content',
        'rf-previous',
        Field::buttonClasses($props['button_style'] ?? '', $props['button_size'] ?? '', !empty($props['fullwidth']))
    ),
    'onclick' => Field::stepHandler($stepClass, $props['animation_step'] ?? '', true),
    'title'   => strip_tags((string) ($props['label'] ?? '')),
];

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
