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

meta, de, source = [], {}, {}
conflicts = []
for f in sorted(glob.glob(f'{ROOT}/.local/patterns-*.json')):
    data = json.load(open(f))
    meta += [(m[0], m[1], m[2] if len(m) > 2 else {}) for m in data['meta']]
    name = os.path.basename(f)[9:-5]
    for k, v in data['de'].items():
        # Gleicher englischer Text, andere Übersetzung in einem anderen Generator: es gilt der
        # zuletzt gelesene (alphabetisch). Melden, damit niemand Wortlaut unbemerkt ändert.
        if k in de and de[k] != v:
            conflicts.append(f'{k!r}: {source[k]} „{de[k]}“ / {name} „{v}“')
        de[k] = v
        source[k] = name


def q(s):
    return s.replace('\\', '\\\\').replace("'", "\\'")


width = max(len(n) for n, _, _ in meta) + 2


def entry(u, extra):
    if extra.get('module'):
        # Mehrere Schlüssel: je Wert eine Zeile (WordPress-Coding-Standards).
        return (f"array(\n\t\t'use'    => __( '{q(u)}', 'wir-mittendrin' ),\n"
                f"\t\t'module' => '{q(extra['module'])}',\n\t)")
    return f"array( 'use' => __( '{q(u)}', 'wir-mittendrin' ) )"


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

# Seiten-Templates, die eine Vorlage mitbringt (Phase 5b), als eigene kleine Zuordnung.
templates = [(n, x['template']) for n, _, x in meta if x.get('template')]
tw = max([len(n) for n, _ in templates] or [0]) + 2
with open(f'{ROOT}/themes/wir-mittendrin/inc/Editor/pattern-templates.php', 'w') as out:
    out.write("<?php\n/**\n * Seiten-Templates der Vorlagen (Vorlagenname => Template). Generiert von tools/patterns/apply.py.\n *\n * @package WirMittendrin\n */\n\n"
              "defined( 'ABSPATH' ) || exit;\n\nreturn array(\n" + ''.join(f"\t{repr(n).ljust(tw)} => '{q(t)}',\n" for n, t in templates) + ");\n")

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
if conflicts:
    print('Hinweis – unterschiedliche Übersetzungen desselben Texts (es gilt der letzte):')
    for c in conflicts:
        print('  ' + c)
