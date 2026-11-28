"""Baut dist/wir-mittendrin-beispielinhalte-<version>.zip für Testinstallationen (Phase 4b-1).

Inhalt: Plugin-Datei, Seed-Skript der Review-Site und die Beispielinhalte (tests/fixtures/review-site).
Aufruf: python3 tools/testinstallation/build-demo-plugin.py
"""
import json
import os
import zipfile

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
version = json.load(open(os.path.join(ROOT, 'tools/requirements.json')))['packages']['theme']['version']
slug = 'wir-mittendrin-beispielinhalte'
out = os.path.join(ROOT, 'dist', f'{slug}-{version}.zip')
os.makedirs(os.path.dirname(out), exist_ok=True)
files = [
    (os.path.join(ROOT, 'tools/testinstallation/wir-mittendrin-beispielinhalte.php'), f'{slug}/{slug}.php'),
    (os.path.join(ROOT, 'tools/local-env/seed-review-site.php'), f'{slug}/seed-review-site.php'),
]
fixtures = os.path.join(ROOT, 'tests/fixtures/review-site')
for base, _, names in sorted(os.walk(fixtures)):
    for name in sorted(names):
        path = os.path.join(base, name)
        files.append((path, f'{slug}/review-site/' + os.path.relpath(path, fixtures)))
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for src, arc in files:
        info = zipfile.ZipInfo(arc, date_time=(2026, 1, 1, 0, 0, 0))
        info.compress_type = zipfile.ZIP_DEFLATED
        info.external_attr = 0o644 << 16
        z.writestr(info, open(src, 'rb').read())
print(f'✓ {os.path.relpath(out, ROOT)} ({len(files)} Dateien)')
