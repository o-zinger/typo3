<?php
defined('TYPO3') || die();

call_user_func(function () {
    /**
     * Extension key
     */
    $extensionKey = 'typo3v13';

    /**

    /**
     * TypoScript Template
     */
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
        'typo3v13',
        'Configuration/TypoScript',
        'TYPO3 14 Test'
    );
});
