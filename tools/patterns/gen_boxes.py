"""Erzeugt die 18 Boxentyp-Vorlagen (A13.02–19) als Theme-Muster und sammelt die Übersetzungen.

Aufruf: python3 tools/patterns/gen_boxes.py
Schreibt themes/wir-mittendrin/patterns/box-*.php und .local/patterns-boxes.json (Metadaten, Übersetzungen);
die Übersetzungen stehen in tools/i18n/translations_de_5a_muster.py, die Metadaten in inc/Editor/pattern-meta.php.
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


def write(slug, title, title_de, desc, desc_de, keywords, keywords_de, use, use_de, body, bound=False):
    DE[title] = title_de
    DE[desc] = desc_de
    for k, kd in zip(keywords, keywords_de):
        DE[k] = kd
    head = f"""<?php
/**
 * Title: {title}
 * Slug: wir-mittendrin/box-{slug}
 * Categories: wir-mittendrin-boxen
 * Keywords: {', '.join(keywords)}
 * Description: {desc}
 * Viewport Width: 1280
 *
 * Boxentyp der Vorlagenbibliothek (Phase 5a, A13). Erzeugt mit dem Generator der Phase 5a;
 * Varianten über die Box-Darstellung (Klassen `wm-box--*`).
 *
 * @package WirMittendrin
 */
"""
    if bound:
        head += "\nuse WirMittendrin\\Theme\\Design\\Layout;\n"
    head += "\ndefined( 'ABSPATH' ) || exit;\n?>\n"
    with open(f'{PAT}/box-{slug}.php', 'w') as f:
        f.write(head + body + '\n')
    META.append((f'wir-mittendrin/box-{slug}', use))
    DE[use] = use_de


def bound(key, cls=None):
    extra = f", array( 'className' => '{cls}' )" if cls else ''
    return f"<?php echo Layout::bound( '{key}'{extra} ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blockmarkup. ?>"


META = []
LINK = lambda en, de: buttons(button(t(en, de), 'text'))

# 1 Einfache Textbox
write('text', 'Text boxes', 'Textboxen', 'Three simple boxes with heading and text.', 'Drei schlichte Boxen mit Überschrift und Text.',
      ['boxes', 'text', 'simple'], ['Boxen', 'Text', 'schlicht'],
      'Short, equally important pieces of information, for example what we offer, who we are and how to join.',
      'Kurze, gleich wichtige Informationen, zum Beispiel was wir anbieten, wer wir sind und wie man mitmacht.',
      section('Text boxes', 'Textboxen', 'In brief', 'Kurz erklärt', '', '',
              grid([card([h(t('Who we are', 'Wer wir sind')), p(t('A club of neighbours, families and friends who want to shape life in our district together.', 'Ein Verein aus Nachbarn, Familien und Freunden, die das Leben in unserem Viertel gemeinsam gestalten wollen.'))], 'karte-schlicht'),
                    card([h(t('What we do', 'Was wir tun')), p(t('We organise meetings, courses and festivals and support people who need help.', 'Wir organisieren Treffen, Kurse und Feste und unterstützen Menschen, die Hilfe brauchen.'))], 'karte-schlicht'),
                    card([h(t('How to join', 'Wie du mitmachst')), p(t('Simply drop by, write to us or become a member. Every helping hand is welcome.', 'Komm einfach vorbei, schreib uns oder werde Mitglied. Jede helfende Hand ist willkommen.'))], 'karte-schlicht')])))

# 2 Infobox
write('info', 'Info boxes with icon', 'Infoboxen mit Icon', 'Three tinted boxes with icon beside the text, for practical information.', 'Drei farbig hinterlegte Boxen mit Icon neben dem Text, für praktische Informationen.',
      ['info', 'opening hours', 'address', 'boxes'], ['Info', 'Öffnungszeiten', 'Adresse', 'Boxen'],
      'Opening hours, meeting place and contact at a glance.', 'Öffnungszeiten, Treffpunkt und Kontakt auf einen Blick.',
      section('Info boxes', 'Infoboxen', 'Good to know', 'Gut zu wissen', '', '',
              grid([card([icon('scheduled'), h(t('Opening hours', 'Öffnungszeiten')), p(t('Tuesday and Thursday from 3 to 6 pm, and by appointment.', 'Dienstag und Donnerstag von 15 bis 18 Uhr und nach Vereinbarung.'))], 'karte-flaeche', ['wm-box--icon-side']),
                    card([icon('map-marker'), h(t('Meeting place', 'Treffpunkt')), p(t('Community centre, Main Street 12, ground floor, step-free access.', 'Gemeindezentrum, Hauptstraße 12, Erdgeschoss, barrierefrei erreichbar.'))], 'karte-flaeche', ['wm-box--icon-side']),
                    card([icon('envelope'), h(t('Contact', 'Kontakt')), p(t('Write to us at any time. We usually reply within two days.', 'Schreib uns jederzeit. Wir antworten meist innerhalb von zwei Tagen.'))], 'karte-flaeche', ['wm-box--icon-side'])])))

# 3–5 Hinweis, Warnung, Erfolg
for slug, style, ic, title, title_de, head, head_de, text, text_de, use, use_de, kw, kwd in [
    ('hinweis', 'hinweis-info', 'info', 'Notice box', 'Hinweisbox', 'Please note', 'Bitte beachten',
     'From next month, our meetings will take place in the large hall.', 'Ab dem nächsten Monat finden unsere Treffen im großen Saal statt.',
     'Draw attention to a change or a piece of information.', 'Auf eine Änderung oder eine Information aufmerksam machen.', ['notice', 'info', 'hint'], ['Hinweis', 'Info', 'Tipp']),
    ('warnung', 'hinweis-warnung', 'caution', 'Warning box', 'Warnhinweis', 'Important', 'Wichtig',
     'The playground is closed for repairs until further notice.', 'Der Spielplatz ist bis auf Weiteres wegen Reparaturen gesperrt.',
     'Warn about closures, deadlines or risks.', 'Vor Schließungen, Fristen oder Risiken warnen.', ['warning', 'attention', 'closed'], ['Warnung', 'Achtung', 'geschlossen']),
    ('erfolg', 'hinweis-erfolg', 'check', 'Success box', 'Erfolgsbox', 'Thank you!', 'Danke!',
     'Thanks to your support, the new garden is fully funded.', 'Dank eurer Unterstützung ist der neue Garten vollständig finanziert.',
     'Share good news or confirm that something worked.', 'Gute Nachrichten teilen oder bestätigen, dass etwas geklappt hat.', ['success', 'confirmation', 'thanks'], ['Erfolg', 'Bestätigung', 'Dank'])]:
    write(slug, title, title_de, f'A single {title.lower()} with icon, heading and text.' if False else {'hinweis': 'A single notice with icon, heading and text.', 'warnung': 'A single warning with icon, heading and text.', 'erfolg': 'A single success message with icon, heading and text.'}[slug],
          {'hinweis': 'Ein einzelner Hinweis mit Icon, Überschrift und Text.', 'warnung': 'Ein einzelner Warnhinweis mit Icon, Überschrift und Text.', 'erfolg': 'Eine einzelne Erfolgsmeldung mit Icon, Überschrift und Text.'}[slug],
          kw, kwd, use, use_de,
          section(title, title_de, '', '', '', '', card([icon(ic), h(t(head, head_de)), p(t(text, text_de))], style, ['wm-box--icon-side'])))

# 6 Bildbox (Text auf dem Bild)
write('bild', 'Image boxes', 'Bildboxen', 'Three image boxes with the title on the image.', 'Drei Bildboxen mit dem Titel auf dem Bild.',
      ['image', 'photo', 'boxes', 'gallery'], ['Bild', 'Foto', 'Boxen', 'Galerie'],
      'Lead into areas or offers with strong photos.', 'Mit starken Fotos in Bereiche oder Angebote einführen.',
      section('Image boxes', 'Bildboxen', 'Our areas', 'Unsere Bereiche', '', '',
              grid([card([img(f, '3/4'), h(t(ti, tid)), LINK(l, ld)], 'karte', ['wm-box--media-behind'])
                    for f, ti, tid, l, ld in [('gemeinschaft.jpg', 'Community', 'Gemeinschaft', 'Discover community', 'Gemeinschaft entdecken'),
                                              ('garten.jpg', 'Garden', 'Garten', 'Discover the garden', 'Garten entdecken'),
                                              ('fest.jpg', 'Festivals', 'Feste', 'Discover festivals', 'Feste entdecken')]])))

# 7 Icon-Box
write('icon', 'Icon boxes', 'Icon-Boxen', 'Three boxes with a large icon above heading and text.', 'Drei Boxen mit großem Icon über Überschrift und Text.',
      ['icon', 'boxes', 'services', 'offers'], ['Icon', 'Boxen', 'Leistungen', 'Angebote'],
      'Present services or values clearly, even without photos.', 'Leistungen oder Werte übersichtlich zeigen, auch ohne Fotos.',
      section('Icon boxes', 'Icon-Boxen', 'What we stand for', 'Wofür wir stehen', '', '',
              grid([card([icon(ic), h(t(ti, tid)), p(t(tx, txd))], 'karte-rahmen')
                    for ic, ti, tid, tx, txd in [('people', 'Togetherness', 'Miteinander', 'Everyone is welcome, regardless of age or background.', 'Alle sind willkommen, unabhängig von Alter oder Herkunft.'),
                                                 ('shield', 'Reliability', 'Verlässlichkeit', 'We keep our promises and handle donations transparently.', 'Wir halten, was wir versprechen, und gehen offen mit Spenden um.'),
                                                 ('star-filled', 'Joy', 'Freude', 'Our work should be fun, for helpers and guests alike.', 'Unsere Arbeit soll Freude machen, für Helfende wie für Gäste.')]])))

# 8 Bild-Text-Box (Bild neben Text)
write('bild-text', 'Image and text boxes', 'Bild-Text-Boxen', 'Two boxes with the image beside the text.', 'Zwei Boxen mit dem Bild neben dem Text.',
      ['image', 'text', 'boxes', 'side by side'], ['Bild', 'Text', 'Boxen', 'nebeneinander'],
      'Present two offers in a little more detail.', 'Zwei Angebote etwas ausführlicher vorstellen.',
      section('Image and text boxes', 'Bild-Text-Boxen', 'Two offers', 'Zwei Angebote', '', '',
              grid([card([img(f, '1'), h(t(ti, tid)), p(t(tx, txd)), LINK(l, ld)], 'karte', ['wm-box--media-side'])
                    for f, ti, tid, tx, txd, l, ld in [('gemeinschaft.jpg', 'Café for everyone', 'Café für alle', 'Every Sunday afternoon with cake, coffee and good conversations.', 'Jeden Sonntagnachmittag mit Kuchen, Kaffee und guten Gesprächen.', 'More about the café', 'Mehr zum Café'),
                                                       ('garten.jpg', 'Community garden', 'Gemeinschaftsgarten', 'Grow vegetables together and learn from each other.', 'Gemeinsam Gemüse anbauen und voneinander lernen.', 'More about the garden', 'Mehr zum Garten')]], cols=2, minw='22rem')))

# 9 Projektbox
write('projekt', 'Project boxes', 'Projektboxen', 'Three project boxes with image, status, text and link.', 'Drei Projektboxen mit Bild, Stand, Text und Link.',
      ['projects', 'funding', 'boxes'], ['Projekte', 'Förderung', 'Boxen'],
      'Present current projects. With the projects module (later) they can be filled automatically.', 'Aktuelle Projekte vorstellen. Mit dem Modul „Projekte“ (später) lassen sie sich automatisch füllen.',
      section('Project boxes', 'Projektboxen', 'Current projects', 'Aktuelle Projekte', '', '',
              grid([card([img(f), p(t(st, std), 'wm-box__meta', 'small'), h(t(ti, tid)), p(t(tx, txd)), LINK('To the project', 'Zum Projekt')], 'karte-schatten')
                    for f, st, std, ti, tid, tx, txd in [('garten.jpg', 'Running · Environment', 'Läuft · Umwelt', 'School garden', 'Schulgarten', 'Pupils plant a garden and learn where food comes from.', 'Schülerinnen und Schüler legen einen Garten an und lernen, woher Essen kommt.'),
                                                         ('gemeinschaft.jpg', 'Running · Social', 'Läuft · Soziales', 'Neighbourhood help', 'Nachbarschaftshilfe', 'Volunteers help with shopping, paperwork and small repairs.', 'Ehrenamtliche helfen beim Einkaufen, bei Formularen und kleinen Reparaturen.'),
                                                         ('fest.jpg', 'Planned · Culture', 'Geplant · Kultur', 'Summer festival', 'Sommerfest', 'A festival for the whole district with music and games.', 'Ein Fest für das ganze Viertel mit Musik und Spielen.')]])))

# 10 Veranstaltungsbox
write('veranstaltung', 'Event boxes', 'Veranstaltungsboxen', 'Three event boxes with date, title, place and link.', 'Drei Veranstaltungsboxen mit Datum, Titel, Ort und Link.',
      ['events', 'dates', 'calendar', 'boxes'], ['Veranstaltungen', 'Termine', 'Kalender', 'Boxen'],
      'Announce upcoming events. With the events module (later) they can be filled automatically.', 'Kommende Termine ankündigen. Mit dem Modul „Veranstaltungen“ (später) lassen sie sich automatisch füllen.',
      section('Event boxes', 'Veranstaltungsboxen', 'Upcoming events', 'Nächste Termine', '', '',
              grid([card([p(t(d, dd), 'wm-box__date', 'large'), h(t(ti, tid)), p(t(pl, pld), 'wm-box__meta', 'small'), LINK('Details', 'Details')], 'karte-rahmen')
                    for d, dd, ti, tid, pl, pld in [('12 June', '12. Juni', 'Garden day', 'Gartentag', '10 am · Community garden', '10 Uhr · Gemeinschaftsgarten'),
                                                    ('3 July', '3. Juli', 'Members’ meeting', 'Mitgliederversammlung', '7 pm · Community centre', '19 Uhr · Gemeindezentrum'),
                                                    ('24 August', '24. August', 'Summer festival', 'Sommerfest', '2 pm · Market square', '14 Uhr · Marktplatz')]])))

# 11 Personenbox
write('person', 'Person boxes', 'Personenboxen', 'Three person boxes with photo, name, role and contact.', 'Drei Personenboxen mit Foto, Name, Aufgabe und Kontakt.',
      ['team', 'board', 'contact person', 'boxes'], ['Team', 'Vorstand', 'Ansprechperson', 'Boxen'],
      'Introduce contact persons or the board. With the team module (later) they can be filled automatically.', 'Ansprechpersonen oder den Vorstand vorstellen. Mit dem Modul „Team“ (später) lassen sie sich automatisch füllen.',
      section('Person boxes', 'Personenboxen', 'Your contact persons', 'Deine Ansprechpersonen', '', '',
              grid([card([img('hochformat.jpg', '1'), h(t(n, nd)), p(t(r, rd), 'wm-box__meta'), LINK('Write an e-mail', 'E-Mail schreiben')], 'karte', ['wm-box--avatar'])
                    for n, nd, r, rd in [('Name Surname', 'Vorname Nachname', 'Chair', 'Vorsitz'),
                                         ('Name Surname', 'Vorname Nachname', 'Treasurer', 'Kasse'),
                                         ('Name Surname', 'Vorname Nachname', 'Volunteers', 'Ehrenamt')]])))

# 12 Kontaktbox (gebundene Vereinsdaten)
write('kontakt', 'Contact box', 'Kontaktbox', 'A box with the contact details of the club, taken from the club data.', 'Eine Box mit den Kontaktdaten des Vereins, übernommen aus den Vereinsdaten.',
      ['contact', 'address', 'e-mail', 'phone'], ['Kontakt', 'Adresse', 'E-Mail', 'Telefon'],
      'Show address, e-mail and phone. Changes in “Manage website › Club data” appear here automatically.', 'Adresse, E-Mail und Telefon zeigen. Änderungen unter „Webseite verwalten › Vereinsdaten“ erscheinen hier automatisch.',
      section('Contact box', 'Kontaktbox', '', '', '', '',
              grid([card([icon('envelope'), h(t('Contact us', 'So erreichst du uns')), bound('address'), bound('email_link'), bound('phone_link')], 'karte-flaeche', ['wm-box--icon-side'])], cols=1, minw='18rem')), bound=True)

# 13 Spendenbox (gebundene Bankverbindung)
write('spende', 'Donation box', 'Spendenbox', 'A box with a donation appeal and the bank details from the club data.', 'Eine Box mit Spendenaufruf und der Bankverbindung aus den Vereinsdaten.',
      ['donation', 'bank details', 'IBAN', 'support'], ['Spende', 'Bankverbindung', 'IBAN', 'Unterstützung'],
      'Ask for donations in the side column or at the end of a page.', 'In der Seitenspalte oder am Ende einer Seite um Spenden bitten.',
      section('Donation box', 'Spendenbox', '', '', '', '',
              grid([card([icon('payment'), h(t('Support our work', 'Unterstütze unsere Arbeit')), p(t('Every donation helps. You will receive a receipt for amounts over 300 euros.', 'Jede Spende hilft. Ab 300 Euro bekommst du eine Zuwendungsbestätigung.')), bound('account_holder'), bound('iban_line'), bound('bic_line')], 'karte-flaeche')], cols=1, minw='18rem')), bound=True)

# 14 Downloadbox
write('download', 'Download boxes', 'Downloadboxen', 'Three boxes for documents with icon, title, file details and download button.', 'Drei Boxen für Dokumente mit Icon, Titel, Dateiangaben und Download-Schaltfläche.',
      ['download', 'documents', 'PDF', 'statutes', 'application'], ['Download', 'Dokumente', 'PDF', 'Satzung', 'Antrag'],
      'Offer statutes, membership forms or reports for download. Link the button to the file.', 'Satzung, Mitgliedsantrag oder Berichte zum Herunterladen anbieten. Verknüpfe die Schaltfläche mit der Datei.',
      section('Download boxes', 'Downloadboxen', 'Documents', 'Dokumente', '', '',
              grid([card([icon('download'), h(t(ti, tid)), p(t(m, md), 'wm-box__meta', 'small'), buttons(button(t('Download', 'Herunterladen'), 'outline'))], 'karte-rahmen')
                    for ti, tid, m, md in [('Statutes', 'Satzung', 'PDF · 240 KB', 'PDF · 240 KB'),
                                           ('Membership form', 'Mitgliedsantrag', 'PDF · 120 KB', 'PDF · 120 KB'),
                                           ('Annual report', 'Jahresbericht', 'PDF · 1.2 MB', 'PDF · 1,2 MB')]])))

# 15 Zitatbox
write('zitat', 'Quote boxes', 'Zitatboxen', 'Three boxes with short quotes from members or guests.', 'Drei Boxen mit kurzen Zitaten von Mitgliedern oder Gästen.',
      ['quote', 'testimonial', 'voices', 'boxes'], ['Zitat', 'Erfahrungsbericht', 'Stimmen', 'Boxen'],
      'Let people have their say, for example on the home page or a project page.', 'Menschen zu Wort kommen lassen, zum Beispiel auf der Startseite oder einer Projektseite.',
      section('Quote boxes', 'Zitatboxen', 'What others say', 'Was andere sagen', '', '',
              grid([card([icon('quote'), quote(t(qq, qd), t(c, cd))], 'karte-flaeche')
                    for qq, qd, c, cd in [('“Here I found friends after moving.”', '„Hier habe ich nach dem Umzug Freunde gefunden.“', 'Member since 2021', 'Mitglied seit 2021'),
                                          ('“The garden is my favourite place in the city.”', '„Der Garten ist mein Lieblingsort in der Stadt.“', 'Volunteer', 'Ehrenamtliche'),
                                          ('“Uncomplicated help when we needed it.”', '„Unkomplizierte Hilfe, als wir sie brauchten.“', 'Family from the district', 'Familie aus dem Viertel')]])))

# 16 Statistikbox (ohne Plugin; Hochzählen mit dem Block „Kennzahl“ in eigener Vorlage)
write('statistik', 'Statistics boxes', 'Statistikboxen', 'Four boxes with a large number and a short label.', 'Vier Boxen mit großer Zahl und kurzer Beschriftung.',
      ['statistics', 'numbers', 'figures', 'facts'], ['Statistik', 'Zahlen', 'Kennzahlen', 'Fakten'],
      'Show what your club has achieved in numbers.', 'In Zahlen zeigen, was euer Verein erreicht hat.',
      section('Statistics boxes', 'Statistikboxen', 'Our year in numbers', 'Unser Jahr in Zahlen', '', '',
              grid([card([icon(ic), p('<strong>' + (t(n, nd) if nd else n) + '</strong>', 'wm-box__figure', 'xx-large'), p(t(l, ld))], 'karte-rahmen')
                    for ic, n, nd, l, ld in [('people', '250', '', 'members', 'Mitglieder'), ('calendar', '48', '', 'events', 'Veranstaltungen'),
                                         ('scheduled', '3,100', '3.100', 'hours of volunteering', 'Stunden Ehrenamt'), ('star-filled', '12', '', 'projects', 'Projekte')]], cols=4, minw='12rem')))

# 17 Partnerbox
write('partner', 'Partner boxes', 'Partnerboxen', 'Three partner boxes with logo, name, short text and link.', 'Drei Partnerboxen mit Logo, Name, kurzem Text und Link.',
      ['partners', 'sponsors', 'logos', 'supporters'], ['Partner', 'Sponsoren', 'Logos', 'Förderer'],
      'Thank partners and sponsors. With the partners module (later) they can be filled automatically.', 'Partnern und Sponsoren danken. Mit dem Modul „Partner“ (später) lassen sie sich automatisch füllen.',
      section('Partner boxes', 'Partnerboxen', 'Our partners', 'Unsere Partner', '', '',
              grid([card([logo(i), h(t(n, nd)), p(t(x, xd)), LINK('Visit website', 'Zur Website')], 'karte-rahmen', ['wm-box--square'])
                    for i, n, nd, x, xd in [(1, 'Partner organisation', 'Partnerorganisation', 'Supports our youth work since 2019.', 'Unterstützt unsere Jugendarbeit seit 2019.'),
                                            (2, 'Local company', 'Firma aus dem Ort', 'Sponsors the summer festival every year.', 'Sponsert jedes Jahr das Sommerfest.'),
                                            (3, 'Foundation', 'Stiftung', 'Funds the community garden.', 'Fördert den Gemeinschaftsgarten.')]])))

# 18 Individuelle Call-to-Action-Box
write('aufruf', 'Call-to-action boxes', 'Aufruf-Boxen', 'Two highlighted boxes, each with an invitation and buttons.', 'Zwei hervorgehobene Boxen mit je einer Einladung und Schaltflächen.',
      ['call to action', 'join', 'membership', 'volunteer'], ['Aufruf', 'Mitmachen', 'Mitgliedschaft', 'Ehrenamt'],
      'Invite visitors to become a member or to help, side by side.', 'Besucher nebeneinander einladen, Mitglied zu werden oder mitzuhelfen.',
      section('Call-to-action boxes', 'Aufruf-Boxen', '', '', '', '',
              grid([card([h(t('Become a member', 'Werde Mitglied')), p(t('From 2 euros a month you support our work and have a say.', 'Ab 2 Euro im Monat unterstützt du unsere Arbeit und redest mit.')), buttons(button(t('Become a member now', 'Jetzt Mitglied werden')))], 'karte-schatten'),
                    card([h(t('Help as a volunteer', 'Hilf ehrenamtlich mit')), p(t('Whether once or regularly: we look forward to every helping hand.', 'Ob einmal oder regelmäßig: Wir freuen uns über jede helfende Hand.')), buttons(button(t('Ask how to help', 'Nach Mithilfe fragen'), 'outline'))], 'karte-schatten')], cols=2, minw='18rem')))

# Meta und Übersetzungen ausgeben
json.dump({'meta': META, 'de': DE}, open(os.path.join(ROOT, '.local', 'patterns-boxes.json'), 'w'), ensure_ascii=False, indent=1)
print(len(META), 'Vorlagen,', len(DE), 'Texte')
