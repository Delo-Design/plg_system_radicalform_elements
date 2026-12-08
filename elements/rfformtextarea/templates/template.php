<?php

use RadicalFormElements\FieldFeedback;
use RadicalFormElements\FieldHelper as Field;

$el = $this->el('div', [
    'class' => [
        'rf-textarea',
    ],
]);

$name = Field::fieldName($props['field_name'] ?? null, $node, $props);
$id   = Field::controlId();

$hasLabel = !empty($props['label']);
$placeholder = Field::text($props['inputplaceholder'] ?? '', $node, 'inputplaceholder');

$textareaAttrs = [
    'id'          => $id,
    'class'       => Field::classes('uk-textarea', 'rf-textarea-field', Field::text($props['inputcss'] ?? '', $node, 'inputcss')),
    'name'        => $name,
    'placeholder' => $placeholder,
    'rows'        => !empty($props['inputrows']) ? $props['inputrows'] : '',
    'required'    => !empty($props['inputrequired']),
];

if (!$hasLabel && $placeholder !== '') {
    $textareaAttrs['aria-label'] = $placeholder;
}
$feedback = new FieldFeedback($props, $node);

?>

<?= $el($props, $attrs) ?>
    <?php if ($hasLabel) : ?>
        <label class="uk-form-label" for="<?= Field::esc($id) ?>"><?= Field::label($props, $node) ?></label>
        <div class="uk-form-controls">
    <?php endif ?>
            <textarea<?= Field::attrs($feedback->controlAttributes($textareaAttrs)) ?>></textarea>
        <?= $feedback->render() ?>
    <?php if ($hasLabel) : ?>
        </div>
    <?php endif ?>
<?= $el->end() ?>
