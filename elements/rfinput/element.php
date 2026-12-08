<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

use RadicalFormElements\FieldFeedback;

\defined('_JEXEC') or die;

return [
    'name' => 'rfinput',
    'title' => 'RF Input',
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
            'label' => 'Label',
            'type' => 'text',
            'source' => true,
        ],
        'input_type' => [
            'label' => 'Type',
            'type' => 'select',
            'default' => 'text',
            'options' => [
                'Text' => 'text',
                'Email' => 'email',
                'Phone' => 'tel',
                'Password' => 'password',
                'Date' => 'date',
            ],
        ],
        'input_placeholder' => [
            'label' => 'Placeholder',
            'type' => 'text',
            'source' => true,
        ],
        'field_help' => FieldFeedback::HELP_FIELD,
        'field_error' => FieldFeedback::ERROR_FIELD,
        'field_name' => [
            'label' => 'Field name',
            'type' => 'text',
        ],
        'field_id' => [
            'label' => 'Field ID',
            'type' => 'text',
        ],
        'input_required' => [
            'label' => 'Required',
            'type' => 'checkbox',
            'text' => 'Set as required',
        ],
        'icon' => [
            'label' => 'Icon',
            'description' => 'Pick an optional icon.',
            'type' => 'icon',
            'source' => true,
        ],
        'icon_align' => [
            'label' => 'Icon Alignment',
            'description' => 'Choose the icon position.',
            'type' => 'select',
            'options' => [
                'Left' => 'left',
                'Right' => 'right',
            ],
            'enable' => 'icon',
        ],
        'input_size' => [
            'label' => 'Size',
            'type' => 'select',
            'options' => [
                'Small' => 'small',
                'Default' => '',
                'Large' => 'large',
            ],
        ],
        'input_css' => [
            'label' => 'Css classes for input',
            'type' => 'text',
        ],
        'input_pattern' => [
            'label' => 'Pattern',
            'type' => 'text',
        ],
        'attrs' => '${builder.attrs}',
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
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.rf-input</code>, <code>.rf-label</code>',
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
                            'label' => 'Input',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'label',
                                'input_type',
                                'input_placeholder',
                                'field_name',
                                'field_id',
                                'input_required',
                                'field_help',
                                'field_error',
                                'icon',
                                'icon_align',
                                'input_size',
                                'input_css',
                                'input_pattern',
                            ],
                        ],
                        [
                            'label' => 'Attributes for input',
                            'type' => 'grid',
                            'width' => '1-1',
                            'divider' => true,
                            'fields' => [
                                'attrs',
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
