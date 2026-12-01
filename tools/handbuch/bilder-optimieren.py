"""Bildschirmfotos der Handbücher verkleinern (docs/anwender/bilder/).

Liest die Rohbilder aus .local/handbuch/roh/ (von screenshots.mjs):
- Oberflächen (*.png) werden auf 256 Farben reduziert und als PNG gespeichert (scharfe Schrift).
- Foto-lastige Aufnahmen (*.foto.png) werden als JPEG gespeichert.
Bilder in docs/anwender/bilder/, die es als Rohbild nicht mehr gibt, bleiben unangetastet; welche
Bilder verwendet werden, prüft tools/handbuch/check-handbuch.mjs.

Aufruf: python3 tools/handbuch/bilder-optimieren.py
"""
import glob
import os
import sys

from PIL import Image

ROOT = os.path.normpath(os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", ".."))
RAW = os.path.join(ROOT, ".local", "handbuch", "roh")
OUT = os.path.join(ROOT, "docs", "anwender", "bilder")


def main():
    files = sorted(glob.glob(os.path.join(RAW, "*.png")))
    if not files:
        print(f"Keine Rohbilder in {RAW} – erst screenshots.mjs ausführen.", file=sys.stderr)
        return 1
    os.makedirs(OUT, exist_ok=True)
    total = 0
    for src in files:
        name = os.path.basename(src)[: -len(".png")]
        photo = name.endswith(".foto")
        if photo:
            name = name[: -len(".foto")]
        img = Image.open(src).convert("RGB")
        # Gegenstück mit der anderen Endung entfernen, falls sich die Art geändert hat.
        for ext in (".png", ".jpg"):
            other = os.path.join(OUT, name + ext)
            if os.path.exists(other) and ext != (".jpg" if photo else ".png"):
                os.remove(other)
        if photo:
            dest = os.path.join(OUT, name + ".jpg")
            img.save(dest, "JPEG", quality=80, optimize=True, progressive=True)
        else:
            dest = os.path.join(OUT, name + ".png")
            img.quantize(colors=256, method=Image.Quantize.FASTOCTREE, dither=Image.Dither.NONE).save(
                dest, "PNG", optimize=True
            )
        size = os.path.getsize(dest)
        total += size
        print(f"{os.path.basename(dest):42} {size // 1024:5} KB")
    print(f"{len(files)} Bilder, zusammen {total / 1024 / 1024:.1f} MB")
    return 0


if __name__ == "__main__":
    sys.exit(main())
