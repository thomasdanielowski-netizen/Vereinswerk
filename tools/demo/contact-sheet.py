#!/usr/bin/env python3
"""Kontaktbogen der Foto-Kandidaten (find-photos.mjs): python3 tools/demo/contact-sheet.py <präfix> [ausgabe.jpg]."""
import json, sys, os
from PIL import Image, ImageDraw, ImageFont
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
d = os.path.join(ROOT, '.local/demo-media/kandidaten')
prefix = sys.argv[1]
out = sys.argv[2] if len(sys.argv) > 2 else os.path.join(d, 'kontaktbogen.jpg')
cand = json.load(open(os.path.join(d, 'cand.json')))
slots = [s for s in cand if s.startswith(prefix)]
TW, TH = 260, 180
font = ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf', 14)
sheet = Image.new('RGB', (150 + 8 * (TW + 6), len(slots) * (TH + 24)), 'white')
dr = ImageDraw.Draw(sheet)
for r, s in enumerate(slots):
    y = r * (TH + 24)
    dr.text((4, y + 70), s.split('/')[1], fill='black', font=font)
    for c, item in enumerate(cand[s][:8]):
        x = 150 + c * (TW + 6)
        try:
            im = Image.open(os.path.join(d, f"{item['id']}.jpg")).convert('RGB'); im.thumbnail((TW, TH))
            sheet.paste(im, (x, y))
        except Exception: pass
        dr.text((x, y + TH + 3), f"{item['id']} {'P' if item['h']>item['w'] else 'L'}", fill='black', font=font)
sheet.save(out, quality=80)
print(out, sheet.size)
