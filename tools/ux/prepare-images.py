"""Bilder für den klickbaren Verwaltungsentwurf (Phase 4a) vorbereiten.

Quellen (alle eigene Aufnahmen der Bewertungsseite aus Phase 3, Platzhalterbilder CC0):
- docs/berichte/phase-3/<design>-startseite-1440.jpg (720 px breit) und -390.jpg
- test-results/visual/full/<design>-startseite-1440.jpg (lokale Ganzseitenaufnahme, für Abschnittsausschnitte)
- tests/fixtures/review-site/media/*.jpg und logo.png

Ziel: prototypes/admin/public/img/ (versioniert). Aufruf: python3 tools/ux/prepare-images.py
"""
import os
from PIL import Image

ROOT = os.path.join(os.path.dirname(__file__), '..', '..')
OUT = os.path.join(ROOT, 'prototypes', 'admin', 'public', 'img')
REPORT = os.path.join(ROOT, 'docs', 'berichte', 'phase-3')
FULL = os.path.join(ROOT, 'test-results', 'visual', 'full')
MEDIA = os.path.join(ROOT, 'tests', 'fixtures', 'review-site', 'media')
DESIGNS = ['gemeinschaft', 'lebensfreude', 'klarheit', 'tradition']


def save(img, name, width, quality=72):
    img = img.convert('RGB')
    if img.size[0] > width:
        img = img.resize((width, round(img.size[1] * width / img.size[0])), Image.LANCZOS)
    img.save(os.path.join(OUT, name), 'JPEG', quality=quality, optimize=True, progressive=True)


os.makedirs(OUT, exist_ok=True)
for d in DESIGNS:
    desk = Image.open(os.path.join(REPORT, f'{d}-startseite-1440.jpg'))
    save(desk.crop((0, 0, 720, 450)), f'design-{d}.jpg', 480)
    save(desk.crop((0, 0, 720, min(desk.size[1], 2200))), f'vorschau-{d}-desktop.jpg', 720)
    phone = Image.open(os.path.join(REPORT, f'{d}-startseite-390.jpg'))
    save(phone.crop((0, 0, phone.size[0], min(phone.size[1], 1400))), f'vorschau-{d}-smartphone.jpg', 312)

# Abschnittsausschnitte für die Vorlagenbibliothek (Gemeinschaft, 1440 px Ganzseite).
SECTIONS = {
    'banner': (88, 700), 'karten': (700, 1610), 'text-bild': (1610, 2335), 'zahlen': (2350, 2818),
    'hinweise': (2818, 3480), 'kartenstile': (3480, 3990), 'aufruf': (3990, 4390),
}
source = os.path.join(FULL, 'gemeinschaft-startseite-1440.jpg')
if os.path.exists(source):
    full = Image.open(source)
    for name, (top, bottom) in SECTIONS.items():
        save(full.crop((0, top, 1440, min(bottom, full.size[1]))), f'vorlage-{name}.jpg', 520)
    trad = os.path.join(FULL, 'tradition-startseite-1440.jpg')
    if os.path.exists(trad):
        t = Image.open(trad)
        save(t.crop((0, 0, 1440, 900)), 'vorlage-banner-tradition.jpg', 520)
else:
    print('Hinweis: lokale Ganzseitenaufnahmen fehlen; Vorlagenbilder bleiben unverändert (npm run test:visual erzeugt sie).')

for name in ['banner', 'gemeinschaft', 'garten', 'fest', 'hochformat', 'beitrag-1', 'beitrag-2', 'beitrag-3']:
    save(Image.open(os.path.join(MEDIA, f'{name}.jpg')), f'medien-{name}.jpg', 640, 70)
Image.open(os.path.join(MEDIA, 'logo.png')).resize((160, 160), Image.LANCZOS).save(os.path.join(OUT, 'logo.png'), optimize=True)
# Schriften der Designs (lokal, OFL; siehe docs/projekt/lizenzen.md) für die Schriftvorschau.
import shutil
FONTS = os.path.join(ROOT, 'prototypes', 'admin', 'fonts')
os.makedirs(FONTS, exist_ok=True)
for family in ['figtree', 'nunito-sans', 'fraunces', 'inter', 'atkinson-hyperlegible-next']:
    shutil.copy(os.path.join(ROOT, 'themes', 'wir-mittendrin', 'assets', 'fonts', family, f'{family}-normal.woff2'), FONTS)
shutil.copy(os.path.join(ROOT, 'themes', 'wir-mittendrin', 'assets', 'fonts', 'figtree', 'OFL.txt'), os.path.join(FONTS, 'OFL.txt'))
print('ok', len(os.listdir(OUT)), 'Dateien')
