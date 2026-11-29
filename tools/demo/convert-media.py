#!/usr/bin/env python3
"""Fotos der Demo-Sets zuschneiden und als WebP ablegen (Phase 7, A37.18).

Liest tools/demo/sets/{set}.credits.json (von fetch-media.mjs) und die geladenen
Originale aus .local/demo-media/, schneidet auf das Format der Vorlage zu und schreibt
plugins/wir-mittendrin-core/demo/{set}/medien/{key}.webp und LIZENZEN.md.

- Formate: banner 1600×900, hochformat 900×1350, alle anderen 1200×900.
- Bildausschnitt: Mitte, oder `crop: [x, y]` (0…1) in der credits-Datei.
- Budget: höchstens 2 MB Fotos je Set, sonst Abbruch mit Fehler.

Aufruf: python3 tools/demo/convert-media.py [set …]
"""

import json
import os
import sys

from PIL import Image, ImageOps

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
SIZES = {"banner": (1600, 900), "hochformat": (900, 1350)}
DEFAULT = (1200, 900)
BUDGET = 2 * 1024 * 1024


def cut(img, size, focus):
    w, h = img.size
    tw, th = size
    scale = max(tw / w, th / h)
    nw, nh = round(w * scale), round(h * scale)
    img = img.resize((nw, nh), Image.LANCZOS)
    fx, fy = focus
    left = min(max(round(nw * fx - tw / 2), 0), nw - tw)
    top = min(max(round(nh * fy - th / 2), 0), nh - th)
    return img.crop((left, top, left + tw, top + th))


def licences(set_id, credits):
    lines = [
        "# Bildnachweise – Demo-Set „" + set_id + "“",
        "",
        "Alle Fotos stammen aus dem WordPress-Fotoverzeichnis (https://wordpress.org/photos) und stehen",
        "unter CC0 1.0 (gemeinfrei). Sie wurden zugeschnitten und nach WebP umgewandelt. Eine Rechtsprüfung",
        "ist diese Liste nicht; Grundlage ist die Lizenzangabe des Verzeichnisses.",
        "",
        "| Datei | Motiv | Quelle | Lizenz |",
        "| --- | --- | --- | --- |",
    ]
    for key, c in credits["images"].items():
        lines.append(f"| medien/{key}.webp | {c.get('alt', '')} | {c['source']} | {c['license']} |")
    lines += ["", "Logo, Personenbilder, Partnerlogos und PDF-Dokumente sind selbst erstellt (CC0).", ""]
    return "\n".join(lines)


def main():
    sets = sys.argv[1:] or [f[:-13] for f in sorted(os.listdir(os.path.join(ROOT, "tools/demo/sets"))) if f.endswith(".credits.json")]
    fail = 0
    for set_id in sets:
        credits = json.load(open(os.path.join(ROOT, f"tools/demo/sets/{set_id}.credits.json"), encoding="utf-8"))
        out = os.path.join(ROOT, f"plugins/wir-mittendrin-core/demo/{set_id}/medien")
        os.makedirs(out, exist_ok=True)
        total = 0
        for key, c in credits["images"].items():
            if not c.get("alt"):
                print(f"✗ {set_id}/{key}: Alternativtext fehlt")
                fail = 1
            img = ImageOps.exif_transpose(Image.open(os.path.join(ROOT, c["file"]))).convert("RGB")
            img = cut(img, SIZES.get(key, DEFAULT), c.get("crop", [0.5, 0.5]))
            target = os.path.join(out, key + ".webp")
            img.save(target, "WEBP", quality=72, method=6)
            total += os.path.getsize(target)
        with open(os.path.join(ROOT, f"plugins/wir-mittendrin-core/demo/{set_id}/LIZENZEN.md"), "w", encoding="utf-8") as f:
            f.write(licences(set_id, credits))
        ok = total <= BUDGET
        fail |= 0 if ok else 1
        print(("✓" if ok else "✗"), set_id, len(credits["images"]), "Fotos,", total // 1024, "KB (Budget 2048 KB)")
    sys.exit(fail)


if __name__ == "__main__":
    main()
