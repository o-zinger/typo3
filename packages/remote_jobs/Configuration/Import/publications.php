<?php

/**
 * Import mapping for the mhm.jobs publications feed (<publication> records, fields per language as <de>/<en>).
 *
 * recordPath: XPath to the record elements, relative to the XML root.
 * languages:  language child tag => sys_language_uid; must contain 0. Omit for single-language feeds.
 * fields:     table column => XPath relative to the record, or ['path' => …, 'type' => string|html|date|int|float].
 */

declare(strict_types=1);

defined('TYPO3') or die();

return [
    'recordPath' => 'publication',
    'languages' => [
        'de' => 0,
        'en' => 1,
    ],
    'fields' => [
        'title' => 'title',
        'contact' => 'contact',
        'contact_phone' => 'contact_phone',
        'meta_description' => 'meta_description',
        'meta_keywords' => 'meta_keywords',
        'description' => ['path' => 'description', 'type' => 'html'],
        'publication_link' => 'publication_link',
        'application_deadline' => ['path' => 'application_deadline', 'type' => 'date'],
    ],
];
