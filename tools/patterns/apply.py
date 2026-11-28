"""Übernimmt Metadaten und Übersetzungen aller Vorlagen-Generatoren (Phase 5a).

Aufruf (nach den Generatoren): python3 tools/patterns/apply.py
- inc/Editor/pattern-meta.php: Einsatzbeispiele zwischen den Markierungen „Generiert“.
- tools/i18n/translations_de_5a_muster.py: neue deutsche Texte; vorhandene Übersetzungen
  anderer Dateien haben Vorrang (gleicher Wortlaut im ganzen Produkt).
"""
import glob
import json
import os
import sys

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
META_FILE = f'{ROOT}/themes/wir-mittendrin/inc/Editor/pattern-meta.php'
MUSTER_FILE = f'{ROOT}/tools/i18n/translations_de_5a_muster.py'
BEGIN = '\t// Generiert von tools/patterns/apply.py – nicht von Hand ändern.\n'
END = '\t// Ende generiert.\n'

meta, de = [], {}
for f in sorted(glob.glob(f'{ROOT}/.local/patterns-*.json')):
    data = json.load(open(f))
    meta += [(m[0], m[1], m[2] if len(m) > 2 else {}) for m in data['meta']]
    de.update(data['de'])


def q(s):
    return s.replace('\\', '\\\\').replace("'", "\\'")


width = max(len(n) for n, _, _ in meta) + 2


def entry(u, extra):
    if not extra:
        return f"array( 'use' => __( '{q(u)}', 'wir-mittendrin' ) )"
    keys = ['use', *extra]
    w = max(len(k) for k in keys) + 2
    lines = [f"\t\t{repr('use').ljust(w)} => __( '{q(u)}', 'wir-mittendrin' ),"]
    lines += [f"\t\t{repr(k).ljust(w)} => '{q(v)}'," for k, v in extra.items()]
    return "array(\n" + "\n".join(lines) + "\n\t)"


block = BEGIN + ''.join(f"\t{('%s' % repr(n).replace(chr(34), chr(39))).ljust(width)} => {entry(u, x)},\n" for n, u, x in meta) + END
src = open(META_FILE).read()
if BEGIN in src:
    start = src.index(BEGIN)
    end = src.index(END) + len(END)
    src = src[:start] + block + src[end:]
else:
    # Erste Übernahme: bisher von Hand eingefügte Box-Einträge ersetzen.
    lines = [l for l in src.split('\n') if not any(f"'{n}'" in l for n, _, _ in meta)]
    src = '\n'.join(lines)
    anchor = "\t'wir-mittendrin/startseite-klassisch'"
    src = src.replace(anchor, block + anchor, 1)
open(META_FILE, 'w').write(src)

# Übersetzungen: vorhandene (ohne die Musterdatei) haben Vorrang.
sys.path.insert(0, f'{ROOT}/tools/i18n')
base = open(f'{ROOT}/tools/i18n/translations_de.py').read().split('\nfrom translations_de_5a_muster import')[0]
ns = {'__file__': f'{ROOT}/tools/i18n/translations_de.py'}
exec(compile(base, 'translations_de', 'exec'), ns)
existing = ns['DE']
new = {k: v for k, v in de.items() if k not in existing}
kept = [k for k, v in de.items() if k in existing and existing[k] != v]
out = ['"""Deutsche Übersetzungen (Du-Form) der Vorlagen aus Phase 5a. Generiert von tools/patterns/apply.py."""', '', 'MUSTER = {']
out += [f'    {json.dumps(k, ensure_ascii=False)}: {json.dumps(v, ensure_ascii=False)},' for k, v in new.items()]
out.append('}')
open(MUSTER_FILE, 'w').write('\n'.join(out) + '\n')
print(f'{len(meta)} Vorlagen, {len(new)} neue Texte; vorhandener Wortlaut behalten für: {kept}')
