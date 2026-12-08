<?php

use RadicalFormElements\FieldFeedback;
use RadicalFormElements\FieldHelper as Field;

$el = $this->el('div');

$name = Field::fieldName($props['field_name'] ?? null, $node, $props);
$type = !empty($props['input_type']) ? $props['input_type'] : 'text';

$hasLabel = !empty($props['label']);
$icon     = $props['icon'] ?? '';
$placeholder = Field::text($props['input_placeholder'] ?? '', $node, 'input_placeholder');

$inputAttrs = [
    'id'          => Field::text($props['field_id'] ?? '', $node, 'field_id'),
    'type'        => $type,
    'class'       => Field::classes(
        'uk-input',
        'rf-input',
        !empty($props['input_size']) ? 'uk-form-' . $props['input_size'] : '',
        Field::text($props['input_css'] ?? '', $node, 'input_css')
    ),
    'name'        => $name,
    'placeholder' => $placeholder,
    'required'    => !empty($props['input_required']),
    'pattern'     => Field::text($props['input_pattern'] ?? '', $node, 'input_pattern'),
];

// A control without a visible label still needs an accessible name
if (!$hasLabel && $placeholder !== '') {
    $inputAttrs['aria-label'] = $placeholder;
}

// Custom attributes entered by the user override the generated ones
$inputAttrs = array_merge($inputAttrs, Field::parseAttributes($props['attrs'] ?? null));
$inputAttrs['id'] = Field::controlId($inputAttrs['id'], $attrs['id'] ?? null);
$feedback = new FieldFeedback($props, $node);

?>

<?= $el($props, $attrs) ?>
    <?php if ($hasLabel) : ?>
        <label class="uk-form-label rf-label" for="<?= Field::esc($inputAttrs['id']) ?>"><?= Field::label($props, $node) ?></label>
        <div class="uk-form-controls">
    <?php endif ?>
        <?php if ($icon) : ?>
        <div class="uk-inline uk-width-1-1">
            <span class="uk-form-icon<?= ($props['icon_align'] ?? '') === 'right' ? ' uk-form-icon-flip' : '' ?>" uk-icon="icon: <?= Field::esc($icon) ?>" aria-hidden="true"></span>
        <?php endif ?>
            <input<?= Field::attrs($feedback->controlAttributes($inputAttrs)) ?>>
        <?php if ($icon) : ?>
        </div>
        <?php endif ?>
        <?= $feedback->render() ?>
    <?php if ($hasLabel) : ?>
        </div>
    <?php endif ?>
<?= $el->end() ?>
