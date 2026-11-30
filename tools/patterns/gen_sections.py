"""Erzeugt die Hero-Layouts (A11) und weitere Abschnitte (A10) der Phase 5a als Theme-Muster.

Aufruf: python3 tools/patterns/gen_sections.py
Schreibt themes/wir-mittendrin/patterns/hero-*.php und abschnitt-*.php sowie .local/patterns-sections.json.
Der Hero mit Slideshow braucht den Block „Slider“ des Begleitplugins und steht in gen_media.py.
"""
import os
import sys

sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: F401,F403,E402

IMG = "<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/{f}' ) ); ?>"
VID = "<?php echo esc_url( get_theme_file_uri( 'assets/videos/{f}' ) ); ?>"


def cover(inner, url, name_en, name_de, dim=40, minh=80, pos=None, video=False, cls='vw-hero'):
    a = '{"metadata":{"name":' + tj(name_en, name_de) + '},"url":"' + url + '","dimRatio":' + str(dim)
    if video:
        a += ',"backgroundType":"video"'
    a += f',"minHeight":{minh},"minHeightUnit":"vh"'
    if pos:
        a += f',"contentPosition":"{pos}"'
    a += ',"align":"full","className":"' + cls + '","layout":{"type":"constrained"}}'
    classes = 'wp-block-cover alignfull'
    if pos:
        classes += ' has-custom-content-position is-position-' + pos.replace(' ', '-')
    classes += ' ' + cls
    media = (f'<video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="{url}" data-object-fit="cover"></video>'
             if video else f'<img class="wp-block-cover__image-background" alt="" src="{url}" data-object-fit="cover"/>')
    dimcls = 'has-background-dim' if dim == 50 else f'has-background-dim-{dim} has-background-dim'
    return (f'<!-- wp:cover {a} -->\n<div class="{classes}" style="min-height:{minh}vh">{media}'
            f'<span aria-hidden="true" class="wp-block-cover__background {dimcls}"></span>'
            f'<div class="wp-block-cover__inner-container">' + '\n\n'.join(inner) + '</div></div>\n<!-- /wp:cover -->')


def group(children, cls=None, align=None, layout='{"type":"constrained"}', name=None):
    parts = []
    if name:
        parts.append('"metadata":{"name":' + tj(*name) + '}')
    if align:
        parts.append(f'"align":"{align}"')
    if cls:
        parts.append(f'"className":"{cls}"')
    parts.append(f'"layout":{layout}')
    c = 'wp-block-group' + (f' align{align}' if align else '') + (f' {cls}' if cls else '')
    return '<!-- wp:group {' + ','.join(parts) + '} -->\n<div class="' + c + '">' + '\n\n'.join(children) + '</div>\n<!-- /wp:group -->'


def h1(text, center=False):
    a = '{"textAlign":"center","level":1,"fontSize":"display"}' if center else '{"level":1,"fontSize":"display"}'
    c = 'wp-block-heading has-text-align-center has-display-font-size' if center else 'wp-block-heading has-display-font-size'
    return f'<!-- wp:heading {a} -->\n<h1 class="{c}">{text}</h1>\n<!-- /wp:heading -->'


def buttons_c(*items, center=False):
    if not center:
        return buttons(*items)
    return ('<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->\n<div class="wp-block-buttons">'
            + '\n\n'.join(items) + '</div>\n<!-- /wp:buttons -->')


def media_text(inner, file, right=False, name=None):
    a = '{'
    if name:
        a += '"metadata":{"name":' + tj(*name) + '},'
    a += '"align":"full",' + ('"mediaPosition":"right",' if right else '') + '"mediaType":"image","verticalAlignment":"center","imageFill":true}'
    alt = ta('Placeholder image: replace with your own photo', 'Platzhalterbild: durch ein eigenes Foto ersetzen')
    fig = f'<figure class="wp-block-media-text__media"><img src="{IMG.format(f=file)}" alt="{alt}" style="object-position:50% 50%"/></figure>'
    content = '<div class="wp-block-media-text__content">' + '\n\n'.join(inner) + '</div>'
    cls = 'wp-block-media-text alignfull' + (' has-media-on-the-right' if right else '') + ' is-stacked-on-mobile is-vertically-aligned-center is-image-fill-element'
    body = content + fig if right else fig + content
    return f'<!-- wp:media-text {a} -->\n<div class="{cls}">{body}</div>\n<!-- /wp:media-text -->'


def columns(cols, align='wide'):
    out = []
    for col in cols:
        out.append('<!-- wp:column -->\n<div class="wp-block-column">' + '\n\n'.join(col) + '</div>\n<!-- /wp:column -->')
    return (f'<!-- wp:columns {{"align":"{align}"}} -->\n<div class="wp-block-columns align{align}">' + '\n\n'.join(out) + '</div>\n<!-- /wp:columns -->')


HERO = dict(category='wir-mittendrin-banner', prefix='hero-', note='Hero-Layout der Vorlagenbibliothek (Phase 5a, A11).')
INTRO_EN = 'Our club brings people together – describe here in one or two sentences what you do and who you are there for.'
INTRO_DE = 'Unser Verein bringt Menschen zusammen – beschreibe hier in ein, zwei Sätzen, was ihr tut und für wen ihr da seid.'


def hero_buttons(center=False):
    return buttons_c(button(t('Get to know us', 'Lerne uns kennen')), button(t('Get involved', 'Mach mit'), 'outline'), center=center)


# H1 Großes, vollflächiges Kopfbild
write('vollflaeche', 'Hero: full-width image', 'Hero: vollflächiges Bild', 'A large photo across the full width with centred heading, text and two buttons.',
      'Ein großes Foto über die ganze Breite mit mittiger Überschrift, Text und zwei Schaltflächen.',
      ['hero', 'header image', 'home page', 'full width'], ['Hero', 'Kopfbild', 'Startseite', 'volle Breite'],
      'Greet visitors on the home page with a strong photo.', 'Besucher auf der Startseite mit einem starken Foto begrüßen.',
      cover([h1(t('Together in the middle of life', 'Gemeinsam mitten im Leben'), center=True), p(t(INTRO_EN, INTRO_DE), size='large', align='center'), hero_buttons(center=True)],
            IMG.format(f='banner.jpg'), 'Hero: full-width image', 'Hero: vollflächiges Bild', dim=50, minh=85), **HERO)

# H2 Bild mit darüberliegendem Text (unten links)
write('text-auf-bild', 'Hero: text on the image', 'Hero: Text auf dem Bild', 'A photo with heading and text placed at the lower left on a dark gradient.',
      'Ein Foto mit Überschrift und Text unten links auf dunklem Verlauf.',
      ['hero', 'text on image', 'photo', 'story'], ['Hero', 'Text auf Bild', 'Foto', 'Geschichte'],
      'Introduce a page with a photo that tells a story.', 'Eine Seite mit einem Foto einleiten, das eine Geschichte erzählt.',
      cover([h1(t('Our garden grows with every helping hand', 'Unser Garten wächst mit jeder helfenden Hand')), p(t('Since 2019, neighbours have been planting, harvesting and celebrating together.', 'Seit 2019 pflanzen, ernten und feiern Nachbarinnen und Nachbarn hier gemeinsam.'), size='large'), hero_buttons()],
            IMG.format(f='garten.jpg'), 'Hero: text on the image', 'Hero: Text auf dem Bild', dim=60, minh=70, pos='bottom left'), **HERO)

# H3/H4 Bild links / rechts
for right, slug, title, title_de, f in [(False, 'bild-links', 'Hero: image left, text right', 'Hero: Bild links, Text rechts', 'gemeinschaft.jpg'),
                                         (True, 'bild-rechts', 'Hero: text left, image right', 'Hero: Text links, Bild rechts', 'fest.jpg')]:
    write(slug, title, title_de, 'Image and text side by side over the full width; on smartphones the image is above the text.',
          'Bild und Text nebeneinander über die ganze Breite; auf Smartphones steht das Bild über dem Text.',
          ['hero', 'image', 'text', 'side by side'], ['Hero', 'Bild', 'Text', 'nebeneinander'],
          'A calm start for pages such as “About us”.', 'Ein ruhiger Einstieg für Seiten wie „Über uns“.',
          media_text([h1(t('Welcome to our club', 'Willkommen in unserem Verein')), p(t(INTRO_EN, INTRO_DE), size='large'), hero_buttons()],
                     f, right=right, name=(title, title_de)), **HERO)

# H5 Hero ohne Bild
write('ohne-bild', 'Hero: without image', 'Hero: ohne Bild', 'A large heading with text and buttons on a coloured background, without a photo.',
      'Eine große Überschrift mit Text und Schaltflächen auf farbigem Hintergrund, ohne Foto.',
      ['hero', 'without image', 'text', 'colour'], ['Hero', 'ohne Bild', 'Text', 'Farbe'],
      'When there is no suitable photo yet, or for calm subpages.', 'Wenn noch kein passendes Foto da ist, oder für ruhige Unterseiten.',
      group([h1(t('Together in the middle of life', 'Gemeinsam mitten im Leben'), center=True), p(t(INTRO_EN, INTRO_DE), size='large', align='center'), hero_buttons(center=True)],
            cls='is-style-abschnitt-akzent vw-hero', align='full', name=('Hero: without image', 'Hero: ohne Bild')), **HERO)

# H7 Hero mit Informationskarten
INFO = [('scheduled', 'Opening hours', 'Öffnungszeiten', 'Tue and Thu, 3 to 6 pm', 'Di und Do, 15 bis 18 Uhr'),
        ('map-marker', 'Meeting place', 'Treffpunkt', 'Community centre, Main Street 12', 'Gemeindezentrum, Hauptstraße 12'),
        ('people', 'Join in', 'Mitmachen', 'Everyone is welcome', 'Alle sind willkommen')]
write('infokarten', 'Hero: with information cards', 'Hero: mit Informationskarten', 'A photo with heading and three cards with the most important information.',
      'Ein Foto mit Überschrift und drei Karten mit den wichtigsten Informationen.',
      ['hero', 'information', 'cards', 'opening hours'], ['Hero', 'Informationen', 'Karten', 'Öffnungszeiten'],
      'Show opening hours, place and contact right at the start.', 'Öffnungszeiten, Ort und Kontakt gleich zu Beginn zeigen.',
      cover([h1(t('Welcome to the neighbourhood centre', 'Willkommen im Nachbarschaftszentrum'), center=True),
             grid([card([icon(i), h(t(a, b), 2, cls='wm-heading-small'), p(t(c, d))], 'karte', ['wm-box--icon-side']) for i, a, b, c, d in INFO])],
            IMG.format(f='banner.jpg'), 'Hero: with information cards', 'Hero: mit Informationskarten', dim=50, minh=80), **HERO)

# H8 Hero mit Spendenaufruf (Bankverbindung aus den Vereinsdaten)
write('spenden', 'Hero: with donation appeal', 'Hero: mit Spendenaufruf', 'A photo with a donation appeal and a box with the bank details from the club data.',
      'Ein Foto mit Spendenaufruf und einer Box mit der Bankverbindung aus den Vereinsdaten.',
      ['hero', 'donation', 'bank details', 'appeal'], ['Hero', 'Spende', 'Bankverbindung', 'Aufruf'],
      'For donation campaigns or a donation page.', 'Für Spendenaktionen oder eine Spendenseite.',
      cover([columns([[h1(t('Your donation makes a difference', 'Deine Spende macht den Unterschied')), p(t('With your help we can open the community garden to everyone.', 'Mit deiner Hilfe können wir den Gemeinschaftsgarten für alle öffnen.'), size='large'), buttons(button(t('Donate now', 'Jetzt spenden')))],
                      [card([h(t('Donation account', 'Spendenkonto'), 2, cls='wm-heading-small'), bound('account_holder'), bound('iban_line'), bound('bic_line')], 'karte-flaeche')]])],
            IMG.format(f='garten.jpg'), 'Hero: with donation appeal', 'Hero: mit Spendenaufruf', dim=60, minh=75), bound=True, **HERO)

# H9 Hero mit Veranstaltungshinweis
write('veranstaltung', 'Hero: with event notice', 'Hero: mit Veranstaltungshinweis', 'A photo with heading and a box announcing the next big event.',
      'Ein Foto mit Überschrift und einer Box, die die nächste große Veranstaltung ankündigt.',
      ['hero', 'event', 'festival', 'date'], ['Hero', 'Veranstaltung', 'Fest', 'Termin'],
      'Draw attention to a festival or the annual meeting. With the events module, use the section “Featured event” for a date that updates itself.',
      'Auf ein Fest oder die Mitgliederversammlung hinweisen. Mit dem Modul „Veranstaltungen“ nimm den Abschnitt „Hervorgehobene Veranstaltung“ für einen Termin, der sich selbst aktualisiert.',
      cover([h1(t('Summer festival for the whole district', 'Sommerfest für das ganze Viertel')),
             group([card([p(t('Saturday, 24 August', 'Samstag, 24. August'), 'wm-box__date', 'large'), h(t('Music, games and good food', 'Musik, Spiele und gutes Essen'), 2, cls='wm-heading-small'), p(t('2 pm · Market square · Free entry', '14 Uhr · Marktplatz · Eintritt frei'), 'wm-box__meta'), buttons(button(t('All details', 'Alle Einzelheiten')))], 'karte')],
                   layout='{"type":"constrained","contentSize":"480px","justifyContent":"left"}')],
            IMG.format(f='fest.jpg'), 'Hero: with event notice', 'Hero: mit Veranstaltungshinweis', dim=50, minh=80, pos='center left'), **HERO)

# H10 Hero mit Video (selbst gehostet, ohne Fremdanbieter)
write('video', 'Hero: with video', 'Hero: mit Video', 'A quiet background video from your own media library with heading and buttons. Visitors can pause it; with reduced motion it does not play.',
      'Ein ruhiges Hintergrundvideo aus der eigenen Mediathek mit Überschrift und Schaltflächen. Besucher können es anhalten; bei reduzierter Bewegung läuft es nicht.',
      ['hero', 'video', 'background video', 'motion'], ['Hero', 'Video', 'Hintergrundvideo', 'Bewegung'],
      'Use a short, calm video without sound. Videos from YouTube or Vimeo follow with the privacy-friendly embedding.',
      'Nimm ein kurzes, ruhiges Video ohne Ton. Videos von YouTube oder Vimeo folgen mit der datenschutzfreundlichen Einbettung.',
      cover([h1(t('Life in our district', 'Leben in unserem Viertel'), center=True), p(t(INTRO_EN, INTRO_DE), size='large', align='center'), hero_buttons(center=True)],
            VID.format(f='vorlage.mp4'), 'Hero: with video', 'Hero: mit Video', dim=50, minh=75, video=True), **HERO)

# ---------------------------------------------------------------------------------------------
# Abschnitte (A10)
# ---------------------------------------------------------------------------------------------
def sec(cat, note='Abschnitt der Vorlagenbibliothek (Phase 5a, A10).'):
    return dict(category=f'wir-mittendrin-{cat}', prefix='abschnitt-', note=note)


def li(*items):
    return ('<!-- wp:list -->\n<ul class="wp-block-list">' + ''.join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in items) + '</ul>\n<!-- /wp:list -->')


def accordion(items):
    out = []
    for q, a in items:
        out.append('<!-- wp:accordion-item -->\n<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->\n'
                   f'<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{q}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>\n'
                   '<!-- /wp:accordion-heading -->\n\n<!-- wp:accordion-panel -->\n<div role="region" class="wp-block-accordion-panel">' + p(a) + '</div>\n<!-- /wp:accordion-panel --></div>\n<!-- /wp:accordion-item -->')
    return '<!-- wp:accordion -->\n<div role="group" class="wp-block-accordion">' + '\n\n'.join(out) + '</div>\n<!-- /wp:accordion -->'


def tabs(items):
    panels = []
    buttons_html = ''.join(f'<button type="button" role="tab">{t(le, ld)}</button>' for le, ld, _ in items)
    for label_en, label_de, children in items:
        panels.append('<!-- wp:tab-panel {"label":' + tj(label_en, label_de) + '} -->\n<section role="tabpanel" tabindex="0" class="wp-block-tab-panel">'
                      + '\n\n'.join(children) + '</section>\n<!-- /wp:tab-panel -->')
    return ('<!-- wp:tabs -->\n<div class="wp-block-tabs"><!-- wp:tab-list -->\n<div role="tablist" class="wp-block-tab-list">' + buttons_html + '</div>\n<!-- /wp:tab-list -->\n\n'
            '<!-- wp:tab-panels -->\n<div class="wp-block-tab-panels">' + '\n\n'.join(panels) + '</div>\n<!-- /wp:tab-panels --></div>\n<!-- /wp:tabs -->')


def plain_section(name, children, style='abschnitt-hell'):
    return group(children, cls=f'is-style-{style}', align='full', name=name)


# Vollflächiges Bild (A10.07)
alt_full = ta('Placeholder image: replace with your own photo', 'Platzhalterbild: durch ein eigenes Foto ersetzen')
write('vollbild', 'Full-width image', 'Vollflächiges Bild', 'One large photo across the full width with a short caption.', 'Ein großes Foto über die ganze Breite mit kurzer Bildunterschrift.',
      ['image', 'photo', 'full width', 'caption'], ['Bild', 'Foto', 'volle Breite', 'Bildunterschrift'],
      'Create a pause between two text sections with a strong photo.', 'Mit einem starken Foto eine Pause zwischen zwei Textabschnitten schaffen.',
      '<!-- wp:image {"metadata":{"name":' + tj('Full-width image', 'Vollflächiges Bild') + '},"sizeSlug":"full","linkDestination":"none","align":"full"} -->\n'
      f'<figure class="wp-block-image alignfull size-full"><img src="{IMG.format(f="fest.jpg")}" alt="{alt_full}"/><figcaption class="wp-element-caption">'
      + t('Summer festival 2025 – photo: name of the photographer', 'Sommerfest 2025 – Foto: Name der Fotografin oder des Fotografen') + '</figcaption></figure>\n<!-- /wp:image -->', **sec('medien'))

# Zwei- und mehrspaltiger Text (A10.10, A10.11)
write('zwei-spalten', 'Text in two columns', 'Text in zwei Spalten', 'A heading with text in two columns.', 'Eine Überschrift mit Text in zwei Spalten.',
      ['text', 'two columns', 'columns'], ['Text', 'zwei Spalten', 'Spalten'],
      'For longer texts that read better in two columns on large screens.', 'Für längere Texte, die sich auf großen Bildschirmen in zwei Spalten besser lesen.',
      plain_section(('Text in two columns', 'Text in zwei Spalten'), [h(t('Our history', 'Unsere Geschichte'), 2, align='wide'), columns([
          [p(t('The club was founded in 1998 by a handful of neighbours who wanted to do something about loneliness in the district.', 'Der Verein wurde 1998 von einer Handvoll Nachbarn gegründet, die etwas gegen die Einsamkeit im Viertel tun wollten.'))],
          [p(t('Today, more than 250 members support our offers – from the Sunday café to the community garden.', 'Heute tragen mehr als 250 Mitglieder unsere Angebote – vom Sonntagscafé bis zum Gemeinschaftsgarten.'))]])]), **sec('text-bild'))
write('drei-spalten', 'Text in three columns', 'Text in drei Spalten', 'Three columns with short headings and text.', 'Drei Spalten mit kurzen Überschriften und Text.',
      ['text', 'three columns', 'columns'], ['Text', 'drei Spalten', 'Spalten'],
      'Explain three steps or three topics side by side.', 'Drei Schritte oder drei Themen nebeneinander erklären.',
      plain_section(('Text in three columns', 'Text in drei Spalten'), [h(t('How to join', 'So machst du mit'), 2, align='wide'), columns([
          [h(t('1. Get to know us', '1. Kennenlernen')), p(t('Drop by one of our open meetings.', 'Komm zu einem unserer offenen Treffen.'))],
          [h(t('2. Try it out', '2. Ausprobieren')), p(t('Help out once, without any obligation.', 'Hilf einmal mit, ganz unverbindlich.'))],
          [h(t('3. Stay', '3. Dabeibleiben')), p(t('Become a member or volunteer regularly.', 'Werde Mitglied oder engagiere dich regelmäßig.'))]])]), **sec('text-bild'))

# Erfahrungsberichte (A10.25)
write('erfahrungsberichte', 'Testimonials', 'Erfahrungsberichte', 'Three short testimonials with photo, quote, name and role.', 'Drei kurze Erfahrungsberichte mit Foto, Zitat, Name und Rolle.',
      ['testimonials', 'voices', 'quotes', 'members'], ['Erfahrungsberichte', 'Stimmen', 'Zitate', 'Mitglieder'],
      'Let members, volunteers or partners tell what the club means to them.', 'Mitglieder, Ehrenamtliche oder Partner erzählen lassen, was ihnen der Verein bedeutet.',
      plain_section(('Testimonials', 'Erfahrungsberichte'), [h(t('Voices from the club', 'Stimmen aus dem Verein'), 2, align='wide'), grid([
          card([img('hochformat.jpg', '1'), quote(t(qq, qd), t(c, cd))], 'karte', ['wm-box--avatar']) for qq, qd, c, cd in [
              ('“On Thursdays I cook for everyone – and have found many friends.”', '„Donnerstags koche ich für alle – und habe viele Freunde gefunden.“', 'Anna, volunteer', 'Anna, Ehrenamtliche'),
              ('“The homework help gave my son confidence.”', '„Die Hausaufgabenhilfe hat meinem Sohn Selbstvertrauen gegeben.“', 'Murat, father', 'Murat, Vater'),
              ('“As a company, we like to support such committed people.”', '„Als Firma unterstützen wir so engagierte Menschen gern.“', 'Local partner', 'Partner aus dem Ort')]])]), **sec('hinweise'))

# Zeitleiste (A10.27)
TL = [('1998', 'Founding', 'Gründung', 'Twelve neighbours found the club in a living room.', 'Zwölf Nachbarn gründen den Verein in einem Wohnzimmer.'),
      ('2006', 'Our own rooms', 'Eigene Räume', 'We move into the old school building.', 'Wir ziehen in das alte Schulhaus.'),
      ('2019', 'Community garden', 'Gemeinschaftsgarten', 'Together we create a garden for everyone.', 'Gemeinsam legen wir einen Garten für alle an.'),
      ('2025', 'Today', 'Heute', 'More than 250 members and twelve projects.', 'Über 250 Mitglieder und zwölf Projekte.')]
write('zeitleiste', 'Timeline', 'Zeitleiste', 'Important stages of the club along a vertical line.', 'Wichtige Stationen des Vereins entlang einer senkrechten Linie.',
      ['timeline', 'history', 'chronicle', 'milestones'], ['Zeitleiste', 'Geschichte', 'Chronik', 'Meilensteine'],
      'Tell the history of the club or the progress of a project.', 'Die Geschichte des Vereins oder den Verlauf eines Projekts erzählen.',
      plain_section(('Timeline', 'Zeitleiste'), [h(t('Our history in brief', 'Unsere Geschichte in Kürze'), 2), group([
          group([p(f'<strong>{y}</strong>', 'wm-timeline__year'), h(t(a, b)), p(t(c, d))], cls='wm-timeline__item') for y, a, b, c, d in TL], cls='wm-timeline')]), **sec('informationen'))

# Mitgliedsaufruf (A10.30)
write('mitglied', 'Membership call', 'Mitgliedsaufruf', 'An invitation to become a member with benefits and a button.', 'Eine Einladung zur Mitgliedschaft mit Vorteilen und einer Schaltfläche.',
      ['membership', 'join', 'members', 'benefits'], ['Mitgliedschaft', 'beitreten', 'Mitglieder', 'Vorteile'],
      'Invite visitors to become members, for example at the end of “About us”.', 'Besucher zur Mitgliedschaft einladen, zum Beispiel am Ende von „Über uns“.',
      plain_section(('Membership call', 'Mitgliedsaufruf'), [columns([
          [h(t('Become a member', 'Werde Mitglied'), 2), p(t('With your membership you strengthen our work in the district – and you have a say.', 'Mit deiner Mitgliedschaft stärkst du unsere Arbeit im Viertel – und redest mit.'))],
          [li(t('From 2 euros a month', 'Ab 2 Euro im Monat'), t('Vote at the members’ meeting', 'Stimmrecht in der Mitgliederversammlung'), t('Free entry to all events', 'Freier Eintritt zu allen Veranstaltungen')),
           buttons(button(t('Become a member now', 'Jetzt Mitglied werden')))]])], style='abschnitt-alternativ'), **sec('aufrufe'))

# FAQ (A10.32, A10.34) mit core/accordion
FAQ = [('Who can become a member?', 'Wer kann Mitglied werden?', 'Everyone who supports our aims – regardless of age or place of residence.', 'Alle, die unsere Ziele unterstützen – unabhängig von Alter oder Wohnort.'),
       ('How much is the membership fee?', 'Wie hoch ist der Mitgliedsbeitrag?', 'The fee is 24 euros per year; reduced 12 euros. You can pay more if you like.', 'Der Beitrag beträgt 24 Euro im Jahr, ermäßigt 12 Euro. Gern darfst du mehr geben.'),
       ('Can I help without becoming a member?', 'Kann ich helfen, ohne Mitglied zu werden?', 'Yes, of course. Just write to us or come to an open meeting.', 'Ja, natürlich. Schreib uns einfach oder komm zu einem offenen Treffen.'),
       ('Will I receive a donation receipt?', 'Bekomme ich eine Spendenquittung?', 'Yes, for donations and fees we issue a receipt at the beginning of the year.', 'Ja, für Spenden und Beiträge stellen wir Anfang des Jahres eine Bestätigung aus.')]
write('faq', 'Frequently asked questions', 'Häufige Fragen', 'Questions and answers that open with a click (accordion).', 'Fragen und Antworten, die sich per Klick öffnen (Akkordeon).',
      ['FAQ', 'questions', 'answers', 'accordion'], ['FAQ', 'Fragen', 'Antworten', 'Akkordeon'],
      'Answer frequent questions about membership, donations or events.', 'Häufige Fragen zu Mitgliedschaft, Spenden oder Veranstaltungen beantworten.',
      plain_section(('Frequently asked questions', 'Häufige Fragen'), [h(t('Frequently asked questions', 'Häufige Fragen'), 2), accordion([(t(a, b), t(c, d)) for a, b, c, d in FAQ])]), **{**sec('informationen'), 'category': 'wir-mittendrin-informationen, wir-mittendrin-faq-downloads'})

# Registerkarten (A10.33) mit core/tabs
write('registerkarten', 'Tabs', 'Registerkarten', 'Three tabs with different content, for example per target group.', 'Drei Registerkarten mit unterschiedlichem Inhalt, zum Beispiel je Zielgruppe.',
      ['tabs', 'target groups', 'offers'], ['Registerkarten', 'Zielgruppen', 'Angebote'],
      'Show offers for different groups without making the page long.', 'Angebote für verschiedene Gruppen zeigen, ohne die Seite lang zu machen.',
      plain_section(('Tabs', 'Registerkarten'), [h(t('Offers for everyone', 'Angebote für alle'), 2), tabs([
          ('For children', 'Für Kinder', [p(t('Homework help on Mondays and the holiday programme in summer.', 'Hausaufgabenhilfe montags und das Ferienprogramm im Sommer.'))]),
          ('For families', 'Für Familien', [p(t('Family breakfast every first Sunday of the month.', 'Familienfrühstück an jedem ersten Sonntag im Monat.'))]),
          ('For seniors', 'Für Seniorinnen und Senioren', [p(t('Coffee afternoon and help with smartphones every Thursday.', 'Kaffeenachmittag und Smartphone-Hilfe jeden Donnerstag.'))])])]), **{**sec('informationen'), 'category': 'wir-mittendrin-informationen, wir-mittendrin-faq-downloads'})

# Kontaktinformationen (A10.35) aus den Vereinsdaten
write('kontakt', 'Contact information', 'Kontaktinformationen', 'Address, e-mail and phone from the club data, next to opening hours.', 'Adresse, E-Mail und Telefon aus den Vereinsdaten neben den Öffnungszeiten.',
      ['contact', 'address', 'opening hours', 'phone'], ['Kontakt', 'Adresse', 'Öffnungszeiten', 'Telefon'],
      'For the contact page or the end of any page. The data update automatically.', 'Für die Kontaktseite oder das Ende jeder Seite. Die Angaben aktualisieren sich automatisch.',
      plain_section(('Contact information', 'Kontaktinformationen'), [columns([
          [h(t('Contact', 'Kontakt'), 2), bound('address'), bound('email_link'), bound('phone_link')],
          [h(t('Office hours', 'Sprechzeiten'), 2), p(t('Tuesday and Thursday from 3 to 6 pm and by appointment.', 'Dienstag und Donnerstag von 15 bis 18 Uhr und nach Vereinbarung.'))]])]), bound=True, **sec('informationen'))

# Kartenlink (A10.38): lokales Bild, Link zum Kartendienst erst auf Klick
alt_map = ta('Map section (placeholder): replace with a screenshot of your location', 'Kartenausschnitt (Platzhalter): durch einen Ausschnitt eures Standorts ersetzen')
write('kartenlink', 'Map link', 'Kartenlink', 'A local map image with address and a link to a map service. Nothing is loaded from the map service until the link is clicked.',
      'Ein lokales Kartenbild mit Adresse und einem Link zu einem Kartendienst. Vom Kartendienst wird erst etwas geladen, wenn jemand den Link anklickt.',
      ['map', 'directions', 'address', 'location'], ['Karte', 'Anfahrt', 'Adresse', 'Standort'],
      'Show the way without loading anything from Google Maps or OpenStreetMap beforehand.', 'Den Weg zeigen, ohne vorab etwas von Google Maps oder OpenStreetMap zu laden.',
      plain_section(('Map link', 'Kartenlink'), [columns([
          ['<!-- wp:image {"aspectRatio":"16/10","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->\n'
           f'<figure class="wp-block-image size-full"><img src="{IMG.format(f="karte.svg")}" alt="{alt_map}" style="aspect-ratio:16/10;object-fit:cover"/></figure>\n<!-- /wp:image -->'],
          [h(t('How to find us', 'So findest du uns'), 2), bound('address'), p(t('Bus line 12, stop “Market square”. Step-free entrance on the side.', 'Buslinie 12, Haltestelle „Marktplatz“. Barrierefreier Eingang an der Seite.')),
           buttons(button(t('Open in a map service', 'In einem Kartendienst öffnen'), 'outline'))]])]), bound=True, **sec('informationen'))

# Video (A10.37): selbst gehostet, kein Autoplay
write('video', 'Video', 'Video', 'A video from your own media library with text, without autoplay and without third-party services.', 'Ein Video aus der eigenen Mediathek mit Text, ohne automatisches Abspielen und ohne Fremdanbieter.',
      ['video', 'film', 'media'], ['Video', 'Film', 'Medien'],
      'Show a short film about the club. Videos from YouTube or Vimeo follow with the privacy-friendly embedding.', 'Einen kurzen Film über den Verein zeigen. Videos von YouTube oder Vimeo folgen mit der datenschutzfreundlichen Einbettung.',
      plain_section(('Video', 'Video'), [columns([
          ['<!-- wp:video -->\n<figure class="wp-block-video"><video controls poster="' + IMG.format(f='video-poster.jpg') + '" preload="none" src="' + VID.format(f='vorlage.mp4') + '"></video><figcaption class="wp-element-caption">'
           + t('Sample video: replace it with your own film', 'Beispielvideo: durch euren eigenen Film ersetzen') + '</figcaption></figure>\n<!-- /wp:video -->'],
          [h(t('Our year in two minutes', 'Unser Jahr in zwei Minuten'), 2), p(t('Members and volunteers show what happened in the club this year.', 'Mitglieder und Ehrenamtliche zeigen, was dieses Jahr im Verein passiert ist.'))]])]), **sec('medien'))

# Trennbereich (A10.39) und Schaltflächen (A10.40)
write('trenner', 'Divider', 'Trennbereich', 'A calm dividing line between two sections. Under “Styles” it can also be a wave, in designs that use waves.', 'Eine ruhige Trennlinie zwischen zwei Abschnitten. Unter „Stile“ kann sie in Designs mit Wellen auch eine Welle sein.',
      ['divider', 'separator', 'wave', 'space'], ['Trenner', 'Trennlinie', 'Welle', 'Abstand'],
      'Separate two topics on a long page.', 'Zwei Themen auf einer langen Seite voneinander trennen.',
      group(['<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->'],
            align='full', name=('Divider', 'Trennbereich')), **sec('elemente'))
write('schaltflaechen', 'Buttons', 'Schaltflächen', 'A centred row of buttons for the most important next steps.', 'Eine mittige Reihe von Schaltflächen für die wichtigsten nächsten Schritte.',
      ['buttons', 'links', 'next steps'], ['Schaltflächen', 'Links', 'nächste Schritte'],
      'Lead to important pages at the end of a section.', 'Am Ende eines Abschnitts zu wichtigen Seiten führen.',
      group([buttons_c(button(t('Become a member', 'Mitglied werden')), button(t('Donate', 'Spenden'), 'outline'), button(t('Contact', 'Kontakt'), 'outline'), center=True)],
            align='full', name=('Buttons', 'Schaltflächen')), **sec('elemente'))

# Beitragsübersicht (A10.18, A19.11) mit Query Loop
write('beitraege', 'Latest posts', 'Neueste Beiträge', 'The three latest posts as cards with image, date, title and excerpt – updates automatically.',
      'Die drei neuesten Beiträge als Karten mit Bild, Datum, Titel und Auszug – aktualisiert sich von selbst.',
      ['posts', 'news', 'blog', 'latest'], ['Beiträge', 'Neuigkeiten', 'Blog', 'neueste'],
      'Show current news on the home page.', 'Aktuelle Neuigkeiten auf der Startseite zeigen.',
      plain_section(('Latest posts', 'Neueste Beiträge'), [h(t('News', 'Neuigkeiten'), 2, align='wide'),
          '<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->\n'
          '<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->\n'
          '<!-- wp:group {"className":"is-style-karte","layout":{"type":"constrained"}} -->\n<div class="wp-block-group is-style-karte">'
          '<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->\n\n<!-- wp:post-date {"className":"wm-box__meta"} /-->\n\n'
          '<!-- wp:post-title {"level":3,"isLink":true} /-->\n\n<!-- wp:post-excerpt {"excerptLength":20} /--></div>\n<!-- /wp:group -->\n'
          '<!-- /wp:post-template -->\n\n<!-- wp:query-no-results -->\n' + p(t('No posts yet. As soon as you publish a post, it appears here.', 'Noch keine Beiträge. Sobald du einen Beitrag veröffentlichst, erscheint er hier.'))
          + '\n<!-- /wp:query-no-results --></div>\n<!-- /wp:query -->']), **sec('beitraege'))

dump('sections')
print(len(META), 'Vorlagen,', len(DE), 'Texte')
