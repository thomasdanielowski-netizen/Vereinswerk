# Demo-Sets (Phase 7, A37, ADR-011, ADR-021)

Ein Demo-Set ist ein Ordner mit `manifest.json`, Inhaltsdateien und Medien. Die mitgelieferten Sets liegen im Begleitplugin unter `demo/{set}/`. Weitere Ordner lassen sich über den Filter `wir_mittendrin_demo_set_dirs` ergänzen; die PHPUnit-Tests nutzen `tests/fixtures/demo-test/`.

Importiert wird über „Webseite verwalten › Werkzeuge › Demo-Webseiten“, im Einrichtungsassistenten (Schritt „Zusammenfassung“) oder per REST `POST /wir-mittendrin/v1/demo/{set}`.

## manifest.json

```json
{
  "title": "Gemeinschaft",
  "club": "Nachbarschaftsverein Beispielstadt e. V.",
  "description": "…",
  "design": "gemeinschaft",
  "logo": "logo",
  "media": {
    "garten": { "file": "medien/garten.webp", "alt": "…", "title": "…", "caption": "", "credit": "Foto: … (CC0), Quelle: …" }
  },
  "forms": [ { "key": "kontakt", "kind": "contact", "title": "Kontakt" } ],
  "entries": [
    { "type": "vw_person", "key": "anna", "title": "…", "excerpt": "…", "order": 1, "image": "anna", "meta": { "wm_role_title": "Vorsitz" }, "terms": { "vw_person_group": { "vorstand": "Vorstand" } } },
    { "type": "vw_project", "key": "garten", "title": "…", "content": "Absatz 1\n\nAbsatz 2", "image": "garten", "meta": { "wm_contact_person": "@anna", "wm_start_date": "{{date:-1 year}}" } }
  ],
  "pages": [
    { "slug": "startseite", "title": "Willkommen", "file": "content/startseite.html", "front": true, "menu": 1, "menu_label": "Start" },
    { "slug": "aktuelles", "title": "Aktuelles", "content": "", "posts_page": true, "menu": 5 },
    { "slug": "datenschutz", "title": "Datenschutz", "file": "content/datenschutz.html", "privacy": true }
  ],
  "posts": [ { "slug": "…", "title": "…", "file": "content/beitrag-1.html", "image": "garten", "date": "{{date:-10 days}}", "category": "Neuigkeiten" } ],
  "settings": { "organization": { "name": "…", "logo_dark": "@media:logo-hell" }, "layout": { "header_button_label": "Spenden", "header_button_url": "{{page:spenden}}" } }
}
```

## Platzhalter

Platzhalter gelten in Inhaltsdateien, Texten und Einstellungen:

| Platzhalter | Ergebnis |
|---|---|
| `{{img:key}}` | URL der großen Fassung eines Bildes |
| `{{url:key}}` | URL der Datei (z. B. PDF) |
| `{{id:key}}` | ID des Bildes (für `"id":…` und `wp-image-…`) |
| `{{page:adresse}}` | Adresse der Seite. Gibt es die Seite schon, zeigt der Link auf die vorhandene Seite |
| `{{post:adresse}}` | Adresse eines Beitrags |
| `{{entry:key}}` | Adresse eines Moduleintrags |
| `{{form:key}}` | ID eines Formulars |
| `{{home}}` | Startadresse ohne Schrägstrich am Ende |
| `{{date:+3 weeks\|saturday this week}}` | relatives Datum (Y-m-d); Schritte mit `\|`, Syntax von `DateTimeImmutable::modify()` |

In Metadaten und Einstellungen verweist `@key` auf einen Moduleintrag und `@media:key` auf ein Bild.

## Regeln beim Import

- Nichts Vorhandenes wird überschrieben:
  - Seiten mit einer schon vergebenen Adresse werden übersprungen.
  - Startseite, Beitragsseite, Datenschutzseite und Logo werden nur gesetzt, wo noch nichts gewählt ist.
  - Einstellungen werden „zusammengeführt“: Werte gelten nur dort, wo noch der Standard steht.
- Einträge eines ausgeschalteten Moduls werden übersprungen und gemeldet.
- Vor dem Wechsel zum Design des Sets wird das bisherige Design gesichert (Anlass `demo`).
- Alles Angelegte trägt `_wir_mittendrin_demo = {set}` und einen Fingerabdruck (ADR-021).
- Medien kommen nur aus dem Set-Ordner und werden mit `wp_check_filetype_and_ext()` geprüft.

## Medien und Lizenzen (ADR-011)

- **Erlaubt:** Medien mit der Lizenz CC0 oder Public Domain, oder selbst erstellte Medien.
- **Nachweis:** Jedes Bild nennt im Feld `credit` Urheber, Lizenz und Quelle.
- **Lizenzliste:** Die Datei `LIZENZEN.md` im Set-Ordner wird mit `tools/demo/fetch-media.mjs` erzeugt und in `docs/projekt/lizenzen.md` übernommen.
- **Budget:** höchstens 2 MB Medien je Set (WebP, höchstens 1600 px).
