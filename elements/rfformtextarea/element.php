<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

use RadicalFormElements\FieldFeedback;

\defined('_JEXEC') or die;

return [
    'name' => 'rfformtextarea',
    'title' => 'RF textarea',
    'group' => 'RadicalForm Elements',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
    ],
    'fields' => [
        'label' => [
            'label' => 'Textarea label',
            'type' => 'text',
            'source' => true,
        ],
        'inputplaceholder' => [
            'label' => 'Textarea placeholder',
            'type' => 'text',
            'source' => true,
        ],
        'field_help' => FieldFeedback::HELP_FIELD,
        'field_error' => FieldFeedback::ERROR_FIELD,
        'field_name' => [
            'label' => 'Textarea name',
            'type' => 'text',
        ],
        'inputrows' => [
            'label' => 'Textarea rows',
            'type' => 'text',
        ],
        'inputcss' => [
            'label' => 'Textarea css',
            'type' => 'text',
        ],
        'inputrequired' => [
            'label' => 'Required',
            'type' => 'checkbox',
            'text' => 'Set as required',
        ],
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.el-item</code>, <code>.el-title</code>, <code>.el-content</code>, <code>.el-image</code>, <code>.el-link</code>',
            'type' => 'editor',
            'editor' => 'code',
            'mode' => 'css',
            'attrs' => [
                'debounce' => 500,
            ],
        ],
    ],
    'fieldset' => [
        'default' => [
            'type' => 'tabs',
            'fields' => [
                [
                    'title' => 'Content',
                    'fields' => [
                        [
                            'label' => 'Textarea',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'label',
                                'inputplaceholder',
                                'field_name',
                                'inputrows',
                                'inputcss',
                                'inputrequired',
                                'field_help',
                                'field_error',
                            ],
                        ],
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'margin_top',
                                'margin_bottom',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
