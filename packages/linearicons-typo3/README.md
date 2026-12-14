# Linearicons for TYPO3 (`linearicons_typo3`)

Provides 1002 [Linearicons](https://linearicons.com/) icons for TYPO3:

- an **icon field** for pages and content elements, with a searchable icon
  picker in the backend form;
- an **icon button** with search for the CKEditor 5 rich text editor;
- the **CSS and icon font** to render the icons in the frontend.

## Compatibility

| linearicons_typo3 | TYPO3 | PHP  |
| ----------------- | ----- | ---- |
| 1.x               | 14    | 8.2+ |

## Installation

The package is not published on Packagist. It is installed as a local path
package from `packages/`:

```json
"repositories": [
    { "type": "path", "url": "packages/*", "options": { "symlink": true } }
]
```

```bash
ddev composer require ksu/linearicons-typo3:@dev
ddev exec vendor/bin/typo3 extension:setup -e linearicons_typo3
ddev exec vendor/bin/typo3 cache:flush
```

`extension:setup` adds the icon columns to `pages` and `tt_content`.

### Frontend CSS

Include the TypoScript in one of two ways:

- static template **"linearicons_typo3 icons für RTE, Backend und Frontend"**, or
- an import in the sitepackage's TypoScript setup:
  ```typoscript
  @import 'EXT:linearicons_typo3/Configuration/TypoScript/setup.typoscript'
  ```

This adds `linearicons.css` (icon fields) and `san-icon.css` (RTE icons) to
`page.includeCSS`.

## Icon Field (Pages and Content Elements)

The extension adds three fields to `pages` and `tt_content`:

| Field                   | Type   | Purpose                                                    |
| ----------------------- | ------ | ---------------------------------------------------------- |
| `useIconWizard`         | toggle | "Show icons in Grafik": switches between the two selectors |
| `san_icon`              | select | Icon selector with icon previews and a search field        |
| `san_icon_withoutIcons` | select | Plain drop-down without previews                           |

Only one of the two selectors is visible, depending on `useIconWizard`. On
save, both fields are kept in sync, so `san_icon` always holds the selected
icon.

The stored value is the CSS class of the icon, e.g. `linearicons-rocket`.

### Rendering

Content element (`{data}` is the `tt_content` record):

```html
<f:if condition="{data.san_icon}">
    <span class="linearicons {data.san_icon}" aria-hidden="true"></span>
</f:if>
```

Page: use the same markup with the variable that holds the page record in the
page template.

The icons are rendered by the icon font from `linearicons.css`.

### Backend Search

Above every icon selector with previews, a text field filters the icons by
name. The script `icon-search.js` is loaded in the backend automatically and
also covers fields that FormEngine adds later (new records, tabs, modals).

## Rich Text Editor (CKEditor 5)

The plugin adds a **"Linearicons"** button: a drop-down with all icons and a
search field. A selected icon is inserted inline and stored as

```html
<i class="san-icon san-icon--rocket"></i>
```

In the frontend it is rendered by `san-icon.css`. Older content with
`linearicons-<name>` classes is recognised as well.

### Using the Shipped Preset

The extension ships `Configuration/RTE/sanIcons.yaml`, a complete preset based
on the core defaults with the icon button added. Register it in
`ext_localconf.php` of the sitepackage:

```php
$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['sanIcons']
    = 'EXT:linearicons_typo3/Configuration/RTE/sanIcons.yaml';
```

and select it in page TSconfig:

```typoscript
RTE.default.preset = sanIcons
```

### Adding the Button to an Own Preset

Add the following to the preset of the sitepackage:

```yaml
editor:
  config:
    importModules:
      - { module: '@san/linearicons_typo3/icon-picker.js', exports: ['IconPicker'] }
    contentsCss:
      - 'EXT:linearicons_typo3/Resources/Public/Css/san-icon.css'
    toolbar:
      items:
        - iconPicker
```

The `toolbar.items` list replaces the inherited one. List all buttons the
editor needs, not only `iconPicker`.

## Adding an Icon

An icon has to be added in four places:

1. SVG file: `Resources/Public/Images/Icons/<name>.svg` (backend previews and
   RTE button).
2. `$names` in `Configuration/Icons.php` (registers the backend icon
   `san-<name>`).
3. `$names` in `Configuration/TCA/Overrides/pages.php` (select items for both
   tables).
4. Glyph and CSS classes: `.linearicons-<name>:before` in `linearicons.css`,
   `.san-icon--<name>:before` in `san-icon.css` and `backend-icons.css`
   (requires the glyph in the `Linearicons` font files).

Then run `ddev exec vendor/bin/typo3 cache:flush`.

## Files

| Path                                       | Contents                                          |
| ------------------------------------------ | ------------------------------------------------- |
| `Configuration/TCA/Overrides/pages.php`    | Icon list (select items), fields for `pages`      |
| `Configuration/TCA/Overrides/tt_content.php` | Fields for `tt_content`                         |
| `Configuration/Icons.php`                  | Backend icons `san-<name>`                        |
| `Configuration/RTE/sanIcons.yaml`          | Ready-to-use RTE preset                           |
| `Classes/EventListener/RteIcons.php`       | Passes the icon list to CKEditor                  |
| `Classes/EventListener/BackendJavaScript.php` | Loads the backend search                       |
| `Classes/Hooks/IconSyncHook.php`           | Syncs `san_icon` and `san_icon_withoutIcons`      |
| `Resources/Public/JavaScript/icon-picker.js` | CKEditor plugin                                 |
| `Resources/Public/JavaScript/icon-search.js` | Search field in the backend form                |
| `Resources/Public/Css/`                    | Icon font and CSS for frontend, RTE and backend   |
| `Resources/Public/Images/Icons/`           | SVG icons                                         |

## Known Issues

- In `Configuration/TCA/Overrides/pages.php`, the `addToAllTCAtypes()` calls
  lack the table name `'pages'`. The icon fields therefore do not appear in
  the page properties.
- `RteIcons` and `BackendJavaScript` write debug output to the PHP error log
  on every request.
- A test plugin "Linearicons" (template output `<h1>TEST</h1>`) is registered
  and visible in the content element wizard.

## License

The Linearicons icons and font are a third-party product. The free edition
(CC BY-SA 4.0) contains about 170 icons; this package ships 1002, which matches
the commercial **Linearicons Ultimate** set.
