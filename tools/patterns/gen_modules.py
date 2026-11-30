"""Erzeugt die Vorlagen der Inhaltsmodule (Teilphase 6a): Abschnitte für Projekte,
Veranstaltungen, Personen und Partner, die Modul-Seitenvorlagen (A09.07–10, A09.13, A09.14,
A09.18), Inhaltsvorlagen für neue Einträge und die versteckten Muster der Modul-Templates.

Aufruf: python3 tools/patterns/gen_modules.py
Schreibt themes/wir-mittendrin/patterns/{abschnitt,seite,inhalt,hidden}-*.php und
.local/patterns-modules.json (Metadaten und Übersetzungen für apply.py).

Abfrage-IDs der Module: 61–66 Projekte, 71–76 Termine, 81–85 Personen, 131–133 Partner (91/92 belegt
die Beitragsseite, Blog::QUERY_RELATED).

Grundsätze (ADR-034):
- Übersichten sind Core-Abfrage-Loops mit Zusatzschlüsseln (`wmScope`, `wmFeatured`, `wmGroup`,
  `wmRelated`); Angaben kommen aus dem Block „Angaben“ des Plugins. Neue Einträge erscheinen
  automatisch (A18.32).
- Jede Vorlage nennt ihr Modul (Metadatum `module`); ohne Plugin oder Modul ist sie gesperrt.
- Überschriften: Abschnitt H2, Einträge H3; Detailseiten H1; in Übersichten (H1) Einträge H2 (A29).
"""
import json
import os
import sys

sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: F401,F403,E402

CAT = 'wir-mittendrin-vereinsinhalte'


def sec(module):
    return dict(category=CAT, prefix='abschnitt-', note='Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a).', phase='6a', module=module)


def jx(d):
    return json.dumps(d, ensure_ascii=False, separators=(',', ':'))


def group(children, cls=None, align=None, layout='{"type":"constrained"}', name=None, style=None, tag=None):
    parts = []
    if name:
        parts.append('"metadata":{"name":' + tj(*name) + '}')
    if tag:
        parts.append(f'"tagName":"{tag}"')
    if align:
        parts.append(f'"align":"{align}"')
    if cls:
        parts.append(f'"className":"{cls}"')
    if style:
        parts.append(f'"style":{style}')
    parts.append(f'"layout":{layout}')
    el = tag or 'div'
    c = 'wp-block-group' + (f' align{align}' if align else '') + (f' {cls}' if cls else '')
    return '<!-- wp:group {' + ','.join(parts) + '} -->\n<' + el + ' class="' + c + '">' + '\n\n'.join(children) + '</' + el + '>\n<!-- /wp:group -->'


def plain_section(name, children, style='abschnitt-hell'):
    return group(children, cls=f'is-style-{style}', align='full', name=name)


def details(fields=None, layout='inline', cls=None):
    a = {}
    if fields:
        a['fields'] = fields
    if layout != 'list':
        a['layout'] = layout
    if cls:
        a['className'] = cls
    return f'<!-- wp:wir-mittendrin/details{attrs(a)} /-->'


def title(level=3, link=True, size=None):
    a = {'level': level}
    if link:
        a['isLink'] = True
    if size:
        a['fontSize'] = size
    return f'<!-- wp:post-title {jx(a)} /-->'


def image(ratio='4/3', link=True, cls='vw-post-card__image', scale=None):
    a = {}
    if link:
        a['isLink'] = True
    a['aspectRatio'] = ratio
    if scale:
        a['scale'] = scale
    if cls:
        a['className'] = cls
    return f'<!-- wp:post-featured-image {jx(a)} /-->'


def excerpt(n=20):
    return f'<!-- wp:post-excerpt {{"moreText":"","excerptLength":{n}}} /-->'


def read_more(en, de):
    return '<!-- wp:read-more {"content":' + tj(en, de) + ',"className":"wm-read-more"} /-->'


CARD_STYLE = '{"spacing":{"padding":{"top":"0","right":"0","bottom":"var:preset|spacing|40","left":"0"},"blockGap":"var:preset|spacing|30"}}'
BODY_STYLE = '{"spacing":{"padding":{"right":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}}'


def entry_card(img_block, body, extra_cls=''):
    """Karte im Beitrags-Template (wie die Beitragskarten aus Phase 5b)."""
    cls = 'is-style-karte vw-post-card' + (f' {extra_cls}' if extra_cls else '')
    inner = ('<!-- wp:group {"className":"vw-post-card__body","style":' + BODY_STYLE + ',"layout":{"type":"constrained"}} -->\n'
             '<div class="wp-block-group vw-post-card__body" style="padding-right:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">'
             + '\n\n'.join(body) + '</div>\n<!-- /wp:group -->')
    return ('<!-- wp:group {"className":"' + cls + '","style":' + CARD_STYLE + ',"layout":{"type":"constrained"}} -->\n'
            '<div class="wp-block-group ' + cls + '" style="padding-top:0;padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0">'
            + ((img_block + '\n\n') if img_block else '') + inner + '</div>\n<!-- /wp:group -->')


def template_grid(entry, cols=3, minw='16rem', cls='vw-post-cards'):
    return ('<!-- wp:post-template {"className":"' + cls + '","layout":{"type":"grid","columnCount":' + str(cols) + ',"minimumColumnWidth":"' + minw + '"}} -->\n'
            + entry + '\n<!-- /wp:post-template -->')


def template_list(entry, cls):
    return '<!-- wp:post-template {"className":"' + cls + '"} -->\n' + entry + '\n<!-- /wp:post-template -->'


PAGINATION = ('<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->\n'
              '<!-- wp:query-pagination-previous /-->\n\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next /-->\n'
              '<!-- /wp:query-pagination -->')


def no_results(en, de):
    return '<!-- wp:query-no-results -->\n' + p(t(en, de)) + '\n<!-- /wp:query-no-results -->'


def mquery(post_type, inner, qid, per_page=6, order_by='date', order='desc', extra=None, cls=None, align='wide', inherit=False):
    q = {'perPage': per_page, 'pages': 0, 'offset': 0, 'postType': post_type, 'order': order, 'orderBy': order_by,
         'author': '', 'search': '', 'exclude': [], 'sticky': '', 'inherit': inherit}
    q.update(extra or {})
    a = {'queryId': qid, 'query': q}
    if align:
        a['align'] = align
    if cls:
        a['className'] = cls
    c = 'wp-block-query' + (f' align{align}' if align else '') + (f' {cls}' if cls else '')
    return f'<!-- wp:query {jx(a)} -->\n<div class="{c}">' + '\n\n'.join(inner) + '</div>\n<!-- /wp:query -->'


def query_filter():
    return '<!-- wp:wir-mittendrin/query-filter /-->'


def slider(label, inner_query, name, per=3, tablet=2):
    a = '{"metadata":{"name":' + tj(*name) + '},"type":"posts","label":' + tj(*label) + f',"perView":{per},"perViewTablet":{tablet},"align":"wide"}}'
    return ('<!-- wp:wir-mittendrin/slider ' + a + ' -->\n<div class="wp-block-wir-mittendrin-slider alignwide is-type-posts"><div class="wp-block-wir-mittendrin-slider__track">'
            + inner_query + '</div></div>\n<!-- /wp:wir-mittendrin/slider -->')


def head(en, de, intro_en=None, intro_de=None, align='wide'):
    out = [h(t(en, de), 2, align=align)]
    if intro_en:
        out.append(p(t(intro_en, intro_de)))
    return out


def link_button(label_en, label_de, url_php, style='outline'):
    return ('<!-- wp:buttons {"align":"wide"} -->\n<div class="wp-block-buttons alignwide"><!-- wp:button {"className":"is-style-' + style + '"} -->\n'
            '<div class="wp-block-button is-style-' + style + '"><a class="wp-block-button__link wp-element-button" href="' + url_php + '">'
            + t(label_en, label_de) + '</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->')


def archive_url(post_type):
    return f"<?php echo esc_url( (string) get_post_type_archive_link( '{post_type}' ) ); ?>"


# --------------------------------------------------------------------------------------------
# Einträge
# --------------------------------------------------------------------------------------------
def project_card(level=3):
    return entry_card(image(), [details(['status', 'category']), title(level), excerpt(20),
                                '<!-- wp:wir-mittendrin/progress /-->', read_more('To the project', 'Zum Projekt')])


PROJECT_CARD = project_card()
PROJECT_ROW = ('<!-- wp:columns {"verticalAlignment":"center","className":"wm-entry-row"} -->\n<div class="wp-block-columns are-vertically-aligned-center wm-entry-row">'
               '<!-- wp:column {"verticalAlignment":"center","width":"35%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:35%">'
               + image(cls=None) + '</div>\n<!-- /wp:column -->\n\n<!-- wp:column {"verticalAlignment":"center","width":"65%"} -->\n'
               '<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:65%">'
               + '\n\n'.join([details(['status', 'period']), title(), excerpt(32), '<!-- wp:wir-mittendrin/progress /-->'])
               + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
PROJECT_FEATURE = ('<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"wm-entry-feature"} -->\n<div class="wp-block-columns alignwide are-vertically-aligned-center wm-entry-feature">'
                   '<!-- wp:column {"verticalAlignment":"center"} -->\n<div class="wp-block-column is-vertically-aligned-center">'
                   + image('4/3', cls=None) + '</div>\n<!-- /wp:column -->\n\n<!-- wp:column {"verticalAlignment":"center"} -->\n<div class="wp-block-column is-vertically-aligned-center">'
                   + '\n\n'.join([details(['status', 'category']), title(3, True, 'x-large'), excerpt(45), '<!-- wp:wir-mittendrin/progress /-->',
                                  details(['donate'], 'list'), read_more('Read more about the project', 'Mehr über das Projekt')])
                   + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')

def event_row(level=3):
    return group([details(['status', 'date', 'time', 'venue'], cls='wm-event-when'), title(level), excerpt(24)], cls='wm-event-row',
                 style='{"spacing":{"blockGap":"var:preset|spacing|20"}}', layout='{"type":"default"}')


EVENT_ROW = event_row()
EVENT_ROW = EVENT_ROW.replace('<div class="wp-block-group wm-event-row">', '<div class="wp-block-group wm-event-row">')
EVENT_CARD = entry_card(image('16/9'), [details(['status', 'date', 'time'], cls='wm-event-when'), title(), details(['venue']), read_more('Details and registration', 'Details und Anmeldung')])
EVENT_FEATURE = PROJECT_FEATURE.replace(details(['status', 'category']), details(['status', 'date', 'time'], cls='wm-event-when')).replace(
    "'<!-- wp:wir-mittendrin/progress /-->'", '').replace('<!-- wp:wir-mittendrin/progress /-->', details(['venue', 'cost'], 'inline')).replace(
    details(['donate'], 'list'), details(['registration', 'ics'], 'list')).replace(read_more('Read more about the project', 'Mehr über das Projekt'), read_more('All details', 'Alle Einzelheiten'))

PERSON_CARD = entry_card(image('1', False, 'wm-person-photo'), [title(3, False), details(['role'], cls='wm-person-role'), details(['email', 'phone'], 'list', cls='wm-person-contact')], 'wm-person-card')
PERSON_ROW = ('<!-- wp:columns {"className":"wm-entry-row wm-person-row"} -->\n<div class="wp-block-columns wm-entry-row wm-person-row">'
              '<!-- wp:column {"width":"10rem"} -->\n<div class="wp-block-column" style="flex-basis:10rem">' + image('1', False, 'wm-person-photo')
              + '</div>\n<!-- /wp:column -->\n\n<!-- wp:column -->\n<div class="wp-block-column">'
              + '\n\n'.join([title(3, False), details(['role'], cls='wm-person-role'), excerpt(40), details(['email', 'phone'], 'list', cls='wm-person-contact')])
              + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')
PERSON_CONTACT = group([image('1', False, 'wm-person-photo wm-person-photo--small'),
                        group([title(3, False, 'medium'), details(['role'], cls='wm-person-role'), details(['email', 'phone'], 'list', cls='wm-person-contact')],
                              cls='wm-contact-card__text', style='{"spacing":{"blockGap":"0.25em"}}')],
                       cls='is-style-karte wm-contact-card', layout='{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}')

PARTNER_LOGO = image('3/2', False, 'wm-partner-logo', 'contain')
def partner_card(level=3):
    return entry_card(image('3/2', False, 'wm-partner-logo', 'contain'), [title(level, False), excerpt(24), details(['website'])], 'wm-partner-card')


PARTNER_CARD = partner_card()

PEOPLE_Q = dict(order_by='menu_order', order='asc', per_page=48)
PARTNER_Q = dict(order_by='menu_order', order='asc', per_page=48)

# --------------------------------------------------------------------------------------------
# Abschnitte: Projekte (A18.23–28, A10.17, A10.28, A12.08)
# --------------------------------------------------------------------------------------------
NO_PROJECTS = no_results('No projects yet. As soon as you publish a project, it appears here.', 'Noch keine Projekte. Sobald du ein Projekt veröffentlichst, erscheint es hier.')
write('projekte-karten', 'Projects as cards', 'Projekte als Karten', 'Your current projects as cards with picture, status and progress – filled automatically.',
      'Eure aktuellen Projekte als Karten mit Bild, Status und Fortschritt – automatisch gefüllt.',
      ['projects', 'cards', 'overview'], ['Projekte', 'Karten', 'Übersicht'],
      'On the home page or an overview page. New projects appear automatically.', 'Auf der Startseite oder einer Übersichtsseite. Neue Projekte erscheinen automatisch.',
      plain_section(('Projects as cards', 'Projekte als Karten'), head('Our projects', 'Unsere Projekte') + [
          mquery('vw_project', [template_grid(PROJECT_CARD), NO_PROJECTS], 61, per_page=6, extra={'wmStatus': ['laufend', 'in-vorbereitung']}),
          link_button('All projects', 'Alle Projekte', archive_url('vw_project'))]), **sec('projects'))
write('projekte-liste', 'Projects as a list', 'Projekte als Liste', 'Projects one below the other with picture, status, period and progress.',
      'Projekte untereinander mit Bild, Status, Zeitraum und Fortschritt.',
      ['projects', 'list'], ['Projekte', 'Liste'],
      'When the texts of your projects matter more than the pictures.', 'Wenn die Texte eurer Projekte wichtiger sind als die Bilder.',
      plain_section(('Projects as a list', 'Projekte als Liste'), head('Our projects', 'Unsere Projekte') + [
          mquery('vw_project', [template_list(PROJECT_ROW, 'wm-entry-list'), PAGINATION, NO_PROJECTS], 62, per_page=8)]), **sec('projects'))
write('projekte-karussell', 'Project carousel', 'Projektkarussell', 'Current projects as a carousel.',
      'Aktuelle Projekte als Karussell.',
      ['projects', 'carousel', 'slider'], ['Projekte', 'Karussell', 'Slider'],
      'To show many projects in little space.', 'Um viele Projekte auf wenig Platz zu zeigen.',
      plain_section(('Project carousel', 'Projektkarussell'), head('What we support', 'Was wir unterstützen') + [
          slider(('Projects', 'Projekte'), mquery('vw_project', [template_list(PROJECT_CARD, 'wm-slider-posts'), NO_PROJECTS], 63, per_page=8, align=None,
                                                    extra={'wmStatus': ['laufend', 'in-vorbereitung', 'geplant']}), ('Project carousel', 'Projektkarussell'))]), **sec('projects'))
write('projekt-hervorgehoben', 'Featured project', 'Hervorgehobenes Projekt', 'One highlighted project large with picture, text, progress and donation button.',
      'Ein hervorgehobenes Projekt groß mit Bild, Text, Fortschritt und Spendenknopf.',
      ['project', 'featured', 'highlight', 'donation'], ['Projekt', 'hervorgehoben', 'Highlight', 'Spende'],
      'Shows the project you marked as “highlighted”.', 'Zeigt das Projekt, das ihr als „hervorgehoben“ markiert habt.',
      plain_section(('Featured project', 'Hervorgehobenes Projekt'), head('Our project of the heart', 'Unser Herzensprojekt') + [
          mquery('vw_project', [template_list(PROJECT_FEATURE, 'wm-entry-single'), no_results('No highlighted project yet. Mark a project as “highlighted” in its details.', 'Noch kein hervorgehobenes Projekt. Markiere ein Projekt in seinen Angaben als „hervorgehoben“.')],
                 64, per_page=1, extra={'wmFeatured': True})], style='abschnitt-akzent-hell'), **sec('projects'))
write('projekte-uebersicht', 'Project overview with filter', 'Projektübersicht mit Filter', 'All projects as cards with a filter by category and status, page by page.',
      'Alle Projekte als Karten mit Filter nach Kategorie und Status, seitenweise.',
      ['projects', 'overview', 'filter', 'archive'], ['Projekte', 'Übersicht', 'Filter', 'Archiv'],
      'For the page “Projects”: visitors can choose a category or status.', 'Für die Seite „Projekte“: Besucher können Kategorie oder Status wählen.',
      plain_section(('Project overview with filter', 'Projektübersicht mit Filter'), head('All projects', 'Alle Projekte') + [
          mquery('vw_project', [query_filter(), template_grid(PROJECT_CARD), PAGINATION, NO_PROJECTS], 65, per_page=9)]), **sec('projects'))

# --------------------------------------------------------------------------------------------
# Abschnitte: Veranstaltungen (A20.19–26, A10.19, A12.10)
# --------------------------------------------------------------------------------------------
NO_EVENTS = no_results('No upcoming events at the moment.', 'Zurzeit keine kommenden Veranstaltungen.')
UP = {'wmScope': 'upcoming'}
write('termine-liste', 'Upcoming events as a list', 'Kommende Termine als Liste', 'The next events with date, time and venue – filled automatically from your events.',
      'Die nächsten Veranstaltungen mit Datum, Uhrzeit und Ort – automatisch aus euren Veranstaltungen.',
      ['events', 'dates', 'list', 'upcoming'], ['Veranstaltungen', 'Termine', 'Liste', 'kommend'],
      'On the home page or the event page. Past events disappear by themselves.', 'Auf der Startseite oder der Veranstaltungsseite. Vergangene Termine verschwinden von selbst.',
      plain_section(('Upcoming events as a list', 'Kommende Termine als Liste'), head('Upcoming events', 'Nächste Termine') + [
          mquery('vw_event', [template_list(EVENT_ROW, 'wm-event-list'), NO_EVENTS], 71, per_page=5, extra=UP),
          link_button('All events', 'Alle Veranstaltungen', archive_url('vw_event'))]), **sec('events'))
write('termine-karten', 'Upcoming events as cards', 'Kommende Termine als Karten', 'The next events as cards with picture, date and venue.',
      'Die nächsten Veranstaltungen als Karten mit Bild, Datum und Ort.',
      ['events', 'dates', 'cards'], ['Veranstaltungen', 'Termine', 'Karten'],
      'When your events have good pictures.', 'Wenn eure Veranstaltungen gute Bilder haben.',
      plain_section(('Upcoming events as cards', 'Kommende Termine als Karten'), head('Upcoming events', 'Nächste Termine') + [
          mquery('vw_event', [template_grid(EVENT_CARD), NO_EVENTS], 72, per_page=3, extra=UP)]), **sec('events'))
write('termine-karussell', 'Event carousel', 'Veranstaltungskarussell', 'Upcoming events as a carousel.',
      'Kommende Veranstaltungen als Karussell.',
      ['events', 'carousel', 'slider'], ['Veranstaltungen', 'Karussell', 'Slider'],
      'For many events in little space.', 'Für viele Termine auf wenig Platz.',
      plain_section(('Event carousel', 'Veranstaltungskarussell'), head('What’s coming up', 'Was demnächst ansteht') + [
          slider(('Events', 'Veranstaltungen'), mquery('vw_event', [template_list(EVENT_CARD, 'wm-slider-posts'), NO_EVENTS], 73, per_page=8, align=None, extra=UP),
                 ('Event carousel', 'Veranstaltungskarussell'))]), **sec('events'))
write('termin-hervorgehoben', 'Featured event', 'Hervorgehobene Veranstaltung', 'One highlighted upcoming event large with picture, date, venue and registration.',
      'Eine hervorgehobene kommende Veranstaltung groß mit Bild, Datum, Ort und Anmeldung.',
      ['event', 'featured', 'festival'], ['Veranstaltung', 'hervorgehoben', 'Fest'],
      'For your summer festival or the annual general meeting.', 'Für euer Sommerfest oder die Jahreshauptversammlung.',
      plain_section(('Featured event', 'Hervorgehobene Veranstaltung'), head('Don’t miss it', 'Nicht verpassen') + [
          mquery('vw_event', [template_list(EVENT_FEATURE, 'wm-entry-single'), no_results('No highlighted upcoming event. Mark an event as “highlighted” in its details.', 'Keine hervorgehobene kommende Veranstaltung. Markiere eine Veranstaltung in ihren Angaben als „hervorgehoben“.')],
                 74, per_page=1, extra={'wmScope': 'upcoming', 'wmFeatured': True})], style='abschnitt-akzent-hell'), **sec('events'))
write('termine-vergangen', 'Past events', 'Vergangene Veranstaltungen', 'Past events as a list, most recent first.',
      'Vergangene Veranstaltungen als Liste, die neuesten zuerst.',
      ['events', 'past', 'archive', 'review'], ['Veranstaltungen', 'vergangen', 'Archiv', 'Rückblick'],
      'As a review below the upcoming events.', 'Als Rückblick unter den kommenden Terminen.',
      plain_section(('Past events', 'Vergangene Veranstaltungen'), head('Looking back', 'Rückblick') + [
          mquery('vw_event', [template_list(EVENT_ROW, 'wm-event-list'), PAGINATION, no_results('No past events yet.', 'Noch keine vergangenen Veranstaltungen.')], 75, per_page=5, extra={'wmScope': 'past'})]), **sec('events'))
write('kalender', 'Event calendar', 'Veranstaltungskalender', 'Month view of all events with links to the previous and next month.',
      'Monatsansicht aller Veranstaltungen mit Links zum vorigen und nächsten Monat.',
      ['calendar', 'events', 'month'], ['Kalender', 'Veranstaltungen', 'Monat'],
      'For clubs with many dates. Works without JavaScript.', 'Für Vereine mit vielen Terminen. Funktioniert ohne JavaScript.',
      plain_section(('Event calendar', 'Veranstaltungskalender'), ['<!-- wp:wir-mittendrin/event-calendar {"align":"wide"} /-->']), **sec('events'))

# --------------------------------------------------------------------------------------------
# Abschnitte: Personen (A21.16–19, A10.20, A10.21, A12.11)
# --------------------------------------------------------------------------------------------
NO_PEOPLE = no_results('No people yet. Add them under “Team”.', 'Noch keine Personen. Lege sie unter „Team“ an.')
write('personen-raster', 'Team as a grid', 'Team als Raster', 'People with photo, name and role in a grid; contact details only if released.',
      'Personen mit Foto, Name und Funktion im Raster; Kontaktdaten nur, wenn freigegeben.',
      ['team', 'people', 'grid'], ['Team', 'Personen', 'Raster'],
      'Introduce your team. The order follows the “Order” of the people.', 'Euer Team vorstellen. Die Reihenfolge folgt der „Reihenfolge“ der Personen.',
      plain_section(('Team as a grid', 'Team als Raster'), head('Our team', 'Unser Team') + [
          mquery('vw_person', [template_grid(PERSON_CARD, 4, '12rem', 'vw-post-cards wm-person-grid'), NO_PEOPLE], 81, extra={'wmGroup': 'team'}, **PEOPLE_Q)]), **sec('people'))
write('vorstand', 'Board', 'Vorstand', 'The members of the board with photo, role and released contact details.',
      'Die Mitglieder des Vorstands mit Foto, Funktion und freigegebenen Kontaktdaten.',
      ['board', 'committee', 'people'], ['Vorstand', 'Gremium', 'Personen'],
      'Shows all people of the group “Board”.', 'Zeigt alle Personen der Gruppe „Vorstand“.',
      plain_section(('Board', 'Vorstand'), head('Our board', 'Unser Vorstand') + [
          mquery('vw_person', [template_grid(PERSON_CARD, 3, '14rem', 'vw-post-cards wm-person-grid'), no_results('No board members yet. Add people to the group “Board”.', 'Noch keine Vorstandsmitglieder. Ordne Personen der Gruppe „Vorstand“ zu.')],
                 82, extra={'wmGroup': 'vorstand'}, **PEOPLE_Q)]), **sec('people'))
write('personen-liste', 'Team as a list', 'Team als Liste', 'People one below the other with photo, role, short description and released contact details.',
      'Personen untereinander mit Foto, Funktion, Kurzbeschreibung und freigegebenen Kontaktdaten.',
      ['team', 'people', 'list'], ['Team', 'Personen', 'Liste'],
      'When you want to say a few sentences about each person.', 'Wenn ihr zu jeder Person ein paar Sätze sagen möchtet.',
      plain_section(('Team as a list', 'Team als Liste'), head('Who we are', 'Wer wir sind') + [
          mquery('vw_person', [template_list(PERSON_ROW, 'wm-entry-list'), NO_PEOPLE], 83, **PEOPLE_Q)]), **sec('people'))
write('personen-kontakt', 'Contact persons', 'Ansprechpersonen', 'Compact contact cards of the people in the group “Contact persons”.',
      'Kompakte Kontaktkarten der Personen in der Gruppe „Ansprechpersonen“.',
      ['contact', 'contact persons', 'people'], ['Kontakt', 'Ansprechpersonen', 'Personen'],
      'On the contact page or below a project.', 'Auf der Kontaktseite oder unter einem Projekt.',
      plain_section(('Contact persons', 'Ansprechpersonen'), head('Your contact persons', 'Deine Ansprechpersonen') + [
          mquery('vw_person', [template_grid(PERSON_CONTACT, 3, '18rem', 'wm-contact-grid'), no_results('No contact persons yet. Add people to the group “Contact persons”.', 'Noch keine Ansprechpersonen. Ordne Personen der Gruppe „Ansprechpersonen“ zu.')],
                 84, extra={'wmGroup': 'ansprechpartner'}, **PEOPLE_Q)]), **sec('people'))
write('personen-karussell', 'Team carousel', 'Teamkarussell', 'The people of your team as a carousel.',
      'Die Personen eures Teams als Karussell.',
      ['team', 'carousel', 'slider', 'volunteers'], ['Team', 'Karussell', 'Slider', 'Ehrenamtliche'],
      'For a large team or many volunteers.', 'Für ein großes Team oder viele Ehrenamtliche.',
      plain_section(('Team carousel', 'Teamkarussell'), head('The people behind it', 'Die Menschen dahinter') + [
          slider(('Team', 'Team'), mquery('vw_person', [template_list(PERSON_CARD, 'wm-slider-posts'), NO_PEOPLE], 85, align=None, **PEOPLE_Q), ('Team carousel', 'Teamkarussell'), per=4, tablet=2)]), **sec('people'))

# --------------------------------------------------------------------------------------------
# Abschnitte: Partner (A22.09–14, A10.22, A10.23, A12.12)
# --------------------------------------------------------------------------------------------
NO_PARTNERS = no_results('No partners yet. Add them under “Partners”.', 'Noch keine Partner. Lege sie unter „Partner“ an.')
write('partner-logos', 'Partner logos', 'Partnerlogos', 'The logos of your partners and sponsors in an even grid, linked to their websites.',
      'Die Logos eurer Partner und Sponsoren in einem gleichmäßigen Raster, verlinkt auf ihre Webseiten.',
      ['partners', 'sponsors', 'logos'], ['Partner', 'Sponsoren', 'Logos'],
      'To thank your supporters. Logos of different sizes are shown evenly.', 'Um euren Unterstützern zu danken. Logos unterschiedlicher Größe erscheinen gleichmäßig.',
      plain_section(('Partner logos', 'Partnerlogos'), head('With the support of', 'Mit Unterstützung von') + [
          mquery('vw_partner', [template_grid(PARTNER_LOGO, 6, '9rem', 'wm-logo-grid'), NO_PARTNERS], 131, **PARTNER_Q)]), **sec('partners'))
write('partner-karussell', 'Logo carousel', 'Logo-Karussell', 'The logos of your partners as a carousel.',
      'Die Logos eurer Partner als Karussell.',
      ['partners', 'sponsors', 'logos', 'carousel'], ['Partner', 'Sponsoren', 'Logos', 'Karussell'],
      'For many partners in one row.', 'Für viele Partner in einer Reihe.',
      plain_section(('Logo carousel', 'Logo-Karussell'), head('Our partners', 'Unsere Partner') + [
          slider(('Partners', 'Partner'), mquery('vw_partner', [template_list(PARTNER_LOGO, 'wm-slider-posts wm-logo-track'), NO_PARTNERS], 132, align=None, **PARTNER_Q),
                 ('Logo carousel', 'Logo-Karussell'), per=5, tablet=3)]), **sec('partners'))
write('partner-karten', 'Partners as cards', 'Partner als Karten', 'Partners with logo, short description and website.',
      'Partner mit Logo, Kurzbeschreibung und Webseite.',
      ['partners', 'sponsors', 'cards'], ['Partner', 'Sponsoren', 'Karten'],
      'For a partner page that explains how each partner helps.', 'Für eine Partnerseite, die erklärt, wie jeder Partner hilft.',
      plain_section(('Partners as cards', 'Partner als Karten'), head('Our partners', 'Unsere Partner') + [
          mquery('vw_partner', [template_grid(PARTNER_CARD, 3, '16rem'), NO_PARTNERS], 133, **PARTNER_Q)]), **sec('partners'))

# --------------------------------------------------------------------------------------------
# Seitenvorlagen der Module (A09.07–09, A09.13, A09.18)
# --------------------------------------------------------------------------------------------
PAGE = dict(category='wir-mittendrin-seiten', prefix='seite-', note='Seitenvorlage der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6a, A09).', post_types=['page'], phase='6a')


def ref(slug):
    return f'<!-- wp:pattern {{"slug":"wir-mittendrin/{slug}"}} /-->'


def page(*slugs):
    return '\n\n'.join(ref(s) for s in slugs)


MPAGES = [
    ('vorstand', 'Board', 'Vorstand', 'Introduction, the board members and contact.', 'Einstieg, die Vorstandsmitglieder und Kontakt.',
     ['board', 'committee'], ['Vorstand', 'Gremium'], 'Introduce your board.', 'Euren Vorstand vorstellen.',
     ['text-einleitung', 'abschnitt-vorstand', 'abschnitt-personen-kontakt'], 'people'),
    ('team', 'Team', 'Team', 'Introduction, team, volunteers carousel and an invitation to join.', 'Einstieg, Team, Ehrenamtliche als Karussell und eine Einladung zum Mitmachen.',
     ['team', 'volunteers', 'people'], ['Team', 'Ehrenamtliche', 'Personen'], 'Show the people who make your club.', 'Die Menschen zeigen, die euren Verein ausmachen.',
     ['text-einleitung', 'abschnitt-personen-raster', 'abschnitt-personen-karussell', 'abschnitt-mitglied'], 'people'),
    ('projekte', 'Funded projects', 'Förderprojekte', 'Featured project, all projects with filter and a call for donations.', 'Hervorgehobenes Projekt, alle Projekte mit Filter und ein Spendenaufruf.',
     ['projects', 'funding', 'overview'], ['Projekte', 'Förderung', 'Übersicht'], 'Present everything your club supports.', 'Alles vorstellen, was euer Verein unterstützt.',
     ['text-einleitung', 'abschnitt-projekt-hervorgehoben', 'abschnitt-projekte-uebersicht', 'aufruf-spenden'], 'projects'),
    ('kalender', 'Event calendar', 'Veranstaltungskalender', 'Upcoming events, month calendar and review.', 'Kommende Termine, Monatskalender und Rückblick.',
     ['calendar', 'events', 'dates'], ['Kalender', 'Veranstaltungen', 'Termine'], 'One page with all your dates.', 'Eine Seite mit allen euren Terminen.',
     ['abschnitt-termin-hervorgehoben', 'abschnitt-termine-liste', 'abschnitt-kalender', 'abschnitt-termine-vergangen'], 'events'),
    ('partner', 'Partners and sponsors', 'Partner und Sponsoren', 'Thanks, logos, partners with description and an invitation to support.', 'Dank, Logos, Partner mit Beschreibung und eine Einladung zur Unterstützung.',
     ['partners', 'sponsors', 'supporters'], ['Partner', 'Sponsoren', 'Förderer'], 'Thank your partners and invite new ones.', 'Euren Partnern danken und neue einladen.',
     ['text-einleitung', 'abschnitt-partner-logos', 'abschnitt-partner-karten', 'aufruf'], 'partners'),
]
for slug, ti, ti_de, desc, desc_de, kw, kw_de, use, use_de, parts, module in MPAGES:
    write(slug, f'Page: {ti}', f'Seite: {ti_de}', desc, desc_de, kw, kw_de, use, use_de, page(*parts), module=module, **PAGE)

# --------------------------------------------------------------------------------------------
# Teilphase 6b: Formulare, Spenden, Mitgliedschaft (A10.36, A23, A24.10/11, A25)
# Formularblöcke tragen nur die Formularart: Ohne gewähltes Formular zeigt der Block das erste
# veröffentlichte Formular dieser Art (z. B. aus dem Schnellstart); im Editor lässt sich eines
# anlegen oder wählen.
# --------------------------------------------------------------------------------------------
def sec6b(module):
    return dict(category=CAT, prefix='abschnitt-', note='Abschnitt der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b).', phase='6b', module=module)


def columns(cols, align='wide'):
    out = ['<!-- wp:column -->\n<div class="wp-block-column">' + '\n\n'.join(col) + '</div>\n<!-- /wp:column -->' for col in cols]
    a = attrs({'align': align}) if align else ''
    c = 'wp-block-columns' + (f' align{align}' if align else '')
    return f'<!-- wp:columns{a} -->\n<div class="{c}">' + '\n\n'.join(out) + '</div>\n<!-- /wp:columns -->'


def form(kind):
    return f'<!-- wp:wir-mittendrin/form {{"kind":"{kind}"}} /-->'


write('kontakt-formular', 'Contact form with contact details', 'Kontaktformular mit Kontaktdaten', 'A contact form next to address, email and phone from the club data.',
      'Ein Kontaktformular neben Adresse, E-Mail und Telefon aus den Vereinsdaten.',
      ['contact', 'form', 'message', 'address'], ['Kontakt', 'Formular', 'Nachricht', 'Adresse'],
      'For the contact page. Messages arrive by email; spam protection works without external services.',
      'Für die Kontaktseite. Nachrichten kommen per E-Mail an; der Spamschutz kommt ohne externe Dienste aus.',
      plain_section(('Contact form with contact details', 'Kontaktformular mit Kontaktdaten'), [columns([
          [h(t('Write to us', 'Schreib uns'), 2), p(t('We usually answer within a few days.', 'Wir antworten in der Regel innerhalb weniger Tage.')), form('contact')],
          [h(t('Contact', 'Kontakt'), 2), bound('address'), bound('email_link'), bound('phone_link')]])]), bound=True, **sec6b('forms'))
write('kontaktformular', 'Contact form', 'Kontaktformular', 'A contact form with a short introduction.',
      'Ein Kontaktformular mit kurzer Einleitung.',
      ['contact', 'form', 'message'], ['Kontakt', 'Formular', 'Nachricht'],
      'At the end of any page where people should get in touch.', 'Am Ende jeder Seite, auf der Menschen Kontakt aufnehmen sollen.',
      plain_section(('Contact form', 'Kontaktformular'), [h(t('Get in touch', 'Nimm Kontakt auf'), 2),
          p(t('Questions, ideas or praise – we look forward to your message.', 'Fragen, Ideen oder Lob – wir freuen uns auf deine Nachricht.')), form('contact')]), **sec6b('forms'))
write('ehrenamt-formular', 'Volunteering enquiry', 'Anfrage Ehrenamt', 'A form for people who would like to help, with areas of interest and availability.',
      'Ein Formular für Menschen, die mithelfen möchten, mit Interessen und Zeit.',
      ['volunteering', 'helping', 'form'], ['Ehrenamt', 'Mithelfen', 'Formular'],
      'On a page “Join in”.', 'Auf einer Seite „Mitmachen“.',
      plain_section(('Volunteering enquiry', 'Anfrage Ehrenamt'), [h(t('Join in', 'Mitmachen'), 2), form('volunteer')], style='abschnitt-akzent-hell'), **sec6b('forms'))
write('veranstaltung-anfrage', 'Event enquiry', 'Veranstaltungsanfrage', 'A form to request an event or the use of your rooms.',
      'Ein Formular, um eine Veranstaltung oder die Nutzung eurer Räume anzufragen.',
      ['event', 'enquiry', 'rooms', 'form'], ['Veranstaltung', 'Anfrage', 'Räume', 'Formular'],
      'If people can book you or your rooms.', 'Wenn man euch oder eure Räume buchen kann.',
      plain_section(('Event enquiry', 'Veranstaltungsanfrage'), [h(t('Plan an event with us', 'Plane eine Veranstaltung mit uns'), 2), form('event')]), **sec6b('forms'))
write('mitglied-anfrage', 'Membership enquiry', 'Mitgliedschaftsanfrage', 'A non-binding enquiry form for people interested in joining.',
      'Ein unverbindliches Anfrageformular für Menschen, die Mitglied werden möchten.',
      ['membership', 'joining', 'enquiry', 'form'], ['Mitgliedschaft', 'beitreten', 'Anfrage', 'Formular'],
      'On the page “Become a member” when you would like to talk first.', 'Auf der Seite „Mitglied werden“, wenn ihr erst ins Gespräch kommen möchtet.',
      plain_section(('Membership enquiry', 'Mitgliedschaftsanfrage'), [h(t('Interested? Just ask', 'Interesse? Frag einfach'), 2), form('membership')], style='abschnitt-akzent-hell'), **sec6b('membership'))
write('beitrittsantrag', 'Membership application', 'Beitrittsantrag', 'A binding application to join with address, date of birth and acceptance of the statutes.',
      'Ein verbindlicher Antrag auf Mitgliedschaft mit Adresse, Geburtsdatum und Anerkennung der Satzung.',
      ['membership', 'application', 'joining', 'form'], ['Mitgliedschaft', 'Antrag', 'beitreten', 'Formular'],
      'If people can apply directly online. Link your statutes in the form.', 'Wenn man direkt online beitreten kann. Verlinke eure Satzung im Formular.',
      plain_section(('Membership application', 'Beitrittsantrag'), [h(t('Apply for membership', 'Mitgliedschaft beantragen'), 2), form('application')]), **sec6b('membership'))
write('spendenbox', 'Donation box', 'Spendenbox', 'Bank details with “Copy IBAN”, a QR code for banking apps and links to PayPal or donation platforms.',
      'Bankverbindung mit „IBAN kopieren“, QR-Code für Banking-Apps und Links zu PayPal oder Spendenplattformen.',
      ['donation', 'IBAN', 'QR code', 'GiroCode', 'PayPal'], ['Spende', 'IBAN', 'QR-Code', 'GiroCode', 'PayPal'],
      'Wherever you ask for donations. The bank details come from the club data.', 'Überall, wo ihr um Spenden bittet. Die Bankverbindung kommt aus den Vereinsdaten.',
      plain_section(('Donation box', 'Spendenbox'), [h(t('Donate now', 'Jetzt spenden'), 2),
          p(t('Every donation helps us directly. Thank you very much!', 'Jede Spende hilft uns direkt. Vielen Dank!')),
          '<!-- wp:wir-mittendrin/donation {"amounts":"25, 50, 100"} /-->']), **sec6b('donations'))

PAGE6B = dict(category='wir-mittendrin-seiten', prefix='seite-', note='Seitenvorlage der Vorlagenbibliothek für ein Inhaltsmodul (Phase 6b, A09).', post_types=['page'], phase='6b')
MPAGES6B = [
    ('kontakt-formular', 'Contact with form', 'Kontakt mit Formular', 'Contact form with contact details, contact persons and the way to you.', 'Kontaktformular mit Kontaktdaten, Ansprechpersonen und dem Weg zu euch.',
     ['contact', 'form', 'directions'], ['Kontakt', 'Formular', 'Anfahrt'], 'Your contact page with a form.', 'Eure Kontaktseite mit Formular.',
     ['abschnitt-kontakt-formular', 'abschnitt-kartenlink'], 'forms'),
    ('spenden-online', 'Donate with donation box', 'Spenden mit Spendenbox', 'What donations achieve, donation box with QR code and voices.', 'Was Spenden bewirken, Spendenbox mit QR-Code und Stimmen.',
     ['donate', 'donation', 'QR code'], ['Spenden', 'Spende', 'QR-Code'], 'Ask for donations and make giving easy.', 'Um Spenden bitten und das Spenden leicht machen.',
     ['abschnitt-einstieg-bild', 'zahlen-hell', 'abschnitt-spendenbox', 'abschnitt-erfahrungsberichte'], 'donations'),
    ('mitglied-werden-formular', 'Become a member with form', 'Mitglied werden mit Formular', 'Benefits, types of membership, fees, questions and a membership enquiry.', 'Vorteile, Mitgliedschaftsarten, Beiträge, Fragen und eine Mitgliedschaftsanfrage.',
     ['membership', 'joining', 'form'], ['Mitgliedschaft', 'beitreten', 'Formular'], 'Everything before joining, with a form at the end.', 'Alles vor dem Beitritt, am Ende mit Formular.',
     ['abschnitt-vorteile', 'abschnitt-mitgliedsarten', 'abschnitt-beitraege-tabelle', 'abschnitt-faq', 'abschnitt-mitglied-anfrage'], 'membership'),
]
for slug, ti, ti_de, desc, desc_de, kw, kw_de, use, use_de, parts, module in MPAGES6B:
    write(slug, f'Page: {ti}', f'Seite: {ti_de}', desc, desc_de, kw, kw_de, use, use_de, page(*parts), module=module, **PAGE6B)

# --------------------------------------------------------------------------------------------
# Inhaltsvorlagen für neue Einträge (A09.10 Projekt-Detailseite, A09.14 Veranstaltungsdetailseite)
# --------------------------------------------------------------------------------------------
INHALT = dict(category=CAT, prefix='inhalt-', phase='6a')
write('projekt', 'Project page content', 'Inhalt einer Projektseite', 'Text building blocks for a project: what it is about, who benefits, pictures, a voice and how to help.',
      'Textbausteine für ein Projekt: worum es geht, wer profitiert, Bilder, eine Stimme und wie man helfen kann.',
      ['project', 'detail page', 'content'], ['Projekt', 'Detailseite', 'Inhalt'],
      'Insert into a new project and replace the texts.', 'In ein neues Projekt einfügen und die Texte ersetzen.',
      '\n\n'.join([
          p(t('In two or three sentences: what is the project about and why is it important?', 'In zwei, drei Sätzen: Worum geht es im Projekt und warum ist es wichtig?'), size='large', cls='wm-placeholder'),
          h(t('Who benefits', 'Wer davon profitiert'), 2),
          p(t('Describe who the project helps and what changes for them.', 'Beschreibe, wem das Projekt hilft und was sich für diese Menschen ändert.'), cls='wm-placeholder'),
          h(t('What we do', 'Was wir tun'), 2),
          '<!-- wp:list -->\n<ul class="wp-block-list"><!-- wp:list-item -->\n<li>' + t('First step', 'Erster Schritt') + '</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>'
          + t('Second step', 'Zweiter Schritt') + '</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>' + t('Third step', 'Dritter Schritt') + '</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->',
          quote(t('A sentence from someone who is involved in the project.', 'Ein Satz von jemandem, der im Projekt mitmacht.'), t('Name, role', 'Name, Funktion')),
          h(t('How you can help', 'So kannst du helfen'), 2),
          p(t('Donate, lend a hand or tell others about it. The donation button appears automatically if you enter a donation link in the project details.',
              'Spende, pack mit an oder erzähl anderen davon. Der Spendenknopf erscheint automatisch, wenn du in den Projektangaben einen Spendenlink einträgst.'), cls='wm-placeholder'),
      ]), post_types=['vw_project'], note='Inhaltsvorlage für Förderprojekte (Phase 6a, A09.10).', module='projects', **INHALT)
write('veranstaltung', 'Event page content', 'Inhalt einer Veranstaltungsseite', 'Text building blocks for an event: what to expect, programme, what to bring and directions.',
      'Textbausteine für eine Veranstaltung: was dich erwartet, Programm, was mitbringen und Anfahrt.',
      ['event', 'detail page', 'programme'], ['Veranstaltung', 'Detailseite', 'Programm'],
      'Insert into a new event and replace the texts. Date and venue come from the event details.', 'In eine neue Veranstaltung einfügen und die Texte ersetzen. Datum und Ort kommen aus den Veranstaltungsangaben.',
      '\n\n'.join([
          p(t('In two or three sentences: what can visitors expect?', 'In zwei, drei Sätzen: Was erwartet die Besucher?'), size='large', cls='wm-placeholder'),
          h(t('Programme', 'Programm'), 2),
          '<!-- wp:list -->\n<ul class="wp-block-list"><!-- wp:list-item -->\n<li>' + t('14:00 – Welcome', '14:00 Uhr – Begrüßung') + '</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>'
          + t('15:00 – Main part', '15:00 Uhr – Hauptteil') + '</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>' + t('17:00 – Get-together', '17:00 Uhr – Gemütliches Beisammensein') + '</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->',
          h(t('Good to know', 'Gut zu wissen'), 2),
          p(t('What should people bring? Is the venue accessible? Are children welcome?', 'Was sollen die Leute mitbringen? Ist der Ort barrierefrei? Sind Kinder willkommen?'), cls='wm-placeholder'),
          h(t('Getting there', 'Anfahrt'), 2),
          p(t('Describe how to get there by bus, train, bike or car.', 'Beschreibe, wie man mit Bus, Bahn, Rad oder Auto hinkommt.'), cls='wm-placeholder'),
      ]), post_types=['vw_event'], note='Inhaltsvorlage für Veranstaltungen (Phase 6a, A09.14).', module='events', **INHALT)

# --------------------------------------------------------------------------------------------
# Versteckte Muster der Modul-Templates (Theme-Templates single-/archive-vw_*)
# --------------------------------------------------------------------------------------------
HID = dict(category=None, prefix='hidden-', phase='6a', inserter=False, note='Teil eines Modul-Templates (Phase 6a).')
MAIN_HEAD_STYLE = '{"spacing":{"blockGap":"var:preset|spacing|20"}}'


def sidebar_card(children):
    return group(children, cls='is-style-karte wm-entry-facts', style='{"spacing":{"blockGap":"var:preset|spacing|30"}}', layout='{"type":"default"}')


def two_cols(left, right):
    return ('<!-- wp:columns {"align":"wide","className":"wm-entry-columns"} -->\n<div class="wp-block-columns alignwide wm-entry-columns">'
            '<!-- wp:column {"width":"64%"} -->\n<div class="wp-block-column" style="flex-basis:64%">' + '\n\n'.join(left) + '</div>\n<!-- /wp:column -->\n\n'
            '<!-- wp:column {"width":"36%"} -->\n<div class="wp-block-column" style="flex-basis:36%">' + '\n\n'.join(right) + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->')


CONTENT = '<!-- wp:post-content {"layout":{"type":"constrained","justifyContent":"left"}} /-->'
write('project-single', 'Project page', 'Projektseite', 'Detail page of a project.', 'Detailseite eines Projekts.', ['project'], ['Projekt'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          group([details(['status', 'category']), title(1, False)], cls='vw-post-header', align='wide', style=MAIN_HEAD_STYLE, layout='{"type":"constrained","justifyContent":"left"}'),
          '<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /-->',
          two_cols([CONTENT, details(['gallery'], 'list', cls='wm-entry-gallery')],
                   [sidebar_card([h(t('At a glance', 'Auf einen Blick'), 2, cls='wm-facts-title'), '<!-- wp:wir-mittendrin/progress /-->',
                                  details(['period', 'partners', 'contact', 'links'], 'list'), details(['donate'], 'list')])]),
          group([h(t('More projects', 'Weitere Projekte'), 2),
                 mquery('vw_project', [template_grid(PROJECT_CARD)], 66, per_page=3, extra={'wmRelated': True}, align=None)], cls='wm-related', align='wide', layout='{"type":"default"}'),
      ]), **HID)
write('event-single', 'Event page', 'Veranstaltungsseite', 'Detail page of an event.', 'Detailseite einer Veranstaltung.', ['event'], ['Veranstaltung'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          group([details(['status']), title(1, False), details(['date', 'time', 'venue'], cls='wm-event-when')], cls='vw-post-header', align='wide', style=MAIN_HEAD_STYLE, layout='{"type":"constrained","justifyContent":"left"}'),
          '<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide"} /-->',
          two_cols([CONTENT],
                   [sidebar_card([h(t('Date and venue', 'Termin und Ort'), 2, cls='wm-facts-title'),
                                  details(['date', 'time', 'recurrence', 'venue', 'address', 'organizer', 'cost', 'capacity', 'registration', 'contact', 'ics'], 'list')])]),
          group([h(t('More events', 'Weitere Termine'), 2),
                 mquery('vw_event', [template_list(EVENT_ROW, 'wm-event-list')], 76, per_page=3, extra={'wmScope': 'upcoming', 'wmRelated': True}, align=None),
                 link_button('All events', 'Alle Veranstaltungen', archive_url('vw_event'))], cls='wm-related', align='wide', layout='{"type":"default"}'),
      ]), **HID)
write('person-single', 'Person page', 'Personenseite', 'Detail page of a person.', 'Detailseite einer Person.', ['person'], ['Person'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          ('<!-- wp:columns {"align":"wide","className":"wm-entry-columns"} -->\n<div class="wp-block-columns alignwide wm-entry-columns">'
           '<!-- wp:column {"width":"30%"} -->\n<div class="wp-block-column" style="flex-basis:30%">' + image('1', False, 'wm-person-photo') + '</div>\n<!-- /wp:column -->\n\n'
           '<!-- wp:column {"width":"70%"} -->\n<div class="wp-block-column" style="flex-basis:70%">'
           + '\n\n'.join([title(1, False), details(['role'], cls='wm-person-role'), CONTENT, details(['groups', 'email', 'phone'], 'list')])
           + '</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->'),
      ]), **HID)
write('project-archive', 'Project overview', 'Projektübersicht', 'Overview of all projects.', 'Übersicht aller Projekte.', ['projects'], ['Projekte'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          group(['<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->', '<!-- wp:term-description /-->'], cls='vw-page-header', align='wide', layout='{"type":"constrained","justifyContent":"left"}'),
          mquery('vw_project', [query_filter(), template_grid(project_card(2)), PAGINATION, NO_PROJECTS], 1, per_page=9, inherit=True),
      ]), **HID)
write('event-archive', 'Event overview', 'Veranstaltungsübersicht', 'Overview of upcoming or past events.', 'Übersicht der kommenden oder vergangenen Veranstaltungen.', ['events'], ['Veranstaltungen'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          group(['<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->', '<!-- wp:term-description /-->',
                 group([p('<a href="' + archive_url('vw_event') + '">' + t('Upcoming events', 'Nächste Termine') + '</a>'),
                        p("<a href=\"<?php echo esc_url( add_query_arg( 'wm-past', '1', (string) get_post_type_archive_link( 'vw_event' ) ) ); ?>\">" + t('Past events', 'Vergangene Veranstaltungen') + '</a>')],
                       cls='wm-scope-switch', layout='{"type":"flex","flexWrap":"wrap"}', tag='nav')],
                cls='vw-page-header', align='wide', layout='{"type":"constrained","justifyContent":"left"}'),
          mquery('vw_event', [query_filter(), template_list(event_row(2), 'wm-event-list'), PAGINATION, NO_EVENTS], 1, per_page=10, inherit=True),
      ]), **HID)
write('partner-archive', 'Partner overview', 'Partnerübersicht', 'Overview of all partners.', 'Übersicht aller Partner.', ['partners'], ['Partner'], 'Template part.', 'Template-Teil.',
      '\n\n'.join([
          group(['<!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->', '<!-- wp:term-description /-->'], cls='vw-page-header', align='wide', layout='{"type":"constrained","justifyContent":"left"}'),
          mquery('vw_partner', [template_grid(partner_card(2), 3, '16rem'), PAGINATION, NO_PARTNERS], 1, per_page=48, order_by='menu_order', order='asc', inherit=True),
      ]), **HID)

dump('modules')
print(len(META), 'Vorlagen,', len(DE), 'Texte')
