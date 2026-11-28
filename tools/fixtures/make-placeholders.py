"""Erzeugt die Platzhalterbilder der Demo-Inhalte (eigene Grafiken, CC0, ADR-023).

Aufruf: python3 tools/fixtures/make-placeholders.py
Ziel:   tests/fixtures/review-site/media/*.jpg

Die Bilder sind abstrakt (Formen, keine Personen) und tragen sichtbar den Hinweis
„Platzhalter – Foto vom Verein einsetzen“. Sie sind reproduzierbar (fester Zufallswert).
"""
import os
import random
from PIL import Image, ImageDraw, ImageFilter, ImageFont

OUT = os.path.join(os.path.dirname(__file__), '..', '..', 'tests', 'fixtures', 'review-site', 'media')
PALETTES = [
    ((236, 214, 186), [(214, 150, 86), (88, 128, 160), (240, 190, 140), (160, 190, 170)]),
    ((206, 224, 230), [(70, 110, 140), (230, 160, 90), (150, 190, 200), (250, 225, 190)]),
    ((228, 236, 220), [(120, 160, 110), (240, 200, 120), (90, 130, 150), (200, 220, 180)]),
    ((240, 222, 214), [(220, 120, 100), (90, 100, 120), (245, 190, 170), (180, 200, 210)]),
]
IMAGES = {
    'banner': (2000, 1125, 0),
    'gemeinschaft': (1200, 1200, 1),
    'garten': (1200, 1200, 2),
    'fest': (1200, 1200, 3),
    'hochformat': (900, 1350, 0),
    'beitrag-1': (1600, 900, 1),
    'beitrag-2': (1600, 900, 2),
    'beitrag-3': (1600, 900, 3),
}


def font(size):
    for path in ('/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf', '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf'):
        if os.path.exists(path):
            return ImageFont.truetype(path, size)
    return ImageFont.load_default()


def make(name, width, height, palette_index, seed):
    rnd = random.Random(seed)
    background, colors = PALETTES[palette_index]
    image = Image.new('RGB', (width, height), background)
    layer = Image.new('RGB', (width, height), background)
    draw = ImageDraw.Draw(layer)
    for _ in range(14):
        radius = rnd.randint(min(width, height) // 10, min(width, height) // 3)
        x, y = rnd.randint(-radius, width), rnd.randint(-radius, height)
        draw.ellipse((x, y, x + 2 * radius, y + 2 * radius), fill=rnd.choice(colors))
    image = Image.blend(image, layer.filter(ImageFilter.GaussianBlur(min(width, height) // 40)), 0.85)
    draw = ImageDraw.Draw(image)
    label = 'Platzhalter – Foto vom Verein einsetzen'
    size = max(18, width // (90 if name == 'banner' else 40))
    f = font(size)
    box = draw.textbbox((0, 0), label, font=f)
    pad = size // 2
    w, h = box[2] - box[0] + 2 * pad, box[3] - box[1] + 2 * pad
    x, y = ((width - w - width // 30), height // 30) if name == 'banner' else ((width - w) // 2, height - h - height // 12)
    draw.rounded_rectangle((x, y, x + w, y + h), radius=pad, fill=(255, 255, 255))
    draw.text((x + pad, y + pad - box[1]), label, font=f, fill=(30, 30, 30))
    image.save(os.path.join(OUT, f'{name}.jpg'), 'JPEG', quality=78, optimize=True, progressive=True)


def make_logo():
    size = 480
    image = Image.new('RGBA', (size, size), (0, 0, 0, 0))
    draw = ImageDraw.Draw(image)
    draw.ellipse((8, 8, size - 8, size - 8), fill=(214, 120, 40, 255))
    draw.ellipse((size * 0.18, size * 0.18, size * 0.82, size * 0.82), fill=(255, 255, 255, 255))
    f = font(int(size * 0.26))
    box = draw.textbbox((0, 0), 'SV', font=f)
    draw.text(((size - (box[2] - box[0])) / 2 - box[0], (size - (box[3] - box[1])) / 2 - box[1]), 'SV', font=f, fill=(30, 50, 80, 255))
    image.save(os.path.join(OUT, 'logo.png'), 'PNG', optimize=True)


os.makedirs(OUT, exist_ok=True)
make_logo()
for index, (name, (w, h, p)) in enumerate(IMAGES.items()):
    make(name, w, h, p, 1000 + index)
print('ok')
