<?php

use RadicalFormElements\FieldFeedback;
use RadicalFormElements\FieldHelper as Field;

$el = $this->el('div', [
    'class' => [
        'rf-radio',
    ],
]);

$name     = Field::fieldName($props['field_name'] ?? null, $node, $props);
$labelId  = Field::controlId();
$hasLabel = !empty($props['label']);
$i        = 1;
$feedback = new FieldFeedback($props, $node);

// The children read the resolved name from the parent properties
$props['field_name'] = $name;

if (!empty($props['linebreak'])) {
    $class = 'uk-grid' . (!empty($props['linebreak_gap']) ? ' uk-grid-' . $props['linebreak_gap'] : '');
    $grid  = true;
} else {
    $class = 'uk-form-controls';
    $grid  = false;
}

?>

<?= $el($props, $attrs) ?>
    <?php if ($hasLabel) : ?>
        <div class="uk-form-label" id="<?= Field::esc($labelId) ?>"><?= Field::label($props, $node) ?></div>
    <?php endif ?>
    <div class="<?= Field::esc($class) ?>"<?= $grid ? ' uk-grid' : '' ?> role="radiogroup"<?= $hasLabel ? ' aria-labelledby="' . Field::esc($labelId) . '"' : '' ?>>
        <?php foreach ($children as $child) : ?>
            <?= $builder->render($child, ['element' => $props, 'i' => $i, 'fieldFeedback' => $feedback]) ?>
            <?php $i++ ?>
        <?php endforeach ?>
    </div>
    <?= $feedback->render() ?>
<?= $el->end() ?>
