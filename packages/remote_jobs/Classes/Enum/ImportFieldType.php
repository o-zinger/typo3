<?php

declare(strict_types=1);

namespace Blueways\RemoteJobs\Enum;

/**
 * Value conversion applied to a mapped XML field before it is written to the database.
 */
enum ImportFieldType: string
{
    case String = 'string';
    case Html = 'html';
    case Date = 'date';
    case Int = 'int';
    case Float = 'float';

    public function convert(string $raw): string|int|float
    {
        $value = trim($raw);

        return match ($this) {
            self::String => $value,
            self::Html => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            self::Date => $value === '' ? 0 : max(0, (int)strtotime($value)),
            self::Int => (int)$value,
            self::Float => (float)$value,
        };
    }
}
