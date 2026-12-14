<?php
defined('TYPO3') || die();



use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;


ExtensionManagementUtility::addStaticFile(
    'remote_jobs',
    'Configuration/TypoScript/',
    'Remote Jobsangebote '
);
