<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

\defined('_JEXEC') or die;

return [
    'name' => 'rfformcheckboxes_item',
    'title' => 'Checkbox item',
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'defaults' => [
        'value' => 'check',
    ],
    'fields' => [
        'label' => [
            'label' => 'Label',
            'type' => 'text',
            'source' => true,
        ],
        'value' => [
            'label' => 'Value',
            'type' => 'text',
            'source' => true,
        ],
        'css_classes' => [
            'label' => 'CSS classes',
            'type' => 'text',
        ],
        'checkbox_required' => [
            'label' => 'Required',
            'type' => 'checkbox',
            'text' => 'Set as required',
        ],
        'checkbox_checked' => [
            'label' => 'Checked',
            'type' => 'checkbox',
            'text' => 'Set as checked',
        ],
        'status' => '${builder.statusItem}',
        'source' => '${builder.source}',
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        'label',
                        'value',
                        'css_classes',
                        'checkbox_required',
                        'checkbox_checked',
                    ],
                ],
                '${builder.advancedItem}',
            ],
        ],
    ],
];
