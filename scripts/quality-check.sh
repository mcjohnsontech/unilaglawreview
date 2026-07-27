#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
theme_dir="$repo_root/wp-content/themes/twentytwentyfour-unilaglaw"

command -v php >/dev/null || {
  echo "PHP CLI is required for linting." >&2
  exit 1
}
command -v node >/dev/null || {
  echo "Node.js is required for JavaScript syntax checks." >&2
  exit 1
}
command -v python3 >/dev/null || {
  echo "Python 3 is required for structural checks." >&2
  exit 1
}

echo "Linting PHP..."
while IFS= read -r -d '' file; do
  php -l "$file" >/dev/null
done < <(find "$theme_dir" -type f -name '*.php' -print0)

echo "Checking JavaScript syntax..."
while IFS= read -r -d '' file; do
  node --check "$file"
done < <(find "$theme_dir/assets/js" -type f -name '*.js' -print0)

echo "Running structural regression checks..."
python3 "$repo_root/scripts/static_checks.py"

echo "Quality checks passed."
