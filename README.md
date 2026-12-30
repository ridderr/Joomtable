# Joomtable

A Joomla 6 extension package that displays administrator-defined SQL query results as sortable, responsive tables inside Joomla articles.

> **Status:** v1.0.10 release candidate. Tested in a Joomla 6 Docker environment, but not yet independently audited or broadly compatibility-tested.

## Features

- Display a saved query with `{joomtable your-alias}` in an article.
- Configurable column headings and column types (`auto`, `text`, `number`, `date`).
- Click-to-sort tables with configurable central CSS.
- Optional CSV and Excel (`.xlsx`) downloads restricted to Super Users.
- Joomla database table prefix (`#__`) support.
- Only Super Users can manage SQL queries. Visitors cannot submit SQL through the shortcode.

## Installation

1. Back up the Joomla database and site before upgrading.
2. Download the **package ZIP** from the GitHub Releases page (not GitHub's automatic source ZIP).
3. Install it using Joomla's extension installer.
4. Enable the **Content - Joomtable** plugin.
5. In Components → Joomtable, save a query with a unique alias.
6. Place `{joomtable your-alias}` in an article.

Example SQL:

```sql
SELECT id, title
FROM #__content
WHERE state = 1
ORDER BY id DESC
```

Example column settings:

```text
ID;number
Article title;text
```

## Exports

When downloads are enabled, a Super User can download CSV or XLSX. CSV is semicolon-delimited and UTF-8 encoded. Excel export can preserve leading zeros in text identifiers. XLSX requires the PHP ZipArchive extension.

## Security notes

Only trusted administrators should be granted Super User permissions. A saved query may expose sensitive information to article readers, even when the article's permissions are set incorrectly. Avoid storing secrets or credentials in SQL. The SQL validation is not a database privilege sandbox. Consider using a database account with minimal permissions.

## Repository layout

- `com_joomtable/` Joomla component source
- `plg_content_joomtable/` Joomla content plugin source
- `pkg_joomtable.xml` package manifest

## Compatibility

Developed and tested with Joomla 6, PHP 8.4, and MariaDB in a Docker test environment. Broader versions and hosting platforms have not been verified.

## License

Intended license: **GNU GPL version 2 or later (GPL-2.0-or-later)**. Add the official GPL-2.0 license text in `LICENSE` and update the extension manifests before publishing a stable release.


## License

Copyright (c) 2026 Ruud de Ridder. Licensed under GNU GPL version 2 or (at your option) any later version (GPL-2.0-or-later). See LICENSE in the repository.
