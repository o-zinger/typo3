<?php
defined('TYPO3') || die('Access denied.');


\TYPO3\CMS\Extbase\Utility\ExtensionUtility::registerPlugin(
    'RemoteJobs',
    'Jobs',
    'Job angebote anzeigen'
);
/*
call_user_func(
    function()
    {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addLLrefForTCAdescr('tx_remotejobs_domain_model_job', 'EXT:bw_ipb/Resources/Private/Language/locallang.xlf');
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::allowTableOnStandardPages('tx_remotejobs_domain_model_job');
    }
);
*/


