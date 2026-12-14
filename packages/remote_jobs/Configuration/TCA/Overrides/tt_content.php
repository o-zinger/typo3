<?php

defined('TYPO3') or die();

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

 ExtensionUtility::registerPlugin(
    'RemoteJobs',
    'Jobs',
    'import Job Remote von',
    'extension-content-element',
    'plugins',
    'Plugin description',
    'FILE:EXT:remote_jobs/Configuration/FlexForms/remote_jobs.xml',
);
