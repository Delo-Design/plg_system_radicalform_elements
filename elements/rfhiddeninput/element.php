<?php

/**
 * RadicalForm Elements for YOOtheme Pro 5 - element configuration.
 */

\defined('_JEXEC') or die;

return [
    'name' => 'rfhiddeninput',
    'title' => 'RF hidden input',
    'group' => 'RadicalForm Elements',
    'icon' => '${url:images/icon.svg}',
    'iconSmall' => '${url:images/iconSmall.svg}',
    'element' => true,
    'width' => 500,
    'templates' => [
        'render' => __DIR__ . '/templates/template.php',
        'content' => __DIR__ . '/templates/content.php',
    ],
    'fields' => [
        'inputname' => [
            'label' => 'Input name',
            'type' => 'text',
        ],
        'inputvalue' => [
            'label' => 'Input value',
            'type' => 'text',
            'source' => true,
        ],
        'name' => '${builder.name}',
        'status' => '${builder.status}',
        'source' => '${builder.source}',
        'id' => '${builder.id}',
        'class' => '${builder.cls}',
        'attributes' => '${builder.attrs}',
        'css' => [
            'label' => 'CSS',
            'description' => 'Enter your own custom CSS. The following selectors will be prefixed automatically for this element: <code>.el-element</code>, <code>.rf-input</code>',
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
                        'inputname',
                        'inputvalue',
                    ],
                ],
                '${builder.advanced}',
            ],
        ],
    ],
];
