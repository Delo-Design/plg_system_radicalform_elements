<?php

/**
 * @package     RadicalForm Elements for YOOtheme Pro
 * @copyright   Copyright (C) 2021 Delo Design. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace RadicalFormElements;

use DOMDocument;
use DOMXPath;
use Joomla\Filter\InputFilter;

\defined('_JEXEC') or die;

/**
 * Shared helpers for the RadicalForm builder element templates.
 */
final class FieldHelper
{
    /**
     * Escape a value for HTML text and attribute context.
     */
    public static function esc(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Restore entities in authored text before escaping it for its output context.
     */
    public static function text(mixed $value, object $node, string $property, bool $stripMarkup = false): string
    {
        $text = (string) $value;
        if (self::isDynamic($node, $property)) {
            return $text;
        }

        if ($stripMarkup) {
            // Strip complete tags without consuming a literal comparison from the label.
            $markup = <<<'REGEX'
~<!--.*?-->|</?[a-z][a-z0-9:-]*(?=[\s/>])(?:[^<>"']++|"[^"]*"|'[^']*')*>~is
REGEX;
            $text = preg_replace($markup, '', $text) ?? $text;
        }

        return self::decodeEntities($text);
    }

    public static function decodeEntities(string $value): string
    {
        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    private static function isDynamic(object $node, string $property): bool
    {
        return isset(((array) ($node->rfDynamicProps ?? []))[$property]) || isset($node->source->props->{$property});
    }

    /**
     * Source fields supply text. Authored labels may contain links and inline formatting.
     */
    public static function label(array $props, object $node): string
    {
        $label = (string) ($props['label'] ?? '');
        if (self::isDynamic($node, 'label')) {
            return self::esc($label);
        }

        if (!preg_match('/<\/?[a-z][^>]*>/i', $label)) {
            return self::esc(self::decodeEntities($label));
        }

        static $filter = new InputFilter(
            ['a', 'abbr', 'b', 'br', 'em', 'i', 'small', 'span', 'strong', 'sub', 'sup', 'u'],
            ['class', 'href', 'rel', 'target', 'title'],
        );
        return $filter->clean($label, 'html');
    }

    /**
     * Join CSS classes, dropping empty values.
     */
    public static function classes(string|array|null ...$classes): string
    {
        $result = [];

        foreach ($classes as $class) {
            foreach ((array) $class as $item) {
                $item = trim((string) $item);

                if ($item !== '') {
                    $result[] = $item;
                }
            }
        }

        return implode(' ', $result);
    }

    /**
     * Render an HTML attribute list (with a leading space).
     *
     * true renders a bare attribute, false/null skips it.
     * An empty name, value or hook list must remain present in the markup.
     *
     * @param   array<string, mixed>  $attributes
     */
    public static function attrs(array $attributes): string
    {
        $html = '';

        foreach ($attributes as $name => $value) {
            if ($value === false || $value === null) {
                continue;
            }

            if ($value === true) {
                $html .= ' ' . $name;
                continue;
            }

            if ($value === '' && !in_array($name, ['name', 'value', 'data-rf-call'], true)) {
                continue;
            }

            $html .= ' ' . $name . '="' . self::esc($value) . '"';
        }

        return $html;
    }

    /**
     * Parse the free text "Attributes" field.
     *
     * Supported lines: `name`, `name=value`, `name="value"`, `name='value'`.
     * Older Select and Hidden Input layouts also accepted HTML attribute lists.
     * The value may itself contain "=". Invalid attribute names are ignored.
     *
     * @return  array<string, string|true>
     */
    public static function parseAttributes(?string $raw, bool $legacy = false): array
    {
        $result = [];
        $seen = [];

        if ($raw === null || trim($raw) === '') {
            return $result;
        }

        foreach (preg_split('/\R/u', $raw) ?: [] as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $attributes = $legacy ? self::parseLegacyAttributeLine($line) : [];
            if (!$attributes) {
                [$name, $value] = array_pad(explode('=', $line, 2), 2, null);
                $name = strtolower(trim($name));
                if (!preg_match('/^[a-zA-Z_:][-a-zA-Z0-9_:.]*$/', $name)) {
                    continue;
                }

                $value = trim((string) $value);
                if (preg_match('/^(["\'])(.*)\1$/s', $value, $match)) {
                    $value = $match[2];
                }
                $attributes = [[$name, $value]];
            }

            foreach ($attributes as [$name, $value]) {
                // In the old markup a browser used the first occurrence of an attribute.
                if ($legacy && isset($seen[$name])) {
                    continue;
                }
                $seen[$name] = true;
                $value = self::decodeEntities($value ?? '');

                // An explicitly empty name excludes the field from submission.
                if ($name === 'name' && trim($value) === '') {
                    $result[$name] = '';
                } else {
                    $result[$name] = $value === '' ? true : $value;
                }
            }
        }

        return $result;
    }

    /**
     * @return list<array{string, ?string}>
     */
    private static function parseLegacyAttributeLine(string $line): array
    {
        $pattern = <<<'REGEX'
~\G([A-Za-z_:][-A-Za-z0-9_:.]*)(?:[ \t]*=[ \t]*(?:"([^"]*)"|'([^']*)'|([^ \t"'\x60<>]+)))?(?=[ \t]|$)[ \t]*~
REGEX;
        $booleanAttributes = [
            'allowfullscreen', 'async', 'autofocus', 'autoplay', 'checked', 'controls',
            'default', 'defer', 'disabled', 'formnovalidate', 'hidden', 'inert', 'ismap',
            'itemscope', 'loop', 'multiple', 'muted', 'nomodule', 'novalidate', 'open',
            'playsinline', 'readonly', 'required', 'reversed', 'selected',
        ];
        $attributes = [];
        $unquotedValue = false;
        $length = strlen($line);

        for ($offset = 0; $offset < $length; $offset += strlen($match[0])) {
            if (!preg_match($pattern, $line, $match, PREG_UNMATCHED_AS_NULL, $offset)) {
                return [];
            }

            [, $name, $doubleQuoted, $singleQuoted, $unquoted] = $match;
            $name = strtolower($name);
            $value = $doubleQuoted ?? $singleQuoted ?? $unquoted;
            // A word after an unquoted value may be part of a one-line Builder value.
            if ($value === null && $unquotedValue
                && !str_starts_with($name, 'data-') && !in_array($name, $booleanAttributes, true)) {
                return [];
            }
            if ($value !== null) {
                $unquotedValue = $unquoted !== null;
            }
            $attributes[] = [$name, $value];
        }

        return count($attributes) > 1 ? $attributes : [];
    }

    /**
     * The builder transform supplies the automatic name for this field instance.
     */
    public static function fieldName(?string $custom, object $node, array $props): string
    {
        $custom = self::decodeEntities($custom ?? '');
        if (trim($custom) !== '') {
            return $custom;
        }

        return (string) ($node->rfFieldName ?? $props['rf_auto_name'] ?? '');
    }

    /**
     * A field name can occur in several forms, while a label target is page-wide.
     */
    public static function controlId($requested = null, $wrapperId = null): string
    {
        static $userIds = [];

        if (is_string($requested) && trim($requested) !== ''
            && $requested !== $wrapperId && !isset($userIds[$requested])) {
            $userIds[$requested] = true;
            return $requested;
        }

        return 'rf-control-' . bin2hex(random_bytes(12));
    }

    /**
     * CSS classes of a UIkit button as used by the YOOtheme Pro builder.
     *
     * An empty style renders no button classes at all, "link-*" styles render the UIkit link class.
     */
    public static function buttonClasses(?string $style, ?string $size = null, bool $fullwidth = false): string
    {
        $style = (string) $style;
        $size  = (string) $size;
        $class = [];

        if ($fullwidth) {
            $class[] = 'uk-width-1-1';
        }

        if ($style === '') {
            return implode(' ', $class);
        }

        if (preg_match('/^link-\w+$/', $style)) {
            $class[] = 'uk-' . $style;
        } else {
            $class[] = 'uk-button uk-button-' . $style;

            if ($size !== '') {
                $class[] = 'uk-button-' . $size;
            }
        }

        return implode(' ', $class);
    }

    /**
     * Resolve the old max-width row selector after YOOtheme has prepared the row attributes.
     */
    public static function prepareLegacySteps(object $section, array $params): void
    {
        // The legacy path starts with the section's own width container.
        if ($section->type !== 'section' || $params['context'] !== 'render' || empty($section->props['width'])) {
            return;
        }

        $classes = $section->props['class'] ?? '';
        if (!self::containsClass($classes, 'rf-form') || !self::containsClass($classes, 'rf-steps')) {
            return;
        }

        $rows = [];
        $buttons = [];
        $legacy = '~^\s*\.rf-steps\s*>\s*\.uk-container\s*>\s*div(?::nth-child\(\{step\}\))?\s*>\s*div\s*$~D';
        foreach ($section->children ?? [] as $row) {
            // The old selector only enters rows rendered as div elements.
            $tag = ($row->props['html_element'] ?? '') ?: 'div';
            if (($row->type ?? '') !== 'row' || strcasecmp($tag, 'div') !== 0) {
                continue;
            }

            $markers = 0;
            $rowButtons = [];
            if (!self::collectStepControls($row, $rowButtons, $markers)) {
                return;
            }
            if (!$markers && !$rowButtons) {
                continue;
            }

            if ($markers !== 1 || self::hasHiddenAttribute($row->attrs ?? []) !== ($rows !== [])) {
                return;
            }

            $rows[] = $row;
            foreach ($rowButtons as $button) {
                $selector = $button->props['step_class'] ?? '';
                if (is_string($selector) && preg_match($legacy, $selector)) {
                    $buttons[] = $button;
                }
            }
        }

        if (count($rows) < 2 || !$buttons) {
            return;
        }

        // RadicalForm looks up the markers document-wide, so each form needs its own selector.
        $group = bin2hex(random_bytes(8));
        $selector = '[data-rfe-step-group="' . $group . '"]';
        foreach ($rows as $row) {
            $row->attrs['data-rfe-step-group'] = $group;
        }
        foreach ($buttons as $button) {
            $button->rfLegacyStepSelector = $selector;
        }
    }

    private static function hasHiddenAttribute(array $attributes): bool
    {
        foreach ($attributes as $name => $value) {
            if (strcasecmp((string) $name, 'hidden') === 0 && (!empty($value) || is_numeric($value))) {
                return true;
            }
        }

        return false;
    }

    private static function collectStepControls(object $node, array &$buttons, int &$markers): bool
    {
        $type = $node->type ?? '';
        $props = $node->props ?? [];
        $classes = $props['class'] ?? '';
        if (self::containsClass($classes, 'rf-form')) {
            return false;
        }
        if ($type !== 'row' && self::containsClass($classes, 'rf-next')) {
            $markers++;
        }

        if (in_array($type, ['html', 'text'], true) && !self::collectMarkupStepMarkers($props['content'] ?? '', $markers)) {
            return false;
        }

        if ($type === 'rfnext') {
            $markers++;
        } elseif ($type === 'rfsubmit') {
            $attributes = self::parseAttributes($props['button_attributes'] ?? null);
            $buttonClasses = self::classes($props['button_class'] ?? '', $attributes['class'] ?? '');
            if (self::containsClass($buttonClasses, 'rf-next')) {
                $markers++;
            }
        }

        if (in_array($type, ['rfnext', 'rfpevious'], true)) {
            $buttons[] = $node;
        }

        foreach ($node->children ?? [] as $child) {
            if (!self::collectStepControls($child, $buttons, $markers)) {
                return false;
            }
        }

        return true;
    }

    private static function collectMarkupStepMarkers(string|array $content, int &$markers): bool
    {
        $html = is_array($content) ? implode('', $content) : $content;
        if (stripos($html, 'class') === false) {
            return true;
        }
        if (!class_exists(DOMDocument::class)) {
            return false;
        }

        $document = new DOMDocument();
        $document->loadHTML('<meta charset="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        foreach ($xpath->query('//*[@class and not(ancestor::template or ancestor::noscript)]') as $element) {
            $classes = $element->getAttribute('class');
            if (self::containsClass($classes, 'rf-form')
                || (self::containsClass($classes, 'rf-button-send') && $xpath->evaluate('boolean(ancestor::form)', $element))
            ) {
                return false;
            }
            if (self::containsClass($classes, 'rf-next')) {
                $markers++;
            }
        }

        return true;
    }

    private static function containsClass(mixed $classes, string $class): bool
    {
        return is_string($classes) && in_array($class, preg_split('/\s+/', $classes), true);
    }

    /**
     * Build the inline handler for the step buttons (RadicalForm.RadicalFormClass.nextStep).
     */
    public static function stepHandler(?string $stepClass, ?string $animation, bool $previous): string
    {
        $stepClass = trim(str_replace(':nth-child({step})', '', (string) $stepClass));
        $animation = trim((string) $animation);

        return 'RadicalForm.RadicalFormClass.nextStep(this,'
            . json_encode($stepClass, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ','
            . json_encode($animation !== '' ? 'uk-animation-' . $animation : '') . ','
            . json_encode($previous ? '1' : '') . ');return false;';
    }
}
