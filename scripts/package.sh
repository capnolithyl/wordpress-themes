#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
python3 scripts/build-themes.py
mkdir -p dist
root="$PWD"
shopt -s nullglob
for style in themes/*/style.css; do
  slug="$(basename "$(dirname "$style")")"
  (cd themes && zip -q -r "$root/dist/$slug.zip" "$slug" -x '*/.DS_Store' '*/.git/*' '*/.generated-theme')
  unzip -tq "dist/$slug.zip"
done
