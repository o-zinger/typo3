<?php

declare(strict_types=1);

namespace Blueways\RemoteJobs\Command;

use Blueways\RemoteJobs\Service\JobImportService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Imports records from one or more XML sources using a field mapping from Configuration/Import/.
 */
#[AsCommand(
    name: 'jobs:import',
    description: 'Importiert Datensätze aus XML-Quellen anhand eines Feld-Mappings'
)]
final class ImportJobsCommand extends Command
{
    public function __construct(
        private readonly JobImportService $importService,
        private readonly ExtensionConfiguration $extensionConfiguration,
        private readonly CacheManager $cacheManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('source', 's', InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'URL, absoluter Pfad oder EXT:-Pfad der XML-Datei (mehrfach möglich). Standard: xmlSource aus der Extension-Konfiguration')
            ->addOption('mapping', 'm', InputOption::VALUE_REQUIRED, 'Mapping-Name aus Configuration/Import/ oder absoluter Pfad zu einer Mapping-Datei. Standard: mapping aus der Extension-Konfiguration')
            ->addOption('pid', 'p', InputOption::VALUE_REQUIRED, 'Ziel-Seite. Standard: storagePid aus der Extension-Konfiguration')
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Nur auslesen und anzeigen, nichts speichern');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $extConf = $this->extensionConfiguration->get('remote_jobs');
        $extConf = is_array($extConf) ? $extConf : [];

        $sources = array_values(array_filter((array)$input->getOption('source'), is_string(...)));
        if ($sources === []) {
            $sources = GeneralUtility::trimExplode(',', $this->stringValue($extConf['xmlSource'] ?? ''), true);
        }
        $mappingName = $this->stringValue($input->getOption('mapping') ?? $extConf['mapping'] ?? '') ?: 'publications';
        $pid = (int)$this->stringValue($input->getOption('pid') ?? $extConf['storagePid'] ?? 0);
        $dryRun = (bool)$input->getOption('dry-run');

        if ($sources === []) {
            $output->writeln('<error>Keine XML-Quelle angegeben (--source oder xmlSource in der Extension-Konfiguration).</error>');
            return Command::FAILURE;
        }
        if ($pid <= 0) {
            $output->writeln('<error>Keine Ziel-Seite angegeben (--pid oder storagePid in der Extension-Konfiguration).</error>');
            return Command::FAILURE;
        }

        try {
            $mapping = $this->importService->loadMapping($mappingName);
        } catch (\InvalidArgumentException $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        $changed = false;
        $failed = false;
        foreach ($sources as $source) {
            try {
                $records = $this->importService->buildRecords($this->importService->loadXml($source), $mapping);
            } catch (\RuntimeException $e) {
                $output->writeln('<error>' . $e->getMessage() . '</error>');
                $failed = true;
                continue;
            }

            if ($dryRun) {
                $output->writeln('<info>' . $source . ': ' . count($records) . ' Datensätze gefunden</info>');
                foreach ($records as $record) {
                    $output->writeln(json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');
                }
                continue;
            }

            if ($this->importService->import($records, $pid, $source)) {
                $changed = true;
                $output->writeln('<info>✓ ' . $source . ': ' . count($records) . ' Datensätze importiert</info>');
            } else {
                $output->writeln('<comment>– ' . $source . ': keine Änderungen</comment>');
            }
        }

        if ($changed) {
            $this->cacheManager->flushCachesInGroup('pages');
            $output->writeln('<info>✓ Seiten-Cache geleert</info>');
        }

        return $failed ? Command::FAILURE : Command::SUCCESS;
    }

    private function stringValue(mixed $value): string
    {
        return is_scalar($value) ? trim((string)$value) : '';
    }
}
