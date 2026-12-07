<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

\defined('_JEXEC') or die;

return [
    'name' => 'rfsubmit',
    'title' => 'RF Submit',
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
        'label' => 'Submit',
        'icon_align' => 'left',
        'button_style' => 'default',
        'js2' => true,
    ],
    'fields' => [
        'label' => [
            'label' => 'Label',
            'type' => 'text',
            'source' => true,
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
        'button_style' => [
            'label' => 'Style',
            'description' => 'Set the button style.',
            'type' => 'select',
            'options' => [
                'Default' => 'default',
                'Primary' => 'primary',
                'Secondary' => 'secondary',
                'Danger' => 'danger',
                'Text' => 'text',
                'Link' => '',
                'Link Muted' => 'link-muted',
                'Link Text' => 'link-text',
            ],
        ],
        'button_size' => [
            'label' => 'Size',
            'type' => 'select',
            'options' => [
                'Small' => 'small',
                'Default' => '',
                'Large' => 'large',
            ],
        ],
        'fullwidth' => [
            'type' => 'checkbox',
            'text' => 'Full width button',
        ],
        'js0' => [
            'type' => 'checkbox',
            'label' => 'Execute',
            'text' => 'Javascript #0',
        ],
        'js1' => [
            'type' => 'checkbox',
            'label' => 'Execute',
            'text' => 'Javascript #1',
        ],
        'js2' => [
            'type' => 'checkbox',
            'label' => 'Execute',
            'text' => 'Javascript #2 (Default)',
        ],
        'js3' => [
            'type' => 'checkbox',
            'label' => 'Execute',
            'text' => 'Javascript #3',
        ],
        'button_id' => [
            'label' => 'ID button',
            'description' => 'Create a unique identifier (ID) for the button.',
        ],
        'button_class' => [
            'label' => 'Class button',
            'description' => 'Specify one or more CSS classes for the button. You can add multiple classes separated by spaces.',
        ],
        'button_attributes' => [
            'label' => 'Attributes button',
            'description' => 'Define one or more attributes for the button. Separate the attribute name and value with the symbol <code>=</code> One attribute per line.',
            'type' => 'editor',
            'editor' => 'code',
            'attrs' => [
                'debounce' => 500,
            ],
        ],
        'margin_top' => '${builder.margin_top}',
        'margin_bottom' => '${builder.margin_bottom}',
        'maxwidth' => '${builder.maxwidth}',
        'maxwidth_breakpoint' => '${builder.maxwidth_breakpoint}',
        'block_align' => '${builder.block_align}',
        'block_align_breakpoint' => '${builder.block_align_breakpoint}',
        'block_align_fallback' => '${builder.block_align_fallback}',
        'text_align' => '${builder.text_align}',
        'text_align_breakpoint' => '${builder.text_align_breakpoint}',
        'text_align_fallback' => '${builder.text_align_fallback}',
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
                            'label' => 'Button',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'label',
                                'icon',
                                'icon_align',
                                'button_style',
                                'button_size',
                                'fullwidth',
                            ],
                        ],
                        [
                            'label' => 'Before submit',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'js0',
                            ],
                        ],
                        [
                            'label' => 'After submit',
                            'type' => 'group',
                            'divider' => true,
                            'fields' => [
                                'js1',
                                'js2',
                                'js3',
                            ],
                        ],
                        'button_id',
                        'button_class',
                        'button_attributes',
                        [
                            'label' => 'General',
                            'type' => 'group',
                            'fields' => [
                                'margin_top',
                                'margin_bottom',
                                'maxwidth',
                                'maxwidth_breakpoint',
                                'block_align',
                                'block_align_breakpoint',
                                'block_align_fallback',
                                'text_align',
                                'text_align_breakpoint',
                                'text_align_fallback',
                            ],
                        ],
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
