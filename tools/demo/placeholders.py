#!/usr/bin/env python3
"""Gestaltete Platzhalterbilder für die Demo-Sets (Phase 7, A37.17, ADR-011).

Selbst erstellt (keine fremden Rechte): weiche Formen in den Farben des Designs und eine
deutliche Beschriftung „Platzhalter – Foto: …“. Für das Design Tradition sind das die
endgültigen Demobilder (Referenzstruktur mit gekennzeichneten Platzhaltern); für die anderen
Designs nur dort, wo kein passendes CC0-Foto gefunden wurde.

Aufruf:
    python3 tools/demo/placeholders.py <set> <design> key:Beschriftung[:BxH] …
    python3 tools/demo/placeholders.py <set> <design> --clubs   (alle Bilder des Vereins aus clubs.py)

Ausgabe: plugins/wir-mittendrin-core/demo/<set>/medien/<key>.webp
"""

import json
import os
import random
import sys

from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
FONT = "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"
FONT_BOLD = "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf"


def palette(design):
    data = json.load(open(os.path.join(ROOT, "themes/wir-mittendrin/designs", design, "theme.json")))
    colors = {c["slug"]: c["color"] for c in data["settings"]["color"]["palette"]}
    return colors


def rgb(hex_color):
    hex_color = hex_color.lstrip("#")
    return tuple(int(hex_color[i:i + 2], 16) for i in (0, 2, 4))


def mix(a, b, t):
    return tuple(int(a[i] + (b[i] - a[i]) * t) for i in range(3))


def make(path, label, size, colors, seed):
    w, h = size
    rnd = random.Random(seed)
    base = rgb(colors.get("base-alt", "#F0F0F0"))
    tones = [rgb(colors[k]) for k in ("primary", "secondary", "accent") if k in colors]
    img = Image.new("RGB", (w, h), mix(base, tones[0], 0.12))
    layer = Image.new("RGB", (w, h), mix(base, tones[0], 0.12))
    draw = ImageDraw.Draw(layer)
    for _ in range(7):
        r = rnd.randint(min(w, h) // 6, min(w, h) // 2)
        x, y = rnd.randint(-r // 2, w), rnd.randint(-r // 2, h)
        draw.ellipse((x - r, y - r, x + r, y + r), fill=mix(base, rnd.choice(tones), rnd.uniform(0.25, 0.6)))
    img = layer.filter(ImageFilter.GaussianBlur(radius=max(8, min(w, h) // 18)))

    draw = ImageDraw.Draw(img)
    scale = max(12, min(w, h) // 34)
    font = ImageFont.truetype(FONT_BOLD, scale)
    small = ImageFont.truetype(FONT, int(scale * 0.7))
    lines = [("Platzhalter", small), (label, font)]
    sizes = [draw.textbbox((0, 0), text, font=f) for text, f in lines]
    box_w = max(b[2] - b[0] for b in sizes) + scale * 2
    box_h = sum(b[3] - b[1] for b in sizes) + scale * 2
    # Rechts: Überschriften auf Bannern liegen meist links oder in der Mitte. Bei breiten Bannern
    # in halber Höhe – unten liegt oft eine Welle, oben der Kopfbereich (Ganzseiten-Abnahme Phase 7).
    margin = scale
    x0, y0 = w - box_w - margin, h - box_h - margin
    if w / h >= 1.6:
        y0 = int(h * 0.55 - box_h / 2)
    draw.rounded_rectangle((x0, y0, x0 + box_w, y0 + box_h), radius=scale // 2, fill=(255, 255, 255))
    y = y0 + scale
    for (text, f), b in zip(lines, sizes):
        draw.text((x0 + scale - b[0], y - b[1]), text, font=f, fill=rgb(colors.get("text", "#1F2A36")))
        y += b[3] - b[1] + scale // 3
    img.save(path, "WEBP", quality=78, method=6)


def logo(path, initials, colors):
    """Einfaches Vereinslogo: zwei überlappende Kreise und Initialen (selbst erstellt)."""
    size = 512
    img = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    draw = ImageDraw.Draw(img)
    a, b = rgb(colors.get("primary", "#254B6D")), rgb(colors.get("secondary", "#E99438"))
    draw.ellipse((16, 96, 336, 416), fill=b + (255,))
    draw.ellipse((176, 96, 496, 416), fill=a + (255,))
    font = ImageFont.truetype(FONT_BOLD, 150)
    box = draw.textbbox((0, 0), initials, font=font)
    draw.text(((size - (box[2] - box[0])) // 2 - box[0], (size - (box[3] - box[1])) // 2 - box[1]), initials, font=font, fill=(255, 255, 255, 255))
    img.save(path, "PNG", optimize=True)


def main():
    if len(sys.argv) < 4:
        print(__doc__)
        sys.exit(1)
    set_id, design = sys.argv[1], sys.argv[2]
    colors = palette(design)
    out = os.path.join(ROOT, "plugins/wir-mittendrin-core/demo", set_id, "medien")
    os.makedirs(out, exist_ok=True)
    specs = sys.argv[3:]
    if specs == ["--clubs"]:
        # Beschriftung = Titel des Bildes in clubs.py; Formate wie die Fotos der anderen Sets.
        sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
        from clubs import CLUBS  # noqa: E402
        club = CLUBS[set_id]
        sizes = {"banner": "1600x900", "hochformat": "900x1350", "haus": "1400x1000"}
        specs = [f"{k}:{title}:{sizes.get(k, '1200x900')}" for k, (title, _) in club["photos"].items()]
        specs.append("logo:" + "".join(w[0] for w in club["club"].split()[:3] if w[0].isupper())[:2])
    for spec in specs:
        parts = spec.split(":")
        key, label = parts[0], parts[1]
        if key == "logo":
            path = os.path.join(out, "logo.png")
            logo(path, label, colors)
            print("✓", os.path.relpath(path, ROOT), os.path.getsize(path) // 1024, "KB")
            continue
        size = tuple(int(v) for v in parts[2].split("x")) if len(parts) > 2 else (1600, 1000)
        path = os.path.join(out, key + ".webp")
        make(path, "Foto: " + label, size, colors, set_id + key)
        print("✓", os.path.relpath(path, ROOT), size, os.path.getsize(path) // 1024, "KB")


if __name__ == "__main__":
    main()
