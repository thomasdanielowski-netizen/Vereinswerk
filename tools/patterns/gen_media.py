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

dump('media')
print(len(META), 'Vorlagen,', len(DE), 'Texte')
