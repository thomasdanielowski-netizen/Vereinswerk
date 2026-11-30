"""Erzeugt die Medien-Vorlagen der Phase 5a: Slider und Karussells (A12) sowie Galerien (A14).

Aufruf: python3 tools/patterns/gen_media.py
Schreibt themes/wir-mittendrin/patterns/hero-slideshow.php, slider-*.php, galerie-*.php und
.local/patterns-media.json. Slider-Vorlagen brauchen das Begleitplugin; ohne Plugin sperrt die
Bibliothek sie mit Erklärung (ADR-031).
"""
import os
import sys

sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: F401,F403,E402

IMG = "<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/{f}' ) ); ?>"


def cover_inner(inner, url, dim=40):
    """Titelbild als Slide (Höhe kommt vom Slider)."""
    return ('<!-- wp:cover {"url":"' + url + '","dimRatio":' + str(dim) + ',"layout":{"type":"constrained"}} -->\n'
            f'<div class="wp-block-cover"><img class="wp-block-cover__image-background" alt="" src="{url}" data-object-fit="cover"/>'
            f'<span aria-hidden="true" class="wp-block-cover__background has-background-dim-{dim} has-background-dim"></span>'
            '<div class="wp-block-cover__inner-container">' + '\n\n'.join(inner) + '</div></div>\n<!-- /wp:cover -->')


def slide(*inner):
    return ('<!-- wp:wir-mittendrin/slide -->\n<div class="wp-block-wir-mittendrin-slide">' + '\n\n'.join(inner)
            + '</div>\n<!-- /wp:wir-mittendrin/slide -->')


def slider(kind, slides, name, label, extra=None, align='wide'):
    a = '{"metadata":{"name":' + tj(*name) + '},"type":"' + kind + '","label":' + tj(*label)
    for k, v in (extra or {}).items():
        a += f',"{k}":' + (f'"{v}"' if isinstance(v, str) else str(v).lower())
    if align:
        a += f',"align":"{align}"'
    a += '}'
    cls = 'wp-block-wir-mittendrin-slider' + (f' align{align}' if align else '') + f' is-type-{kind}'
    return (f'<!-- wp:wir-mittendrin/slider {a} -->\n<div class="{cls}"><div class="wp-block-wir-mittendrin-slider__track">'
            + '\n\n'.join(slides) + '</div></div>\n<!-- /wp:wir-mittendrin/slider -->')


SLIDE = dict(category='wir-mittendrin-medien', prefix='slider-', note='Slider der Vorlagenbibliothek (Phase 5a, A12); braucht das Begleitplugin.')

# Hero mit Slideshow (A11.07, A12.04, A10.05)
HERO_SLIDES = [('banner.jpg', 'Together in the middle of life', 'Gemeinsam mitten im Leben', 'Meetings, help and festivals for everyone in the district.', 'Treffen, Hilfe und Feste für alle im Viertel.', 'About us', 'Über uns'),
               ('garten.jpg', 'Our community garden', 'Unser Gemeinschaftsgarten', 'Planting, harvesting and learning together.', 'Gemeinsam pflanzen, ernten und lernen.', 'Discover the garden', 'Garten entdecken'),
               ('fest.jpg', 'Summer festival on 24 August', 'Sommerfest am 24. August', 'Music, games and good food on the market square.', 'Musik, Spiele und gutes Essen auf dem Marktplatz.', 'All details', 'Alle Einzelheiten')]
write('slideshow', 'Hero: with slideshow', 'Hero: mit Slideshow', 'Several large header images one after the other, each with heading, text and button. Automatic playback is off by default.',
      'Mehrere große Kopfbilder nacheinander, jedes mit Überschrift, Text und Schaltfläche. Automatisches Abspielen ist standardmäßig aus.',
      ['hero', 'slideshow', 'slider', 'header images'], ['Hero', 'Slideshow', 'Slider', 'Kopfbilder'],
      'Present several topics at the top of the home page. Visitors switch with arrows, dots, keyboard or swiping.',
      'Mehrere Themen oben auf der Startseite zeigen. Besucher wechseln mit Pfeilen, Punkten, Tastatur oder Wischen.',
      slider('hero', [slide(cover_inner([h(t(ti, tid), 2), p(t(tx, txd), size='large'), buttons(button(t(b, bd)))], IMG.format(f=f)))
                      for f, ti, tid, tx, txd, b, bd in HERO_SLIDES],
             ('Hero: with slideshow', 'Hero: mit Slideshow'), ('Topics of our club', 'Themen unseres Vereins'), {'height': '70vh'}, align='full'),
      category='wir-mittendrin-banner', prefix='hero-', note='Hero-Layout der Vorlagenbibliothek (Phase 5a, A11); braucht das Begleitplugin.')

# Bild-Slideshow (A12.03)
CAPS = [('gemeinschaft.jpg', 'Sunday café in the community centre', 'Sonntagscafé im Gemeindezentrum'), ('garten.jpg', 'Harvest in the community garden', 'Ernte im Gemeinschaftsgarten'),
        ('fest.jpg', 'Summer festival on the market square', 'Sommerfest auf dem Marktplatz'), ('banner.jpg', 'Members’ meeting', 'Mitgliederversammlung')]
write('bilder', 'Image slideshow', 'Bild-Slideshow', 'Photos one after the other with captions.', 'Fotos nacheinander mit Bildunterschrift.',
      ['slideshow', 'images', 'photos', 'gallery'], ['Slideshow', 'Bilder', 'Fotos', 'Galerie'],
      'Show photos of an event without making the page long.', 'Fotos einer Veranstaltung zeigen, ohne die Seite lang zu machen.',
      slider('images', [slide(img(f, '3/2'), p(t(c, cd), 'wm-slide__caption', 'small')) for f, c, cd in CAPS],
             ('Image slideshow', 'Bild-Slideshow'), ('Photos from club life', 'Fotos aus dem Vereinsleben'), {'aspectRatio': '3/2'}), **SLIDE)

# Kartenkarussell (A12.06)
CARDS = [('gemeinschaft.jpg', 'Sunday café', 'Sonntagscafé', 'Cake, coffee and good conversations every Sunday.', 'Kuchen, Kaffee und gute Gespräche jeden Sonntag.'),
         ('garten.jpg', 'Garden group', 'Gartengruppe', 'Planting and harvesting together, no experience needed.', 'Gemeinsam pflanzen und ernten, ohne Vorkenntnisse.'),
         ('fest.jpg', 'Festivals', 'Feste', 'From the summer festival to the Christmas market.', 'Vom Sommerfest bis zum Weihnachtsmarkt.'),
         ('banner.jpg', 'Homework help', 'Hausaufgabenhilfe', 'Volunteers help pupils every Monday.', 'Ehrenamtliche helfen montags Schülerinnen und Schülern.'),
         ('hochformat.jpg', 'Neighbourhood help', 'Nachbarschaftshilfe', 'Support with shopping and paperwork.', 'Unterstützung beim Einkaufen und bei Formularen.')]
write('karten', 'Card carousel', 'Kartenkarussell', 'Several cards side by side that can be scrolled: three on large screens, two on tablets, one on smartphones.',
      'Mehrere Karten nebeneinander, die sich weiterblättern lassen: drei auf großen Bildschirmen, zwei auf Tablets, eine auf Smartphones.',
      ['carousel', 'cards', 'offers', 'slider'], ['Karussell', 'Karten', 'Angebote', 'Slider'],
      'Present many offers in little space.', 'Viele Angebote auf wenig Platz vorstellen.',
      slider('cards', [slide(card([img(f), h(t(ti, tid)), p(t(tx, txd)), buttons(button(t('Learn more', 'Mehr erfahren'), 'text'))], 'karte'))
                       for f, ti, tid, tx, txd in CARDS],
             ('Card carousel', 'Kartenkarussell'), ('Our offers', 'Unsere Angebote'), {'perView': 3, 'perViewTablet': 2}), **SLIDE)

# Zitatkarussell (A12.13) und Erfahrungsberichte (A12.14)
QUOTES = [('“Here I found friends after moving.”', '„Hier habe ich nach dem Umzug Freunde gefunden.“', 'Member since 2021', 'Mitglied seit 2021'),
          ('“The garden is my favourite place in the city.”', '„Der Garten ist mein Lieblingsort in der Stadt.“', 'Volunteer', 'Ehrenamtliche'),
          ('“Uncomplicated help when we needed it.”', '„Unkomplizierte Hilfe, als wir sie brauchten.“', 'Family from the district', 'Familie aus dem Viertel')]
write('zitate', 'Quote carousel', 'Zitatkarussell', 'Short quotes one after the other.', 'Kurze Zitate nacheinander.',
      ['quotes', 'carousel', 'voices'], ['Zitate', 'Karussell', 'Stimmen'],
      'Let several people have their say in one place.', 'Mehrere Menschen an einer Stelle zu Wort kommen lassen.',
      slider('quotes', [slide(quote(t(q, qd), t(c, cd))) for q, qd, c, cd in QUOTES],
             ('Quote carousel', 'Zitatkarussell'), ('Voices from the club', 'Stimmen aus dem Verein'), align=None), **SLIDE)
write('erfahrungsberichte', 'Testimonials carousel', 'Erfahrungsberichte als Karussell', 'Photo, quote and name in cards, two visible at once.', 'Foto, Zitat und Name in Karten, zwei gleichzeitig sichtbar.',
      ['testimonials', 'carousel', 'members'], ['Erfahrungsberichte', 'Karussell', 'Mitglieder'],
      'Present testimonials of members, volunteers or partners.', 'Erfahrungen von Mitgliedern, Ehrenamtlichen oder Partnern zeigen.',
      slider('testimonials', [slide(card([img('hochformat.jpg', '1'), quote(t(q, qd), t(c, cd))], 'karte', ['wm-box--avatar'])) for q, qd, c, cd in QUOTES],
             ('Testimonials carousel', 'Erfahrungsberichte als Karussell'), ('Testimonials', 'Erfahrungsberichte'), {'perView': 2, 'perViewTablet': 1}), **SLIDE)

# Beitragskarussell (A12.09, A19.18) mit Query Loop
write('beitraege', 'Post carousel', 'Beitragskarussell', 'The six latest posts as a carousel – updates automatically.', 'Die sechs neuesten Beiträge als Karussell – aktualisiert sich von selbst.',
      ['posts', 'news', 'carousel', 'blog'], ['Beiträge', 'Neuigkeiten', 'Karussell', 'Blog'],
      'Show current news on the home page in little space.', 'Aktuelle Neuigkeiten auf wenig Platz auf der Startseite zeigen.',
      slider('posts', [
          '<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->\n'
          '<div class="wp-block-query"><!-- wp:post-template -->\n<!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->\n<div class="wp-block-group is-style-karte">'
          '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->\n\n<!-- wp:post-date {"className":"wm-box__meta"} /-->\n\n'
          '<!-- wp:post-title {"level":3,"isLink":true} /-->\n\n<!-- wp:post-excerpt {"excerptLength":18} /--></div>\n<!-- /wp:group -->\n<!-- /wp:post-template -->\n\n'
          '<!-- wp:query-no-results -->\n' + p(t('No posts yet. As soon as you publish a post, it appears here.', 'Noch keine Beiträge. Sobald du einen Beitrag veröffentlichst, erscheint er hier.'))
          + '\n<!-- /wp:query-no-results --></div>\n<!-- /wp:query -->'],
          ('Post carousel', 'Beitragskarussell'), ('Latest posts', 'Neueste Beiträge'), {'perView': 3, 'perViewTablet': 2}), **SLIDE)

# ---------------------------------------------------------------------------------------------
# Galerien (A14) und Kennzahlen mit Hochzählen (A10.26, A27.06)
# ---------------------------------------------------------------------------------------------
GAL = dict(category='wir-mittendrin-medien', prefix='galerie-', note='Galerie der Vorlagenbibliothek (Phase 5a, A14).')
PHOTOS = [('gemeinschaft.jpg', 'Sunday café', 'Sonntagscafé'), ('garten.jpg', 'Garden group', 'Gartengruppe'), ('fest.jpg', 'Summer festival', 'Sommerfest'),
          ('hochformat.jpg', 'Volunteers', 'Ehrenamtliche'), ('banner.jpg', 'Members’ meeting', 'Mitgliederversammlung'), ('garten.jpg', 'Harvest', 'Ernte')]


def gimg(f, cap=None):
    alt = ta('Placeholder image: replace with your own photo', 'Platzhalterbild: durch ein eigenes Foto ersetzen')
    fc = f'<figcaption class="wp-element-caption">{cap}</figcaption>' if cap else ''
    return ('<!-- wp:image {"lightbox":{"enabled":true},"sizeSlug":"large","linkDestination":"none"} -->\n'
            f'<figure class="wp-block-image size-large"><img src="{IMG.format(f=f)}" alt="{alt}"/>{fc}</figure>\n<!-- /wp:image -->')


def gallery(style=None, cols=3, captions=True, n=6, align='wide'):
    a = {'columns': cols, 'linkTo': 'none'}
    if style:
        a['className'] = f'is-style-{style}'
    if align:
        a['align'] = align
    cls = 'wp-block-gallery' + (f' align{align}' if align else '') + f' has-nested-images columns-{cols} is-cropped' + (f' is-style-{style}' if style else '')
    imgs = [gimg(f, t(c, cd) if captions else None) for f, c, cd in PHOTOS[:n]]
    return f'<!-- wp:gallery {attrs(a)} -->\n<figure class="{cls}">' + '\n\n'.join(imgs) + '</figure>\n<!-- /wp:gallery -->'


def gsection(name, head, body):
    a = '{"metadata":{"name":' + tj(*name) + '},"align":"full","className":"is-style-abschnitt-hell","layout":{"type":"constrained"}}'
    return (f'<!-- wp:group {a} -->\n<div class="wp-block-group alignfull is-style-abschnitt-hell">' + h(t(*head), 2, align='wide') + '\n\n' + body
            + '</div>\n<!-- /wp:group -->')


for slug, style, title, title_de, desc, desc_de, use, use_de, cols, caps in [
    ('raster', None, 'Gallery: classic grid', 'Galerie: klassisches Raster', 'Photos in a grid with captions; a click opens the large view.', 'Fotos im Raster mit Bildunterschrift; ein Klick öffnet die große Ansicht.',
     'Show photos of an event or a project.', 'Fotos einer Veranstaltung oder eines Projekts zeigen.', 3, True),
    ('kacheln', 'kacheln', 'Gallery: uniform tiles', 'Galerie: einheitliche Kacheln', 'Square tiles of the same size, calm and tidy.', 'Quadratische Kacheln gleicher Größe, ruhig und aufgeräumt.',
     'When photos have different formats but should look uniform.', 'Wenn Fotos unterschiedliche Formate haben, aber einheitlich wirken sollen.', 4, False),
    ('masonry', 'masonry', 'Gallery: masonry', 'Galerie: Masonry', 'Photos in columns, each in its own format, without cropping.', 'Fotos in Spalten, jedes im eigenen Format, ohne Zuschnitt.',
     'Show portrait and landscape photos together without cropping them.', 'Hoch- und Querformate gemeinsam zeigen, ohne sie zuzuschneiden.', 3, False),
    ('collage', 'collage', 'Gallery: collage', 'Galerie: Collage', 'One large photo with smaller ones around it.', 'Ein großes Foto mit kleineren darum herum.',
     'Lively start into a photo page or a festival report.', 'Lebendiger Einstieg in eine Fotoseite oder einen Festbericht.', 4, False),
    ('waagerecht', 'waagerecht', 'Gallery: horizontal row', 'Galerie: waagerechte Reihe', 'Photos side by side in a row that can be swiped or scrolled with the keyboard.', 'Fotos nebeneinander in einer Reihe, die sich wischen oder mit der Tastatur scrollen lässt.',
     'Many photos in little height, e.g. on the home page.', 'Viele Fotos auf wenig Höhe, etwa auf der Startseite.', 3, True)]:
    write(slug, title, title_de, desc, desc_de, ['gallery', 'photos', 'images', slug], ['Galerie', 'Fotos', 'Bilder', slug], use, use_de,
          gsection((title, title_de), ('Impressions', 'Eindrücke'), gallery(style, cols, caps)), **GAL)

# Einzelbild mit Beschreibung (A14.09)
write('einzelbild', 'Single image with description', 'Einzelbild mit Beschreibung', 'One large photo beside a description; a click opens the large view.', 'Ein großes Foto neben einer Beschreibung; ein Klick öffnet die große Ansicht.',
      ['image', 'photo', 'description'], ['Bild', 'Foto', 'Beschreibung'],
      'Present one photo in detail, e.g. a project result.', 'Ein Foto ausführlich vorstellen, zum Beispiel ein Projektergebnis.',
      gsection(('Single image with description', 'Einzelbild mit Beschreibung'), ('Picture of the month', 'Bild des Monats'),
               '<!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->\n<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->\n'
               '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">' + gimg('garten.jpg') + '</div>\n<!-- /wp:column -->\n\n'
               '<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">'
               + h(t('The first harvest', 'Die erste Ernte')) + '\n\n' + p(t('In September the garden group harvested more than 40 kilograms of vegetables – and shared it with the neighbourhood.', 'Im September hat die Gartengruppe mehr als 40 Kilogramm Gemüse geerntet – und mit der Nachbarschaft geteilt.'))
               + '\n\n' + p(t('Photo: name of the photographer', 'Foto: Name der Fotografin oder des Fotografen'), 'wm-box__meta', 'small') + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->'), **GAL)

# Vorher-Nachher (A14.10, P2) und Galerie mit Filter (A14.11/12, P2) – Plugin
ba_alt1 = 'Placeholder image: the place before the change'
ba_alt2 = 'Placeholder image: the place after the change'
DE[ba_alt1] = 'Platzhalterbild: der Ort vor der Veränderung'
DE[ba_alt2] = 'Platzhalterbild: der Ort nach der Veränderung'
ba_json = ('{"beforeUrl":"' + IMG.format(f='fest.jpg') + '","beforeAlt":' + f"<?php echo wp_json_encode( __( '{ba_alt1}', 'wir-mittendrin' ) ); ?>"
           + ',"afterUrl":"' + IMG.format(f='garten.jpg') + '","afterAlt":' + f"<?php echo wp_json_encode( __( '{ba_alt2}', 'wir-mittendrin' ) ); ?>" + ',"align":"wide"}')
ba_html = ('<figure class="wp-block-wir-mittendrin-before-after alignwide" style="--wm-position:50%"><div class="wp-block-wir-mittendrin-before-after__images">'
           '<div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__before"><img src="' + IMG.format(f='fest.jpg') + '" alt="' + ta(ba_alt1, DE[ba_alt1]) + '"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div>'
           '<div class="wp-block-wir-mittendrin-before-after__item wp-block-wir-mittendrin-before-after__after"><img src="' + IMG.format(f='garten.jpg') + '" alt="' + ta(ba_alt2, DE[ba_alt2]) + '"/><span class="wp-block-wir-mittendrin-before-after__label"></span></div></div></figure>')
write('vorher-nachher', 'Before and after comparison', 'Vorher-Nachher-Vergleich', 'Two images on top of each other with a slider, e.g. before and after a renovation. Needs the companion plugin.',
      'Zwei Bilder übereinander mit Schieberegler, zum Beispiel vor und nach einer Renovierung. Braucht das Begleitplugin.',
      ['before after', 'comparison', 'renovation', 'project'], ['Vorher Nachher', 'Vergleich', 'Renovierung', 'Projekt'],
      'Show what a project has changed.', 'Zeigen, was ein Projekt verändert hat.',
      gsection(('Before and after comparison', 'Vorher-Nachher-Vergleich'), ('What has changed', 'Was sich verändert hat'),
               f'<!-- wp:wir-mittendrin/before-after {ba_json} -->\n{ba_html}\n<!-- /wp:wir-mittendrin/before-after -->'), **GAL)
write('filter', 'Gallery with filter', 'Galerie mit Filter', 'A gallery whose photos can be filtered by image category. Needs the companion plugin; assign the categories in the media library.',
      'Eine Galerie, deren Fotos sich nach Bildkategorie filtern lassen. Braucht das Begleitplugin; die Kategorien vergibst du in der Mediathek.',
      ['gallery', 'filter', 'categories', 'photos'], ['Galerie', 'Filter', 'Kategorien', 'Fotos'],
      'Many photos from different events on one page.', 'Viele Fotos verschiedener Veranstaltungen auf einer Seite.',
      gsection(('Gallery with filter', 'Galerie mit Filter'), ('Photo archive', 'Fotoarchiv'),
               '<!-- wp:wir-mittendrin/gallery-filter {"align":"wide"} -->\n<div class="wp-block-wir-mittendrin-gallery-filter alignwide">' + gallery(None, 3, True, 6, None)
               + '</div>\n<!-- /wp:wir-mittendrin/gallery-filter -->'), **GAL)

# Kennzahlen mit Hochzählen (A10.26, A27.06) – Plugin
FIG = [('250', '+', 'members', 'Mitglieder'), ('48', '', 'events per year', 'Veranstaltungen im Jahr'), ('850', '', 'hours of volunteering', 'Stunden Ehrenamt'), ('12', '', 'projects', 'Projekte')]
counters = []
for v, suf, l, ld in FIG:
    vd = {'3,100': '3.100'}.get(v, v)
    val = t(v, vd) if v != vd else v
    jsonv = (f"<?php echo wp_json_encode( __( '{v}', 'wir-mittendrin' ) ); ?>" if v != vd else f'"{v}"')
    a = '{"value":' + jsonv + (f',"suffix":"{suf}"' if suf else '') + '}'
    counters.append(f'<!-- wp:wir-mittendrin/counter {a} -->\n<div class="wp-block-wir-mittendrin-counter" data-wp-interactive="wir-mittendrin/counter" data-wp-init="callbacks.init" data-value="{val}">'
                    f'<p class="wp-block-wir-mittendrin-counter__number">{suf and ""}<span class="wp-block-wir-mittendrin-counter__value">{val}</span>{suf}</p>'
                    f'<p class="wp-block-wir-mittendrin-counter__label">{t(l, ld)}</p></div>\n<!-- /wp:wir-mittendrin/counter -->')
write('hochzaehlen', 'Key figures that count up', 'Kennzahlen mit Hochzählen', 'Four large numbers that count up gently when they come into view – only for visitors who allow motion. Needs the companion plugin.',
      'Vier große Zahlen, die sanft hochzählen, sobald sie sichtbar werden – nur für Besucher, die Bewegung zulassen. Braucht das Begleitplugin.',
      ['numbers', 'statistics', 'counter', 'figures'], ['Zahlen', 'Statistik', 'Zähler', 'Kennzahlen'],
      'Show results in a lively way, e.g. on the home page.', 'Ergebnisse lebendig zeigen, zum Beispiel auf der Startseite.',
      gsection(('Key figures that count up', 'Kennzahlen mit Hochzählen'), ('Our year in numbers', 'Unser Jahr in Zahlen'),
               grid([card([c], 'karte-rahmen') for c in counters], cols=4, minw='12rem')),
      category='wir-mittendrin-zahlen', prefix='zahlen-', note='Kennzahlen der Vorlagenbibliothek (Phase 5a, A10.26); braucht das Begleitplugin.')

dump('media')
print(len(META), 'Vorlagen,', len(DE), 'Texte')
