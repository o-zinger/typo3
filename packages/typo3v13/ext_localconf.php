<?php

defined('TYPO3') || die();

$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['myDefault'] = 'EXT:typo3v13/Configuration/RTE/myDefault.yaml';

$GLOBALS['TYPO3_CONF_VARS']['BE']['stylesheets']['typo3v13'] =
    'EXT:typo3v13/Resources/Public/Css/backend-icons.css';

// TEST san_icon
/*
(function () {
    $iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(
        \TYPO3\CMS\Core\Imaging\IconRegistry::class
    );

    $iconNames = [
        'cube',
        'chart',
        'layers',
        'pulse',
        'refund',
        'timer',
        'euro',
        'settings',
        'group',
        'pencil',
        'shredder',
        'communication-crossed',
        'puzzle',
        'diamond4',
        'focus',
        'shield-check',
        'self-timer',
        'factory',
        'repeat',
        'printer',
        'checkmark-circle',
        'lamp',
        'wector',
        '3d-rotate',
        'rocket',
        'apartment',
        'unlink',
        'gift',
    ];

    foreach ($iconNames as $iconName) {
        $iconRegistry->registerIcon(
            'san-' . $iconName,
            \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
            ['source' => 'EXT:typo3v13/Resources/Public/Images/Icons/' . $iconName . '.svg']
        );
    }

})();

*/