<?php

use RadicalFormElements\FieldFeedback;
use RadicalFormElements\FieldHelper as Field;

$el = $this->el('div');

$name     = Field::fieldName($props['field_name'] ?? null, $node, $props);
$multiple = !empty($props['multiple']);
$hasLabel = !empty($props['label']);

// The children read the resolved name from the parent properties
$props['field_name'] = $name;

$selectAttrs = array_merge(
    [
        'name'     => $name . ($multiple ? '[]' : ''),
        'multiple' => $multiple,
        'required' => !empty($props['select_required']),
    ],
    Field::parseAttributes($props['attrs'] ?? null, true)
);
$selectAttrs['class'] = Field::classes(
    'uk-select',
    'rf-select',
    $props['control_size'] ?? '',
    !empty($props['select_required']) ? 'required' : '',
    is_string($selectAttrs['class'] ?? null) ? $selectAttrs['class'] : ''
);
$selectAttrs['id'] = Field::controlId($selectAttrs['id'] ?? null, $attrs['id'] ?? null);
$feedback = new FieldFeedback($props, $node);

?>

<?= $el($props, $attrs) ?>
    <?php if ($hasLabel) : ?>
        <label class="uk-form-label" for="<?= Field::esc($selectAttrs['id']) ?>"><?= Field::label($props, $node) ?></label>
        <div class="uk-form-controls">
    <?php endif ?>
        <select<?= Field::attrs($feedback->controlAttributes($selectAttrs)) ?>>
        <?php foreach ($children as $child) : ?>
            <?= $builder->render($child, ['element' => $props]) ?>
        <?php endforeach ?>
        </select>
        <?= $feedback->render() ?>
    <?php if ($hasLabel) : ?>
        </div>
    <?php endif ?>
<?= $el->end() ?>
