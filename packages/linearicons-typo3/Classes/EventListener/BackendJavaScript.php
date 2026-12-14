<?php
declare(strict_types=1);

namespace KSU\LinearIconsTypo3\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Page\Event\BeforeJavaScriptsRenderingEvent;

#[AsEventListener(identifier: 'san/backend-icon-search')]
final class BackendJavaScript
{
    public function __invoke(BeforeJavaScriptsRenderingEvent $event): void
    {
        error_log('BackendJavaScript listener fired!');
        $event->getAssetCollector()->addJavaScriptModule('@san/linearicons_typo3/icon-search.js');
    }

}