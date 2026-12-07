<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

\defined('_JEXEC') or die;

return [
    'name' => 'rfformselect_item',
    'title' => 'Select item',
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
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
                    ],
                ],
                '${builder.advancedItem}',
            ],
        ],
    ],
];
