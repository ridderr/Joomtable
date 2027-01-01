# Joomtable

Joomtable displays administrator-defined SQL query results as responsive, sortable tables in Joomla articles. A component manages table definitions; a content plugin renders them using a shortcode.

## Features

- Display a saved table with `{joomtable your-alias}` in an article.
- Configure column headings and types (`auto`, `text`, `number`, `date`).
- Click-to-sort columns and centrally configurable table CSS.
- Optional CSV and Excel (`.xlsx`) downloads for **Super Users**.
- Joomla table-prefix (`#__`) support.
- Only Super Users can create, edit or delete query definitions.

## Requirements and compatibility

Developed and tested on Joomla 6, PHP 8.4 and MariaDB. The package declares Joomla 5/6 as target platforms, but Joomla 5 has not been independently tested. XLSX downloads require PHP `ZipArchive`.

## Installation and upgrade

1. Back up your site and database before upgrading.
2. Download `pkg_joomtable_1.0.14.zip` from the [GitHub Releases](https://github.com/ridderr/Joomtable/releases) page. Do not use GitHub's automatic source ZIP.
3. Install through **System > Install > Extensions**.
4. Enable the **Content - Joomtable** plugin.
5. Open **Components > Joomtable** and save a query with a unique alias.
6. Add `{joomtable your-alias}` to a Joomla article.

Example query:

```sql
SELECT id, title FROM #__content WHERE state = 1 ORDER BY id DESC
```

Example column configuration:

```text
ID;number
Article title;text
```

## Access and data

Joomla article access determines who can view a rendered table. A Super User chooses which columns and rows a saved query exposes. Only trusted Super Users should maintain queries, and sensitive data should not be selected for articles accessible to unintended readers. The SQL validation accepts single SELECT statements but is not a database privilege sandbox.

Exports, when enabled, are restricted to Super Users. CSV is UTF-8 and semicolon-delimited; XLSX preserves text identifiers such as values with leading zeros.

## Updates and development

The package includes a Joomla update-server definition. Release ZIP assets and `docs/updates.xml` must be published together for automatic updates. Run `python3 build.py` to create the package in `dist/`; the script validates the manifests and records/verifies its SHA-256 checksum.

Source layout: `com_joomtable/` (component), `plg_content_joomtable/` (content plugin), `pkg_joomtable.xml` (package manifest).

## License

Copyright (C) 2026-2027 Ruud de Ridder. Licensed under GNU GPL version 2 or later (`GPL-2.0-or-later`). See [LICENSE](LICENSE).
