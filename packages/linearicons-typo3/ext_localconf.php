<?php

defined('TYPO3') || die();


$GLOBALS['TYPO3_CONF_VARS']['BE']['stylesheets']['linearicons_typo3'] =
    'EXT:linearicons_typo3/Resources/Public/Css/backend-icons.css';

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'linearicons_typo3',
    'linearicons',
    'linearicons'
);


\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'linearicons_typo3',
    'linearicons',
    array(
        KSU\LinearIconsTypo3\Controller\LineariconsController::class => 'default',

    ),
    // non-cacheable actions
    array(
        KSU\LinearIconsTypo3\Controller\LineariconsController::class => 'default',

    )
);

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass'][]
    = \KSU\LinearIconsTypo3\Hooks\IconSyncHook::class;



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