# Importpaket „Wir mittendrin e. V.“ – Bericht (Vorgriff Phase 7)

| Feld | Wert |
|---|---|
| Stand | 29.11.2026 |
| Anlass | Wunsch des Auftraggebers: „die Seite www.wir-mittendrin.de analysieren und die Seiten zum Import zum Testen zur Verfügung stellen“ |
| Entscheidungen | Import-Plugin statt WXR-Datei; Fotos und PDFs von der Live-Seite; Inhalte neu strukturiert mit den Wir-mittendrin-Bausteinen; Vorgriff auf Phase 7 (Freigabe 6b bleibt offen) |
| Paket | `dist/wir-mittendrin-import-wir-mittendrin-0.8.1.zip` (nur für Testinstallationen; nicht Teil der Theme- und Plugin-Pakete) |
| Werkzeuge | `tools/migration/wir-mittendrin/` – `extract.mjs` (lesend erfassen), `build.py` (Zuordnung und Paketbau), `plugin/` (Import-Plugin), `check.mjs` (Prüflauf) |

> **Teststatus:** Alle Prüfungen liefen automatisiert in Chromium mit nachgebildeten Bildschirmbreiten („emuliert“), auf einer frischen Testinstallation (WordPress 7.1.5, SQLite, Theme und Core 0.8.0 aus den ZIP-Paketen). Keine echten Geräte, keine Screenreader, keine Tests mit Menschen. Die Abnahme der Inhalte durch den Verein steht aus.

## 1. Vorgehen

1. **Erfassen (nur lesend):** `extract.mjs` liest die 10 Seiten aus `sitemap.xml`, die eingebundenen Bilder und PDFs und das Logo aus dem öffentlichen Theme-Ordner. Dabei:
   - `robots.txt` wird beachtet; zwischen den Abrufen liegen 0,4 s Pause.
   - Es werden keine Formulare abgesendet und keine Logins benutzt.
   - Die Live-Seite war seit der Analyse vom 27.11. unverändert (letzte Änderung laut Sitemap am 17.11.2026).
2. **Zerlegen:** Jedes TYPO3-Inhaltselement (`frame-type-…`) wird mit Überschriften, Absätzen, Listen, Bildern (mit Alt-Text) und Schaltflächen erfasst. Ausgabe nach `.local/migration/wir-mittendrin/` (von git ignoriert).
3. **Zuordnen:** `build.py` setzt die Elemente nach der Zuordnung unten in Blöcke um. Im Repository steht nur die Zuordnung (Element-IDs → Bausteine), **keine Vereinstexte und keine Bilder**.
4. **Importieren:** Das Plugin legt alles unter *Werkzeuge › Wir mittendrin importieren* an und markiert jedes Objekt. *Entfernen* löscht nur Unverändertes; Geändertes bleibt, wird aufgelistet und bei einem erneuten Import übernommen statt doppelt angelegt.

## 2. Zuordnung alt → neu

| Bisher (TYPO3) | Neu (Wir-mittendrin, Design „Tradition“) |
|---|---|
| Banner mit Bild, H1, Text, Knöpfen | Banner (Cover `vw-hero`) mit Welle; Schleier aus dem Design |
| Text, zweispaltiger Text | Überschrift und Absätze (ohne Ebenensprünge: eine H1 je Seite) |
| Raster Bild-Slider / Text | Spalten mit Slider-Block `wir-mittendrin/slider` und Text |
| Text-Bild | Spalten mit Bild (Stil „versetzter Schatten“) |
| Text auf Bild | Cover mit hellem Schleier |
| Orange Box mit Bild | Abschnitt „Akzent“ mit Bild |
| Kontaktbox und „Geben, fördern und erhalten!“ (TYPO3-Verweise auf mehreren Seiten) | 2 **synchronisierte Vorlagen** – einmal ändern, überall geändert |
| Mapbox mit Einwilligungsschalter | Abschnitt „So finden Sie uns“: Anschrift aus den Vereinsdaten, Link zu OpenStreetMap |
| Förderprojekte als Abschnitte (Snoezelraum, Hühner, Karnevals-Fußgruppe) | 3 Projekte (`vw_project`) mit Bildern, Auszug, Slider; Übersicht auf der Seite Förderprojekte |
| Vorstandsliste (Funktion, Name) | 5 Personen (`vw_person`, Gruppe Vorstand) – ohne Kontaktdaten und ohne Fotos |
| Bankdaten, QR-Code-Bild, PayPal-Knopf | Spendenbox: IBAN in Vierergruppen, „IBAN kopieren“, GiroCode aus den Bankdaten, PayPal-Link |
| Kontaktformular (Powermail, ohne Felder) | Kontaktformular (`vw_form`), Empfänger: Admin-Adresse der Testinstallation |
| 2 PDFs (Mitgliedsantrag, Foto-Einverständnis) | Block Downloads mit Dateigröße |
| – | neue Seite „Mitglied werden“ mit Antrag und unverbindlicher Mitgliedschaftsanfrage (Vorschlag aus `migration.md` §3) |
| Impressum, Datenschutz | unverändert übernommen, mit sichtbarem Hinweis zur Aktualisierung |
| Sitemap-Seite | entfällt (WordPress-Sitemap) |

Ebenfalls übernommen: Titel und Untertitel der Seite, Logo und Bildzeichen (SVG der Live-Seite als PNG; das Bildzeichen erscheint im dunklen Fußbereich), Vereinsdaten (Anschrift, E-Mail, Bankverbindung, Impressum-Seite), Spendeneinstellungen (PayPal, Hinweis Spendenbescheinigung), Hauptmenü wie auf der Live-Seite und Schaltfläche „Jetzt spenden“ im Kopfbereich. Die Adressen (Slugs) bleiben gleich, Weiterleitungen sind für Seiten nicht nötig (`url-mapping.csv`). Projekte liegen neu unter `/projekte/…`.

## 3. Prüfergebnis (`check.mjs`, emuliert)

| Prüfung | Ergebnis |
|---|---|
| 13 Adressen (10 Seiten, 3 Projekte) in 1440 und 390 px | alle Status 200 |
| genau eine H1, keine übersprungenen Überschriftenebenen | ohne Befund (die alte Seite hatte mehrere H1 auf Impressum, Datenschutz, Sitemap und Kontakt) |
| axe (WCAG 2.2 AA, „serious“/„critical“) | ohne Befund |
| horizontaler Überlauf bei 390 px | ohne Befund (die alte Seite hatte Überlauf auf Kontakt und Datenschutz) |
| Anfragen an fremde Hosts | keine – auch nicht an wir-mittendrin.de |
| interne Links und Downloads | 16 geprüft, keiner kaputt – mit `/%postname%/` und mit `/index.php/%postname%/` (Server ohne mod_rewrite) |
| Editor: alle 16 importierten Inhalte (Seiten, Projekte, synchronisierte Vorlagen) geöffnet | keine ungültigen Blöcke (Gegenprobe: eine Seite mit dem alten Cover-Markup wird gemeldet) |
| Kontaktformular ohne JavaScript | Bestätigung angezeigt; Nachricht kam beim SMTP-Testempfänger an – nur an die Admin-Adresse |
| GiroCode | mit jsQR gelesen: Empfänger, IBAN und BIC stimmen mit den Bankdaten überein |
| Wiederholter Abruf | zweiter Lauf von `extract.mjs`: keine Änderungen an Seiten und Dateien |
| Entfernen | alle importierten Objekte entfernt; eine vorher geänderte Seite und das von ihr genutzte Bild blieben stehen und wurden aufgelistet; erneuter Import übernahm die geänderte Seite |

### Beim Prüfen gefunden und behoben

| Fehler | Status |
|---|---|
| Banner ohne Foto: eine feste Overlay-Farbe überdeckte den Schleier des Designs | behoben (Schleier aus dem Design) |
| Verschiedene Zuschnitte desselben Bildes bekamen denselben Dateinamen und überschrieben sich | behoben (kurze Kennung im Dateinamen); 46 statt 38 Medien |
| „Entfernen“ ließ die Vorstandsmitglieder stehen (Personen sind von der Suche ausgeschlossen) | behoben (Inhaltstypen ausdrücklich abgefragt) |
| Erneuter Import legte eine geänderte Seite doppelt an | behoben (geänderte Inhalte werden übernommen) |
| PayPal-Knopf doppelt; Überschrift „Mitglied werden“ doppelt; Menü brach um | behoben |
| 5 px Überlauf bei 390 px durch eine lange URL | behoben (Umbruchstellen) |
| **Rückmeldung Testinstallation (29.11.2026):** Interne Links und Knöpfe zeigten auf `/seite/`, die Installation nutzt aber `/index.php/seite/` | behoben: Links werden beim Import über die angelegte Seite aufgelöst (`{{page:…}}`), auch der Knopf „Jetzt spenden“ im Kopfbereich; eine vorhandene Permalink-Struktur bleibt unverändert |
| **Rückmeldung Testinstallation:** Im Editor „Dieser Block enthält unerwarteten oder ungültigen Inhalt“ bei den Bannern (Cover) und den Downloads | behoben: Cover-Markup wie `core/cover` in WordPress 7.1 (Bild vor Abdunklung, Überlagerungsfarbe im Blockkommentar), Downloads mit `data-id`; `check.mjs` öffnet jetzt jeden Inhalt im Editor |
| Logo im Fußbereich im Kreis abgeschnitten (Logo mit Schriftzug) | behoben: Bildzeichen der alten Seite (`logo-icon.svg`) als Logo für dunkle Flächen, wie im bisherigen Fußbereich |

## 4. Bitte prüfen (steht auch im Plugin)

- Das Hintergrundbild „Jede Spende …“ (AdobeStock laut Impressum) und das Google-Maps-Kartenbild wurden wegen unklarer Rechte **nicht** übernommen.
- 24 Bilder hatten keinen Alternativtext; dort steht ein Vorschlag mit „(Alternativtext bitte prüfen)“.
- Bilder sind die verkleinerten Fassungen der Live-Seite; Originale, Nutzungsrechte und Einverständnis abgebildeter Personen klärt der Verein.
- Projektstatus „laufend“ ist nur ein Vorschlag; Beginn, Ende und Finanzierungsziel fehlen.
- Dankesliste „Freunde & Förderer“: Aktualität und Einverständnis prüfen.
- Spenden: Hinweis zur 300-€-Grenze prüfen; GiroCode einmal mit einer Banking-App testen.
- Mitgliedsantrag vom 03.11.2025 mit Tippfehler im Dateinamen.
- Impressum und Datenschutzerklärung vor der Veröffentlichung aktualisieren lassen (u. a. TMG → DDG, neue Technik). Keine Rechtsberatung.
- „Mitglied werden“: Text, Beitragshöhen und Mitgliedsarten ergänzen.
- Formularempfänger vor dem Betrieb auf die Vereinsadresse umstellen.

## 5. Befunde für das Produkt (nicht im Import gelöst)

| Befund | Bewertung | Vorschlag |
|---|---|---|
| Kein Fußbereich-Layout verlinkt das **Impressum** (es gab nur `privacy_link` für die Datenschutzerklärung). Die alte Seite verlinkt es im Fuß. | wichtig für Vereinsseiten in Deutschland (keine Rechtsberatung) | **behoben in 0.8.1:** Bindung `imprint_link` in allen Fußbereich-Varianten, Seite unter Vereinsdaten › Rechtliches wählbar (sonst automatisch /impressum/); das Importpaket trägt die importierte Impressum-Seite ein |
| Lange URLs als Linktext brechen nicht um (5 px Überlauf bei 390 px auf der Datenschutzseite). | klein | im Import gelöst (`<wbr>`); im Theme `overflow-wrap: anywhere` für Links in Fließtexten |

## 6. Abweichungen zur alten Seite (bewusst)

- Orange etwas dunkler (Kontrastregeln von Design „Tradition“, `docs/designs/tradition.md`).
- Förderprojekte als Karten mit eigenen Projektseiten statt langer Abschnitte auf einer Seite.
- Karte als Link statt Einbettung (keine Anfragen an Kartendienste beim Laden).
- Neue Seite „Mitglied werden“; im Hauptmenü stehen wie bisher nur die fünf Seiten und „Jetzt spenden“.
- Kein Agentur-Link und kein Matomo.

## Nachtrag Phase 7 (29.11.2026)

| Änderung | Anlass |
|---|---|
| Orange Wörter der alten Seite (`maincolortext`) kommen als Stil „Markenwort“ an; reines Fett bleibt dunkel-fett | Vergleich Tradition ↔ Referenz (`docs/designs/tradition.md` §13a): vorher war alles Fette orange bzw. alles Orange fett-dunkel |
| Banner-Inhalt über die volle Containerbreite, Unterzeile in Fließtextgröße | Vergleich: H1 der Startseite brach um, Unterzeile war zu groß |
| Impressum und Datenschutzerklärung mit Unterseiten-Banner und dem Seitentitel als H1 | Abweichung A10 der Spezifikation |
| Zweispaltiger Text (`textcolumns`) mit dem Absatzstil „Zwei Spalten“, große Schrift (`largetext`) mit „Großer Text“ | Vergleich |
| Weiterleitungen als CSV für „Redirection“ nach dem Import (5 Einträge) | Migrationsschritt 6 |
| Entfernen nach ADR-021 (Vorschau, Papierkorb, Bilder erst nach Bestätigung, „Als eigene Inhalte übernehmen“) | Phase 7-2 |

Die Extraktion wurde dafür **offline** aus den gespeicherten Seiten neu ausgewertet (`extract.mjs --offline`); die Live-Seite wurde nicht erneut abgerufen. Prüfung: alle 16 Inhalte (Seiten, Projekte, synchronisierte Blöcke) im Editor gültig (emuliert, Chromium).

## Nachtrag Importpaket 0.10.3.1 (30.11.2026): Einfache und Leichte Sprache

**Auftrag und Rahmen:**

- Erweiterung nur des Import-Plugins. Theme, Core, Originalinhalte und Live-Seite sind unverändert.
- Beschreibung für den Verein: [importpaket-beschreibung.md](importpaket-beschreibung.md) §3.4. Format der Texte: `tools/migration/wir-mittendrin/sprachfassungen/LIESMICH.md`.

**Umfang:**

- 26 Fassungen: 10 Seiten und 3 Förderprojekte, je Einfach und Leicht.
- Redaktionelle Entwürfe, ohne KI und ohne automatische Übersetzung.
- Im Paket ändern sich gegenüber 0.10.3 nur drei Dinge:
  - die neuen Schlüssel `language_pages` und `toolbar` in `site.json`;
  - fünf zusätzliche Punkte in „Bitte prüfen“;
  - die Version.
- Originalseiten, Projekte, Vorlagen und Medien in `site.json` sind Byte für Byte gleich (Vergleich mit dem Paket 0.10.3).

### Prüfergebnis (emuliert, Chromium und WP-CLI, frische Testinstallation mit Theme und Core 0.10.3)

**`check.mjs`:**

| Prüfung | Ergebnis |
|---|---|
| 39 Adressen (10 Seiten, 3 Projekte, 26 Fassungen) in 1440 und 390 px: Status, eine H1, Ebenen, axe, Überlauf, fremde Hosts | Fassungen ohne Befund. 8 Befunde auf 4 **Originalseiten**, siehe unten |
| Links im Inhalt der Fassungen | nur dieselbe Sprachform, Dateien oder bewusst das Original (vollständiges Impressum/Datenschutz, Förderprojekt) |
| Rückverweis „Zur ausführlichen Fassung“ auf den 20 Seitenfassungen | vorhanden, zeigt auf das Original |
| Werkzeugleiste auf den 10 Originalseiten | Links zu beiden Fassungen |
| Hauptmenü | 5 Einträge, keine Fassung |
| Zuordnung per REST (`wm_simple_language_page`, `wm_easy_language_page`) | 20 von 20 |
| Startseite | unverändert |
| interne Links und Downloads | 42, keiner kaputt |
| Editor | 42 Inhalte geöffnet, keine ungültigen Blöcke |
| Kontaktformular, GiroCode | wie bisher bestanden |

**`ablauftest.sh`** (36 Prüfungen, alle bestanden):

| Ablauf | Ergebnis |
|---|---|
| A: Import 0.10.3.1, eine Fassung bearbeiten, entfernen | Die bearbeitete Fassung bleibt, 25 kommen in den Papierkorb. Die Werkzeugleiste ist zurückgesetzt |
| A: erneut importieren | 25 neu, die bearbeitete übernommen, keine doppelten Adressen, Zuordnung an die neue Originalseite |
| A: übernehmen, entfernen | Die übernommene Fassung bleibt und gehört nicht mehr zum Import |
| B: Import 0.10.3, dann Plugin 0.10.3.1 und „Sprachfassungen ergänzen“ | 26 angelegt, 20 zugeordnet, keine neuen Medien. Originale, Menü, Vorlagen und Projekte unverändert (Titel, Inhalt, Änderungszeit). Startseite unverändert. Alle 49 Einträge weiter „unverändert“ |
| B: entfernen | alles entfernt; die Werkzeugleiste wieder wie vorher |

**Sichtprüfung:** Bildschirmfotos von vier Fassungen bei 1440 und 390 px (emuliert). Gefunden und behoben:

- Ein Alternativtext passte nicht zum Bild (Hühnerei statt „Hühner im Garten“).
- Die Bankdaten standen doppelt (im Text und in der Spendenbox).

### Beim Prüfen gefunden

| Befund | Status |
|---|---|
| „Entfernen“ ließ alle Fassungen als „verwendet“ stehen. Ursache: Der zweite Durchgang für Links legte Revisionen der Originalseiten an. Die Revisionen übernahmen die neue Zuordnung (`wm_*`), und die Verwendungsprüfung zählt Revisionen mit | behoben im Import-Plugin: keine Revision im zweiten Durchgang |
| Die Zuordnung zählt zum Fingerabdruck der Originalseite (`wm_*`-Meta). Beim Ergänzen wären unveränderte Originale sonst „geändert“ | Unveränderte Originale bekommen nach dem Eintragen einen neuen Fingerabdruck. Geänderte bleiben „geändert“. Der Plan hatte das anders angenommen („Meta zählt nicht“) |
| Farbkontrast 2,85:1 beim Markenwort-Orange `#ea670c` auf hellgrauem Abschnitt (Startseite, Anna-Roles-Haus, Über uns, Förderprojekte; Originalseiten) | Bestand schon mit Theme 0.10.3 und Importpaket 0.10.3. **Im Theme behoben** am 01.12.2026 (Phase 8, A-1); das Importpaket bleibt unverändert, siehe unten |

### Grenzen

- **Förderprojekte:**
  - Die vorhandene Zuordnung gilt nur für Seiten (`LanguageVersions::POST_TYPES`). Deshalb sind die Fassungen der Projekte eigene Seiten.
  - Auf der Projektseite fehlt der Link in der Werkzeugleiste. Die Fassungen verlinken das Projekt im Text.
- **Bausteine aus „Wir-mittendrin Core“** zeigen ihre Beschriftungen in Alltagssprache: Formularfelder, Spendenbox und Rollen in der Vorstandsliste.
  - Die Fassungen erklären diese Bausteine davor.
  - In Leichter Sprache steht der Vorstand als fester Text.
- **Projektliste:** Die Abfrage der Projektliste zeigt Originaltitel und Auszüge. Die Fassungen haben deshalb feste Karten.
- **Synchronisierte Vorlagen:** In den Fassungen stehen eigene, nicht synchronisierte Abschnitte. So ändern die Fassungen die Originale nicht.
- **Prüfung durch Menschen steht aus:**
  - sprachlich und inhaltlich;
  - Leichte Sprache durch eine Prüfgruppe;
  - Impressum und Datenschutz zusätzlich rechtlich.
- **Teststatus:** Der Ablauftest prüft die Funktionen direkt über WP-CLI. Den Knopf „Sprachfassungen ergänzen“ prüft er nur als Ausgabe des Bildschirms, nicht per Klick im Browser.

### Nachprüfung 01.12.2026 (Theme mit den Korrekturen G-1 und A-1)

- **Testinstallation:** Theme aus dem aktuellen Stand, Core und Importpaket 0.10.3.1 unverändert.
- **Import wie im echten Einsatz:** im Verwaltungsbereich per Klick auf „Jetzt importieren“, mit `tools/migration/wir-mittendrin/import-admin.mjs`. Die Meldung „Import abgeschlossen“ nennt alle Zahlen, darunter 26 Sprachfassungen und 20 Zuordnungen.
- **`check.mjs`:** **keine Befunde**:
  - 39 Adressen in 1440 und 390 px;
  - axe ohne Kontrastfehler;
  - 42 Links und Downloads;
  - 20 Zuordnungen;
  - 42 Inhalte im Editor.
- **Hinweis zum Testablauf:** Die früheren Läufe importierten per WP-CLI.
  - Ohne Verwaltungsbereich und ohne sprechende Adressen beim Laden registriert WordPress die Adressen der Förderprojekte nicht. Die Links der Projekt-Fassungen entstehen dann als `?vw_project=…`. Sie funktionieren weiterhin, weil WordPress umleitet.
  - Ob das passierte, hing davon ab, ob vorher schon eine Seitenanfrage lief.
  - Im Verwaltungsbereich, also im echten Einsatz, entstehen immer die richtigen Adressen.
  - Prüfläufe importieren deshalb jetzt über den Verwaltungsbereich. `ablauftest.sh` prüft keine Projekt-Adressen und bleibt bei WP-CLI.
