<?php

/**
 * Example import mapping for a single-language catalog feed (EXT:remote_jobs/jobs.xml).
 */

declare(strict_types=1);

defined('TYPO3') or die();

return [
    'recordPath' => 'book',
    'fields' => [
        'title' => 'title',
        'contact' => 'author',
        'meta_keywords' => 'genre',
        'meta_description' => '@id',
        'description' => 'description',
        'application_deadline' => ['path' => 'publish_date', 'type' => 'date'],
    ],
];
