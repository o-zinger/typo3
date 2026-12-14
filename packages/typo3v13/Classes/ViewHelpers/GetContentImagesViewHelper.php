<?php

namespace KSU\Typo3v13\ViewHelpers;

use TYPO3\CMS\Core\Resource\FileReference;
use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetContentImagesViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('contentUid', 'int', 'UID of the tt_content record', false);
    }

    /**
     * Returns FAL images for tx_news or tt_content depending on provided arguments.
     *
     * @return FileReference[]
     */
    public function render(): array
    {
        $fileRepository = GeneralUtility::makeInstance(FileRepository::class);
        $images = [];

        // Optionally get images from Content Element
        if (!empty($this->arguments['contentUid'])) {

            $contentUid = (int)$this->arguments['contentUid'];

            $assets = $fileRepository->findByRelation('tt_content', 'assets', $contentUid);

            $image = $fileRepository->findByRelation('tt_content', 'image', $contentUid);

            $images = array_merge($assets, $image);
        }

        return $images;
    }
}
