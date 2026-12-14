<?php

defined('TYPO3') or die();

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

ExtensionUtility::registerPlugin(
    'linearicons_typo3',
    'linearicons',
    'Linearicons',
    'linearicons_typo3-icons-extension',
    'plugins',
    'linearicons_typo3 - extension that provides a searchable set of SVG icons',
);



$fields = [
    'useIconWizard' =>  [
        'label' => 'Show icons in Grafik',
        'onChange' => 'reload',
        'config' => [
            'type' => 'check',
            'renderType' => 'checkboxToggle',
        ],
    ],

    'san_icon_withoutIcons' => [
        'label' => 'Icon',
        'displayCond' => 'FIELD:useIconWizard:REQ:false',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => $GLOBALS['TCA']['tt_content']['san_custom_icons'] ?? '',
            'fieldWizard' => [
                'selectIcons' => [
                    'disabled' => true,
                ],
            ],
            'default' => ''
        ]
    ],
    'san_icon' => [
        'label' => 'Linearicons',
        'displayCond' => 'FIELD:useIconWizard:REQ:true',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => $GLOBALS['TCA']['tt_content']['san_custom_icons'] ?? '',
            'fieldWizard' => [
                'selectIcons' => [
                    'disabled' => false,
                ],
            ],
            'default' => ''
        ]
    ]
];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tt_content', $fields);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    'useIconWizard',
    '',
    ''
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    'san_icon',
    '',
    'after:useIconWizard'

);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    'san_icon_withoutIcons',
    '',
    'after:san_icon'
);
