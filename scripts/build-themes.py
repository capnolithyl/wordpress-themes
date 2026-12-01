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
        # Theme-specific defaults are applied at build time; existing ACF field IDs stay compatible.
        settings = out / "inc/settings.php"
        s = settings.read_text()
        palettes = json.loads((source / "design.json").read_text())
        for key, values in palettes.items():
            import re
            line = " '" + key + "'=>[" + ",".join("'" + val + "'" for val in values) + "],"
            s, n = re.subn(r"^ '" + re.escape(key) + r"'=>\[.*?\],$", lambda _: line, s, flags=re.M)
            if n != 1:
                raise RuntimeError(f"Shared palette missing: {key}")
        s = s.replace("Georgia, 'Times New Roman', serif", "system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif", 1)
        s = s.replace("'Trebuchet MS', Arial, sans-serif", "system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif", 1)
        settings.write_text(s)
        (out / "design.json").unlink()
        theme_json = out / "theme.json"
        data = json.loads(theme_json.read_text())
        data["styles"]["elements"]["heading"]["typography"]["fontWeight"] = "750"
        theme_json.write_text(json.dumps(data, indent=2) + "\n")
        (out / ".generated-theme").write_text("Generated from themes/meridian and theme-variants/" + slug + "\n")
        if dest.exists():
            shutil.rmtree(dest)
        shutil.move(str(out), str(dest))
    print(f"Built standalone theme: {slug}")
