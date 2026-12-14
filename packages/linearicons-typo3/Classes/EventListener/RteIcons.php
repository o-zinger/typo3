<?php
declare(strict_types=1);

namespace KSU\LinearIconsTypo3\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\PathUtility;
use TYPO3\CMS\RteCKEditor\Form\Element\Event\AfterPrepareConfigurationForEditorEvent;

#[AsEventListener(identifier: 'san/rte-icons')]
final class RteIcons
{
    public function __invoke(AfterPrepareConfigurationForEditorEvent $event): void
    {
        $base = 'EXT:linearicons_typo3/Resources/Public/Images/Icons/';
        $files = glob(GeneralUtility::getFileAbsFileName($base) . '*.svg') ?: [];

        error_log('RteIcons: found ' . count($files) . ' files');

        $icons = [];
        foreach ($files as $file) {
            $name = basename($file, '.svg');
            $icons[$name] = PathUtility::getPublicResourceWebPath($base . $name . '.svg');
        }

        $config = $event->getConfiguration();
        $config['sanIcons'] = $icons;
        $event->setConfiguration($config);
    }
}