<?php

namespace RadicalFormElements;

defined('_JEXEC') or die;

final class FieldFeedback
{
    public const HELP_FIELD = ['label' => 'Help text', 'type' => 'textarea'];
    public const ERROR_FIELD = ['label' => 'Error message', 'type' => 'text'];
    public const DEFAULT_ERROR_CLASSES = 'uk-form-danger is-invalid';

    private string $help;
    private string $error;
    private ?string $helpId;

    public function __construct(array $props, object $node, bool $allowCustomError = true)
    {
        $this->help = trim(FieldHelper::text($props['field_help'] ?? '', $node, 'field_help'));
        $this->error = $allowCustomError
            ? trim(FieldHelper::text($props['field_error'] ?? '', $node, 'field_error'))
            : '';
        $this->helpId = $this->help === '' ? null : FieldHelper::controlId();
    }

    public function controlAttributes(array $attributes): array
    {
        if ($this->helpId !== null) {
            $attributes['aria-describedby'] = FieldHelper::classes(
                is_string($attributes['aria-describedby'] ?? null) ? $attributes['aria-describedby'] : '',
                $this->helpId
            );
        }

        if ($this->error !== '') {
            $attributes['data-rfe-field-error'] = true;
        }

        return $attributes;
    }

    public function render(): string
    {
        $html = '';

        if ($this->helpId !== null) {
            $html .= '<div class="rfe-field-help uk-text-small uk-margin-small-top" id="' . FieldHelper::esc($this->helpId) . '">'
                . nl2br(FieldHelper::esc($this->help), false) . '</div>';
        }

        if ($this->error !== '') {
            $html .= '<div class="rfe-field-error uk-text-danger uk-margin-small-top" role="alert" hidden>'
                . FieldHelper::esc($this->error) . '</div>';
        }

        return $html;
    }

    public static function errorStyles(string $classList): string
    {
        $css = '.rfe-field-error { display: none; }';
        $classes = preg_split('/[\s\x{FEFF}]+/u', $classList, -1, PREG_SPLIT_NO_EMPTY);
        if (!$classes) {
            return $css;
        }

        $selectors = [];
        foreach (array_unique($classes) as $class) {
            // Quote the class token and keep it inside Joomla's inline style element.
            $selectors[] = '[class~="' . strtr($class, ['\\' => '\\\\', '"' => '\\"', '<' => '\\3c ']) . '"]';
        }

        $control = '[data-rfe-field-error]:is(' . implode(', ', $selectors) . ')';

        // Override the theme's [hidden] rule only when the corresponding control has an error class.
        return $css . "\n.rf-form $control ~ .rfe-field-error { display: block !important; }\n"
            . ".rf-form :is(.uk-inline, [role=\"group\"], [role=\"radiogroup\"]):has($control) ~ .rfe-field-error { display: block !important; }";
    }
}
