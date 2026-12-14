<?php
defined('TYPO3') || die('Access denied.');

use TYPO3\CMS\Core\Imaging\IconRegistry;
use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;


\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'RemoteJobs',
    'Jobs',
    'Job angebote anzeigen'
);


\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'RemoteJobs',
    'Jobs',
    array(
        Blueways\RemoteJobs\Controller\JobController::class => 'list, detail',

    ),
    // non-cacheable actions
    array(
        Blueways\RemoteJobs\Controller\JobController::class => '',

    )
);

