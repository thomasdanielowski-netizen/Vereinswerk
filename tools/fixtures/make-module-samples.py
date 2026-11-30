"""Erzeugt die Bilder der Beispieldaten für die Inhaltsmodule (Phase 6a; CC0, selbst erstellt).

Aufruf: python3 tools/fixtures/make-module-samples.py
- avatar-1…6.jpg: abstrakte Personen-Silhouetten (keine echten Personen)
- logo-1…6.png: abstrakte Partner-Logos aus Grundformen (keine echten Marken, kein Text)
- projekt-1…3.jpg, termin-1…2.jpg: Kopien der Platzhalterbilder des Themes (CC0, Phase 4b-2)
"""
import os
import shutil

from PIL import Image, ImageDraw

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
OUT = f'{ROOT}/plugins/wir-mittendrin-core/assets/samples'
SRC = f'{ROOT}/themes/wir-mittendrin/assets/images/vorlagen'
os.makedirs(OUT, exist_ok=True)

COLORS = [('#2b6a4f', '#e3efe8'), ('#9a3b1f', '#f6e6df'), ('#2f4f8a', '#e2e8f4'), ('#6b4a8a', '#ece5f3'), ('#7a6420', '#f3eedc'), ('#226b73', '#dff0f1')]

for i, (fg, bg) in enumerate(COLORS, 1):
    img = Image.new('RGB', (480, 480), bg)
    d = ImageDraw.Draw(img)
    d.ellipse((170, 90, 310, 230), fill=fg)
    d.ellipse((90, 260, 390, 560), fill=fg)
    img.save(f'{OUT}/avatar-{i}.jpg', quality=72, optimize=True)

SHAPES = ['circle', 'square', 'triangle', 'rings', 'bars', 'diamond']
for i, ((fg, bg), shape) in enumerate(zip(COLORS, SHAPES), 1):
    img = Image.new('RGBA', (600, 300), (255, 255, 255, 0))
    d = ImageDraw.Draw(img)
    if shape == 'circle':
        d.ellipse((60, 60, 240, 240), fill=fg)
        d.rounded_rectangle((280, 110, 540, 150), 20, fill=fg)
        d.rounded_rectangle((280, 170, 460, 200), 15, fill=bg)
    elif shape == 'square':
        d.rounded_rectangle((60, 60, 240, 240), 30, fill=fg)
        d.rounded_rectangle((280, 100, 520, 140), 20, fill=fg)
        d.rounded_rectangle((280, 160, 480, 190), 15, fill=fg)
    elif shape == 'triangle':
        d.polygon([(150, 50), (260, 250), (40, 250)], fill=fg)
        d.rounded_rectangle((300, 120, 560, 170), 25, fill=fg)
    elif shape == 'rings':
        for r in range(3):
            d.ellipse((60 + r * 60, 90, 180 + r * 60, 210), outline=fg, width=18)
        d.rounded_rectangle((360, 130, 560, 170), 20, fill=fg)
    elif shape == 'bars':
        for k, hgt in enumerate([120, 180, 90, 150]):
            d.rounded_rectangle((60 + k * 55, 250 - hgt, 100 + k * 55, 250), 10, fill=fg)
        d.rounded_rectangle((320, 120, 560, 160), 20, fill=fg)
    else:
        d.polygon([(150, 40), (260, 150), (150, 260), (40, 150)], fill=fg)
        d.rounded_rectangle((300, 105, 540, 145), 20, fill=fg)
        d.rounded_rectangle((300, 165, 470, 195), 15, fill=fg)
    img.save(f'{OUT}/logo-{i}.png', optimize=True)

for target, source in [('projekt-1.jpg', 'garten.jpg'), ('projekt-2.jpg', 'gemeinschaft.jpg'), ('projekt-3.jpg', 'banner.jpg'),
                       ('termin-1.jpg', 'fest.jpg'), ('termin-2.jpg', 'hochformat.jpg')]:
    shutil.copy(f'{SRC}/{source}', f'{OUT}/{target}')
print(sorted(os.listdir(OUT)))
