<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

\defined('_JEXEC') or die;

return [
    'name' => 'rfpevious',
    'title' => 'RF Previous',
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
        'label' => 'Previous',
        'icon_align' => 'left',
        'icon' => 'chevron-double-left',
        'button_style' => 'default',
        'step_class' => '.rf-steps > .uk-container > div',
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
        'animation_step' => [
            'label' => 'Animation',
            'description' => 'Select the transformation origin for the Ken Burns animation.',
            'type' => 'select',
            'options' => [
                'None' => '',
                'Fade' => 'fade',
                'Scale Up' => 'scale-up',
                'Scale Down' => 'scale-down',
                'Shake' => 'shake',
                'Left' => 'slide-left',
                'Top' => 'slide-top',
                'Bottom' => 'slide-bottom',
                'Right' => 'slide-right',
                'Left Small' => 'slide-left-small',
                'Top Small' => 'slide-top-small',
                'Bottom Small' => 'slide-bottom-small',
                'Right Small' => 'slide-right-small',
                'Left Medium' => 'slide-left-medium',
                'Top Medium' => 'slide-top-medium',
                'Bottom Medium' => 'slide-bottom-medium',
                'Right Medium' => 'slide-right-medium',
            ],
        ],
        'step_class' => [
            'label' => 'Step CSS class',
            'type' => 'text',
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
                                'animation_step',
                            ],
                        ],
                        [
                            'label' => 'Classes',
                            'type' => 'grid',
                            'width' => '1-1',
                            'divider' => true,
                            'fields' => [
                                'step_class',
                            ],
                        ],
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
