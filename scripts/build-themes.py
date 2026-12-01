#!/usr/bin/env python3
"""Assemble standalone design themes from the shared church theme foundation."""
from pathlib import Path
import shutil
import tempfile
import json

ROOT = Path(__file__).resolve().parents[1]
BASE = ROOT / "themes" / "meridian"
VARIANTS = ROOT / "theme-variants"
for source in sorted(VARIANTS.iterdir()):
    if not source.is_dir() or not (source / "style.css").is_file():
        continue
    slug = source.name
    dest = ROOT / "themes" / slug
    if dest.exists() and (dest.is_symlink() or not (dest / ".generated-theme").is_file()):
        raise RuntimeError(f"Refusing to replace unmanaged theme {dest}")
    with tempfile.TemporaryDirectory(dir=ROOT / "themes", prefix=".build-") as tmp:
        out = Path(tmp) / slug
        shutil.copytree(BASE, out)
        shutil.copytree(source, out, dirs_exist_ok=True)
        boot = out / "functions.php"
        boot.write_text(boot.read_text().replace("'starter','admin','showcase']", "'starter','admin','showcase','variant']"))
        if "'variant'" not in boot.read_text():
            raise RuntimeError("Shared bootstrap changed")
        # The same manifest drives the frontend, native showcase settings and ACF choices.
        design = json.loads((out / "design.json").read_text())
        if design["default_palette"] not in design["palettes"] or not design["fonts"]:
            raise RuntimeError(f"Invalid design manifest for {slug}")
        theme_json = out / "theme.json"
        data = json.loads(theme_json.read_text())
        data["styles"]["elements"]["heading"]["typography"]["fontWeight"] = design.get("heading_weight", "750")
        theme_json.write_text(json.dumps(data, indent=2) + "\n")
        (out / ".generated-theme").write_text("Generated from themes/meridian and theme-variants/" + slug + "\n")
        if dest.exists():
            shutil.rmtree(dest)
        shutil.move(str(out), str(dest))
    print(f"Built standalone theme: {slug}")
