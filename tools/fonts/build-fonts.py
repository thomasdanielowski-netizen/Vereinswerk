"""Erzeugt die lokal ausgelieferten Webfonts (ADR-010).

Quelle: google/fonts (fester Commit, tools/fonts/fonts.json). Je Familie:
- Achsen außer `wght` auf feste Werte gesetzt (kleinere Dateien),
- `wght` auf den benötigten Bereich begrenzt,
- Teilmenge Latin + Latin-Ext, WOFF2, ohne Hinting,
- OFL.txt wird mitkopiert.

Aufruf (Entwicklungswerkzeug, benötigt fonttools + brotli):
  python3 -m venv .local/fontvenv && .local/fontvenv/bin/pip install fonttools==4.60.1 brotli==1.1.0
  .local/fontvenv/bin/python tools/fonts/build-fonts.py
"""
import io
import json
import pathlib
import urllib.parse
import urllib.request

from fontTools import subset
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer

ROOT = pathlib.Path(__file__).resolve().parents[2]
CONFIG = json.loads((ROOT / "tools/fonts/fonts.json").read_text())
CACHE = ROOT / ".local/cache/fonts" / CONFIG["commit"]
OUT = ROOT / "themes/wir-mittendrin/assets/fonts"


def fetch(path: str) -> pathlib.Path:
    target = CACHE / path
    if not target.exists():
        target.parent.mkdir(parents=True, exist_ok=True)
        url = f"{CONFIG['source']}/{CONFIG['commit']}/{urllib.parse.quote(path)}"
        urllib.request.urlretrieve(url, target)
    return target


def build(slug: str, family: dict) -> None:
    folder = OUT / slug
    folder.mkdir(parents=True, exist_ok=True)
    (folder / "OFL.txt").write_bytes(fetch(f"{family['dir']}/OFL.txt").read_bytes())
    for style, filename in family["files"].items():
        font = TTFont(fetch(f"{family['dir']}/{filename}"))
        limits = {"wght": tuple(family["wght"])}
        for axis in font["fvar"].axes:
            if axis.axisTag != "wght":
                limits[axis.axisTag] = family.get("pin", {}).get(axis.axisTag, axis.defaultValue)
        font = instancer.instantiateVariableFont(font, limits)
        # Neu laden, damit die Teilmengenbildung auf vollständig geladenen Tabellen arbeitet.
        buffer = io.BytesIO()
        font.save(buffer)
        buffer.seek(0)
        font = TTFont(buffer)
        options = subset.Options()
        options.flavor = "woff2"
        options.hinting = False
        options.layout_features = ["*"]
        options.name_IDs = ["*"]
        options.notdef_outline = True
        subsetter = subset.Subsetter(options)
        subsetter.populate(unicodes=subset.parse_unicodes(CONFIG["unicodes"]))
        subsetter.subset(font)
        target = folder / f"{slug}-{style}.woff2"
        font.flavor = "woff2"
        font.save(target)
        print(f"✓ {target.relative_to(ROOT)} ({target.stat().st_size // 1024} kB, wght {family['wght'][0]}–{family['wght'][1]})")


for slug, family in CONFIG["families"].items():
    build(slug, family)
