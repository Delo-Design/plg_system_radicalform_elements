<?php

namespace RadicalFormElements;

use YOOtheme\Metadata;

defined('_JEXEC') or die;

final class FieldNames
{
    private const NAME_PROPS = [
        'rfinput' => 'field_name',
        'rfformtextarea' => 'field_name',
        'rfformselect' => 'field_name',
        'rfformradio' => 'field_name',
        'rfformcheckboxes' => 'field_name',
        'rfformupload' => 'field_name',
        'rfhiddeninput' => 'inputname',
    ];

    public static function loadEditorScript(Metadata $metadata): void
    {
        $mediaDirectory = 'plg_system_radicalform_elements';
        $script = 'field-names.js';
        $style = 'section-status.css';

        $metadata->set('script:radicalform-field-names', [
            'src' => "$mediaDirectory/$script",
            'version' => self::mediaVersion("$mediaDirectory/js/$script"),
        ]);
        $metadata->set('style:radicalform-section-status', [
            'href' => "$mediaDirectory/$style",
            'version' => self::mediaVersion("$mediaDirectory/css/$style"),
        ]);
    }

    private static function mediaVersion(string $path): ?string
    {
        // Keep YOOtheme's fallback if the file is temporarily unavailable during deployment.
        return @hash_file('xxh3', JPATH_PUBLIC . '/media/' . $path) ?: null;
    }

    /**
     * Index the original tree before visibility or dynamic sources change its children.
     * Reconcile the rendered tree once more to distinguish repeated source items.
     * Only the editor writes rf_auto_name to the saved layout.
     */
    public static function prepareLayout(object $root, array $params): void
    {
        if ($params['context'] !== 'render' || $params['parent'] !== null) {
            return;
        }

        $prefix = ($params['prefix'] ?? 'page') . '#';
        $forms = [];
        self::collectFields($root, '', '', $forms);
        foreach ($forms as $fields) {
            self::prepareFields($fields, $prefix);
        }
    }

    private static function prepareFields(array $fields, string $prefix): void
    {
        $used = [];
        $inactive = [];
        $saved = [];
        $legacy = [];
        foreach ($fields as $path => $node) {
            $props = (array) ($node->props ?? []);
            $explicit = FieldHelper::decodeEntities((string) ($props[self::NAME_PROPS[$node->type]] ?? ''));
            $override = null;
            if (in_array($node->type, ['rfinput', 'rfformselect'], true) && !empty($props['attrs'])) {
                $attrs = FieldHelper::parseAttributes($props['attrs'], $node->type === 'rfformselect');
                $override = $attrs['name'] ?? null;
            }
            if ($override !== null || trim($explicit) !== '') {
                $name = $override ?? $explicit;
                if ($name !== '') {
                    // PHP receives both field[] and field[key] under the same form key.
                    $used[explode('[', $name, 2)[0]] = true;
                }
                if (isset($props['rf_auto_name']) && is_string($props['rf_auto_name'])) {
                    $inactive[$props['rf_auto_name']] = true;
                }
                continue;
            }

            $name = $node->rfFieldName ?? $props['rf_auto_name'] ?? '';
            if (is_string($name) && trim($name) !== '') {
                $saved[] = [$node, $name];
            } else {
                // Some imported layouts still carry the ID the old template received.
                $oldAttrs = (array) ($node->attrs ?? []);
                $oldId = $node->id ?? $oldAttrs['data-id'] ?? null;
                $id = (is_string($oldId) || is_int($oldId)) && (string) $oldId !== ''
                    ? (string) $oldId : $prefix . $path;
                $legacy[] = [$node, 'name' . str_replace(['#', '-', 'page'], '', $id)];
            }
        }

        // A manual name takes precedence for this form submission only.
        // The saved key remains available when the manual conflict is removed.
        $pending = [];
        foreach ($saved as [$node, $name]) {
            if (isset($used[$name])) {
                $pending[] = [$node, $name];
                continue;
            }
            $node->rfFieldName = $name;
            $used[$name] = true;
        }
        // A manually named field can switch back to its saved automatic key.
        $used += $inactive;
        foreach (array_merge($pending, $legacy) as [$node, $base]) {
            $name = $base;
            for ($suffix = 2; isset($used[$name]); $suffix++) {
                $name = $base . '_' . $suffix;
            }
            $node->rfFieldName = $name;
            $used[$name] = true;
        }
    }

    private static function collectFields(object $node, string $path, string $form, array &$forms): void
    {
        $classes = ((array) ($node->props ?? []))['class'] ?? '';
        if (is_string($classes) && preg_match('/(?:^|\s)rf-form(?:\s|$)/', $classes)) {
            $form = $path;
        }
        if (isset(self::NAME_PROPS[$node->type ?? ''])) {
            $forms[$form][$path === '' ? 'root' : $path] = $node;
            return;
        }
        foreach ($node->children ?? [] as $index => $child) {
            self::collectFields($child, $path === '' ? (string) $index : "$path-$index", $form, $forms);
        }
    }
}
