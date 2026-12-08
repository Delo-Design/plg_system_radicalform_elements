<?php

// No direct access to this file
defined('_JEXEC') or die();

use RadicalFormElements\FieldHelper;
use RadicalFormElements\FieldNames;
use YOOtheme\Builder;
use YOOtheme\Event;

require_once __DIR__ . '/FieldHelper.php';
require_once __DIR__ . '/FieldFeedback.php';
require_once __DIR__ . '/FieldNames.php';

return [

    'events' => [
        'customizer.init' => [
            FieldNames::class => 'loadEditorScript',
        ],
    ],

    'extend' => [
        Builder::class => function (Builder $builder) {
            $builder->addTypePath(__DIR__ . '/elements/*/element.php');
            $manualAttributeFields = ['attrs', 'attributes', 'button_attributes'];

            Event::on('builder.type', static function (array $type) use ($manualAttributeFields): array {
                if (($type['group'] ?? '') === 'RadicalForm Elements') {
                    foreach ($manualAttributeFields as $field) {
                        if (isset($type['fields'][$field])) {
                            $type['fields'][$field]['source'] = false;
                        }
                    }
                }

                return $type;
            });

            $builder->addTransform('preload', static function (object $node, array $params) use ($manualAttributeFields): void {
                $type = $params['type'];
                $template = $type->templates['render'] ?? '';
                if (is_string($template) && str_starts_with($template, __DIR__ . '/elements/')) {
                    // Reject bindings to free-form attributes even in imported layouts.
                    if (is_object($node->source->props ?? null)) {
                        foreach ($manualAttributeFields as $field) {
                            unset($node->source->props->{$field});
                        }
                    }

                    // Repeated source items lose the original mapping when YOOtheme clones them.
                    if ($params['context'] === 'render' && !empty($node->source->props)) {
                        $node->rfDynamicProps = array_fill_keys(array_keys((array) $node->source->props), true);
                    }
                }

                // Layouts saved with the old element definitions can still contain YOOtheme 4 margins.
                if ($type->group !== 'RadicalForm Elements' || !isset($type->fields['margin_top'])) {
                    return;
                }

                $props = &$node->props;
                $margin = $props['margin'] ?? null;
                if ($margin === 'remove-vertical') {
                    $margin = 'remove';
                }

                foreach (['top', 'bottom'] as $side) {
                    $remove = 'margin_remove_' . $side;
                    $value = !empty($props[$remove]) ? 'remove' : $margin;
                    if ($value !== null) {
                        $props['margin_' . $side] ??= $value;
                    }
                    unset($props[$remove]);
                }
                unset($props['margin']);
            }, 0);
            $builder->addTransform('preload', [FieldNames::class, 'prepareLayout'], 0);
            $builder->addTransform('render', [FieldNames::class, 'prepareLayout']);
            $builder->addTransform('render', [FieldHelper::class, 'prepareLegacySteps']);
        },
    ],
];
