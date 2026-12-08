<?php

use RadicalFormElements\FieldFeedback;
use RadicalFormElements\FieldHelper as Field;

// Wrapper
$wrap = $this->el('div');

$name = Field::fieldName($props['field_name'] ?? null, $node, $props);

$buttonAttrs = [
    // Let the native file chooser receive keyboard focus.
    'type'  => 'button',
    'tabindex' => '-1',
    'class' => Field::classes(
        'rf-upload',
        'rf-upload-button-text',
        Field::buttonClasses($props['button_style'] ?? '', $props['button_size'] ?? '', !empty($props['fullwidth']))
    ),
    'title' => strip_tags((string) ($props['label'] ?? '')),
];

$inputAttrs = [
    'class'    => 'rf-upload-button',
    'name'     => $name,
    'type'     => 'file',
    'aria-label' => strip_tags((string) ($props['label'] ?? '')),
    'required' => !empty($props['upload_required']),
];

$icon = $props['icon'] ?? '';
$left = ($props['icon_align'] ?? '') === 'left';
$feedback = new FieldFeedback($props, $node, false);

?>

<?php if (!empty($props['label'])) : ?>
<?= $wrap($props, $attrs) ?>
    <div class="uk-form-custom" uk-form-custom>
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
        <input<?= Field::attrs($feedback->controlAttributes($inputAttrs)) ?>>
    </div>
    <div class="rf-filenames-list" data-rf-for="<?= Field::esc($name) ?>"></div>
    <?= $feedback->render() ?>
<?= $wrap->end() ?>
<?php endif ?>
