#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
python3 scripts/build-themes.py
shopt -s nullglob
themes=(themes/*/style.css)
(("${#themes[@]}" > 0)) || { echo 'No themes found'; exit 1; }
for style in "${themes[@]}"; do
  theme="$(dirname "$style")"
  slug="$(basename "$theme")"
  [[ "$slug" =~ ^[a-z0-9][a-z0-9-]*$ ]] || exit 1
  grep -qi 'Theme Name:' "$style"
  echo "Validating $slug"
  find "$theme" -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
  find "$theme" -type f -name '*.js' -print0 | xargs -0 -r -n1 node --check
  while IFS= read -r -d '' file; do python3 -m json.tool "$file" >/dev/null; done < <(find "$theme" -type f -name '*.json' -print0)
  if [[ -n "$(find "$theme" -type l -print -quit)" ]]; then echo 'Theme symlinks are not allowed'; exit 1; fi
done
find staging -type f -name '*.php' -print0 | xargs -0 -r -n1 php -l
bash -n scripts/deploy-hostinger.sh
catalog="$(mktemp)"
trap 'rm -f "$catalog"' EXIT
python3 scripts/build-gallery.py "$catalog"
python3 -m json.tool "$catalog" >/dev/null
for test in tests/*/smoke.php; do php "$test"; done
