"""Bausteine für die Vorlagen-Generatoren der Phase 5a (Markup der Core-Blöcke, Übersetzungen).

"""

import json, os, re, sys

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
PAT = f'{ROOT}/themes/wir-mittendrin/patterns'
DE = {}


def q(s):
    return s.replace('\\', '\\\\').replace("'", "\\'")


def t(en, de, kses=False):
    DE[en] = de
    fn = 'wp_kses_post( __(' if kses else 'esc_html__('
    end = ' ) )' if kses else ' )'
    return f"<?php echo {fn} '{q(en)}', 'wir-mittendrin'{end}; ?>"


def ta(en, de):
    DE[en] = de
    return f"<?php echo esc_attr__( '{q(en)}', 'wir-mittendrin' ); ?>"


def tj(en, de):
    DE[en] = de
    return f"<?php echo wp_json_encode( __( '{q(en)}', 'wir-mittendrin' ) ); ?>"


def attrs(d):
    return (' ' + json.dumps(d, ensure_ascii=False, separators=(',', ':'))) if d else ''


def h(text, level=3, cls=None, align=None):
    a = {}
    if level != 2:
        a['level'] = level
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    c = 'wp-block-heading' + (f' align{align}' if align else '') + (f' {cls}' if cls else '')
    return f'<!-- wp:heading{attrs(a)} -->\n<h{level} class="{c}">{text}</h{level}>\n<!-- /wp:heading -->'


def p(text, cls=None, size=None, align=None):
    a = {}
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    if size:
        a['fontSize'] = size
    classes = []
    if align:
        classes.append(f'has-text-align-{align}')
    if cls:
        classes.append(cls)
    if size:
        classes.append(f'has-{size}-font-size')
    c = f' class="{" ".join(classes)}"' if classes else ''
    return f'<!-- wp:paragraph{attrs(a)} -->\n<p{c}>{text}</p>\n<!-- /wp:paragraph -->'


def img(file, ratio='4/3'):
    alt = ta('Placeholder image: replace with your own photo', 'Platzhalterbild: durch ein eigenes Foto ersetzen')
    src = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/{file}' ) ); ?>"
    a = {'aspectRatio': ratio, 'scale': 'cover', 'sizeSlug': 'large', 'linkDestination': 'none'}
    return (f'<!-- wp:image{attrs(a)} -->\n<figure class="wp-block-image size-large"><img src="{src}" alt="{alt}" '
            f'style="aspect-ratio:{ratio};object-fit:cover"/></figure>\n<!-- /wp:image -->')


def logo(n):
    alt = ta('Placeholder logo: replace with the logo of your partner', 'Platzhalter-Logo: durch das Logo eures Partners ersetzen')
    src = f"<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/logo-{n}.svg' ) ); ?>"
    a = {'aspectRatio': '3/1', 'scale': 'contain', 'sizeSlug': 'full', 'linkDestination': 'none'}
    return (f'<!-- wp:image{attrs(a)} -->\n<figure class="wp-block-image size-full"><img src="{src}" alt="{alt}" '
            f'style="aspect-ratio:3/1;object-fit:contain"/></figure>\n<!-- /wp:image -->')


def icon(name):
    return f'<!-- wp:icon {{"icon":"core/{name}"}} /-->'


def button(label, style=None):
    a = {'className': f'is-style-{style}'} if style else {}
    c = f'wp-block-button is-style-{style}' if style else 'wp-block-button'
    return (f'<!-- wp:button{attrs(a)} -->\n<div class="{c}"><a class="wp-block-button__link wp-element-button" href="#">{label}</a></div>\n<!-- /wp:button -->')


def buttons(*items):
    return '<!-- wp:buttons -->\n<div class="wp-block-buttons">' + '\n\n'.join(items) + '</div>\n<!-- /wp:buttons -->'


def quote(text, cite):
    return (f'<!-- wp:quote -->\n<blockquote class="wp-block-quote"><!-- wp:paragraph -->\n<p>{text}</p>\n'
            f'<!-- /wp:paragraph --><cite>{cite}</cite></blockquote>\n<!-- /wp:quote -->')


def card(children, style='karte', variants=()):
    cls = ' '.join([f'is-style-{style}', *variants]) if style else ' '.join(variants)
    a = {'className': cls, 'layout': {'type': 'constrained'}}
    return (f'<!-- wp:group{attrs(a)} -->\n<div class="wp-block-group {cls}">' + '\n\n'.join(children) + '</div>\n<!-- /wp:group -->')


def grid(cards, cols=3, minw='16rem', extra=()):
    cls = ' '.join(['wm-cards', *extra])
    a = {'className': cls, 'layout': {'type': 'grid', 'columnCount': cols, 'minimumColumnWidth': minw}}
    wide = cols > 1
    if wide:
        a = {'align': 'wide', **a}
    div = ('wp-block-group alignwide ' if wide else 'wp-block-group ') + cls
    return (f'<!-- wp:group{attrs(a)} -->\n<div class="{div}">' + '\n\n'.join(cards) + '</div>\n<!-- /wp:group -->')


def section(name_en, name_de, head_en, head_de, intro_en, intro_de, body, style='abschnitt-hell'):
    a = '{"metadata":{"name":' + tj(name_en, name_de) + '},"align":"full","className":"is-style-' + style + '","layout":{"type":"constrained"}}'
    parts = []
    if head_en:
        parts.append(h(t(head_en, head_de), 2, align='wide' if 'alignwide wm-cards' in body else None))
    if intro_en:
        parts.append(p(t(intro_en, intro_de)))
    parts.append(body)
    return f'<!-- wp:group {a} -->\n<div class="wp-block-group alignfull is-style-{style}">' + '\n\n'.join(parts) + '</div>\n<!-- /wp:group -->'


def bound(key, cls=None):
    extra = f", array( 'className' => '{cls}' )" if cls else ''
    return f"<?php echo Layout::bound( '{key}'{extra} ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>"


META = []


def write(slug, title, title_de, desc, desc_de, keywords, keywords_de, use, use_de, body, bound=False, category='wir-mittendrin-boxen', prefix='box-', note='Boxentyp der Vorlagenbibliothek (Phase 5a, A13).', post_types=None, template_types=None, inserter=True, phase='5a', template=None, module=None):
    DE[title] = title_de
    DE[desc] = desc_de
    extra = ''
    if post_types:
        extra += f' * Post Types: {", ".join(post_types)}\n'
    if template_types:
        extra += f' * Template Types: {", ".join(template_types)}\n'
    if not inserter:
        extra += ' * Inserter: no\n'
    for k, kd in zip(keywords, keywords_de):
        DE[k] = kd
    cats = f' * Categories: {category}\n' if category else ''
    head = f"""<?php
/**
 * Title: {title}
 * Slug: wir-mittendrin/{prefix}{slug}
{cats} * Keywords: {', '.join(keywords)}
 * Description: {desc}
 * Viewport Width: 1280
{extra} *
 * {note} Erzeugt mit tools/patterns (Phase {phase}).
 *
 * @package WirMittendrin
 */
"""
    if bound:
        head += "\nuse WirMittendrin\\Theme\\Design\\Layout;\n"
    head += "\ndefined( 'ABSPATH' ) || exit;\n?>\n"
    with open(f'{PAT}/{prefix}{slug}.php', 'w') as f:
        f.write(head + body + '\n')
    extra_meta = {}
    if template:
        extra_meta['template'] = template
    if module:
        extra_meta['module'] = module
    META.append((f'wir-mittendrin/{prefix}{slug}', use, extra_meta))
    DE[use] = use_de


def dump(name):
    json.dump({'meta': META, 'de': DE}, open(os.path.join(ROOT, '.local', f'patterns-{name}.json'), 'w'), ensure_ascii=False, indent=1)
