# typo3v13

TYPO3-Projekt (Composer-Installation) mit lokaler Entwicklung in DDEV.

## Stack

- TYPO3 14.3, PHP 8.3, MariaDB 10.11, nginx-fpm
- Erweiterungen: `georgringer/news`, `friendsoftypo3/content-blocks`, `typo3/cms-scheduler`
- Eigene Pakete unter `packages/`:
  - `typo3v13` – Sitepackage (`ksu/typo3v13`)
  - `linearicons-typo3` – Icon-Set (`ksu/linearicons-typo3`)
  - `remote_jobs` – Stellenangebote (`blueways/remote-jobs`)
- Site-Konfigurationen: `config/sites/main`, `config/sites/homepage`

## Einrichtung

```bash
ddev start
ddev composer install
ddev npm install
ddev launch /typo3
```

## Frontend-Build

```bash
ddev npm run start   # Entwicklung (webpack.config.js)
ddev npm run build   # Produktion (webpack.prod.js)
```

## Nützliche Befehle

```bash
ddev exec vendor/bin/typo3 cache:flush
ddev exec vendor/bin/typo3 extension:setup
ddev exec vendor/bin/typo3 lint:yaml config packages
```

## Hinweise

- `vendor/`, `public/` (außer `public/.htaccess`) und `var/` nicht bearbeiten.
- `.env` nie committen.
- Commits nach Conventional Commits, nicht direkt auf `main`.
- Coding-Standards: Agentur-Styleguide `~/bw-style` (siehe `AGENTS.md`).
