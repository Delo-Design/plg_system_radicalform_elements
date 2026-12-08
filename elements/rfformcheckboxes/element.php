<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

use RadicalFormElements\FieldFeedback;

\defined('_JEXEC') or die;

return [
    'name' => 'rfformcheckboxes',
    'title' => 'RF Checkboxes',
    'group' => 'RadicalForm Elements',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'container' => true,
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'defaults' => [
        'margin_top' => 'default',
        'margin_bottom' => 'default',
        'linebreak_gap' => 'small',
        'checkbox_align' => 'center',
    ],
    'placeholder' => [
        'children' => [
            [
                'type' => 'rfformcheckboxes_item',
                'props' => [
                    'label' => 'Option 1',
                    'value' => 'option-1',
                ],
            ],
            [
                'type' => 'rfformcheckboxes_item',
                'props' => [
                    'label' => 'Option 2',
                    'value' => 'option-2',
                ],
            ],
            [
                'type' => 'rfformcheckboxes_item',
                'props' => [
                    'label' => 'Option 3',
                    'value' => 'option-3',
                ],
            ],
        ],
    ],
    'fields' => [
        'checkboxes' => [
            'label' => 'Checkboxes',
            'type' => 'content-items',
            'title' => 'label',
            'item' => 'rfformcheckboxes_item',
        ],
        'label' => [
            'label' => 'Checkbox label',
            'type' => 'text',
            'source' => true,
        ],
        'field_name' => [
            'label' => 'Checkbox name',
            'type' => 'text',
        ],
        'checkbox_align' => [
            'label' => 'Checkbox Alignment',
            'type' => 'select',
            'options' => [
                'Center' => 'center',
                'Top' => 'top',
            ],
        ],
        'field_help' => FieldFeedback::HELP_FIELD,
        'field_error' => FieldFeedback::ERROR_FIELD,
        'linebreak' => [
            'label' => 'Set to one line',
            'type' => 'checkbox',
            'text' => 'Set all checkboxes in one line.',
        ],
        'linebreak_gap' => [
            'label' => 'Line Gap modifiers',
            'description' => 'Set the size of the gap between the grid columns.',
            'type' => 'select',
            'options' => [
                'Small' => 'small',
                'Medium' => 'medium',
                'Default' => '',
                'Large' => 'large',
                'None' => 'collapse',
            ],
            'enable' => 'linebreak',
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
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.rf-checkbox</code><code>.el-element</code>, <code>.el-item</code>, <code>.el-title</code>, <code>.el-content</code>',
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
                        'checkboxes',
                    ],
                ],
                [
                    'title' => 'General',
                    'fields' => [
                        [
                            'label' => 'Checkbox',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'label',
                                'field_name',
                                'checkbox_align',
                                'linebreak',
                                'linebreak_gap',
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
