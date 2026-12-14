<?php

declare(strict_types=1);

namespace Blueways\RemoteJobs\Service;

use Blueways\RemoteJobs\Enum\ImportFieldType;
use GuzzleHttp\Exception\GuzzleException;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Imports records from arbitrary XML sources into the job table, driven by a mapping file
 * (Configuration/Import/<name>.php) that assigns XML paths to table columns.
 *
 * @phpstan-type Field array{path: string, type: ImportFieldType}
 * @phpstan-type Mapping array{recordPath: string, languages: array<string, int>, fields: array<string, Field>}
 * @phpstan-type Row array<string, string|int|float>
 * @phpstan-type Record array<int, Row>
 */
final readonly class JobImportService
{
    public const TABLE = 'tx_remotejobs_domain_model_job';

    private const RESERVED_COLUMNS = [
        'uid', 'pid', 'tstamp', 'crdate', 'deleted',
        'sys_language_uid', 'l10n_parent', 'l10n_diffsource', 'l10n_state', 'import_source',
    ];

    public function __construct(
        private ConnectionPool $connectionPool,
        private RequestFactory $requestFactory,
    ) {}

    /**
     * Accepts a mapping name from Configuration/Import/ or an absolute path to a mapping file.
     *
     * @return Mapping
     * @throws \InvalidArgumentException
     */
    public function loadMapping(string $nameOrPath): array
    {
        $file = preg_match('/^[A-Za-z0-9_-]+$/', $nameOrPath) === 1
            ? GeneralUtility::getFileAbsFileName('EXT:remote_jobs/Configuration/Import/' . $nameOrPath . '.php')
            : $nameOrPath;

        if ($file === '' || !is_file($file)) {
            throw new \InvalidArgumentException('Mapping "' . $nameOrPath . '" not found', 1764230400);
        }

        $config = require $file;
        if (!is_array($config) || !is_string($config['recordPath'] ?? null) || !is_array($config['fields'] ?? null)) {
            throw new \InvalidArgumentException('Mapping "' . $file . '" needs "recordPath" and "fields"', 1764230401);
        }

        return [
            'recordPath' => $config['recordPath'],
            'languages' => $this->normalizeLanguages($config['languages'] ?? []),
            'fields' => $this->normalizeFields($config['fields']),
        ];
    }

    /**
     * Accepts an http(s) URL, an absolute path or an EXT: path.
     *
     * @throws \RuntimeException
     */
    public function loadXml(string $source): \SimpleXMLElement
    {
        $content = preg_match('#^https?://#i', $source) === 1
            ? $this->fetchUrl($source)
            : $this->readFile($source);

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($content, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        $errors = libxml_get_errors();
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if ($xml === false) {
            $message = isset($errors[0]) ? trim($errors[0]->message) : 'unknown error';
            throw new \RuntimeException('Invalid XML in "' . $source . '": ' . $message, 1764230402);
        }

        return $xml;
    }

    /**
     * Turns every node matching the record path into one row per configured language.
     * A field element containing a child named after a language tag (e.g. <title><de>…</de></title>)
     * yields that child's value; any other element yields its own value for every language.
     *
     * @param Mapping $mapping
     * @return list<Record>
     */
    public function buildRecords(\SimpleXMLElement $xml, array $mapping): array
    {
        $languages = $mapping['languages'] !== [] ? $mapping['languages'] : ['' => 0];
        $records = [];

        foreach ($xml->xpath($mapping['recordPath']) ?: [] as $node) {
            $record = [];
            foreach ($mapping['fields'] as $column => $field) {
                $element = ($node->xpath($field['path']) ?: [])[0] ?? null;
                foreach ($languages as $tag => $languageUid) {
                    $raw = '';
                    if ($element !== null) {
                        $raw = $tag !== '' && isset($element->{$tag}) ? (string)$element->{$tag} : (string)$element;
                    }
                    $record[$languageUid][$column] = $field['type']->convert($raw);
                }
            }
            ksort($record);
            $records[] = $record;
        }

        return $records;
    }

    /**
     * Replaces all rows of the given page and source. Nothing is written when the data is unchanged.
     *
     * @param list<Record> $records
     * @return bool Whether the stored data changed
     */
    public function import(array $records, int $pid, string $source): bool
    {
        $connection = $this->connectionPool->getConnectionForTable(self::TABLE);

        if ($this->fetchExisting($pid, $source, $records) === $this->flatten($records)) {
            return false;
        }

        $connection->transactional(function (Connection $connection) use ($records, $pid, $source): void {
            $connection->delete(self::TABLE, ['pid' => $pid, 'import_source' => $source]);

            $now = time();
            foreach ($records as $record) {
                $parentUid = 0;
                foreach ($record as $languageUid => $row) {
                    $connection->insert(self::TABLE, $row + [
                        'pid' => $pid,
                        'import_source' => $source,
                        'sys_language_uid' => $languageUid,
                        'l10n_parent' => $languageUid === 0 ? 0 : $parentUid,
                        'tstamp' => $now,
                        'crdate' => $now,
                    ]);
                    if ($languageUid === 0) {
                        $parentUid = (int)$connection->lastInsertId();
                    }
                }
            }
        });

        return true;
    }

    /**
     * @param list<Record> $records
     * @return list<array<string, string>>
     */
    private function fetchExisting(int $pid, string $source, array $records): array
    {
        $firstRecord = $records[0] ?? [];
        $firstRow = reset($firstRecord) ?: [];
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable(self::TABLE);
        $queryBuilder->getRestrictions()->removeAll()->add(GeneralUtility::makeInstance(DeletedRestriction::class));

        $rows = $queryBuilder
            ->select('sys_language_uid', ...array_keys($firstRow))
            ->from(self::TABLE)
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pid, Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('import_source', $queryBuilder->createNamedParameter($source)),
            )
            ->orderBy('uid')
            ->executeQuery()
            ->fetchAllAssociative();

        return array_map($this->stringify(...), $rows);
    }

    /**
     * @param list<Record> $records
     * @return list<array<string, string>>
     */
    private function flatten(array $records): array
    {
        $rows = [];
        foreach ($records as $record) {
            foreach ($record as $languageUid => $row) {
                $rows[] = $this->stringify(['sys_language_uid' => $languageUid] + $row);
            }
        }

        return $rows;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, string>
     */
    private function stringify(array $row): array
    {
        return array_map(static fn(mixed $value): string => is_scalar($value) ? (string)$value : '', $row);
    }

    /**
     * @return array<string, int>
     */
    private function normalizeLanguages(mixed $languages): array
    {
        if (!is_array($languages)) {
            throw new \InvalidArgumentException('Mapping "languages" must be an array', 1764230403);
        }

        $result = [];
        foreach ($languages as $tag => $languageUid) {
            if (!is_string($tag) || !is_int($languageUid) || $languageUid < 0) {
                throw new \InvalidArgumentException('Mapping "languages" must map XML tags to language uids', 1764230404);
            }
            $result[$tag] = $languageUid;
        }

        if ($result !== [] && !in_array(0, $result, true)) {
            throw new \InvalidArgumentException('Mapping "languages" must contain the default language 0', 1764230405);
        }

        return $result;
    }

    /**
     * @param array<mixed> $fields
     * @return array<string, Field>
     */
    private function normalizeFields(array $fields): array
    {
        $tableColumns = array_map(
            strtolower(...),
            array_keys($this->connectionPool->getConnectionForTable(self::TABLE)->createSchemaManager()->listTableColumns(self::TABLE))
        );

        $result = [];
        foreach ($fields as $column => $definition) {
            if (!is_string($column) || !in_array(strtolower($column), $tableColumns, true)) {
                throw new \InvalidArgumentException('Unknown column "' . $column . '" in mapping', 1764230406);
            }
            if (in_array($column, self::RESERVED_COLUMNS, true)) {
                throw new \InvalidArgumentException('Column "' . $column . '" is set by the importer', 1764230407);
            }

            $definition = is_string($definition) ? ['path' => $definition] : $definition;
            if (!is_array($definition) || !is_string($definition['path'] ?? null)) {
                throw new \InvalidArgumentException('Field "' . $column . '" needs a "path"', 1764230408);
            }

            $type = ImportFieldType::tryFrom(is_string($definition['type'] ?? null) ? $definition['type'] : 'string');
            if ($type === null) {
                throw new \InvalidArgumentException('Field "' . $column . '" has an unknown type', 1764230409);
            }

            $result[$column] = ['path' => $definition['path'], 'type' => $type];
        }

        if ($result === []) {
            throw new \InvalidArgumentException('Mapping "fields" must not be empty', 1764230410);
        }

        return $result;
    }

    private function fetchUrl(string $url): string
    {
        try {
            $response = $this->requestFactory->request($url);
        } catch (GuzzleException $e) {
            throw new \RuntimeException('Could not load "' . $url . '": ' . $e->getMessage(), 1764230411, $e);
        }

        return (string)$response->getBody();
    }

    private function readFile(string $path): string
    {
        $file = str_starts_with($path, 'EXT:') ? GeneralUtility::getFileAbsFileName($path) : $path;
        $content = $file !== '' && is_file($file) ? file_get_contents($file) : false;
        if ($content === false || $content === '') {
            throw new \RuntimeException('Could not read "' . $path . '"', 1764230412);
        }

        return $content;
    }
}
