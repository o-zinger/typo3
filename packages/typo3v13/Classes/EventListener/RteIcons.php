<?php
declare(strict_types=1);

namespace KSU\Typo3v13\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\PathUtility;
use TYPO3\CMS\RteCKEditor\Form\Element\Event\AfterPrepareConfigurationForEditorEvent;

#[AsEventListener(identifier: 'san/rte-icons')]
final class RteIcons
{
    public function __invoke(AfterPrepareConfigurationForEditorEvent $event): void
    {
        $base = 'EXT:typo3v13/Resources/Public/Images/Icons/';
        $icons = [];
        foreach (glob(GeneralUtility::getFileAbsFileName($base) . '*.svg') ?: [] as $file) {
            $name = basename($file, '.svg');
            $icons[$name] = PathUtility::getPublicResourceWebPath($base . $name . '.svg');
        }

        $config = $event->getConfiguration();
        $config['sanIcons'] = $icons;
        $event->setConfiguration($config);
    }
}