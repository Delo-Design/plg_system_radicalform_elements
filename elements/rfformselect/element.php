<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

use RadicalFormElements\FieldFeedback;

\defined('_JEXEC') or die;

return [
    'name' => 'rfformselect',
    'title' => 'RF Select',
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
    ],
    'fields' => [
        'select' => [
            'label' => 'Select',
            'type' => 'content-items',
            'title' => 'label',
            'item' => 'rfformselect_item',
        ],
        'label' => [
            'label' => 'Select label',
            'type' => 'text',
            'source' => true,
        ],
        'field_name' => [
            'label' => 'Select name',
            'type' => 'text',
        ],
        'multiple' => [
            'label' => 'Multiple selection',
            'type' => 'checkbox',
            'text' => 'Allow multiple selection',
        ],
        'control_size' => [
            'label' => 'Size',
            'type' => 'select',
            'options' => [
                'Small' => 'uk-form-small',
                'Default' => '',
                'Large' => 'uk-form-large',
            ],
        ],
        'select_required' => [
            'label' => 'Required',
            'type' => 'checkbox',
            'text' => 'Set as required',
        ],
        'field_help' => FieldFeedback::HELP_FIELD,
        'field_error' => FieldFeedback::ERROR_FIELD,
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
                        'select',
                    ],
                ],
                [
                    'title' => 'General',
                    'fields' => [
                        [
                            'label' => 'Select',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'label',
                                'field_name',
                                'multiple',
                                'control_size',
                                'select_required',
                                'field_help',
                                'field_error',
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
