<?php
defined('TYPO3') || die();

call_user_func(function () {
    /**
     * Extension key
     */
    $extensionKey = 'linearicons_typo3';

    /**

    /**
     * TypoScript Template
     */
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
        'linearicons_typo3',
        'Configuration/TypoScript',
        'linearicons_typo3 icons für RTE, Backend und Frontend'
    );
});
