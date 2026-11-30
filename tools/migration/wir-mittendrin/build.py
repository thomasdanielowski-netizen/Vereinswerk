"""Baut das Importpaket „Wir mittendrin e. V.“ für Testinstallationen (Vorgriff Phase 7).

Liest die mit extract.mjs erfassten Inhalte (.local/migration/wir-mittendrin/inhalt.json und
medien/) und setzt sie nach der Zuordnung unten in Wir-mittendrin-Bausteine um. Diese Datei enthält
nur die Zuordnung (welche Inhaltselemente der Live-Seite wohin gehören), keine Texte des Vereins.
Ausnahme (ab 0.10.3.1, Entscheidung 30.11.2026): die selbst geschriebenen Fassungen in Einfacher und
Leichter Sprache in sprachfassungen/.

Ergebnis: dist/wir-mittendrin-import-wir-mittendrin-<version>.zip (Plugin, Inhalte, Medien).
Aufruf: python3 tools/migration/wir-mittendrin/build.py
"""
import html as htmlmod
import json
import os
import re
import zipfile

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(HERE, '..', '..', '..'))
CACHE = os.path.join(ROOT, '.local', 'migration', 'wir-mittendrin')
SLUG = 'wir-mittendrin-import-wir-mittendrin'
# Eigene Nummer des Importpakets (Entscheidung 30.11.2026): 0.10.3.1 = Theme/Core 0.10.3 plus
# Fassungen in Einfacher und Leichter Sprache. Theme und Core bleiben 0.10.3.
VERSION = '0.10.3.1'

data = json.load(open(os.path.join(CACHE, 'inhalt.json'), encoding='utf-8'))
PAGES = {p['slug']: p for p in data['pages']}
MEDIA = data['media']  # Pfad auf der Live-Seite → Dateiname in medien/

used_media = {}   # Dateiname → {'alt': …, 'review': bool}
review = []       # Liste „Bitte prüfen“


def media_key(src):
    """Medium aus dem Pfad der Live-Seite; merkt es für das Paket vor."""
    name = MEDIA.get(src)
    if not name:
        raise SystemExit(f'Medium fehlt im Cache: {src}')
    used_media.setdefault(name, {'alt': '', 'review': False})
    return name


def image_ref(img, fallback_alt):
    name = media_key(img['src'])
    alt = img.get('alt', '').strip()
    if not alt:
        alt = fallback_alt
        used_media[name]['review'] = True
    if not used_media[name]['alt']:
        used_media[name]['alt'] = alt
    return name, alt


def esc(s):
    return htmlmod.escape(s, quote=True)


def a(d):
    return json.dumps(d, ensure_ascii=False, separators=(',', ':'))


def links(s):
    """Interne Links und Dateien der Live-Seite auf die neue Installation umstellen."""
    def repl(m):
        href = m.group(1)
        if href.startswith('/fileadmin/') and href in MEDIA:
            return 'href="{{url:%s}}"' % media_key(href)
        if href.startswith('/') and not href.startswith('//'):
            # Seitenadresse erst beim Import auflösen (Permalink-Struktur der Installation, z. B. /index.php/…).
            path, _, frag = href.partition('#')
            slug = path.strip('/')
            if not slug:
                return 'href="{{home}}/%s"' % (('#' + frag) if frag else '')
            return 'href="{{page:%s}}%s"' % (slug, ('#' + frag) if frag else '')
        if href.startswith('mailto:'):
            return m.group(0)
        return m.group(0)
    return re.sub(r'href="([^"]*)"', repl, s)


def url_breaks(s):
    """Lange URLs als Linktext dürfen auf dem Smartphone umbrechen (sonst horizontaler Überlauf)."""
    return re.sub(r'>(https?://[^<]{25,})</a>', lambda m: '>' + re.sub(r'([/.?=&])', r'\1<wbr>', m.group(1)) + '</a>', s)


def clean(s):
    s = url_breaks(s.replace('<br><br>', '<br>').strip())
    s = re.sub(r'^(<br>)+|(<br>)+$', '', s)
    return links(s)


# ---------------------------------------------------------------------------------------------
# Blöcke
# ---------------------------------------------------------------------------------------------

def brandword(text):
    """Orange Wörter der Referenz (<mark>, aus `maincolortext`) → Stil „Markenwort“.

    Im Stil „Markenwort“ wird jedes <strong> orange; deshalb wird das übrige Fett entfernt und
    nur das Markierte zu <strong>. Ohne <mark> bleibt <strong> dunkel-fett wie in der Referenz.
    """
    if '<mark>' not in text:
        return text, False
    text = re.sub(r'</?strong>', '', text)
    return text.replace('<mark>', '<strong>').replace('</mark>', '</strong>'), True


def heading(text, level=2, align=''):
    attrs = {}
    if level != 2:
        attrs['level'] = level
    cls = 'wp-block-heading'
    if align:
        attrs['textAlign'] = align
        cls += f' has-text-align-{align}'
    text, marked = brandword(text)
    if marked:
        attrs['className'] = 'is-style-markenwort'
        cls += ' is-style-markenwort'
    head = f'<!-- wp:heading {a(attrs)} -->' if attrs else '<!-- wp:heading -->'
    return f'{head}\n<h{level} class="{cls}">{clean(text)}</h{level}>\n<!-- /wp:heading -->'


def para(text, align='', cls=''):
    attrs = {}
    classes = []
    if align:
        attrs['align'] = align
        classes.append(f'has-text-align-{align}')
    text, marked = brandword(text)
    if marked:
        cls = (cls + ' is-style-markenwort').strip()
    if cls:
        attrs['className'] = cls
        classes.append(cls)
    head = f'<!-- wp:paragraph {a(attrs)} -->' if attrs else '<!-- wp:paragraph -->'
    c = f' class="{" ".join(classes)}"' if classes else ''
    return f'{head}\n<p{c}>{clean(text)}</p>\n<!-- /wp:paragraph -->'


def listing(items, ordered=False):
    tag = 'ol' if ordered else 'ul'
    head = '<!-- wp:list {"ordered":true} -->' if ordered else '<!-- wp:list -->'
    lis = ''.join(f'<!-- wp:list-item -->\n<li>{clean(i)}</li>\n<!-- /wp:list-item -->' for i in items)
    return f'{head}\n<{tag} class="wp-block-list">{lis}</{tag}>\n<!-- /wp:list -->'


def table(rows):
    body = ''.join('<tr>' + ''.join(f'<td>{clean(c)}</td>' for c in r) + '</tr>' for r in rows)
    return f'<!-- wp:table -->\n<figure class="wp-block-table"><table><tbody>{body}</tbody></table></figure>\n<!-- /wp:table -->'


def buttons(links_, align=''):
    inner = []
    for l in links_:
        href = l['href']
        if href.startswith('/fileadmin/wirmittendrin/logo'):
            href = '{{url:logo.png}}'
        if href.startswith('http'):
            attr = f'href="{esc(href)}" target="_blank" rel="noreferrer noopener"'
        else:
            attr = links(f'href="{href}"')
        if l.get('secondary'):
            inner.append('<!-- wp:button {"className":"is-style-outline"} -->\n<div class="wp-block-button is-style-outline">'
                         f'<a class="wp-block-button__link wp-element-button" {attr}>{esc(l["text"])}</a></div>\n<!-- /wp:button -->')
        else:
            inner.append('<!-- wp:button -->\n<div class="wp-block-button">'
                         f'<a class="wp-block-button__link wp-element-button" {attr}>{esc(l["text"])}</a></div>\n<!-- /wp:button -->')
    head = '<!-- wp:buttons -->'
    cls = 'wp-block-buttons'
    if align == 'center':
        head = '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->'
        cls += ' is-content-justification-center'
    return f'{head}\n<div class="{cls}">' + '\n\n'.join(inner) + '</div>\n<!-- /wp:buttons -->'


def image(img, fallback_alt, ratio=None, style=None):
    name, alt = image_ref(img, fallback_alt)
    attrs = {'id': '__ID__', 'sizeSlug': 'large', 'linkDestination': 'none'}
    st = ''
    if ratio:
        attrs['aspectRatio'] = ratio
        attrs['scale'] = 'cover'
        st = f' style="aspect-ratio:{ratio};object-fit:cover"'
    cls = 'wp-block-image size-large'
    if style:
        attrs['className'] = style
        cls += ' ' + style
    head = '<!-- wp:image ' + a(attrs).replace('"__ID__"', '{{id:%s}}' % name) + ' -->'
    return f'{head}\n<figure class="{cls}"><img src="{{{{img:{name}}}}}" alt="{esc(alt)}" class="wp-image-{{{{id:{name}}}}}"{st}/></figure>\n<!-- /wp:image -->'


def slider(imgs, label, fallback_alt, ratio='1'):
    slides = []
    for img in imgs:
        slides.append('<!-- wp:wir-mittendrin/slide -->\n<div class="wp-block-wir-mittendrin-slide">'
                      + image(img, fallback_alt, ratio) + '</div>\n<!-- /wp:wir-mittendrin/slide -->')
    attrs = {'type': 'images', 'label': label, 'aspectRatio': ratio if '/' in ratio else f'{ratio}/1'}
    return (f'<!-- wp:wir-mittendrin/slider {a(attrs)} -->\n<div class="wp-block-wir-mittendrin-slider is-type-images">'
            '<div class="wp-block-wir-mittendrin-slider__track">' + '\n\n'.join(slides) + '</div></div>\n<!-- /wp:wir-mittendrin/slider -->')


def group(children, style='abschnitt-hell', name=None, align='full', layout=None):
    attrs = {}
    if name:
        attrs['metadata'] = {'name': name}
    if align:
        attrs['align'] = align
    cls = []
    if style:
        attrs['className'] = f'is-style-{style}'
        cls.append(f'is-style-{style}')
    attrs['layout'] = layout or {'type': 'constrained'}
    c = ' '.join(['wp-block-group'] + ([f'align{align}'] if align else []) + cls)
    return f'<!-- wp:group {a(attrs)} -->\n<div class="{c}">' + '\n\n'.join(children) + '</div>\n<!-- /wp:group -->'


def columns(cols, valign='center'):
    out = []
    for col in cols:
        out.append(f'<!-- wp:column {{"verticalAlignment":"{valign}"}} -->\n<div class="wp-block-column is-vertically-aligned-{valign}">'
                   + '\n\n'.join(col) + '</div>\n<!-- /wp:column -->')
    return (f'<!-- wp:columns {{"verticalAlignment":"{valign}","align":"wide"}} -->\n'
            f'<div class="wp-block-columns alignwide are-vertically-aligned-{valign}">' + '\n\n'.join(out) + '</div>\n<!-- /wp:columns -->')


def cover(img, children, fallback_alt, hero=False, minh=520):
    name, _ = image_ref(img, fallback_alt)
    attrs = {'url': '{{img:%s}}' % name, 'id': '__ID__', 'dimRatio': 50 if hero else 80, 'isDark': False,
             'minHeight': minh, 'minHeightUnit': 'px', 'align': 'full',
             'className': 'vw-hero is-style-welle-unten' if hero else 'is-style-welle-oben', 'layout': {'type': 'constrained'}}
    if not hero:
        attrs['overlayColor'] = 'base'
    head = '<!-- wp:cover ' + a(attrs).replace('"__ID__"', '{{id:%s}}' % name) + ' -->'
    dim = attrs['dimRatio']
    dim_cls = '' if dim == 50 else f' has-background-dim-{dim}'
    cls = 'wp-block-cover alignfull is-light ' + attrs['className']
    bg = ' has-base-background-color' if not hero else ''
    # Banner: Inhalt über die volle Containerbreite wie die Referenz (Vergleich Phase 7); sonst 760 px.
    layout = {'type': 'constrained', 'contentSize': '760px', 'justifyContent': 'center'} if not hero else {'type': 'default'}
    inner = group(children, style=None, align='wide', layout=layout)
    # Reihenfolge und Klassen wie die save-Funktion von core/cover (WordPress 7.1), sonst meldet der Editor „ungültiger Inhalt“.
    return (f'{head}\n<div class="{cls}" style="min-height:{minh}px">'
            f'<img class="wp-block-cover__image-background wp-image-{{{{id:{name}}}}}" alt="" src="{{{{img:{name}}}}}" data-object-fit="cover"/>'
            f'<span aria-hidden="true" class="wp-block-cover__background{bg}{dim_cls} has-background-dim"></span>'
            f'<div class="wp-block-cover__inner-container">{inner}</div></div>\n<!-- /wp:cover -->')


def downloads(files):
    items = []
    lis = []
    for f in files:
        name = media_key(f['href'])
        title = re.sub(r'\s*zum Download$', '', f['text']).strip()
        items.append({'id': '__%s__' % name, 'url': '{{url:%s}}' % name, 'title': title})
        lis.append(f'<li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="{{{{url:{name}}}}}" data-id="{{{{id:{name}}}}}">{esc(title)}</a></li>')
    attrs = a({'files': items})
    attrs = re.sub(r'"__(.+?)__"', lambda m: '{{id:%s}}' % m.group(1), attrs)
    return (f'<!-- wp:wir-mittendrin/downloads {attrs} -->\n<div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list">'
            + ''.join(lis) + '</ul></div>\n<!-- /wp:wir-mittendrin/downloads -->')


def bound(key):
    return (f'<!-- wp:paragraph {{"metadata":{{"bindings":{{"content":{{"source":"wir-mittendrin/organization","args":{{"key":"{key}"}}}}}}}},"className":"vw-bound-{key}"}} -->\n'
            f'<p class="vw-bound-{key}"></p>\n<!-- /wp:paragraph -->')


# ---------------------------------------------------------------------------------------------
# Inhaltselemente der Live-Seite → Blöcke
# ---------------------------------------------------------------------------------------------

def element(page, cid):
    def find(els):
        for e in els:
            if e.get('id') == cid:
                return e
            for col in e.get('cols', []):
                r = find(col)
                if r:
                    return r
        return None
    e = find(PAGES[page]['elements'])
    if not e:
        raise SystemExit(f'Element {cid} fehlt auf {page}')
    return e


def text_items(items, first_level=2, merge_headings=False, skip_images=True):
    """Text-Bausteine; Überschriften ohne Sprünge (erste = first_level, weitere eine Ebene tiefer)."""
    out = []
    seen_heading = False
    for i in items:
        t = i['t']
        if t.startswith('h') and len(t) == 2:
            if merge_headings and seen_heading:
                out.append(para(i['html'], i.get('align', ''), 'is-style-grosser-text'))
                continue
            level = first_level if not seen_heading else min(first_level + 1, 6)
            seen_heading = True
            out.append(heading(i['html'], level, i.get('align', '')))
        elif t == 'p':
            html = i['html']
            cls = ''
            if 'largetext' in html:
                cls = 'is-style-grosser-text'
                html = re.sub(r'</?span[^>]*>', '', html)
            out.append(para(html, i.get('align', ''), cls))
        elif t in ('ul', 'ol'):
            out.append(listing(i['items'], t == 'ol'))
        elif t == 'table':
            out.append(table(i['rows']))
        elif t == 'buttons':
            out.append(buttons(i['links'], i.get('align', '')))
    return out


def images_of(e):
    return [i for i in e.get('items', []) if i['t'] == 'img']


def hero(page, cid, alt):
    e = element(page, cid)
    img = images_of(e)[0]
    items = [i for i in e['items'] if i['t'] != 'img']
    children = []
    for i in items:
        if i['t'] == 'h1':
            children.append(heading(i['html'], 1))
        elif i['t'] == 'p':
            children.append(para(i['html']))
        elif i['t'] == 'buttons':
            children.append(buttons(i['links']))
    return cover(img, children, alt, hero=True)


def text_section(page, cid, style='abschnitt-hell', level=2, two_cols=False, name=None):
    e = element(page, cid)
    items = text_items(e['items'], level)
    if two_cols:
        items = [x for x in items]
    return group(items, style, name)


def text_columns(page, cid):
    """Fließtext in zwei Spalten wie `textcolumns` der Referenz (Absatzstil „Zwei Spalten“)."""
    paras = [i['html'] for i in element(page, cid)['items'] if i['t'] == 'p']
    return para('<br><br>'.join(paras), cls='is-style-zwei-spalten')


def text_block(page, cids, level=2):
    out = []
    for cid in cids:
        out += text_items(element(page, cid)['items'], level)
    return out


def text_image(page, cid, alt, style='abschnitt-hell', level=2, image_left=False):
    e = element(page, cid)
    imgs = images_of(e)
    texts = text_items([i for i in e['items'] if i['t'] != 'img'], level)
    if e.get('background'):
        names = {'startseite': 'Startseite', 'spenden': 'Spenden', 'anna-roles-haus': 'Anna-Roles-Haus', 'foerderprojekte': 'Förderprojekte'}
        review.append(f'{names.get(page, page)}: Das Hintergrundbild des Abschnitts „{" ".join(re.sub("<[^>]+>", "", e["items"][0].get("html", "").replace("<br>", " ")).split())[:40]}…“ '
                      '(AdobeStock, Lizenz laut Impressum) wurde bewusst nicht übernommen.')
    pic = [image(imgs[0], alt, '1', 'is-style-versetzter-schatten')] if imgs else []
    cols = [pic, texts] if image_left else [texts, pic]
    return group([columns([c for c in cols if c])], style)


def slider_text(page, grid, label, alt, level=2):
    g = element(page, grid)
    cols = []
    for col in g['cols']:
        blocks = []
        for e in col:
            if e['type'] == 'imageslider':
                blocks.append(slider(images_of(e), label, alt))
            else:
                blocks += text_items(e['items'], level)
        cols.append(blocks)
    return group([columns(cols)])


def on_image(page, cid, alt, merge=False):
    e = element(page, cid)
    img = images_of(e)[0]
    children = text_items([i for i in e['items'] if i['t'] != 'img'], 2, merge_headings=merge)
    return cover(img, children, alt, hero=False, minh=420)


def orange_box(children, img=None, alt=''):
    box = ('<!-- wp:group {"className":"is-style-abschnitt-akzent","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->\n'
           '<div class="wp-block-group is-style-abschnitt-akzent" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">'
           + '\n\n'.join(children) + '</div>\n<!-- /wp:group -->')
    cols = [[box]]
    if img:
        cols.append([image(img, alt, None, 'is-style-versetzter-schatten')])
    return group([columns(cols)])


def block_ref(key):
    return '<!-- wp:block {"ref":{{block:%s}}} /-->' % key


def legal_note():
    return group([para('<strong>Hinweis für die Testinstallation:</strong> Dieser Text stammt unverändert von der bisherigen Webseite. '
                       'Vor der Veröffentlichung bitte aktualisieren lassen (u. a. TMG → DDG, neue Technik wie WordPress, Formular, '
                       'Einbettungen). Keine Rechtsberatung.')], 'hinweis-warnung', align='wide')


def legal_page(page, alt, title):
    blocks = []
    for e in PAGES[page]['elements']:
        if e['type'] in ('banner', 'shortcut', 'header', 'div'):
            continue
        blocks += text_items(e.get('items', []), 2)
    # Überschriftenebenen der ganzen Seite ohne Sprünge. Unterseiten-Banner mit dem Seitentitel
    # (Abweichung A10: nicht das Startseiten-Banner der alten Seite).
    return title_hero(page, alt, title) + '\n\n' + group([legal_note()] + blocks, 'abschnitt-hell')


def title_hero(page, alt, title):
    """Banner wie auf der Live-Seite, mit dem Seitentitel als einziger H1."""
    e = next(x for x in PAGES[page]['elements'] if x['type'] == 'banner')
    return cover(images_of(e)[0], [heading(esc(title), 1)], alt, hero=True, minh=360)


# ---------------------------------------------------------------------------------------------
# Zuordnung (Element-IDs der Live-Seite, Stand Analyse 27.11.2026)
# ---------------------------------------------------------------------------------------------
ALT_BANNER = 'Gruppe mit Luftballons (Alternativtext bitte prüfen)'
ALT_GROUP = 'Gruppenfoto aus dem Vereinsleben (Alternativtext bitte prüfen)'
ALT_HOUSE = 'Anna-Roles-Haus in Köln'


def page_start():
    start = 'startseite'
    return '\n\n'.join([
        hero(start, 'c137', ALT_BANNER),
        group(text_items(element(start, 'c155')['items'], 2)
              + [text_columns(start, 'c156')]
              + text_items(element(start, 'c157')['items'], 3)),
        slider_text(start, 'c161', 'Fotos vom Anna-Roles-Haus', ALT_HOUSE),
        slider_text(start, 'c189', 'Fotos der Hühner', 'Hühner des Vereins'),
        text_image(start, 'c205', 'Foto vom Sommerfest (Alternativtext bitte prüfen)', 'abschnitt-alternativ'),
        block_ref('geben'),
        block_ref('kontaktbox'),
        map_section(start, 'c246'),
    ])


def map_section(page, cid):
    e = element(page, cid)
    geo = e.get('geo') or {}
    url = f'https://www.openstreetmap.org/?mlat={geo.get("lat")}&mlon={geo.get("lng")}#map=17/{geo.get("lat")}/{geo.get("lng")}'
    review.append('Startseite, „So finden Sie uns“: Statt der Mapbox-Karte gibt es einen Link zu OpenStreetMap und das Kartenbild '
                  'des Themes (Platzhalter). Das Kartenbild der alten Seite (Google-Maps-Ausschnitt) wurde wegen unklarer Rechte nicht übernommen.')
    img = ('<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->\n'
           '<figure class="wp-block-image size-full"><img src="{{theme}}/assets/images/vorlagen/karte.svg" alt="Kartenausschnitt (Platzhalter)" '
           'style="aspect-ratio:16/10;object-fit:cover"/></figure>\n<!-- /wp:image -->')
    text = [heading('So finden Sie uns', 2), bound('address'),
            buttons([{'href': url, 'text': 'Karte bei OpenStreetMap öffnen', 'secondary': True}])]
    return group([columns([[img], text])])


def page_anna():
    p = 'anna-roles-haus'
    return '\n\n'.join([
        hero(p, 'c272', ALT_HOUSE),
        text_image(p, 'c175', ALT_HOUSE),
        group(text_block(p, ['c177']) + [slider(images_of(element(p, 'c180')), 'Fotos vom Anna-Roles-Haus', ALT_HOUSE, '3/2')], 'abschnitt-alternativ'),
        on_image(p, 'c200', ALT_HOUSE),
        block_ref('kontaktbox'),
        block_ref('geben'),
    ])


def page_about():
    p = 'ueber-uns'
    board = ('<!-- wp:group {"metadata":{"name":"Vorstand"},"align":"full","className":"is-style-abschnitt-alternativ","layout":{"type":"constrained"}} -->\n'
             '<div class="wp-block-group alignfull is-style-abschnitt-alternativ">'
             + heading(element(p, 'c237')['items'][0]['html'], 2)
             + '\n\n<!-- wp:query {"queryId":82,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_person","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmGroup":"vorstand"},"align":"wide"} -->\n'
             '<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards wm-person-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->\n'
             '<!-- wp:group {"className":"is-style-karte vw-post-card wm-person-card","layout":{"type":"constrained"}} -->\n'
             '<div class="wp-block-group is-style-karte vw-post-card wm-person-card"><!-- wp:post-title {"level":3} /-->\n\n'
             '<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /--></div>\n<!-- /wp:group -->\n'
             '<!-- /wp:post-template --></div>\n<!-- /wp:query --></div>\n<!-- /wp:group -->')
    return '\n\n'.join([
        hero(p, 'c206', ALT_BANNER),
        group(text_block(p, ['c209'])
              + [text_columns(p, 'c208')]),
        board,
    ])


def people():
    out = []
    g = element('ueber-uns', 'c238')
    order = 0
    for col in g['cols']:
        for e in col:
            for i in e['items']:
                parts = [x.strip() for x in re.split('<br>', i.get('html', '')) if x.strip()]
                if len(parts) == 2:
                    order += 1
                    out.append({'name': re.sub('<[^>]+>', '', parts[1]), 'role': re.sub('<[^>]+>', '', parts[0]), 'order': order})
    # Reihenfolge wie auf der Live-Seite zeilenweise lesen: Vorsitz zuerst.
    rank = ['Vorsitzende', 'Stellvertretende Vorsitzende', 'Kassenwart', 'Schriftführerin', 'Beisitzerin']
    out.sort(key=lambda x: rank.index(x['role']) if x['role'] in rank else 99)
    for n, x in enumerate(out, 1):
        x['order'] = n
    return out


def project(slug, title_from, grid_ids, label, alt):
    """Projekt aus Text- und Slider-Elementen der Seite Förderprojekte."""
    p = 'foerderprojekte'
    texts = []
    imgs = []
    title = None
    for gid in grid_ids:
        g = element(p, gid)
        for col in g.get('cols', [[g]]):
            for e in col:
                if e['type'] == 'imageslider':
                    imgs += images_of(e)
                else:
                    for i in e['items']:
                        if i['t'].startswith('h') and title is None:
                            title = re.sub('<[^>]+>', '', i['html']).strip()
                            continue
                        texts.append(i)
    body = text_items(texts, 2)
    if imgs:
        body.append(slider(imgs, label, alt, '4/3'))
    first = next((i for i in texts if i['t'] == 'p'), None)
    excerpt = re.sub('<[^>]+>', '', (first or {}).get('html', '').replace('<br>', ' '))
    excerpt = excerpt[:220].rsplit(' ', 1)[0] + ' …' if len(excerpt) > 230 else excerpt
    name, _ = image_ref(imgs[0], alt)
    return {'slug': slug, 'title': title.replace('Unser ', '').replace('Unsere ', ''), 'excerpt': excerpt, 'image': name,
            'status': 'laufend', 'content': '\n\n'.join(body)}


def projects():
    out = [
        project('snoezelraum', 'Snoezelraum', ['c210'], 'Fotos vom Snoezelraum', 'Snoezelraum im Anna-Roles-Haus'),
        project('huehner', 'Hühner', ['c213', 'c235'], 'Fotos der Hühner', 'Hühner im Garten des Anna-Roles-Hauses (Alternativtext bitte prüfen)'),
        project('karnevals-fussgruppe', 'Karneval', ['c231'], 'Fotos der Fußgruppe', 'Fußgruppe im Wahner Karnevalszug (Alternativtext bitte prüfen)'),
    ]
    review.append('Förderprojekte: Für alle drei Projekte ist der Status „laufend“ nur ein Vorschlag; Beginn, Ende und ggf. Finanzierungsziel fehlen.')
    return out


def page_projects():
    p = 'foerderprojekte'
    overview = open(os.path.join(HERE, 'projektuebersicht.html'), encoding='utf-8').read().strip()
    return '\n\n'.join([
        hero(p, 'c166', ALT_BANNER),
        text_image(p, 'c167', ALT_GROUP),
        overview.replace('{{heading}}', heading(element(p, 'c169')['items'][0]['html'], 2)),
        on_image(p, 'c216', ALT_GROUP, merge=True),
        block_ref('kontaktbox'),
    ])


def page_friends():
    p = 'freunde-foerderer'
    review.append('Freunde & Förderer: Die Dankesliste (Privatpersonen, Firmen und Vereine) ist von der alten Seite übernommen – bitte auf Aktualität und Einverständnis prüfen.')
    return '\n\n'.join([
        hero(p, 'c219', ALT_BANNER),
        group(text_block(p, ['c221'])
              + [text_columns(p, 'c222')]),
        orange_box(text_items(element(p, 'c226')['items'], 2)),
        block_ref('geben'),
        block_ref('kontaktbox'),
    ])


def page_donate():
    p = 'spenden'
    thanks = element(p, 'c277')
    thanks_img = images_of(thanks)[-1]
    logo_box = element(p, 'c188')
    review.append('Spenden: Den Hinweis zur 300-€-Grenze ohne Spendenbescheinigung bitte prüfen (aus der alten Seite übernommen).')
    review.append('Spenden: Der QR-Code wird jetzt aus den Bankdaten erzeugt (GiroCode). Bitte einmal mit einer Banking-App testen.')
    return '\n\n'.join([
        hero(p, 'c182', ALT_BANNER),
        text_image(p, 'c185', ALT_GROUP),
        group([heading('Spendenkonto', 2),
               '<!-- wp:wir-mittendrin/donation {"purpose":"Spende Wir mittendrin","showLinks":true} /-->']
              # PayPal steht in der Spendenbox; der Knopf der alten Seite entfällt.
              + text_items([i for i in element(p, 'c186')['items'] if i['t'] != 'buttons'], 3), 'abschnitt-alternativ'),
        on_image(p, 'c187', ALT_BANNER),
        orange_box(text_items(thanks['items'], 2), thanks_img, 'Unternehmensgruppe Peters (Alternativtext bitte prüfen)'),
        group([columns([[image(images_of(logo_box)[0], 'Logo von Wir mittendrin e. V.')],
                        text_items([i for i in logo_box['items'] if i['t'] != 'img'], 2)])]),
    ])


def page_contact():
    p = 'kontakt'
    files = element(p, 'c275')['files'] + element(p, 'c276')['files']
    review.append('Kontakt: Nachrichten aus dem Kontaktformular gehen in der Testinstallation an die Admin-Adresse dieser Installation, '
                  'nicht an den Verein. Für den Betrieb unter „Formulare › Kontaktformular › Empfänger“ ändern.')
    review.append('Kontakt: Der Mitgliedsantrag trägt das Datum 03.11.2025 und im Dateinamen den Tippfehler „Mietgliedsantrag“ – bitte prüfen.')
    box = element(p, 'c192')
    return '\n\n'.join([
        hero(p, 'c230', ALT_BANNER),
        orange_box(text_items([i for i in box['items'] if i['t'] != 'img'], 2), images_of(box)[0], 'Bild zum Kontakt (Alternativtext bitte prüfen)'),
        group([columns([
            [heading(element(p, 'c195')['items'][0]['html'], 2), '<!-- wp:wir-mittendrin/form {"formId":{{form:contact}}} /-->'],
            [heading('Zum Herunterladen', 2), downloads(files),
             para('Sie möchten Mitglied werden? <a href="{{page:mitglied-werden}}">Alles zur Mitgliedschaft</a>')],
        ], valign='top')]),
    ])


def page_member():
    p = 'kontakt'
    files = element(p, 'c275')['files']
    return '\n\n'.join([
        title_hero(p, ALT_BANNER, 'Mitglied werden'),
        group([heading('Mitgliedsantrag', 2),
               para('Sie möchten den Verein Wir mittendrin e. V. als Mitglied unterstützen? Laden Sie den Mitgliedsantrag herunter '
                    'oder schreiben Sie uns unverbindlich – wir melden uns bei Ihnen.'),
               downloads(files)]),
        group([heading('Unverbindlich anfragen', 2), '<!-- wp:wir-mittendrin/form {"formId":{{form:membership}}} /-->'], 'abschnitt-alternativ'),
    ])


def synced_blocks():
    start = 'startseite'
    k = element(start, 'c164')
    geben = on_image(start, 'c163', ALT_GROUP)
    kontakt = orange_box(text_items([i for i in k['items'] if i['t'] != 'img'], 2), images_of(k)[0], 'Bild zum Kontakt (Alternativtext bitte prüfen)')
    return [
        {'key': 'kontaktbox', 'title': 'Kontaktbox (Wir mittendrin)', 'content': kontakt},
        {'key': 'geben', 'title': 'Geben, fördern und erhalten! (Wir mittendrin)', 'content': geben},
    ]


# ---------------------------------------------------------------------------------------------
# Fassungen in Einfacher und Leichter Sprache (Importpaket 0.10.3.1)
# ---------------------------------------------------------------------------------------------
# Die Texte stehen redaktionell geschrieben in sprachfassungen/<seite>.<einfach|leicht>.txt
# (Ausnahme von „keine Vereinstexte im Repository“, Entscheidung des Auftraggebers vom 30.11.2026).
# Format: siehe sprachfassungen/LIESMICH.md.

LANG_DIR = os.path.join(HERE, 'sprachfassungen')
LANG_FORMS = {
    'einfach': {'form': 'simple', 'suffix': 'einfache-sprache', 'label': 'Einfache Sprache'},
    'leicht': {'form': 'easy', 'suffix': 'leichte-sprache', 'label': 'Leichte Sprache'},
}
SRC_OF = {name: src for src, name in MEDIA.items()}
language_media = set()


def named(name, alt=''):
    """Medium der Mediathek über seinen Dateinamen (dieselbe Datei wie im Original, kein Duplikat)."""
    if name not in SRC_OF:
        raise SystemExit(f'Sprachfassungen: unbekanntes Medium {name}')
    language_media.add(name)
    return {'src': SRC_OF[name], 'alt': alt}


def inline(text):
    """Text einer Zeile: HTML maskieren, **fett** und [Linktext](/adresse/) umsetzen."""
    s = esc(text)
    s = re.sub(r'\*\*(.+?)\*\*', r'<strong>\1</strong>', s)
    s = re.sub(r'\[([^\]]+)\]\(([^)\s]+)\)', lambda m: f'<a href="{m.group(2)}">{m.group(1)}</a>', s)
    # Projekte haben keine Seitenadresse: {{project:…}} löst das Import-Plugin auf.
    return re.sub(r'href="projekt:([a-z0-9-]+)"', r'href="{{project:\1}}"', s)


def map_image():
    return ('<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->\n'
            '<figure class="wp-block-image size-full"><img src="{{theme}}/assets/images/vorlagen/karte.svg" alt="Kartenausschnitt (Platzhalter)" '
            'style="aspect-ratio:16/10;object-fit:cover"/></figure>\n<!-- /wp:image -->')


def board_query(query_id):
    return ('<!-- wp:query {"queryId":%d,"query":{"perPage":48,"pages":0,"offset":0,"postType":"vw_person","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"wmGroup":"vorstand"},"align":"wide"} -->\n'
            '<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"vw-post-cards wm-person-grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->\n'
            '<!-- wp:group {"className":"is-style-karte vw-post-card wm-person-card","layout":{"type":"constrained"}} -->\n'
            '<div class="wp-block-group is-style-karte vw-post-card wm-person-card"><!-- wp:post-title {"level":3} /-->\n\n'
            '<!-- wp:wir-mittendrin/details {"fields":["role"],"layout":"inline","className":"wm-person-role"} /--></div>\n<!-- /wp:group -->\n'
            '<!-- /wp:post-template --></div>\n<!-- /wp:query -->') % query_id


def lang_blocks(lines, ctx):
    """Zeilen eines Abschnitts → Blöcke (Absätze, Überschriften, Listen, Knöpfe, Bausteine)."""
    out, para_lines, items, btns = [], [], [], []

    def flush():
        nonlocal para_lines, items, btns
        if para_lines:
            out.append(para('<br>'.join(inline(x) for x in para_lines)))
        if items:
            out.append(listing([inline(x) for x in items]))
        if btns:
            out.append(buttons(btns))
        para_lines, items, btns = [], [], []

    for raw in lines:
        line = raw.rstrip()
        if not line.strip():
            flush()
            continue
        m = re.match(r'^(#{1,4}) (.+)$', line)
        if m:
            flush()
            out.append(heading(inline(m.group(2)), len(m.group(1))))
            continue
        if line.startswith('- '):
            if para_lines or btns:
                flush()
            items.append(line[2:])
            continue
        m = re.match(r'^\[(Knopf2?): (.+?) -> (\S+)\]$', line)
        if m:
            if para_lines or items:
                flush()
            btns.append({'text': m.group(2), 'href': m.group(3), 'secondary': m.group(1) == 'Knopf2'})
            continue
        m = re.match(r'^\[(\w[\w-]*)(?:: (.+))?\]$', line)
        if m:
            flush()
            kind, arg = m.group(1), (m.group(2) or '')
            parts = [p.strip() for p in arg.split('|')]
            if kind == 'bild':
                ratio = parts[2] if len(parts) > 2 else '1'
                out.append(image(named(parts[0], parts[1]), parts[1], ratio, 'is-style-versetzter-schatten'))
            elif kind == 'foto':
                out.append(image(named(parts[0], parts[1]), parts[1], None, 'is-style-versetzter-schatten'))
            elif kind == 'slider':
                files = [f.strip() for f in parts[2].split(',')]
                ratio = parts[3] if len(parts) > 3 else '1'
                out.append(slider([named(f, parts[1]) for f in files], parts[0], parts[1], ratio))
            elif kind == 'adresse':
                out.append(bound('address'))
            elif kind == 'osm':
                geo = element('startseite', 'c246').get('geo') or {}
                url = f'https://www.openstreetmap.org/?mlat={geo.get("lat")}&mlon={geo.get("lng")}#map=17/{geo.get("lat")}/{geo.get("lng")}'
                out.append(buttons([{'href': url, 'text': parts[0], 'secondary': True}]))
            elif kind == 'kartenbild':
                out.append(map_image())
            elif kind == 'spendenbox':
                out.append('<!-- wp:wir-mittendrin/donation {"purpose":"Spende Wir mittendrin","showLinks":true} /-->')
            elif kind == 'formular':
                out.append('<!-- wp:wir-mittendrin/form {"formId":{{form:%s}}} /-->' % parts[0])
            elif kind == 'downloads':
                files = []
                for entry in arg.split(';'):
                    fname, title = [x.strip() for x in entry.split('=', 1)]
                    named(fname)
                    files.append({'href': SRC_OF[fname], 'text': title})
                out.append(downloads(files))
            elif kind == 'vorstand':
                ctx['query'] += 1
                out.append(board_query(ctx['query']))
            else:
                raise SystemExit(f'{ctx["file"]}: unbekannter Baustein [{kind}]')
            continue
        if items or btns:
            flush()
        para_lines.append(line.strip())
    flush()
    return out


def draft_note(form):
    if form == 'leicht':
        text = ('<strong>Hinweis für den Verein:</strong> Diese Seite in Leichter Sprache ist ein Entwurf. '
                'Bitte vor der Veröffentlichung prüfen lassen, am besten von einer Prüfgruppe mit Menschen mit Lernschwierigkeiten. '
                'Danach diesen Hinweis löschen.')
    else:
        text = ('<strong>Hinweis für den Verein:</strong> Diese Seite in Einfacher Sprache ist ein Entwurf. '
                'Bitte vor der Veröffentlichung inhaltlich und sprachlich prüfen lassen. Danach diesen Hinweis löschen.')
    return group([para(text)], 'hinweis-info', name='Hinweis: Entwurf', align='wide')


def lang_page(path):
    """Eine Sprachfassung aus ihrer Textdatei bauen."""
    fname = os.path.basename(path)
    base, form, _ = fname.rsplit('.', 2)
    ctx = {'file': fname, 'query': 90}
    sections = []
    current = None
    for line in open(path, encoding='utf-8').read().split('\n'):
        if line.startswith('== '):
            current = {'head': line[3:].strip(), 'lines': []}
            sections.append(current)
        elif line.startswith('//') or current is None:
            continue
        else:
            current['lines'].append(line)
    blocks = []
    for n, sec in enumerate(sections):
        kind, _, arg = sec['head'].partition(' ')
        parts = [p.strip() for p in arg.split('|')] if arg else []
        if kind in ('spalten', 'spalten-oben'):
            cols, col = [], []
            lines = sec['lines']
            intro = []
            if '|||' in [x.strip() for x in lines]:
                cut = [x.strip() for x in lines].index('|||')
                intro, lines = lang_blocks(lines[:cut], ctx), lines[cut + 1:]
            for line in lines:
                if line.strip() == '--':
                    cols.append(col)
                    col = []
                else:
                    col.append(line)
            cols.append(col)
            children = intro + [columns([lang_blocks(c, ctx) for c in cols], 'top' if kind == 'spalten-oben' else 'center')]
        else:
            children = lang_blocks(sec['lines'], ctx)
        if kind == 'banner':
            minh = int(parts[2]) if len(parts) > 2 else 520
            blocks.append(cover(named(parts[0], parts[1]), children, parts[1], hero=True, minh=minh))
            blocks.append(group([draft_note(form)], 'abschnitt-hell'))
        elif kind in ('abschnitt', 'spalten', 'spalten-oben'):
            blocks.append(group(children, parts[0] if parts else 'abschnitt-hell'))
        elif kind == 'hinweis':
            blocks.append(group([group(children, 'hinweis-' + (parts[0] if parts else 'warnung'), align='wide')], 'abschnitt-hell'))
        elif kind == 'hintergrund':
            blocks.append(cover(named(parts[0], parts[1]), children, parts[1], hero=False, minh=420))
        elif kind == 'kasten':
            img = named(parts[0], parts[1]) if parts else None
            blocks.append(orange_box(children, img, parts[1] if parts else ''))
        elif kind == 'karte':
            blocks.append(group([columns([[map_image()], children])]))
        else:
            raise SystemExit(f'{fname}: unbekannter Abschnitt == {kind}')
    if not blocks or not sections[0]['head'].startswith('banner'):
        raise SystemExit(f'{fname}: erste Zeile muss ein Banner sein')
    return base, form, '\n\n'.join(blocks)


def language_pages(pages, projects_):
    """Alle Sprachfassungen: Titel „Original – Einfache Sprache“, Adresse „original-einfache-sprache“."""
    titles = {p['slug']: p['title'] for p in pages}
    titles.update({'projekt-' + p['slug']: p['title'] for p in projects_})
    out = []
    files = sorted(f for f in os.listdir(LANG_DIR) if f.endswith('.txt'))
    for f in files:
        base, form, content = lang_page(os.path.join(LANG_DIR, f))
        if base not in titles:
            raise SystemExit(f'Sprachfassungen: {f} gehört zu keiner Seite und keinem Projekt')
        info = LANG_FORMS[form]
        slug = (base[len('projekt-'):] if base.startswith('projekt-') else base) + '-' + info['suffix']
        out.append({
            'slug': slug,
            'title': f'{titles[base]} – {info["label"]}',
            'form': info['form'],
            'original': ('project:' + base[len('projekt-'):]) if base.startswith('projekt-') else base,
            'template': 'page-ohne-titel',
            'content': content,
        })
    expected = len(titles) * 2
    if len(out) != expected:
        raise SystemExit(f'Sprachfassungen: {len(out)} statt {expected} Dateien')
    known = {p['slug'] for p in pages} | {l['slug'] for l in out}
    projects_known = {p['slug'] for p in projects_}
    for l in out:
        for target in re.findall(r'\{\{project:([^}]+)\}\}', l['content']):
            if target not in projects_known:
                raise SystemExit(f'Sprachfassungen: {l["slug"]} verlinkt das unbekannte Projekt {target}')
        for target in re.findall(r'\{\{page:([^}#]+)\}\}', l['content']):
            if target not in known:
                raise SystemExit(f'Sprachfassungen: {l["slug"]} verlinkt die unbekannte Seite {target}')
    return out


def organization():
    spenden = element('spenden', 'c183')
    bank = [re.sub('<[^>]+>', '', x).strip() for x in spenden['items'][1]['html'].split('<br>')]
    iban = next(x for x in bank if x.startswith('IBAN')).split(':', 1)[1].strip().replace(' ', '')
    bic = next(x for x in bank if x.startswith('BIC')).split(':', 1)[1].strip()
    footer = PAGES['startseite']['footer']
    email = footer[0].strip()
    addr = [x.strip() for x in footer[1].split('\n')]
    postal, city = addr[2].split(' ', 1)
    paypal = next(l['href'] for i in element('spenden', 'c186')['items'] if i['t'] == 'buttons' for l in i['links'] if 'paypal' in l['href'])
    receipt = re.sub('<[^>]+>', '', element('spenden', 'c185')['items'][2]['html']).replace('<br>', ' ')
    return {
        'organization': {
            'name': addr[0], 'description': re.sub('<[^>]+>', '', PAGES['startseite']['description']),
            'street': addr[1], 'postal_code': postal, 'city': city, 'email': email, 'phone': '',
            'account_holder': addr[0], 'bank_name': bank[0], 'iban': iban, 'bic': bic,
        },
        'donations': {'default_purpose': 'Spende Wir mittendrin', 'paypal_url': paypal, 'receipt_note': receipt[:600]},
    }


def main():
    pages = [
        {'slug': 'startseite', 'title': 'Startseite', 'content': page_start(), 'front': True},
        {'slug': 'anna-roles-haus', 'title': 'Anna-Roles-Haus', 'content': page_anna(), 'menu': 1, 'template': 'page-ohne-titel'},
        {'slug': 'ueber-uns', 'title': 'Über uns', 'content': page_about(), 'menu': 2, 'template': 'page-ohne-titel'},
        {'slug': 'foerderprojekte', 'title': 'Förderprojekte', 'content': page_projects(), 'menu': 3, 'template': 'page-ohne-titel'},
        {'slug': 'freunde-foerderer', 'title': 'Freunde & Förderer', 'content': page_friends(), 'menu': 4, 'template': 'page-ohne-titel'},
        {'slug': 'mitglied-werden', 'title': 'Mitglied werden', 'content': page_member(), 'template': 'page-ohne-titel'},
        {'slug': 'kontakt', 'title': 'Kontakt', 'content': page_contact(), 'menu': 6, 'template': 'page-ohne-titel'},
        {'slug': 'spenden', 'title': 'Spenden', 'content': page_donate(), 'template': 'page-ohne-titel'},
        {'slug': 'impressum', 'title': 'Impressum', 'content': legal_page('impressum', ALT_BANNER, 'Impressum'), 'template': 'page-ohne-titel'},
        {'slug': 'datenschutz', 'title': 'Datenschutzerklärung', 'content': legal_page('datenschutz', ALT_BANNER, 'Datenschutzerklärung'),
         'privacy': True, 'template': 'page-ohne-titel'},
    ]
    review.append('Impressum und Datenschutzerklärung: unverändert von der alten Seite übernommen und mit einem Hinweis versehen – vor der Veröffentlichung aktualisieren lassen (keine Rechtsberatung).')
    review.append('Neue Seite „Mitglied werden“ (Vorschlag aus dem Migrationskonzept): Text, Beitragshöhen und Mitgliedsarten ergänzen.')
    review.append('Logo: aus der SVG-Datei der alten Seite als PNG erzeugt. Für die neue Seite das Logo als SVG/PNG in Originalqualität vom Verein verwenden.')
    review.append('Bilder: Es sind die verkleinerten Fassungen der alten Seite. Originale in voller Auflösung und Nutzungsrechte (Einverständnis abgebildeter Personen) beim Verein klären.')
    project_list = projects()
    original_media = set(used_media)
    lang = language_pages(pages, project_list)
    extra = sorted(language_media - original_media)
    if extra:
        # „Ergänzen“ in bestehenden Installationen legt keine Medien an: nur Medien der Originalseiten.
        raise SystemExit(f'Sprachfassungen: Medien, die keine Originalseite nutzt: {extra}')
    review.append('Einfache und Leichte Sprache: Alle 26 Fassungen (10 Seiten, 3 Projekte) sind redaktionelle Entwürfe ohne Prüfung. '
                  'Bitte inhaltlich und sprachlich prüfen lassen; Leichte Sprache am besten von einer Prüfgruppe mit Menschen mit Lernschwierigkeiten. '
                  'Danach den Hinweis „Entwurf“ oben auf jeder Fassung löschen.')
    review.append('Impressum und Datenschutzerklärung in Einfacher und Leichter Sprache: erklären nur und verweisen auf die vollständige Fassung. '
                  'Vor der Veröffentlichung rechtlich prüfen lassen (keine Rechtsberatung), zusammen mit der Aktualisierung der Originale.')
    review.append('Einfache und Leichte Sprache: Formular, Spendenbox und Vorstandsliste kommen aus „Wir-mittendrin Core“ und sind in Alltagssprache beschriftet. '
                  'Der Vorstand steht in Leichter Sprache als fester Text – bei Änderungen im Vorstand dort anpassen.')
    review.append('Einfache und Leichte Sprache, Förderprojekte: Die Fassungen der Projekte sind eigene Seiten. Die Werkzeugleiste zeigt auf den Projektseiten '
                  'keinen Link zu ihnen (die Zuordnung gibt es nur für Seiten); die Fassungen verlinken dafür auf das Projekt und zurück.')
    review.append('Anna-Roles-Haus in Einfacher und Leichter Sprache: Den Begriff „teilstationäre Einrichtung“ der Originalseite habe ich nicht übernommen, '
                  'weil er ohne Rückfrage nicht sicher zu erklären ist. Bitte ergänzen, falls wichtig.')
    site = {
        'title': 'Wir mittendrin e.V.',
        'tagline': 'Wir Mittendrin statt außen vor',
        **organization(),
        'layout': {'header_button_label': 'Jetzt spenden', 'header_button_url': '{{page:spenden}}'},
        'design': 'tradition',
        'people': people(),
        'projects': project_list,
        'forms': [
            {'key': 'contact', 'kind': 'contact', 'title': 'Kontaktformular'},
            {'key': 'membership', 'kind': 'membership', 'title': 'Mitgliedschaftsanfrage'},
        ],
        'blocks': synced_blocks(),
        'pages': pages,
        'language_pages': lang,
        # Werkzeugleiste mit der Funktion „Einfache und Leichte Sprache“ einschalten (Entscheidung 30.11.2026).
        'toolbar': {'enabled': True, 'f_language': True},
    }
    alt_missing = sorted(n for n, m in used_media.items() if m['review'])
    if alt_missing:
        review.append(f'Alternativtexte: {len(alt_missing)} Bilder hatten auf der alten Seite keinen Alternativtext; hier steht ein Vorschlag mit „(Alternativtext bitte prüfen)“.')
    used_media.setdefault('logo.png', {'alt': 'Logo von Wir mittendrin e. V.', 'review': False})
    used_media.setdefault('logo-icon.png', {'alt': 'Bildzeichen von Wir mittendrin e. V.', 'review': False})
    site['media'] = used_media
    # Weiterleitungen (Abschnitt 4 im Migrationskonzept): Seiten behalten ihre Adresse; umgeleitet
    # werden Dokumente, der Logo-Download und die TYPO3-Sitemap. Ziele von Dateien stehen erst
    # nach dem Import fest ({{url:…}}); das Importpaket erzeugt daraus die CSV für „Redirection“.
    redirects = [{'source': src, 'target': '{{url:%s}}' % name}
                 for src, name in sorted(MEDIA.items()) if name.lower().endswith('.pdf') and name in used_media]
    redirects += [
        {'source': '/fileadmin/wirmittendrin/logo.svg', 'target': '{{url:logo.png}}'},
        {'source': '/sitemap.xml', 'target': '/wp-sitemap.xml'},
        {'source': '/sitemap/', 'target': '/'},
    ]
    site['redirects'] = redirects
    review.append('Weiterleitungen: nach dem Import unter „Werkzeuge › Wir mittendrin importieren“ als CSV für das Plugin '
                  '„Redirection“ herunterladen. „/sitemap/“ zeigt dort auf die Startseite – bitte entscheiden, ob es so bleiben soll.')
    site['review'] = review
    site['source'] = {'url': data['quelle'], 'fetched': data['abgerufen']}

    staging = os.path.join(CACHE, 'paket', SLUG)
    if os.path.isdir(staging):
        for base, dirs, files in os.walk(staging, topdown=False):
            for f in files:
                os.remove(os.path.join(base, f))
            for d in dirs:
                os.rmdir(os.path.join(base, d))
    os.makedirs(staging, exist_ok=True)
    out = os.path.join(ROOT, 'dist', f'{SLUG}-{VERSION}.zip')
    os.makedirs(os.path.dirname(out), exist_ok=True)
    plugin = open(os.path.join(HERE, 'plugin', f'{SLUG}.php'), encoding='utf-8').read().replace('{{version}}', VERSION)
    entries = [(f'{SLUG}/{SLUG}.php', plugin.encode()),
               (f'{SLUG}/data/site.json', json.dumps(site, ensure_ascii=False, indent='\t').encode())]
    for name in sorted(used_media):
        entries.append((f'{SLUG}/medien/{name}', open(os.path.join(CACHE, 'medien', name), 'rb').read()))
    with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
        for arc, content in entries:
            info = zipfile.ZipInfo(arc, date_time=(2026, 1, 1, 0, 0, 0))
            info.compress_type = zipfile.ZIP_DEFLATED
            info.external_attr = 0o644 << 16
            z.writestr(info, content)
            target = os.path.join(CACHE, 'paket', arc)
            os.makedirs(os.path.dirname(target), exist_ok=True)
            open(target, 'wb').write(content)
    print(f'✓ {os.path.relpath(out, ROOT)}: {len(pages)} Seiten, {len(lang)} Sprachfassungen, {len(site["projects"])} Projekte, {len(site["people"])} Personen, '
          f'{len(used_media)} Medien, {len(review)} Punkte „Bitte prüfen“')


if __name__ == '__main__':
    main()
