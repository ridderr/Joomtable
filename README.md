# Joomtable

A Joomla 6 extension package that displays administrator-defined SQL query results as sortable, responsive tables inside Joomla articles.

## Features

- Display a saved query with `{joomtable your-alias}` in an article.
- Configurable column headings and column types (`auto`, `text`, `number`, `date`).
- Click-to-sort tables with configurable central CSS.
- Optional CSV and Excel (`.xlsx`) downloads restricted to Super Users.
- Joomla database table prefix (`#__`) support.
- Only Super Users can manage SQL queries.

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

When downloads are enabled, a User can download CSV or XLSX. CSV is semicolon-delimited and UTF-8 encoded. Excel export can preserve leading zeros in text identifiers. XLSX requires the PHP ZipArchive extension.

## Repository layout

- `com_joomtable/` Joomla component source
- `plg_content_joomtable/` Joomla content plugin source
- `pkg_joomtable.xml` package manifest

## Compatibility

Developed and tested with Joomla 6, PHP 8.4, and MariaDB in a Docker test environment. In production on a public site of the developer.

## License

Intended license: **GNU GPL version 2 or later (GPL-2.0-or-later)**.

