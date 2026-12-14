# Remote Jobs (`remote_jobs`)

Imports job offers from any XML source into the table
`tx_remotejobs_domain_model_job` and displays them in the frontend as a list and
detail view.

A mapping file defines which XML elements are written to which table columns.
New XML formats therefore need only a new mapping, not new code.

## Installation

1. Create the database schema:
   ```bash
   ddev exec vendor/bin/typo3 extension:setup -e remote_jobs
   ```
2. Include the static TypoScript **"Remote Jobsangebote"** in the template.
3. Add the **"Jobs"** plugin to the target page.
4. Set the extension configuration (see below) and run the first import.

## Configuration

**Admin Tools → Settings → Extension Configuration → `remote_jobs`**

| Setting      | Meaning                                                                               | Default         |
| ------------ | ------------------------------------------------------------------------------------- | --------------- |
| `xmlSource`  | XML source(s): URL, absolute path or `EXT:` path. Separate multiple sources by comma. | mhm.jobs feed   |
| `mapping`    | Name of a file in `Configuration/Import/` (without `.php`) or an absolute path        | `publications`  |
| `storagePid` | Page the imported records are stored on                                               | `1`             |

> **Important:** `storagePid` must match `plugin.tx_remotejobs.persistence.storagePid`
> in `Configuration/TypoScript/setup.typoscript`, otherwise the plugin does not
> find the imported records.

## Import

```bash
# Everything from the extension configuration
ddev exec vendor/bin/typo3 jobs:import

# Sources, mapping and page given explicitly
ddev exec vendor/bin/typo3 jobs:import -s https://example.org/a.xml -s https://example.org/b.xml -m publications -p 3

# Only check what is read – nothing is saved
ddev exec vendor/bin/typo3 jobs:import -m books -s EXT:remote_jobs/jobs.xml --dry-run
```

| Option            | Meaning                                                  |
| ----------------- | -------------------------------------------------------- |
| `-s`, `--source`  | XML source; may be repeated. Overrides `xmlSource`.      |
| `-m`, `--mapping` | Mapping name or path. Overrides `mapping`.               |
| `-p`, `--pid`     | Target page. Overrides `storagePid`.                     |
| `--dry-run`       | Print the parsed records as JSON, write nothing to the DB |

For a regular import, set the command up in the **Scheduler** ("Execute console
commands" → `jobs:import`) or as a cron job.

### Behaviour

- Each source is imported on its own. A repeated import replaces **only the
  records of the same page and the same source** (column `import_source`).
  Other sources and manually created records stay untouched.
- If the data is unchanged, nothing is written and the cache is kept. On
  changes, the `pages` cache group is flushed.
- Replacement runs in a transaction: if writing fails, the old records are
  kept.
- A source that is unreachable or not valid XML is skipped; the remaining
  sources are still imported. The command then exits with code `1`.
- If a source contains no records, the records of that source are removed.

## Mappings

Mapping files live in `Configuration/Import/` and return an array:

```php
<?php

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
        'description' => ['path' => 'description', 'type' => 'html'],
        'application_deadline' => ['path' => 'application_deadline', 'type' => 'date'],
    ],
];
```

| Key          | Required | Meaning                                                                                                                          |
| ------------ | -------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `recordPath` | yes      | XPath to the record elements, relative to the root element (e.g. `publication`, `items/item`)                                    |
| `languages`  | no       | XML language tag ⇒ `sys_language_uid`. Must contain `0`. Omit for single-language sources.                                      |
| `fields`     | yes      | Table column ⇒ XPath relative to the record, or `['path' => …, 'type' => …]`. Attributes via `@name`, nested elements via `a/b`. |

### Field Types

| Type     | Result                                          |
| -------- | ----------------------------------------------- |
| `string` | Text without leading/trailing whitespace        |
| `html`   | Like `string`, with HTML entities decoded       |
| `date`   | Unix timestamp (anything `strtotime()` accepts) |
| `int`    | Integer                                         |
| `float`  | Decimal number                                  |

Without a type, `string` applies.

### Multiple Languages

One record is created per language in `languages`; translations are linked to
the default-language record via `l10n_parent`.

- If a field element has a child element named after the language tag
  (`<title><de>…</de><en>…</en></title>`), that child's value is used.
- Otherwise the element's own value applies to all languages (e.g.
  `publication_link`).

### Adding a New XML Format

1. Inspect the source's structure and create a file
   `Configuration/Import/<name>.php`.
2. Check the result without saving:
   ```bash
   ddev exec vendor/bin/typo3 jobs:import -m <name> -s <url> --dry-run
   ```
3. Run the import, or set `mapping`/`xmlSource` in the extension configuration.

Only columns that exist in the table can be filled; unknown columns cause an
error. The columns `uid`, `pid`, `sys_language_uid`, `l10n_parent`,
`import_source`, `tstamp` and `crdate` are set by the importer itself. For new
fields, add the column to `ext_tables.sql` and the TCA, then run
`extension:setup`.

### Bundled Mappings

| Name           | Source                                                       |
| -------------- | ------------------------------------------------------------ |
| `publications` | mhm.jobs feed (`<publication>`, fields with `<de>`/`<en>`)   |
| `books`        | Example of a single-language source: `EXT:remote_jobs/jobs.xml` |

## Files

| Path                                    | Contents                                         |
| --------------------------------------- | ------------------------------------------------ |
| `Classes/Command/ImportJobsCommand.php` | Console command `jobs:import`                    |
| `Classes/Service/JobImportService.php`  | Loading XML and mapping, conversion, saving      |
| `Classes/Enum/ImportFieldType.php`      | Field types and their conversion                 |
| `Configuration/Import/`                 | Mappings                                         |
| `Classes/Controller/JobController.php`  | Frontend plugin: list and detail                 |
