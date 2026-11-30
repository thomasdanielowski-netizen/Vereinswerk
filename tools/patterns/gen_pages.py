"""Erzeugt die Seitenvorlagen (A09.03–30), die Startseiten (A09.31–38) und die dafür neuen
Abschnitte der Teilphase 5b als Theme-Muster.

Aufruf: python3 tools/patterns/gen_pages.py
Schreibt themes/wir-mittendrin/patterns/seite-*.php, startseite-*.php, abschnitt-*.php und
.local/patterns-pages.json (Metadaten und Übersetzungen für apply.py).

Grundsätze:
- Seiten zeigen den Seitentitel als Hauptüberschrift (H1, Template „page“). Seitenvorlagen beginnen
  deshalb mit einem Einstieg ohne eigene H1. Nur die Landingpage hat einen Hero; sie bringt das
  Template „Seite ohne Titel“ mit (Metadatum `template`).
- Ganze Seiten setzen sich über `core/pattern` aus Abschnitten zusammen (PatternLibrary::content()).
- Rechtstexte sind gekennzeichnete Platzhalter (Klasse `wm-placeholder`), keine Rechtsberatung (A09.30).
"""
import os
import sys

sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: F401,F403,E402

IMG = "<?php echo esc_url( get_theme_file_uri( 'assets/images/vorlagen/{f}' ) ); ?>"
SEITEN = dict(category='wir-mittendrin-seiten', prefix='seite-', note='Seitenvorlage der Vorlagenbibliothek (Phase 5b, A09).', post_types=['page'], phase='5b')
START = dict(category='wir-mittendrin-startseiten', prefix='startseite-', note='Startseiten-Aufbau der Vorlagenbibliothek (Phase 5b, A09.31–38).', post_types=['page'], phase='5b')


def sec(cat):
    return dict(category=f'wir-mittendrin-{cat}', prefix='abschnitt-', note='Abschnitt der Vorlagenbibliothek (Phase 5b).', phase='5b')


def ref(slug):
    return f'<!-- wp:pattern {{"slug":"wir-mittendrin/{slug}"}} /-->'


def page(*slugs):
    return '\n\n'.join(ref(s) for s in slugs)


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


def plain_section(name, children, style='abschnitt-hell'):
    return group(children, cls=f'is-style-{style}', align='full', name=name)


def columns(cols, align='wide', valign=None):
    a = {}
    if valign:
        a['verticalAlignment'] = valign
    if align:
        a['align'] = align
    c = 'wp-block-columns' + (f' align{align}' if align else '') + (f' are-vertically-aligned-{valign}' if valign else '')
    ca = attrs({'verticalAlignment': valign}) if valign else ''
    cc = 'wp-block-column' + (f' is-vertically-aligned-{valign}' if valign else '')
    out = [f'<!-- wp:column{ca} -->\n<div class="{cc}">' + '\n\n'.join(col) + '</div>\n<!-- /wp:column -->' for col in cols]
    return f'<!-- wp:columns{attrs(a)} -->\n<div class="{c}">' + '\n\n'.join(out) + '</div>\n<!-- /wp:columns -->'


def li(*items, cls=None):
    a = f' {{"className":"{cls}"}}' if cls else ''
    c = f'wp-block-list {cls}' if cls else 'wp-block-list'
    return (f'<!-- wp:list{a} -->\n<ul class="{c}">' + ''.join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in items) + '</ul>\n<!-- /wp:list -->')


def placeholder(text_en, text_de):
    """Gekennzeichneter Platzhalter (A09.30): sichtbar markiert, von der Prüfung vor dem Veröffentlichen erkannt."""
    return p(t(text_en, text_de), cls='wm-placeholder')


def table(head, rows, caption=None, style='stripes'):
    th = ''.join(f'<th>{c}</th>' for c in head)
    tr = ''.join('<tr>' + ''.join(f'<td>{c}</td>' for c in r) + '</tr>' for r in rows)
    cap = f'<figcaption class="wp-element-caption">{caption}</figcaption>' if caption else ''
    return (f'<!-- wp:table {{"hasFixedLayout":false,"className":"is-style-{style}"}} -->\n<figure class="wp-block-table is-style-{style}"><table>'
            f'<thead><tr>{th}</tr></thead><tbody>{tr}</tbody></table>{cap}</figure>\n<!-- /wp:table -->')


# =============================================================================================
# Neue Abschnitte
# =============================================================================================

# Seiteneinstieg mit Bild: Einleitungstext neben einem Foto, ohne eigene Hauptüberschrift.
write('einstieg-bild', 'Page introduction with image', 'Seiteneinstieg mit Bild',
      'A larger introductory text next to a photo – the start of a page below the page title.',
      'Ein größerer Einleitungstext neben einem Foto – der Anfang einer Seite unter dem Seitentitel.',
      ['introduction', 'page start', 'lead', 'image'], ['Einleitung', 'Seitenanfang', 'Vorspann', 'Bild'],
      'Start a sub-page such as “About us” or “Become a member” with a few welcoming sentences.',
      'Eine Unterseite wie „Über uns“ oder „Mitglied werden“ mit ein paar einladenden Sätzen beginnen.',
      plain_section(('Page introduction', 'Seiteneinstieg'), [columns([
          [p(t('Describe in two or three sentences what this page is about and what visitors can expect here.',
               'Beschreibe in zwei, drei Sätzen, worum es auf dieser Seite geht und was Besucherinnen und Besucher hier erwartet.'), size='large'),
           p(t('Write in your own words, as you would talk to someone at the door of your club.',
               'Schreib in deinen eigenen Worten, so wie du mit jemandem an der Tür eures Vereins sprechen würdest.'))],
          [img('gemeinschaft.jpg', '4/3')]], valign='center')]), **sec('text-bild'))

# Vorteile der Mitgliedschaft (A24.03)
write('vorteile', 'Benefits', 'Vorteile', 'A list of benefits with check marks next to a short explanation.',
      'Eine Liste mit Vorteilen und Häkchen neben einer kurzen Erklärung.',
      ['benefits', 'membership', 'advantages', 'list'], ['Vorteile', 'Mitgliedschaft', 'Nutzen', 'Liste'],
      'Show what members get – or what a project offers.', 'Zeigen, was Mitglieder bekommen – oder was ein Projekt bietet.',
      plain_section(('Benefits of membership', 'Vorteile der Mitgliedschaft'), [columns([
          [h(t('Why become a member?', 'Warum Mitglied werden?'), 2),
           p(t('Members make our work possible – and they have a say in what happens in the club.',
               'Mitglieder machen unsere Arbeit möglich – und sie bestimmen mit, was im Verein passiert.'))],
          [li(t('Vote at the members’ meeting', 'Stimmrecht in der Mitgliederversammlung'),
              t('Free or reduced entry to our events', 'Freier oder ermäßigter Eintritt zu unseren Veranstaltungen'),
              t('Information about everything that is planned', 'Informationen über alles, was geplant ist'),
              t('Insurance during voluntary work for the club', 'Versicherungsschutz bei ehrenamtlicher Mitarbeit'),
              t('A community that looks out for each other', 'Eine Gemeinschaft, die aufeinander achtet'), cls='wm-checklist')]])]), **sec('informationen'))

# Mitgliedschaftsarten (A24.05, A24.06)
TYPES = [('Member', 'Mitglied', '24 € per year', '24 € im Jahr', 'With voting rights. For everyone who wants to take part.', 'Mit Stimmrecht. Für alle, die mitmachen möchten.'),
         ('Reduced', 'Ermäßigt', '12 € per year', '12 € im Jahr', 'For pupils, students and people with a low income.', 'Für Schülerinnen, Studierende und Menschen mit wenig Einkommen.'),
         ('Supporting member', 'Fördermitglied', 'from 5 € per month', 'ab 5 € im Monat', 'You support our work regularly, without obligations.', 'Du unterstützt unsere Arbeit regelmäßig, ohne Verpflichtungen.')]
write('mitgliedsarten', 'Types of membership', 'Mitgliedschaftsarten', 'Three boxes with the types of membership, fee and a button.',
      'Drei Boxen mit den Mitgliedschaftsarten, Beitrag und einer Schaltfläche.',
      ['membership', 'types', 'supporting member', 'fees'], ['Mitgliedschaft', 'Arten', 'Fördermitglied', 'Beiträge'],
      'Present the different types of membership side by side.', 'Die verschiedenen Mitgliedschaftsarten nebeneinander vorstellen.',
      plain_section(('Types of membership', 'Mitgliedschaftsarten'), [h(t('Types of membership', 'Mitgliedschaftsarten'), 2, align='wide'), grid([
          card([h(t(a, b)), p(f'<strong>{t(c, d)}</strong>', size='large'), p(t(e, f)), buttons(button(t('Apply now', 'Jetzt beantragen'), 'outline'))])
          for a, b, c, d, e, f in TYPES])], style='abschnitt-alternativ'), **sec('karten'))

# Mitgliedsbeiträge (A24.04)
write('beitraege-tabelle', 'Membership fees', 'Mitgliedsbeiträge', 'A clear table of fees with a note on payment.',
      'Eine übersichtliche Tabelle der Beiträge mit einem Hinweis zur Zahlung.',
      ['fees', 'membership fee', 'table', 'prices'], ['Beiträge', 'Mitgliedsbeitrag', 'Tabelle', 'Preise'],
      'Show fees or prices in a table that can also be read on smartphones.', 'Beiträge oder Preise in einer Tabelle zeigen, die auch auf Smartphones lesbar ist.',
      plain_section(('Membership fees', 'Mitgliedsbeiträge'), [h(t('Membership fees', 'Mitgliedsbeiträge'), 2),
          table([t('Type of membership', 'Mitgliedschaft'), t('Per year', 'Im Jahr'), t('Note', 'Hinweis')],
                [[t('Member', 'Mitglied'), '24 €', t('with voting rights', 'mit Stimmrecht')],
                 [t('Reduced', 'Ermäßigt'), '12 €', t('on request, without proof', 'auf Wunsch, ohne Nachweis')],
                 [t('Family', 'Familie'), '36 €', t('all people in one household', 'alle Personen eines Haushalts')],
                 [t('Supporting member', 'Fördermitglied'), t('from 60 €', 'ab 60 €'), t('without voting rights', 'ohne Stimmrecht')]],
                t('Fees are due once a year. The board can reduce or waive them in individual cases.',
                  'Die Beiträge sind einmal im Jahr fällig. Der Vorstand kann sie im Einzelfall senken oder erlassen.'),
                style='karten-mobil')]), **sec('informationen'))

# Bankverbindung (A16.18, A23.01) – Werte aus den Vereinsdaten
write('bankverbindung', 'Bank details', 'Bankverbindung', 'Account holder, IBAN and BIC from the club data with a note on the purpose of payment.',
      'Kontoinhaber, IBAN und BIC aus den Vereinsdaten mit einem Hinweis zum Verwendungszweck.',
      ['bank details', 'IBAN', 'donation', 'transfer'], ['Bankverbindung', 'IBAN', 'Spende', 'Überweisung'],
      'Show bank details for donations or fees. Changes in “Manage website › Club data” appear here automatically.',
      'Die Bankverbindung für Spenden oder Beiträge zeigen. Änderungen unter „Webseite verwalten › Vereinsdaten“ erscheinen hier automatisch.',
      plain_section(('Bank details', 'Bankverbindung'), [columns([
          [h(t('Donate by bank transfer', 'Per Überweisung spenden'), 2),
           p(t('Please state “Donation” and your address as the purpose of payment so that we can send you a donation receipt.',
               'Gib als Verwendungszweck bitte „Spende“ und deine Adresse an, damit wir dir eine Spendenbestätigung schicken können.'))],
          [card([bound('account_holder'), bound('iban_line'), bound('bic_line'), bound('bank_name')], 'karte-rahmen')]])]), bound=True, **sec('aufrufe'))

# Rechtstexte (A09.24/25, A09.30)
NOTE_EN = 'Template – not legal advice. Replace all highlighted placeholders and have the text checked if you are unsure.'
NOTE_DE = 'Vorlage – keine Rechtsberatung. Ersetze alle markierten Platzhalter und lass den Text prüfen, wenn du unsicher bist.'
write('impressum', 'Legal notice (template)', 'Impressum (Vorlage)', 'Structure of a legal notice for a registered club with marked placeholders and the data from the club data.',
      'Aufbau eines Impressums für einen eingetragenen Verein mit markierten Platzhaltern und den Angaben aus den Vereinsdaten.',
      ['legal notice', 'imprint', 'legal', 'DDG'], ['Impressum', 'Anbieterkennzeichnung', 'Recht', 'DDG'],
      'The legal notice of your website. Name, address and contact come from the club data; everything highlighted must be completed.',
      'Das Impressum eurer Webseite. Name, Adresse und Kontakt kommen aus den Vereinsdaten; alles Markierte musst du ergänzen.',
      plain_section(('Legal notice', 'Impressum'), [
          p(f'<strong>{t(NOTE_EN, NOTE_DE)}</strong>', cls='wm-legal-note'),
          h(t('Information according to § 5 DDG', 'Angaben gemäß § 5 DDG'), 2), bound('name'), bound('address'),
          h(t('Represented by', 'Vertreten durch')),
          placeholder('[Names of the board members entitled to represent the club according to the statutes]', '[Namen der vertretungsberechtigten Vorstandsmitglieder laut Satzung]'),
          h(t('Register entry', 'Registereintrag')),
          placeholder('[Register of associations: district court, register number]', '[Vereinsregister: Amtsgericht, Registernummer]'),
          h(t('Contact', 'Kontakt')), bound('phone_link'), bound('email_link'),
          h(t('Responsible for the content', 'Verantwortlich für den Inhalt')),
          placeholder('[Name and address of the responsible person]', '[Name und Anschrift der verantwortlichen Person]'),
          h(t('Tax-privileged purposes', 'Steuerbegünstigte Zwecke')),
          placeholder('[Optional: tax office, tax number, date of the last exemption notice]', '[Optional: Finanzamt, Steuernummer, Datum des letzten Freistellungsbescheids]')]), bound=True, **sec('informationen'))
write('datenschutz', 'Privacy policy (template)', 'Datenschutzerklärung (Vorlage)', 'Structure of a privacy policy with marked placeholders. It does not replace a legal review.',
      'Aufbau einer Datenschutzerklärung mit markierten Platzhaltern. Sie ersetzt keine rechtliche Prüfung.',
      ['privacy', 'data protection', 'GDPR', 'legal'], ['Datenschutz', 'Datenschutzerklärung', 'DSGVO', 'Recht'],
      'Basis for the privacy policy. WordPress also offers text suggestions under Settings › Privacy.',
      'Grundlage für die Datenschutzerklärung. WordPress bietet zusätzlich Textvorschläge unter Einstellungen › Datenschutz.',
      plain_section(('Privacy policy', 'Datenschutzerklärung'), [
          p(f'<strong>{t(NOTE_EN, NOTE_DE)}</strong>', cls='wm-legal-note'),
          h(t('Who is responsible?', 'Wer ist verantwortlich?'), 2), bound('name'), bound('address'), bound('email_link'),
          h(t('What data we process', 'Welche Daten wir verarbeiten'), 2),
          p(t('This website is designed to collect as little personal data as possible. It loads no fonts, maps or videos from other providers.',
              'Diese Webseite ist so gebaut, dass sie möglichst wenige personenbezogene Daten erhebt. Sie lädt keine Schriften, Karten oder Videos von anderen Anbietern.')),
          placeholder('[Hosting provider: name, address, contract for order processing]', '[Hosting-Anbieter: Name, Anschrift, Vertrag zur Auftragsverarbeitung]'),
          placeholder('[Contact by e-mail or form: purpose, legal basis, storage period]', '[Kontakt per E-Mail oder Formular: Zweck, Rechtsgrundlage, Speicherdauer]'),
          placeholder('[Other services used, if any]', '[Weitere eingesetzte Dienste, falls vorhanden]'),
          h(t('Your rights', 'Deine Rechte'), 2),
          p(t('You have the right to information, correction, deletion and restriction of processing, the right to object and to data portability, and the right to complain to a supervisory authority.',
              'Du hast das Recht auf Auskunft, Berichtigung, Löschung und Einschränkung der Verarbeitung, das Recht auf Widerspruch und Datenübertragbarkeit sowie das Recht, dich bei einer Aufsichtsbehörde zu beschweren.')),
          placeholder('[Responsible supervisory authority of your federal state]', '[Zuständige Aufsichtsbehörde eures Bundeslandes]')]), bound=True, **sec('informationen'))

# Leichte Sprache (A09.26, A29.28)
LS = [('gemeinschaft.jpg', 'Who we are', 'Wer wir sind', 'We are a club. Many people are members. We help each other.', 'Wir sind ein Verein. Viele Menschen sind Mitglied. Wir helfen uns gegenseitig.'),
      ('fest.jpg', 'What we do', 'Was wir tun', 'We meet every week. We cook together. We celebrate festivals.', 'Wir treffen uns jede Woche. Wir kochen zusammen. Wir feiern Feste.'),
      ('garten.jpg', 'How you can join', 'So kannst du mitmachen', 'Come to our meeting. You do not need to register. Everyone is welcome.', 'Komm zu unserem Treffen. Du musst dich nicht anmelden. Alle sind willkommen.')]
write('leichte-sprache', 'Easy-to-read text', 'Text in Leichter Sprache', 'Short sentences in large print, each paragraph with a picture.',
      'Kurze Sätze in großer Schrift, jeder Absatz mit einem Bild.',
      ['easy to read', 'plain language', 'accessibility'], ['Leichte Sprache', 'einfache Sprache', 'Barrierefreiheit'],
      'Explain the most important things about your club in easy-to-read language.', 'Das Wichtigste über euren Verein in Leichter Sprache erklären.',
      plain_section(('Easy-to-read text', 'Leichte Sprache'), [
          p(t('Tip: one statement per sentence, no foreign words, numbers as digits. Have the text checked by people who need Easy Language.',
              'Tipp: eine Aussage pro Satz, keine Fremdwörter, Zahlen als Ziffern. Lass den Text von Menschen prüfen, die Leichte Sprache brauchen.'), cls='wm-placeholder'),
          *[columns([[img(f, '1')], [h(t(a, b), 2), p(t(c, d), size='x-large', cls='wm-easy')]], valign='center') for f, a, b, c, d in LS]]), **sec('informationen'))

# Einfache Sprache (Ergänzung W07.07, Freigabe 16): kurze Sätze, Zwischenüberschriften, Erklärkästen.
ES = [('What our club does', 'Was unser Verein macht',
       'Our club brings people in the neighbourhood together. We organise meetings, festivals and help in everyday life. Anyone can take part.',
       'Unser Verein bringt Menschen im Viertel zusammen. Wir organisieren Treffen, Feste und Hilfe im Alltag. Mitmachen kann jede und jeder.'),
      ('How you can take part', 'Wie du mitmachen kannst',
       'Come to one of our meetings. You do not have to register. If you want to become a member, we will explain the next steps to you.',
       'Komm zu einem unserer Treffen. Du musst dich nicht anmelden. Wenn du Mitglied werden möchtest, erklären wir dir die nächsten Schritte.')]
write('einfache-sprache', 'Plain-language text', 'Text in Einfacher Sprache', 'Short sentences, clear headings and an explanation box for difficult words.',
      'Kurze Sätze, klare Zwischenüberschriften und ein Erklärkasten für schwierige Wörter.',
      ['plain language', 'easy to read', 'accessibility'], ['Einfache Sprache', 'verständlich', 'Barrierefreiheit'],
      'Explain your club in plain language – for everyone who prefers short, clear texts.', 'Euren Verein in Einfacher Sprache erklären – für alle, die kurze, klare Texte bevorzugen.',
      plain_section(('Plain-language text', 'Einfache Sprache'), [
          p(t('Tip: short sentences with one statement each, explain technical terms, use active verbs. Plain language is a little more demanding than Easy Language.',
              'Tipp: kurze Sätze mit je einer Aussage, Fachwörter erklären, aktive Verben nutzen. Einfache Sprache ist etwas anspruchsvoller als Leichte Sprache.'), cls='wm-placeholder'),
          *[x for a, b, c, d in ES for x in (h(t(a, b), 2), p(t(c, d), size='large'))],
          group([h(t('Explained: What is a club?', 'Erklärt: Was ist ein Verein?'), 3),
                 p(t('A club is a group of people with a common goal. The members decide together what the club does.',
                     'Ein Verein ist eine Gruppe von Menschen mit einem gemeinsamen Ziel. Die Mitglieder entscheiden zusammen, was der Verein macht.'))],
                cls='is-style-hinweis-info', name=('Explanation', 'Erklärung'))]), **sec('informationen'))

# Beitragsübersichten als Liste und Magazin (A19.15–17)
LIST_TPL = ('<!-- wp:post-template {"className":"wm-post-list"} -->\n'
            + columns([[('<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->')],
                       ['<!-- wp:post-date /-->', '<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"large"} /-->', '<!-- wp:post-excerpt {"excerptLength":30} /-->']], align=None)
            + '\n<!-- /wp:post-template -->')
NO_POSTS = ('<!-- wp:query-no-results -->\n' + p(t('No posts yet. As soon as you publish a post, it appears here.', 'Noch keine Beiträge. Sobald du einen Beitrag veröffentlichst, erscheint er hier.'))
            + '\n<!-- /wp:query-no-results -->')
PAGINATION = ('<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
              '<!-- wp:query-pagination-previous /-->\n\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next /-->\n'
              '<!-- /wp:query-pagination -->')


def query(inner, per_page=6, cls=None, align='wide', sticky=None, qid=21):
    qa = {'queryId': qid, 'query': {'perPage': per_page, 'pages': 0, 'offset': 0, 'postType': 'post', 'order': 'desc', 'orderBy': 'date', 'author': '', 'search': '', 'exclude': [], 'sticky': sticky or '', 'inherit': False}, 'align': align}
    if cls:
        qa['className'] = cls
    c = f'wp-block-query align{align}' + (f' {cls}' if cls else '')
    return f'<!-- wp:query {json.dumps(qa, ensure_ascii=False, separators=(",", ":"))} -->\n<div class="{c}">' + '\n\n'.join(inner) + '</div>\n<!-- /wp:query -->'


write('beitraege-liste', 'Posts as a list', 'Beiträge als Liste', 'The latest posts one below the other with image, date, title and short description.',
      'Die neuesten Beiträge untereinander mit Bild, Datum, Titel und Kurzbeschreibung.',
      ['posts', 'news', 'list', 'blog'], ['Beiträge', 'Neuigkeiten', 'Liste', 'Blog'],
      'For a news page where texts matter more than pictures.', 'Für eine Neuigkeiten-Seite, auf der Texte wichtiger sind als Bilder.',
      plain_section(('Posts as a list', 'Beiträge als Liste'), [query([LIST_TPL, PAGINATION, NO_POSTS], per_page=10, cls='wm-posts-list', align='wide', qid=22)]), **sec('beitraege'))

MAG_FIRST = ('<!-- wp:post-template {"className":"wm-post-feature"} -->\n'
             + group(['<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->', '<!-- wp:post-date /-->',
                      '<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"x-large"} /-->', '<!-- wp:post-excerpt {"excerptLength":40} /-->'], cls='is-style-karte')
             + '\n<!-- /wp:post-template -->')
MAG_REST = ('<!-- wp:post-template {"className":"wm-cards","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->\n'
            + group(['<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->', '<!-- wp:post-date /-->',
                     '<!-- wp:post-title {"isLink":true,"level":3} /-->'], cls='is-style-karte')
            + '\n<!-- /wp:post-template -->')
write('beitraege-magazin', 'Posts as a magazine', 'Beiträge als Magazin', 'The latest post large, the next three smaller below.',
      'Der neueste Beitrag groß, die drei nächsten kleiner darunter.',
      ['posts', 'news', 'magazine', 'featured'], ['Beiträge', 'Neuigkeiten', 'Magazin', 'hervorgehoben'],
      'Highlight the most important news, for example on the home page.', 'Die wichtigste Neuigkeit hervorheben, zum Beispiel auf der Startseite.',
      plain_section(('Posts as a magazine', 'Beiträge als Magazin'), [h(t('News from the club', 'Neues aus dem Verein'), 2, align='wide'),
                    query([MAG_FIRST], per_page=1, cls='wm-posts-magazine', qid=23),
                    query([MAG_REST, NO_POSTS], per_page=3, cls='wm-posts-magazine-rest', qid=24).replace('"offset":0', '"offset":1')]), **sec('beitraege'))

# Kategorien als Filter (A19.14): Links auf die Kategorie-Archive, ohne JavaScript.
write('kategorien', 'Categories as filter', 'Kategorien als Filter', 'All post categories as a row of links – a filter that works without JavaScript.',
      'Alle Beitragskategorien als Reihe von Links – ein Filter, der ohne JavaScript funktioniert.',
      ['categories', 'filter', 'topics', 'blog'], ['Kategorien', 'Filter', 'Themen', 'Blog'],
      'Above a list of posts so that visitors can choose a topic.', 'Über einer Beitragsliste, damit Besucher ein Thema wählen können.',
      group([p(t('Topics:', 'Themen:'), cls='wm-filter-label'), '<!-- wp:categories {"showPostCounts":true,"className":"wm-category-filter"} /-->'],
            cls='wm-filter', align='wide', layout='{"type":"flex","flexWrap":"wrap"}', name=('Categories as filter', 'Kategorien als Filter')), **sec('beitraege'))

# Suche und Hilfe (Template-Vorlagen für 404 und Suchergebnisse, A09.28/29)
write('suche-hilfe', 'Search and help', 'Suche und Hilfe', 'Search field and a link to the home page.',
      'Suchfeld und ein Link zur Startseite.',
      ['search', 'help', 'not found'], ['Suche', 'Hilfe', 'nicht gefunden'],
      'On the error page and the search results: help visitors find their way.', 'Auf der Fehlerseite und bei den Suchergebnissen: Besuchern weiterhelfen.',
      group(['<!-- wp:search {"label":' + tj('Search', 'Suchen') + ',"buttonText":' + tj('Search', 'Suchen') + '} /-->',
             p(t('Or continue here:', 'Oder hier weiter:')),
             buttons('<!-- wp:button {"className":"is-style-outline"} -->\n<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( \'/\' ) ); ?>">' + t('To the home page', 'Zur Startseite') + '</a></div>\n<!-- /wp:button -->')], name=('Search and help', 'Suche und Hilfe')), template_types=['404', 'search'], **sec('elemente'))

# Downloads (A26.05–10): Block „Downloads“ des Plugins mit Platzhalter-Einträgen (ohne Datei,
# von der Prüfung vor dem Veröffentlichen erkannt). Ohne Plugin ist die Vorlage gesperrt.
FD = dict(category='wir-mittendrin-faq-downloads', prefix='abschnitt-', note='Abschnitt der Vorlagenbibliothek (Phase 5b, A26).', phase='5b')


def downloads(files):
    items = ','.join('{"id":0,"url":"#","title":' + tj(en, de) + '}' for en, de in files)
    lis = ''.join('<li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="#">' + t(en, de) + '</a></li>' for en, de in files)
    return ('<!-- wp:wir-mittendrin/downloads {"files":[' + items + ']} -->\n<div class="wp-block-wir-mittendrin-downloads">'
            '<ul class="wp-block-wir-mittendrin-downloads__list">' + lis + '</ul></div>\n<!-- /wp:wir-mittendrin/downloads -->')


DL = [
    ('satzung', 'Statutes', 'Satzung', 'The statutes and the rules of procedure for download.', 'Satzung und Geschäftsordnung zum Herunterladen.',
     ['statutes', 'rules', 'constitution'], ['Satzung', 'Geschäftsordnung', 'Vereinsrecht'],
     'Our statutes describe the purpose of the club and how decisions are made.', 'Unsere Satzung beschreibt den Zweck des Vereins und wie Entscheidungen getroffen werden.',
     [('Statutes (current version)', 'Satzung (aktuelle Fassung)'), ('Rules of procedure', 'Geschäftsordnung'), ('Contribution regulations', 'Beitragsordnung')]),
    ('antraege', 'Membership forms', 'Mitgliedsanträge', 'Forms for membership, supporting membership and SEPA mandate.', 'Formulare für Mitgliedschaft, Fördermitgliedschaft und SEPA-Mandat.',
     ['membership form', 'application', 'join'], ['Mitgliedsantrag', 'Antrag', 'Beitritt'],
     'Fill in the form, sign it and send it to us by post or e-mail.', 'Fülle das Formular aus, unterschreibe es und schick es uns per Post oder E-Mail.',
     [('Membership form', 'Mitgliedsantrag'), ('Supporting membership form', 'Antrag auf Fördermitgliedschaft'), ('SEPA direct debit mandate', 'SEPA-Lastschriftmandat')]),
    ('jahresberichte', 'Annual reports', 'Jahresberichte', 'The annual reports of recent years for download.', 'Die Jahresberichte der letzten Jahre zum Herunterladen.',
     ['annual report', 'transparency', 'report'], ['Jahresbericht', 'Transparenz', 'Bericht'],
     'Here we report on what we have achieved and how we used the money.', 'Hier berichten wir, was wir erreicht haben und wie wir das Geld verwendet haben.',
     [('Annual report 2025', 'Jahresbericht 2025'), ('Annual report 2024', 'Jahresbericht 2024'), ('Annual report 2023', 'Jahresbericht 2023')]),
    ('broschueren', 'Information brochures', 'Informationsbroschüren', 'Flyers and brochures about the club and its offers.', 'Flyer und Broschüren über den Verein und seine Angebote.',
     ['brochure', 'flyer', 'information'], ['Broschüre', 'Flyer', 'Informationen'],
     'Our flyers to read, print and pass on.', 'Unsere Flyer zum Lesen, Ausdrucken und Weitergeben.',
     [('Club flyer', 'Vereinsflyer'), ('Offers for families', 'Angebote für Familien'), ('Information in Easy Language', 'Informationen in Leichter Sprache')]),
    ('presse', 'Press information', 'Presseinformationen', 'Press releases, logo and photos for journalists.', 'Pressemitteilungen, Logo und Fotos für Journalistinnen und Journalisten.',
     ['press', 'media', 'press release'], ['Presse', 'Medien', 'Pressemitteilung'],
     'Press releases and material for reporting. For questions, please contact us directly.', 'Pressemitteilungen und Material für die Berichterstattung. Bei Fragen melde dich direkt bei uns.',
     [('Press release: Summer festival', 'Pressemitteilung: Sommerfest'), ('Logo package', 'Logo-Paket'), ('Press photos', 'Pressefotos')]),
]
for slug, title, title_de, desc, desc_de, kw, kw_de, intro, intro_de, files in DL:
    write(f'downloads-{slug}', title, title_de, desc, desc_de, kw, kw_de,
          'Replace the sample entries with your own files from the media library.', 'Ersetze die Beispieleinträge durch eure eigenen Dateien aus der Mediathek.',
          plain_section((title, title_de), [h(t(title, title_de), 2), p(t(intro, intro_de)), downloads(files)]), **FD)

# =============================================================================================
# Seitenvorlagen (Kategorie „Seiten“)
# =============================================================================================
PAGES = [
    ('ueber-uns', 'About us', 'Über uns', 'Introduction, values, figures, voices and an invitation to join.', 'Einstieg, Werte, Zahlen, Stimmen und eine Einladung zum Mitmachen.',
     ['about us', 'club', 'introduction'], ['Über uns', 'Verein', 'Vorstellung'], 'Introduce your club as a whole.', 'Euren Verein als Ganzes vorstellen.',
     ['abschnitt-einstieg-bild', 'box-icon', 'zahlen-hell', 'abschnitt-erfahrungsberichte', 'abschnitt-mitglied']),
    ('vereinsgeschichte', 'History of the club', 'Vereinsgeschichte', 'Introduction, timeline, longer text and a quote.', 'Einstieg, Zeitleiste, längerer Text und ein Zitat.',
     ['history', 'chronicle', 'founding'], ['Geschichte', 'Chronik', 'Gründung'], 'Tell how your club came about.', 'Erzählen, wie euer Verein entstanden ist.',
     ['abschnitt-einstieg-bild', 'abschnitt-zeitleiste', 'abschnitt-zwei-spalten', 'abschnitt-vollbild', 'zitat']),
    ('ziele', 'Our aims', 'Unsere Ziele', 'Introduction, aims as boxes, three steps and an invitation.', 'Einstieg, Ziele als Boxen, drei Schritte und eine Einladung.',
     ['aims', 'mission', 'values', 'statutes'], ['Ziele', 'Leitbild', 'Werte', 'Satzung'], 'Explain what your club wants to achieve.', 'Erklären, was euer Verein erreichen will.',
     ['text-einleitung', 'box-icon', 'abschnitt-drei-spalten', 'aufruf']),
    ('aktuelles', 'News', 'Aktuelles', 'All posts as a list with picture and short description, with topics as a filter.', 'Alle Beiträge als Liste mit Bild und Kurzbeschreibung, mit Themen als Filter.',
     ['news', 'posts', 'current'], ['Neuigkeiten', 'Beiträge', 'Aktuelles'], 'A page with all news from the club.', 'Eine Seite mit allen Neuigkeiten aus dem Verein.',
     ['abschnitt-kategorien', 'abschnitt-beitraege-liste']),
    ('blog', 'Blog', 'Blog', 'All posts as cards with topics as a filter.', 'Alle Beiträge als Karten mit Themen als Filter.',
     ['blog', 'posts', 'articles'], ['Blog', 'Beiträge', 'Artikel'], 'For clubs that write regularly.', 'Für Vereine, die regelmäßig schreiben.',
     ['abschnitt-kategorien', 'abschnitt-beitraege']),
    ('mitglied-werden', 'Become a member', 'Mitglied werden', 'Benefits, types of membership, fees, documents, questions and contact.', 'Vorteile, Mitgliedschaftsarten, Beiträge, Unterlagen, Fragen und Kontakt.',
     ['membership', 'join', 'members'], ['Mitgliedschaft', 'beitreten', 'Mitglieder'], 'Everything people need to know before joining.', 'Alles, was Menschen vor dem Beitritt wissen müssen.',
     ['abschnitt-einstieg-bild', 'abschnitt-vorteile', 'abschnitt-mitgliedsarten', 'abschnitt-beitraege-tabelle', 'box-download', 'abschnitt-faq', 'box-kontakt']),
    ('spenden', 'Donate', 'Spenden', 'What donations achieve, call for donations, bank details and voices.', 'Was Spenden bewirken, Spendenaufruf, Bankverbindung und Stimmen.',
     ['donate', 'donation', 'support'], ['Spenden', 'Spende', 'Unterstützung'], 'Ask for donations and show what they make possible.', 'Um Spenden bitten und zeigen, was sie möglich machen.',
     ['abschnitt-einstieg-bild', 'zahlen-hell', 'aufruf-spenden', 'abschnitt-bankverbindung', 'abschnitt-erfahrungsberichte']),
    ('foerderer', 'Friends and supporters', 'Freunde und Förderer', 'Thanks to supporters with logos, a quote and an invitation.', 'Dank an Unterstützer mit Logos, einem Zitat und einer Einladung.',
     ['supporters', 'sponsors', 'friends', 'thanks'], ['Förderer', 'Sponsoren', 'Freunde', 'Dank'], 'Thank the people and companies who support you.', 'Den Menschen und Firmen danken, die euch unterstützen.',
     ['text-einleitung', 'box-partner', 'zitat', 'aufruf']),
    ('kontakt', 'Contact', 'Kontakt', 'Contact details, contact persons and the way to you.', 'Kontaktdaten, Ansprechpersonen und der Weg zu euch.',
     ['contact', 'address', 'directions'], ['Kontakt', 'Adresse', 'Anfahrt'], 'Show how people can reach you. A contact form follows with the forms module.', 'Zeigen, wie man euch erreicht. Ein Kontaktformular folgt mit dem Formular-Modul.',
     ['abschnitt-kontakt', 'box-person', 'abschnitt-kartenlink']),
    ('bildergalerie', 'Photo gallery', 'Bildergalerie', 'Introduction and photo galleries in several layouts.', 'Einstieg und Bildergalerien in mehreren Darstellungen.',
     ['gallery', 'photos', 'pictures'], ['Galerie', 'Fotos', 'Bilder'], 'Show photos of festivals, projects or the club rooms.', 'Fotos von Festen, Projekten oder den Vereinsräumen zeigen.',
     ['text-einleitung', 'galerie-raster', 'galerie-einzelbild', 'galerie-kacheln']),
    ('faq', 'Questions and answers', 'Fragen und Antworten', 'Frequently asked questions in an accordion and a contact option.', 'Häufige Fragen im Akkordeon und eine Kontaktmöglichkeit.',
     ['FAQ', 'questions', 'help'], ['FAQ', 'Fragen', 'Hilfe'], 'Answer the questions you are asked again and again.', 'Die Fragen beantworten, die euch immer wieder gestellt werden.',
     ['text-einleitung', 'abschnitt-faq', 'box-kontakt']),
    ('downloads', 'Downloads', 'Downloads', 'Documents for download such as statutes, application form and reports.', 'Dokumente zum Herunterladen wie Satzung, Antrag und Berichte.',
     ['downloads', 'documents', 'PDF'], ['Downloads', 'Dokumente', 'PDF'], 'Offer forms and documents in one place.', 'Formulare und Dokumente an einer Stelle anbieten.',
     ['text-einleitung', 'abschnitt-downloads-satzung', 'abschnitt-downloads-antraege', 'abschnitt-downloads-jahresberichte']),
    ('berichte', 'Activity reports', 'Tätigkeitsberichte', 'Figures of the year, reports for download and the most important stages.', 'Zahlen des Jahres, Berichte zum Herunterladen und die wichtigsten Stationen.',
     ['reports', 'annual report', 'transparency'], ['Berichte', 'Jahresbericht', 'Transparenz'], 'Report transparently on your work.', 'Transparent über eure Arbeit berichten.',
     ['text-einleitung', 'zahlen-dunkel', 'abschnitt-downloads-jahresberichte', 'abschnitt-zeitleiste']),
    ('impressum', 'Legal notice', 'Impressum', 'Legal notice with marked placeholders and the club data. Not legal advice.', 'Impressum mit markierten Platzhaltern und den Vereinsdaten. Keine Rechtsberatung.',
     ['legal notice', 'imprint', 'legal'], ['Impressum', 'Anbieterkennzeichnung', 'Recht'], 'The mandatory legal notice of your website.', 'Das vorgeschriebene Impressum eurer Webseite.',
     ['abschnitt-impressum']),
    ('datenschutz', 'Privacy policy', 'Datenschutz', 'Privacy policy with marked placeholders. Not legal advice.', 'Datenschutzerklärung mit markierten Platzhaltern. Keine Rechtsberatung.',
     ['privacy', 'GDPR', 'legal'], ['Datenschutz', 'DSGVO', 'Recht'], 'The privacy policy of your website.', 'Die Datenschutzerklärung eurer Webseite.',
     ['abschnitt-datenschutz']),
    ('leichte-sprache', 'Easy-to-read page', 'Seite in Leichter Sprache', 'The most important things about your club in Easy Language.', 'Das Wichtigste über euren Verein in Leichter Sprache.',
     ['easy to read', 'plain language', 'accessibility'], ['Leichte Sprache', 'einfache Sprache', 'Barrierefreiheit'], 'Make your club understandable for everyone.', 'Euren Verein für alle verständlich machen.',
     ['abschnitt-leichte-sprache']),
    ('einfache-sprache', 'Plain-language page', 'Seite in Einfacher Sprache', 'The most important things about your club in plain language.', 'Das Wichtigste über euren Verein in Einfacher Sprache.',
     ['plain language', 'easy to read', 'accessibility'], ['Einfache Sprache', 'verständlich', 'Barrierefreiheit'], 'A version of a page in plain language. Assign it to the original page in the editor.', 'Eine Fassung einer Seite in Einfacher Sprache. Im Editor der Ausgangsseite zuordnen.',
     ['abschnitt-einfache-sprache']),
]
for slug, title, title_de, desc, desc_de, kw, kw_de, use, use_de, parts in PAGES:
    write(slug, f'Page: {title}', f'Seite: {title_de}', desc, desc_de, kw, kw_de, use, use_de, page(*parts), **SEITEN)

# Landingpage mit Hero: braucht das Template „Seite ohne Titel“ (kein doppelter Seitentitel).
write('landingpage', 'Page: Landing page', 'Seite: Landingpage', 'A page for one campaign: large header image, benefits, voices, figures and one clear call.',
      'Eine Seite für eine Aktion: großes Kopfbild, Vorteile, Stimmen, Zahlen und ein klarer Aufruf.',
      ['landing page', 'campaign', 'action'], ['Landingpage', 'Kampagne', 'Aktion'],
      'For a campaign, an event or an appeal. The page uses the template without page title.',
      'Für eine Aktion, eine Veranstaltung oder einen Aufruf. Die Seite nutzt das Template ohne Seitentitel.',
      page('hero-vollflaeche', 'box-icon', 'abschnitt-erfahrungsberichte', 'zahlen-dunkel', 'aufruf'), template='page-ohne-titel', **SEITEN)

# =============================================================================================
# Startseiten (A09.31–38): sechs Aufbauten; „klassisch“, „kompakt“, „ausführlich“ aus 4b-2 bleiben.
# =============================================================================================
HOMES = [
    ('emotional', 'Home page: emotional', 'Startseite: emotional', 'Large header image, voices, photos and an invitation – for clubs that want to touch people.',
     'Großes Kopfbild, Stimmen, Fotos und eine Einladung – für Vereine, die berühren wollen.', 'When you have strong photos and stories.', 'Wenn ihr starke Fotos und Geschichten habt.',
     ['hero-vollflaeche', 'abschnitt-erfahrungsberichte', 'galerie-masonry', 'abschnitt-mitglied']),
    ('projekte', 'Home page: projects', 'Startseite: Projekte', 'Header with info cards, current projects, figures and a call to support.',
     'Kopfbereich mit Infokarten, aktuelle Projekte, Zahlen und ein Aufruf zur Unterstützung.', 'When your work consists of several projects.', 'Wenn eure Arbeit aus mehreren Projekten besteht.',
     ['hero-infokarten', 'box-projekt', 'zahlen-dunkel', 'aufruf']),
    ('spenden', 'Home page: donations', 'Startseite: Spenden', 'Donation header, what donations achieve, donation box, voices and bank details.',
     'Spenden-Kopfbereich, was Spenden bewirken, Spendenbox, Stimmen und Bankverbindung.', 'When donations are the most important goal of the website.', 'Wenn Spenden das wichtigste Ziel der Webseite sind.',
     ['hero-spenden', 'zahlen-hell', 'box-spende', 'abschnitt-erfahrungsberichte', 'abschnitt-bankverbindung']),
    ('information', 'Home page: information', 'Startseite: Information', 'Calm header without image, information boxes, questions, news and contact.',
     'Ruhiger Kopfbereich ohne Bild, Infoboxen, Fragen, Neuigkeiten und Kontakt.', 'For counselling services and clubs that mainly inform.', 'Für Beratungsangebote und Vereine, die vor allem informieren.',
     ['hero-ohne-bild', 'box-info', 'abschnitt-faq', 'abschnitt-beitraege', 'abschnitt-kontakt']),
    ('gemeinschaft', 'Home page: community', 'Startseite: Gemeinschaft', 'Event header, upcoming events, photos, timeline and an invitation to join.',
     'Veranstaltungs-Kopfbereich, nächste Termine, Fotos, Zeitleiste und eine Einladung zum Mitmachen.', 'For clubs with many meetings and events.', 'Für Vereine mit vielen Treffen und Veranstaltungen.',
     ['hero-veranstaltung', 'box-veranstaltung', 'galerie-kacheln', 'abschnitt-mitglied']),
]
for slug, title, title_de, desc, desc_de, use, use_de, parts in HOMES:
    write(slug, title, title_de, desc, desc_de, ['home page', 'start', 'layout'], ['Startseite', 'Start', 'Aufbau'], use, use_de, page(*parts), **START)

dump('pages')
print(len(META), 'Vorlagen,', len(DE), 'Texte')
