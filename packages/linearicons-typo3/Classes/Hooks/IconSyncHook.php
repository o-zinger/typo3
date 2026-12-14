<?php

declare(strict_types=1);

namespace KSU\LinearIconsTypo3\Hooks;

use TYPO3\CMS\Core\DataHandling\DataHandler;

final class IconSyncHook
{
    public function processDatamap_postProcessFieldArray(
        string $status,
        string $table,
        string|int $id,
        array &$fieldArray,
        DataHandler $dataHandler
    ): void {
        if (!in_array($table, ['pages', 'tt_content'], true)) {
            return;
        }

        if (array_key_exists('san_icon', $fieldArray)) {
            $fieldArray['san_icon_withoutIcons'] = $fieldArray['san_icon'];
        } elseif (array_key_exists('san_icon_withoutIcons', $fieldArray)) {
            $fieldArray['san_icon'] = $fieldArray['san_icon_withoutIcons'];
        }
    }
}