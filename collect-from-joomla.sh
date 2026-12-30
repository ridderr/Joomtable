#!/usr/bin/env bash
# Joomtable collector: dry-run by default; --apply copies installed files to Git source.
set -euo pipefail
MODE=dry-run
ROOT="$HOME/lch-J6/html"
for arg in "$@"; do
  case "$arg" in
    --apply) MODE=apply ;;
    --dry-run) MODE=dry-run ;;
    --root=*) ROOT="${arg#--root=}" ;;
    *) echo "Unknown option: $arg" >&2; exit 2 ;;
  esac
done
REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
if [[ ! -d "$REPO/.git" ]]; then echo "Not a Git repository: $REPO" >&2; exit 1; fi
# Check the worktree, allowing only edits to this collector itself.
changes="$(git -C "$REPO" status --porcelain --untracked-files=all -- . ':!collect-from-joomla.sh')"
if [[ -n "$changes" ]]; then
  echo 'Other local Git changes found; refusing collection:' >&2
  printf '%s\n' "$changes" >&2
  exit 1
fi

# Map installed Joomla locations to repository paths. Package manifest is NOT installed.
FROM=(
  'administrator/components/com_joomtable/joomtable.xml'
  'administrator/components/com_joomtable/services/provider.php'
  'administrator/components/com_joomtable/sql/install.mysql.sql'
  'administrator/components/com_joomtable/sql/uninstall.mysql.sql'
  'administrator/components/com_joomtable/sql/updates/mysql/1.0.1.sql'
  'administrator/components/com_joomtable/sql/updates/mysql/1.0.4.sql'
  'administrator/components/com_joomtable/sql/updates/mysql/1.0.8.sql'
  'administrator/components/com_joomtable/src/Controller/DisplayController.php'
  'administrator/components/com_joomtable/src/Controller/TableController.php'
  'administrator/components/com_joomtable/src/Extension/JoomtableComponent.php'
  'administrator/components/com_joomtable/src/Helper/SafeQuery.php'
  'administrator/components/com_joomtable/src/View/Dashboard/HtmlView.php'
  'administrator/components/com_joomtable/tmpl/dashboard/default.php'
  'components/com_joomtable/src/Controller/DisplayController.php'
  'components/com_joomtable/src/Controller/ExportController.php'
  'components/com_joomtable/src/Helper/SafeQuery.php'
  'plugins/content/joomtable/joomtable.xml'
  'plugins/content/joomtable/services/provider.php'
  'plugins/content/joomtable/media/joomtable.css'
  'plugins/content/joomtable/media/joomtable.js'
  'plugins/content/joomtable/src/Extension/Joomtable.php'
)
TO=(
  'com_joomtable/joomtable.xml'
  'com_joomtable/admin/services/provider.php'
  'com_joomtable/admin/sql/install.mysql.sql'
  'com_joomtable/admin/sql/uninstall.mysql.sql'
  'com_joomtable/admin/sql/updates/mysql/1.0.1.sql'
  'com_joomtable/admin/sql/updates/mysql/1.0.4.sql'
  'com_joomtable/admin/sql/updates/mysql/1.0.8.sql'
  'com_joomtable/admin/src/Controller/DisplayController.php'
  'com_joomtable/admin/src/Controller/TableController.php'
  'com_joomtable/admin/src/Extension/JoomtableComponent.php'
  'com_joomtable/admin/src/Helper/SafeQuery.php'
  'com_joomtable/admin/src/View/Dashboard/HtmlView.php'
  'com_joomtable/admin/tmpl/dashboard/default.php'
  'com_joomtable/site/src/Controller/DisplayController.php'
  'com_joomtable/site/src/Controller/ExportController.php'
  'com_joomtable/site/src/Helper/SafeQuery.php'
  'plg_content_joomtable/joomtable.xml'
  'plg_content_joomtable/services/provider.php'
  'plg_content_joomtable/media/joomtable.css'
  'plg_content_joomtable/media/joomtable.js'
  'plg_content_joomtable/src/Extension/Joomtable.php'
)
# Verify all sources and destinations before any copying.
for i in "${!FROM[@]}"; do
  [[ -f "$ROOT/${FROM[i]}" ]] || { echo "Missing installed file: $ROOT/${FROM[i]}" >&2; exit 1; }
  [[ -f "$REPO/${TO[i]}" ]] || { echo "Missing repository file: $REPO/${TO[i]}" >&2; exit 1; }
done
printf 'Mode: %s\nSource: %s\nRepository: %s\n' "$MODE" "$ROOT" "$REPO"
changed=0
for i in "${!FROM[@]}"; do
  src="$ROOT/${FROM[i]}"
  dst="$REPO/${TO[i]}"
  if cmp -s "$src" "$dst"; then
    printf 'SAME    %s\n' "${TO[i]}"
  else
    printf 'CHANGE  %s\n' "${TO[i]}"
    changed=$((changed + 1))
    if [[ "$MODE" == apply ]]; then cp -- "$src" "$dst"; fi
  fi
done
printf '%s: %d differing file(s).\n' "$MODE" "$changed"
if [[ "$MODE" == dry-run ]]; then echo 'No files copied. Review differences before using --apply.'; fi
