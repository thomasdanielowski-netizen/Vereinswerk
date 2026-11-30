"""Füllt eine PO-Datei (de_DE, Du-Form) aus der POT-Vorlage und tools/i18n/translations_de.py.
Aufruf: python3 tools/i18n/fill_po.py <pot> <po>. Gibt fehlende Übersetzungen aus (Exit 1)."""
import re,sys
sys.path.insert(0, __import__('os').path.dirname(__file__))
from translations_de import DE
pot,out=sys.argv[1],sys.argv[2]
t=open(pot).read()
blocks=t.split('\n\n')
res=[];missing=[]
for i,b in enumerate(blocks):
    if i==0:
        b=b.replace('"Language: \\n"','"Language: de_DE\\n"')
        if 'Plural-Forms' not in b:
            b=b.replace('"Content-Type:','"Plural-Forms: nplurals=2; plural=(n != 1);\\n"\n"Content-Type:')
        b=b.replace('"Language-Team: LANGUAGE <LL@li.org>\\n"','"Language-Team: Deutsch (Du)\\n"')
        res.append(b); continue
    mid=re.search(r'^msgid ((?:".*"\n?)+)',b,re.M)
    if not mid: res.append(b); continue
    key=''.join(re.findall(r'"(.*)"',mid.group(1)))
    ctx=re.search(r'^msgctxt "(.*)"',b,re.M)
    # Übersetzung mit Kontext („Kontext\x04Text“) hat Vorrang vor der ohne Kontext.
    tr=DE.get(ctx.group(1)+'\x04'+key, DE.get(key)) if ctx else DE.get(key)
    lines=[l for l in b.split('\n') if not l.startswith('msgstr')]
    if 'msgid_plural' in b:
        if isinstance(tr,tuple):
            lines+= [f'msgstr[0] "{tr[0]}"', f'msgstr[1] "{tr[1]}"']
        else:
            missing.append(key); lines+=['msgstr[0] ""','msgstr[1] ""']
    else:
        if tr is None and not key.startswith('http') and key!='Wir-mittendrin-Projekt': missing.append(key)
        lines.append(f'msgstr "{tr or ""}"')
    res.append('\n'.join(lines))
open(out,'w').write('\n\n'.join(res))
print('Fehlende Übersetzungen:', missing or 'keine')
sys.exit(1 if missing else 0)
