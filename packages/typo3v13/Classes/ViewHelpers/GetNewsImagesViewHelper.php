<?php

declare(strict_types=1);

namespace KSU\Typo3v13\ViewHelpers;

use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetNewsImagesViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('newsUid', 'int', 'UID of the news record', true);
    }

    public function render(): array
    {
        $newsUid = $this->arguments['newsUid'];
        $fileRepository = GeneralUtility::makeInstance(FileRepository::class);

        return $fileRepository->findByRelation(
            'tx_news_domain_model_news',
            'fal_media',
            $newsUid
        );
    }
}
