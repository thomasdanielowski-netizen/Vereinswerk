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
| `{{theme}}` | Adresse des Theme-Ordners (z. B. für die Kartengrafik) |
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
- **Quelle der Fotos:** das WordPress-Fotoverzeichnis (wordpress.org/photos). Alle Fotos dort stehen unter CC0, die Richtlinien des Verzeichnisses schließen Gesichter aus. Openverse und Wikimedia Commons waren aus der Bauumgebung nicht verlässlich erreichbar (Drosselung, 403/429).
- **Nachweis:** Jedes Bild nennt im Feld `credit` Lizenz und Quelle; `LIZENZEN.md` im Set-Ordner listet alle Dateien; `docs/projekt/lizenzen.md` fasst die Sets zusammen.
- **Budget:** höchstens 2 MB Fotos je Set (WebP, höchstens 1600 px); `convert-media.py` bricht sonst ab.
- **Tradition:** bewusst nur gestaltete Platzhalter (A37.17) – die Bilder gehören dort dem Verein.

## Bauen

Die Inhalte entstehen aus den Seitenvorlagen des Themes; die Texte der Beispielvereine stehen in `tools/demo/clubs.py`.

| Schritt | Befehl | Ergebnis |
| --- | --- | --- |
| 1. Fotos suchen | `node tools/demo/find-photos.mjs tools/demo/sets/suchbegriffe.json`, dann `python3 tools/demo/contact-sheet.py gemeinschaft/` | Kandidaten und Kontaktbogen in `.local/demo-media/kandidaten/` |
| 2. Fotos auswählen | IDs in `PICKS` von `tools/demo/fetch-media.mjs` eintragen, `node tools/demo/fetch-media.mjs` | Originale in `.local/demo-media/`, Quelle und Lizenz in `tools/demo/sets/{set}.credits.json` |
| 3. Bild ansehen, Text schreiben | `title` und `alt` je Bild in der credits-Datei von Hand eintragen – passend zu dem, was das Foto zeigt, nicht zur Vorlage; bei Bedarf `crop: [x, y]` | – |
| 4. Umwandeln | `python3 tools/demo/convert-media.py` | `demo/{set}/medien/*.webp`, `LIZENZEN.md`; Abbruch ohne Alternativtext oder über Budget |
| 5. Platzhalter | `python3 tools/demo/placeholders.py tradition tradition --clubs` (Beschriftungen aus `clubs.py`); einzeln: `… <set> <design> key:Beschriftung[:BxH]` | Logo, Tradition-Bilder |
| 6. Dokumente | `python3 tools/demo/make-pdfs.py` | `demo/_shared/dokumente/*.pdf` |
| 7. Konfiguration | `python3 tools/demo/make-configs.py` | `tools/demo/sets/{set}.json` |
| 8. Inhalte | `WPDIR=.local/wordpress php tools/demo/build-sets.php` | `demo/{set}/manifest.json`, `content/*.html`; Abbruch bei übrig gebliebenen Hinweistexten, fehlenden Zuordnungen oder Medien |
