#!/usr/bin/env python3
"""Build a public catalog of repository parent themes, excluding child themes."""
import json
import pathlib
import re
import sys

root = pathlib.Path(__file__).resolve().parents[1]
entries = []
for style in sorted((root / "themes").glob("*/style.css")):
    slug = style.parent.name
    if not re.fullmatch(r"[a-z0-9][a-z0-9-]*", slug):
        raise ValueError(f"Invalid theme slug: {slug}")
    header = style.read_text(encoding="utf-8")[:8192]
    if re.search(r"^\s*(?:\*\s*)?Template:\s*\S", header, re.M | re.I):
        continue
    if not re.search(r"^\s*(?:\*\s*)?Theme Name:\s*\S", header, re.M | re.I):
        continue
    meta = root / "staging" / "catalog" / f"{slug}.json"
    extra = json.loads(meta.read_text(encoding="utf-8")) if meta.is_file() else {}
    entry = {"slug": slug}
    for key in ("description", "category", "image", "accent"):
        if isinstance(extra.get(key), str):
            entry[key] = extra[key]
    entries.append(entry)
output = pathlib.Path(sys.argv[1])
output.parent.mkdir(parents=True, exist_ok=True)
output.write_text(json.dumps(entries, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
print(f"Theme gallery: {len(entries)} parent theme(s)")
