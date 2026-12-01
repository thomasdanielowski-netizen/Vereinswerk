# Changelog

Alle nennenswerten Änderungen an diesem Projekt werden in dieser Datei dokumentiert.

Das Format basiert auf [Keep a Changelog](https://keepachangelog.com/de/1.1.0/), und dieses Projekt folgt [Semantic Versioning](https://semver.org/lang/de/).

## [Unreleased]

### Added (Handbücher, vorgezogen aus Phase 9)
- Bedienungsanleitung und Funktionshandbuch für Menschen ohne WordPress-Erfahrung in `docs/anwender/`, mit 73 Bildschirmfotos aus einer Testinstallation mit der Demo „Tradition“ (keine Vereinsdaten) und als PDF (`node tools/handbuch/build-pdf.mjs`)
- Werkzeuge `tools/handbuch/`: Testinstallation, automatische Bildschirmfotos mit markierten Klickzielen, Bildoptimierung, PDF-Bau; Prüfung `check-handbuch.mjs` (Bilder, Alternativtexte, Sprungmarken, Bezeichnungen der Oberfläche) in `npm run check` und in der CI

### Changed (Freigabe 21, Teil)
- Kartenbilder auf Listen (Abfrage-Schleifen): nur das erste Beitragsbild lädt sofort, alle weiteren bei Bedarf und ohne hohe Priorität
- Schriften in zwei Teilmengen: Latin (wird vorgeladen) und Latin-Ext (lädt nur bei Bedarf, `unicode-range`). Abdeckung und Aussehen gleich; Lebensfreude lädt anfangs 81 statt 135 kB Schrift. Gespeicherte Schriftpaare älterer Versionen werden beim Ausliefern ergänzt
- Einstellungs-Registry: Feld `help_anchor` entfernt (war nie gesetzt); Links ins Handbuch je Bereich folgen mit den Handbüchern (Phase 9, A39.10)
- Designs, die per Filter `wir_mittendrin_designs` registriert werden, müssen eine gültige theme.json mitbringen; ungültige Einträge werden verworfen

### Added (Freigabe 21, Teil)
- Prüfwerkzeuge: Vorlagen (`tools/check-patterns.mjs`), Inhalt der Installationspakete (`tools/check-zip.mjs`), JSON-Schema für design.json (`schemas/design.schema.json`), Versionsangaben in der Dokumentation (`check-requirements.mjs`)
- Tests: Veröffentlichungsschutz auf allen Verwaltungsbildschirmen (E2E) mit Inventur aller schreibenden Routen (PHPUnit), Kartenauszüge, Schriftteilmengen (PHPUnit, E2E in drei Browsern), Design-Manifeste
- Tradition-Vergleich in der CI gegen die Referenzaufnahmen aus Phase 1b, mit Überlagerungsbildern; scheitert bei neuen Abweichungen

### Fixed (Freigabe 21, Teil)
- Werkzeugleiste: Auf Seiten mit Fassungen in Einfacher oder Leichter Sprache stand zwischen Leiste und Kopfbereich ein Abstand von 1,5em (Hinweis `<noscript>` hinter der Leiste). Gefunden mit dem Tradition-Vergleich; Regressionstest in `toolbar.spec.js`

### Added (Paket 8-1, Freigabe 20)
- Nachweis-Abgleich `tools/projekt/check-testnachweise.py` mit `docs/tests/nachweise.json`: Jede automatisierte Test-ID im Testkatalog braucht einen Nachweis (Testdatei, Prüfwerkzeug oder CI-Job); Teilnachweise stehen mit ihrer Lücke da. Läuft in `npm run check` und in der CI
- Update-Test `tools/update-test/`: Vereinswebseite mit 0.9.0 bzw. 0.10.3 anlegen, Pakete per „Ersetzen“ austauschen, Daten, Einstellungen und verschlüsselte Einsendung vergleichen, Seiten ohne PHP-Fehler. CI-Job „Update-Test“ baut die alten Pakete aus den Commits der Auslieferung nach
- Prüfwerkzeuge: Daten des Referenzvereins im Produkt (`tools/check-no-hardcode.mjs`), Lizenzregister (`tools/check-licenses.mjs`), Hooks und REST-Routen dokumentiert (`tools/check-hooks-doc.mjs`, Referenz `docs/entwickler/hook-referenz.md`), Übersetzungen vollständig (CI)
- Tests (emuliert): Akkordeon und Registerkarten mit Tastatur und ohne JavaScript, Vorschau unveröffentlichter Seiten, Kind-Theme, Darstellung von rechts nach links, Barrierefreiheit im Durchlauf (Textabstände, Zielgrößen, Fokus, keine Tastaturfalle), Plugin mit Twenty Twenty-Five, Mitglied werden, Fußbereich je Design, Untermenü am Computer; PHPUnit `CompletenessTest` (Hilfetexte, Rollen, Designs per Filter, Kernauswahl, SQL-Injection, Brotkrumen, Maskierung aller Vorlagen), ETag für alle Einstellungsbereiche

### Changed (Paket 8-1, Freigabe 20)
- P-5: Demo-Bilder werden beim Import mit Bildqualität 70 statt 86 verkleinert (rund 35 % weniger Daten). Bilder, die ein Verein selbst hochlädt, bleiben unverändert
- P-6: Ohne Banner bekommt nur ein Bild im ersten Abschnitt des Seiteninhalts hohe Ladepriorität; WordPress gab sie sonst auch Bildern weit unten
- Lighthouse-Werkzeug: Budget für mobil und Computer, Score mit 2 Punkten Toleranz, Exit-Code bei Verstoß
- `build-zip`: Zielordner wählbar; bricht ab, wenn gebaute Blöcke eine andere Version tragen als das Paket
- Kernel: Auswahl der Kernkopie als `wir_mittendrin_kernel_pick()` (gleiches Verhalten, testbar)

### Fixed (Paket 8-1)
- Akkordeon und Registerkarten: Ohne JavaScript waren alle Antworten und Karteninhalte verborgen. Jetzt sichtbar, jede Karte mit Beschriftung; mit JavaScript unverändert
- Haupt- und Fußmenü hatten keinen bzw. den Namen „ 2“ für Bildschirmleser; jetzt „Hauptmenü“ und „Menü im Fußbereich“
- 32 Einstellungen ohne Hilfetext; Texte ergänzt (Deutsch in Du-Form)
- Die Einstellungssuche fand keine Hilfetexte (A05.46)
- Fehlermeldung zur BIC nannte als Beispiel die BIC des Referenzvereins; jetzt die der Bundesbank
- 8 Hooks ohne Dokumentation; ergänzt
- Lizenzregister um 6 Dateien und 25 Abhängigkeiten ergänzt
- Akkordeon: Lange Wörter in Fragen wurden in schmalen Spalten (Textabstände nach WCAG 1.4.12, WebKit) abgeschnitten; der Titel bricht jetzt um
- P-6, erste Fassung: Bilder ab dem zweiten Abschnitt bekamen `fetchpriority="auto"`; WordPress zählte sie dann nicht mehr mit und lud alle weiteren Bilder sofort statt bei Bedarf (gefunden in der CI, Galerie-Test). Jetzt wird die hohe Priorität nach dem Zählen entfernt; Test für das Laden bei Bedarf weiter unten

### Fixed (Theme, Phase 8)
- Galerien: Bilder mit Bild-ID, die erst beim Scrollen laden, waren auf Smartphones (Bildunterschrift unter dem Bild) 0 px hoch. Im Stil „Masonry“ waren sie auf allen Breiten flach. Ursache: Für `sizes="auto"` (WordPress) setzt der Browser `contain: size`. Das Bild bestimmt seine Höhe jetzt aus Breite und Seitenverhältnis. Masonry behält das Seitenverhältnis aus width/height
- Design Tradition: Markenwort in Überschriften auf hellgrauem Abschnitt mit 2,85 : 1 statt mindestens 3 : 1. Neues Token `brandword.heading-alt` (Tradition: Textvariante #B9520A, andere Designs unverändert)
- Kontrastprüfung `tools/check-contrast.mjs` prüft zusätzlich das Markenwort in Überschriften auf „Abschnitt alternativ“ (244 statt 240 Paare)

### Changed (Theme, Rückmeldung 01.12.2026)
- Werkzeugleiste: Die Leiste zeigt auf einer Seite mit Fassungen jetzt beide Schnelllinks, „Leichte Sprache“ und „Einfache Sprache“. Bisher stand dort nur der erste
  - Auf einer Fassung bleibt es beim Schnelllink „Ausführliche Fassung“
  - Nur veröffentlichte Fassungen erscheinen
  - Core und Sprachverwaltung unverändert

### Added (Tests, Phase 8)
- Schnelllinks der Sprachfassungen (PHPUnit `ToolbarTest`, E2E `toolbar.spec.js`):
  - nur Einfach, nur Leicht, beide, keine Fassung;
  - Entwurf, privat, Papierkorb, gelöscht;
  - 200 % Text, 320 und 390 px;
  - sichtbarer Tastaturfokus;
  - kein Überlauf, nichts abgeschnitten
- `galerie-bildhoehen.spec.js`: alle Galeriestile mit Bild-IDs bei 390 und 1440 px (Höhe, eigenes Format, Kacheln quadratisch); schlägt ohne die Korrektur fehl

### Importpaket „Wir mittendrin e. V.“ 0.10.3.1 – 30.11.2026 (nur Testinstallationen; Theme und Core bleiben 0.10.3)

#### Added
- 26 Fassungen in Einfacher und Leichter Sprache: je eine Fassung zu den 10 Seiten und den 3 Förderprojekten
  - Titel nach dem Muster „Über uns – Einfache Sprache“, Adresse nach dem Muster `/ueber-uns-leichte-sprache/`
  - redaktionelle Entwürfe ohne KI und ohne automatische Übersetzung, mit dem Hinweis „Entwurf“ für den Verein
  - Aufbau wie das Original, mit denselben Medien (keine Duplikate)
  - Texte in `tools/migration/wir-mittendrin/sprachfassungen/`
- Zuordnung über die vorhandene Sprachverwaltung von „Wir-mittendrin Core“ (Seiten-Meta der Originalseite)
  - Eine eigene Zuordnung bleibt erhalten; übernommene Seiten bleiben unberührt
  - Die Werkzeugleiste wird mit „Einfache und Leichte Sprache“ eingeschaltet; „Entfernen“ stellt den vorigen Stand wieder her
- Aktion „Sprachfassungen ergänzen“ für Installationen mit einem Import aus 0.10.3 oder älter
  - Sie legt nur Fehlendes an
  - Originale, Menü, Startseite, Medien und übrige Einstellungen bleiben unverändert, die Originale gelten weiter als unverändert
- Vorschau „Was angelegt wird“ mit den Fassungen; fünf neue Punkte in „Bitte prüfen“, u. a. die rechtliche Prüfung von Impressum und Datenschutz in Einfacher und Leichter Sprache
- Prüflauf `check.mjs` für die Fassungen:
  - Sprachform der Links
  - Rückverweis
  - Werkzeugleiste
  - Zuordnung per REST
  - Menü und Startseite
- Ablauftest `ablauftest.php`: erneuter Import, Bearbeiten, Entfernen, Übernehmen, Ergänzen nach 0.10.3

#### Fixed
- Import: Der zweite Durchgang für interne Links legt keine Revisionen mehr an. Eine Revision hätte die Zuordnung mitgenommen, und „Entfernen“ hätte die Fassungen dann als verwendet stehen lassen

## [0.10.3] – 30.11.2026 (Nachbesserungen nach Freigabe 15 und 18; nicht für den Produktivbetrieb)

### Changed
- Überschriften trennen nur noch lange Wörter (ab 10 Zeichen, mindestens 4 Zeichen vor und nach dem Trennstrich): kurze Wörter wie „außen“ bleiben ganz, lange wie „Nachbarschaftszentrum“ passen weiter auf schmale Bildschirme
- Tradition-Demo: Hauptmenü mit 5 Punkten wie die Referenz (Haus Beispielhof, Über uns, Förderprojekte, Freunde & Förderer, Kontakt); auf dem Computer in einer Zeile ohne Menü-Button
- Vorlage „Mitgliedsbeiträge“ und die Mitmachen-Seiten aller Demos: Tabelle auf Smartphones als Karten (je Zeile eine Karte mit Spaltenüberschrift vor jedem Wert) statt seitlich scrollbar

### Added
- Tabellenstil „Gestreift, auf Smartphones als Karten“: gestreifte Tabelle auf großen Bildschirmen, Karten unter 600 px; die Tabelle bleibt für Screenreader eine Tabelle
- Demo-Import: Der unveränderte WordPress-Beispielbeitrag („Hello world!“ bzw. „Hallo Welt!“) wird Entwurf, damit er nicht zwischen den Demo-Beiträgen steht; beim Entfernen der Demo wird er wieder veröffentlicht (mit seiner ursprünglichen Änderungszeit). Bearbeitete Beispielbeiträge bleiben unberührt

### Fixed
- Tabellen im Stil „als Karten“ ohne seitlichen Überlauf auf 390 px (gemessen)

## [0.10.2] – 30.11.2026 (Änderung K-1 nach Freigabe 17, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Changed
- Kopfbereich beim Scrollen kompakt und ruhig: nur so hoch wie Logo und Navigation plus Innenabstand, beide mittig, mit dezentem Schatten (Klarheit: feine Linie). Auf dem Computer 65–80 px statt bis zu 198 px (Tradition), Logo 44–56 px. Der normale Kopfbereich oben auf der Seite bleibt unverändert
- Ursachen behoben statt verdeckt: Die Mindesthöhe des normalen Kopfes galt auch beim Scrollen; Tradition setzte den Abstand auf 0; Lebensfreude und Gemeinschaft hatten keinen eigenen Zustand; im zweizeiligen Kopf (Klarheit) blieben Infoleiste und Abstände; das Suchfeld brachte eigene Polster mit
- Kein Layoutsprung beim Wechsel: Der frei gewordene Platz bleibt als Abstand; der Abstand im Banner richtet sich nach der Höhe oben auf der Seite
- „Beim Scrollen oben bleiben: an“ macht jetzt jeden Kopf kompakt; bei „aus“ verändert sich der Kopf nicht mehr

### Added
- Kopfbereich › „Kopfbereich beim Scrollen“ (Expertenmodus): Logogröße, Innenabstand, Schatten und Linie, jeweils mit Standard des Designs, und eine echte Vorschau des Entwurfs im gescrollten Zustand in drei Gerätebreiten
- Design-Tokens `custom.header.sticky-logo`, `sticky-padding`, `sticky-shadow`, `sticky-line` in allen vier Designs
- Tests: E2E in drei Browsern (Höhe, Mitte, kein Sprung in 4 Designs × 3 Breiten, Sprungmarken und Fokus, Adminleiste, mitlaufende Werkzeugleiste, 200 %, Kontrastmodus, reduzierte Bewegung, Einstellungen und Vorschau, axe), PHPUnit, Bildvergleich des gescrollten Kopfes

### Fixed
- Sprungmarken und fokussierte Elemente rechnen Adminleiste und mitlaufende Werkzeugleiste ein (WCAG 2.4.11)
- Auf Smartphones bleibt der fixierte Kopf bei angemeldeten Personen nicht mehr 46 px unter dem Bildschirmrand stehen (die Adminleiste scrollt dort mit)
- Mitlaufende Werkzeugleiste und fixierter Kopf liegen nicht mehr übereinander; die Werkzeugleiste bleibt unter der Adminleiste

## [0.10.1] – 30.11.2026 (Änderung W-1 nach Freigabe 17, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Changed
- Werkzeugleiste, Variante „Leiste über der Navigation“: „Vorlesen“ ist jetzt eine eigene Schnellfunktion. Ein Klick startet das Vorlesen, der nächste hält an, der nächste setzt an derselben Stelle fort („Vorlesen“ → „Pause“ → „Fortsetzen“, mit Lautsprecher-, Pause- und Wiedergabesymbol). „Alle Hilfen“ öffnet sich nicht mehr von selbst, der Fokus bleibt auf der Schaltfläche; Öffnen und Schließen von „Alle Hilfen“ unterbricht nicht
- Ein Wiedergabestatus für Leiste und Bedienfeld: Start, Pause, Stopp, Ende und Fehler zeigen beide gleich; nach Ende, Stopp oder Fehler wieder „Vorlesen“. Tempo und Stimme gelten für beide. Springen während der Pause bleibt angehalten
- Die Schaltfläche behält ihre Breite in allen drei Zuständen und ist während der Wiedergabe hervorgehoben wie ein gewählter Zustand

### Added
- Hinweise ohne Sprachausgabe, ohne passende Stimme oder bei Abbruch erscheinen in einer Zeile der Leiste und werden angesagt, ohne das Bedienfeld zu öffnen; bei erlaubten Online-Stimmen der Hinweis auf die Rückfrage unter „Alle Hilfen“
- Tests: E2E Schnellfunktion (Tastatur, Fokus, Ansagen, Synchronisierung, Tempo, Springen in der Pause, Ende, Fehler, Hinweise, Online-Rückfrage, axe) und konstante Breite in allen vier Designs; PHPUnit für das Markup der drei Zustände

### Fixed
- Nach `cancel()` gemeldete Ereignisse veralteter Äußerungen werden ignoriert (manche Browser melden dabei „Ende“ und würden sonst einen Absatz überspringen)
- Mehrfaches Klicken, während der Browser noch Stimmen sucht, startet das Vorlesen nur einmal

## [0.10.0] – 29.11.2026 (Entwicklungsstand Teilphase 7b „Barrierefreiheits-Werkzeugleiste“, freigegeben mit Freigabe 17 am 30.11.2026; nicht für den Produktivbetrieb)

### Added
- Barrierefreiheits-Werkzeugleiste für Besucher (Ergänzung W, ADR-035), standardmäßig aus: Schrift 100–200 %, Hoher Kontrast hell, dunkel und „Gelb auf Schwarz“ (eine geprüfte Palette für alle Designs, Bilder unverändert, in dunklen Modi das Logo für dunkle Flächen), mehr Zeilen-, Buchstaben- und Wortabstand, Links hervorheben oder unterstreichen, Leselinie, Bewegung aus (Slider halten an), Vorlesen mit den Stimmen des Browsers (nur lokale Stimmen; Online-Stimmen nur nach Wahl des Administrators und Rückfrage), Links zu Fassungen in Einfacher und Leichter Sprache
- Vier Darstellungen (Leiste über der Navigation, in der Navigation, seitlich, Symbol); auf Smartphones Eintrag im Menü (Standard) oder Schaltfläche am Rand. Bedienung per Tastatur, Escape schließt, Beschriftung immer sichtbar; ohne JavaScript keine Leiste, aber Links zu den Fassungen
- Wahl der Besucher nur im Browser: für die Sitzung, dauerhaft nur nach dem Häkchen „Einstellungen auf diesem Gerät merken“; kein Cookie, keine Übertragung; „Alle Einstellungen zurücksetzen“; Textbaustein für die Datenschutzerklärung und Punkt in der Datenschutz-Checkliste
- Webseite gestalten › Barrierefreiheits-Werkzeugleiste: Einsteiger- und Expertenmodus, Live-Vorschau in drei Gerätebreiten, eigene Farben mit Kontrastprüfung und Rückfrage vor dem Veröffentlichen; in Suche, Export/Import und Werkzeugen enthalten
- Hinweise des Barrierefreiheits-Assistenten: Übersicht (Leiste an/aus mit Funktionen, fehlende Sprachfassung, schwache Farben, Vorlesen hängt vom Browser ab, kein Nachweis der WCAG-Konformität), Einrichtungsassistent, Editor (feste Höhen in Pixeln, Buttons und Links ohne Namen, eingebettete Rahmen ohne Titel)
- Plugin: Fassungen in Einfacher und Leichter Sprache je Seite zuordnen (Editor-Seitenleiste), Block „Link zur ausführlichen Fassung“, Rückverweis auch ohne Block; neue Vorlage „Seite in Einfacher Sprache“
- Systemeinstellungen „mehr Kontrast“ und Kontrastdesign (forced colors) im Basis-CSS, auch ohne Leiste
- Tests: PHPUnit (Einstellungen, Ausgabe, Hinweise, Sprachfassungen), Vitest (Speicher, Stimmen), E2E in drei Browsern (Varianten in vier Designs, Tastatur, Schriftstufen, Kontraste gemessen, Lesehilfen, Vorlesen nachgebildet, Speichern, ohne JavaScript, Sprachfassungen, Verwaltung, Datenschutz), Bildvergleich, Größenbudget (`tools/check-toolbar-budget.mjs`)
- Teilphase 7b-1: technisches Konzept (`docs/konzepte/werkzeugleiste.md`), klickbare Entwürfe (`docs/ux/werkzeugleiste/`, `prototypes/werkzeugleiste/`)

### Changed
- Hauptmenü: Passt es nicht in eine Zeile, zeigt der Kopf den Menü-Button statt einer zweiten Zeile (OE-11, Freigabe 16); ohne JavaScript bleibt der Umbruch
- Schriftgröße insgesamt und Schriftstufe der Leiste in einer Regel (`--vw-type-base` × `--vw-text-step`)
- Demo-Webseiten zeigen die Werkzeugleiste eingeschaltet
- Vorschau mit Geräteumschalter als gemeinsamer Baustein (Designs, Werkzeugleiste); Seitenauswahl für Impressum und Informationsseiten gemeinsam

## [0.9.0] – 29.11.2026 (Entwicklungsstand Phase 7 „Demoinhalte und Migration“, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Added
- Webseite verwalten › Import und Export: Einstellungen (Bereiche wählbar), ein Design oder eigene Muster als Datei exportieren und auf einer anderen Wir-mittendrin-Webseite importieren. Die Vorschau zeigt die Änderungen je Bereich; wählbar sind „Übernehmen“, „Zusammenführen“ oder „Überspringen“. Vor jedem Import wird der bisherige Stand gesichert (E02.23, A36)
- Dateiformat mit Version, Erzeuger und Prüfsumme; beschädigte, fremde oder zu neue Dateien werden mit verständlicher Meldung abgelehnt
- Werkzeuge: Sicherungen auch für Effekte, Slider, Formulare, Spenden, Datenschutz und Suchmaschinen; Design-Sicherungen mit Anlass „vor einem Import“
- Demo-Inhalte sicher entfernen (ADR-021): Vorschau mit Liste; nur unveränderte und nirgends verwendete Inhalte kommen in den Papierkorb; Startseite, Design und übernommene Einstellungen gehen auf den Stand vor dem Import zurück; Bilder werden erst nach einer zweiten Bestätigung gelöscht; Geändertes lässt sich „als eigenen Inhalt übernehmen“. Gilt für die Beispielinhalte der Module, die Demo-Webseiten und das Importpaket
- Demo-Webseiten importieren (Webseite verwalten › Werkzeuge; Einrichtungsassistent, Schritt „Zusammenfassung“): Format `demo/{set}/manifest.json`, REST `/demo`
- Vier Demo-Webseiten (A37), je eine pro Design: Nachbarschaftsverein (Gemeinschaft), Kinderkultur (Lebensfreude), Förderverein Bürgerstiftung (Klarheit) und „Miteinander im Haus Beispielhof“ mit der Seitenstruktur von wir-mittendrin.de (Tradition). Je 15–16 Seiten mit Projekten, Terminen, Personen, Partnern, Beiträgen, Formularen, Galerien, FAQ und Downloads; Fotos aus dem WordPress-Fotoverzeichnis (CC0, ohne Gesichter, mit Alternativtexten), Tradition mit gekennzeichneten Platzhaltern; Lizenzliste je Set (`LIZENZEN.md`)
- Bau der Demo-Sets aus den Seitenvorlagen (`tools/demo/`): Fotosuche mit Kontaktbogen, Zuschnitt nach WebP mit Bildbudget, Texte je Verein, Prüfung auf übrig gebliebene Vorlagentexte
- Prüfwerkzeuge: `tools/demo/check.mjs` (Import, Editor-Gültigkeit, Datenbank vorher/nachher), Ganzseiten-Abnahme `tests/visual/demo-sites.visual.js` (eigener CI-Job), Vergleich Tradition ↔ Referenz `tools/migration/wir-mittendrin/compare.mjs`
- Importpaket „Wir mittendrin e. V.“: Weiterleitungen als CSV für das Plugin „Redirection“; Banner auf Impressum und Datenschutz, Markenwörter, zweispaltiger und großer Text wie auf der alten Seite

### Changed
- Beispielinhalte der Module werden beim Entfernen in den Papierkorb gelegt statt endgültig gelöscht; Bilder folgen in einem zweiten Schritt
- Design „Tradition“ nach dem Vergleich mit der Referenz: Banner 830 px nur auf der Startseite, Unterseiten 550/400/250 px; unter 1200 px kompakter Kopfbereich mit Menü-Button; Überschriften erreichen 52/48/44 px ab 768 px; Buttons 51 px hoch, Kontur halbfett in `accent-strong`; Banner-Text dunkel; runde Boxen; Vorschläge A17–A19 zur Entscheidung
- Alle Designs: Kontur-Buttons so hoch wie gefüllte; Bildunterschriften auf Galeriebildern mit kräftigerem Verlauf (lesbar auf hellen Fotos)
- Responsive Einstellungen je Gerät und Zustände (Hover, Fokus) nur im Expertenmodus bearbeitbar (A06.15)

### Fixed
- Kopfbereich: Der Button brach bei langem Vereinsnamen mitten im Wort um
- Termine: „Uhr“ erschien auch beim 12-Stunden-Format („3:00 pm Uhr“)
- Lange Adressen und E-Mail-Adressen im Fließtext verbreiterten die Seite auf dem Smartphone
- Vereinsdaten: Beim Speichern gingen die Zeilenumbrüche in „Kurzbeschreibung“ und „Öffnungszeiten“ verloren, und die Logo-IDs für dunkle Flächen und das kompakte Logo wurden als Text gespeichert

## [0.8.1] – 29.11.2026 (Korrektur zu 0.8.0; Freigabe von Teilphase 6b ausstehend; nicht für den Produktivbetrieb)

### Fixed
- Fußbereich: Link „Impressum“ neben der Datenschutzerklärung in allen sieben Fußbereich-Varianten. Erkannt wird automatisch die veröffentlichte Seite mit der Adresse /impressum/ (bzw. /imprint/, /legal-notice/); unter Webseite verwalten › Vereinsdaten › Rechtliches lässt sich eine andere Seite wählen. Der Schalter „Rechtliche Links“ blendet beide Links aus (A16.15)
- Cockpit-Hinweis „Impressum“ nutzt dieselbe Erkennung wie der Fußbereich
- Logo für dunkle Flächen und kompaktes Logo tragen den Namen des Logo-Links (Alternativtext des Hauptlogos bzw. Name der Webseite); bisher hatte der Link im Fußbereich mit dunklem Logo keinen zugänglichen Namen (A15.10, axe „link-name“)
- Vorschaubild des Themes unter Design › Themes zeigte noch den alten Namen „Vereinswerk“ (und der Untertitel lief in die Box). Neues Bild, erzeugt mit `npm run screenshot` aus dem Theme-Namen in style.css

### Added
- Bindung `imprint_link`, Vereinsdaten-Feld `imprint_page`, Filter `wir_mittendrin_imprint_url`

## [0.8.0] – 29.11.2026 (Entwicklungsstand Teilphase 6b „Formulare, Spenden, Datenschutz“, Abschluss Phase 6, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Added
- Formulare (Modul „Formulare“, ADR-006): Kontaktformular, Mitgliedschaftsanfrage, Beitrittsantrag, Veranstaltungsanfrage, Anfrage Ehrenamt und eigene Formulare aus Feldblöcken (Text, mehrzeilig, E-Mail, Telefon, Auswahlliste, Mehrfachauswahl, Kästchen, Datum, Datenschutz-Einwilligung; Überschriften und Texte) mit Beschriftung, Platzhalter, Hilfetext und Pflichtfeld; keine Datei-Uploads
- Absenden mit und ohne JavaScript, auch aus gecachten Seiten; verständliche Fehler mit Übersicht, Eingaben bleiben immer erhalten; Bestätigungsmeldung, optional Bestätigungs-E-Mail (nur mit eingestelltem Text), mehrere Empfänger, Testversand aus dem Editor
- Spamschutz ohne externe Dienste: Honeypot, cachefestes Token, Mindestzeit, Herkunftsprüfung, Rate Limit mit verschlüsseltem Fingerabdruck statt IP-Adresse, optional Rechenaufgabe im Browser (standardmäßig aus)
- Optionale Speicherung von Nachrichten, verschlüsselt (XChaCha20-Poly1305, Schlüssel in der wp-config.php oder Datenbank, nie aus den WordPress-Sicherheitsschlüsseln), automatische Löschung nach Frist (Standard 90 Tage), Datenschutz-Auskunft und -Löschung über die WordPress-Werkzeuge, Textvorschlag für die Datenschutzerklärung (ADR-017)
- Schlüsselverwaltung: Wiederherstellungsschlüssel, Wechsel von Haupt- und Datenschlüssel, WP-CLI `wp wir-mittendrin keys …`
- Spendenbox (Modul „Spenden“): Bankverbindung aus den Vereinsdaten, „IBAN kopieren“, QR-Code für Banking-Apps (GiroCode), Verwendungszweck (auf Projektseiten mit Projektname), Beispielbeträge nur als Vorschlag, PayPal und Spendenplattformen als Links, Hinweise zu Spendenbescheinigung und Gemeinnützigkeit; keine Zahlungsdaten
- Datenschutzfreundliche Einbettungen: YouTube, Vimeo, Karten und Beiträge sozialer Netzwerke erst nach einem Klick (Zwei-Klick-Lösung, YouTube ohne Cookies) oder Übergabe an ein Cookie-Plugin (Complianz, Real Cookie Banner, Borlabs)
- SEO-Basis ohne SEO-Plugin: Beschreibung (eigenes Feld im Editor), Vorschaubild für soziale Medien, strukturierte Daten zu Verein, Beiträgen und Brotkrumen; mit Yoast SEO, Rank Math u. a. keine eigenen Angaben
- Zusammenarbeit: Erkennung von SEO-, Cookie-, Cache-, SMTP- und Mehrsprachigkeits-Plugins; Polylang und WPML (`wpml-config.xml`); Seiten-Cache aus für Formular-Antworten
- Verwaltung: „Webseite verwalten“ mit Formulare (gespeicherte Nachrichten, Verschlüsselung), Spenden, Datenschutz (mit Checkliste „keine Rechtsberatung“), Suchmaschinen; Übersicht mit gespeicherten Nachrichten und Hinweisen zu Schlüssel und Mailversand
- Schnellstart: „Meine Kontaktseite“ und „Meine Spendenseite“
- Vorlagen: Kontaktformular (mit und ohne Kontaktdaten), Anfrage Ehrenamt, Veranstaltungsanfrage, Mitgliedschaftsanfrage, Beitrittsantrag, Spendenbox; Seiten „Kontakt mit Formular“, „Spenden mit Spendenbox“, „Mitglied werden mit Formular“
- Beispielinhalte enthalten ein Kontaktformular
- Material für die Nutzertest-Runde 2 (Szenarien 4, 5, 7, 9, 16, 17, 20, 22)

### Changed
- Ganze Seiten aus Assistent und Schnellstart nutzen bei eingeschaltetem Modul die Spendenbox statt der statischen Bankverbindung und das Kontaktformular statt der reinen Kontaktdaten
- Veranstaltungen erkennen SEO-Plugins über dieselbe Prüfung wie die SEO-Basis (jetzt auch The SEO Framework)
- Nach dem Speichern meldet der Editor „Formular aktualisiert“, „Projekt aktualisiert“ usw. statt „Beitrag aktualisiert“

## [0.7.0] – 29.11.2026 (Entwicklungsstand Teilphase 6a „Inhaltsmodule“, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Added
- Begleitplugin: Module Förderprojekte, Veranstaltungen, Team und Vorstand, Partner und Sponsoren als eigene Inhaltstypen mit Kategorien, festen Projektstatus und Personengruppen, eigenen Rechten (wie bei Beiträgen) und Angaben in der Seitenleiste des Editors (ADR-034)
- Veranstaltungen: Beginn und Ende in lokaler Zeit mit Zeitzone, ganztägig, Wiederholung (täglich, wöchentlich an Wochentagen, monatlich am Tag oder n-ten/letzten Wochentag, jährlich; Ende nach Datum oder Anzahl) mit Klartext, Termine ausfallen lassen oder einzeln bearbeiten, Status abgesagt/verschoben/ausgebucht, Termin-Tabelle mit täglicher Verlängerung (ADR-007), Kalenderdatei (ICS) je Termin, Angaben für Suchmaschinen ohne SEO-Plugin
- Blöcke „Angaben“ (Steckbrief eines Eintrags), „Finanzierungsstand“ (nur mit echtem Ziel), „Veranstaltungskalender“ (Monatsansicht ohne JavaScript, auf dem Smartphone als Liste) und „Filter“ (nach Kategorie, Status oder Gruppe, ohne JavaScript)
- Kontaktdaten von Personen erscheinen nur nach Freigabe – auf der Webseite, in der öffentlichen REST-API und im Feed; E-Mail-Adressen verschleiert; eigene Personenseite nur auf Wunsch
- Partnerlogos verlinken auf die Webseite des Partners und erscheinen gleichmäßig groß; Reihenfolge von Personen und Partnern per „Nach oben/Nach unten“ in der Liste
- Theme: Kategorie „Projekte, Termine und Team“ mit 19 Abschnitten (Projekte als Karten, Liste, Karussell, hervorgehoben, Übersicht mit Filter; Termine als Liste, Karten, Karussell, hervorgehoben, vergangen, Kalender; Team als Raster, Liste, Karussell, Vorstand, Ansprechpersonen; Partnerlogos, Logo-Karussell, Partnerkarten), fünf Seitenvorlagen (Vorstand, Team, Förderprojekte, Veranstaltungskalender, Partner und Sponsoren) und Inhaltsvorlagen für Projekt- und Veranstaltungsseiten
- Templates für Detailseiten und Übersichten der Module; schlichte Fallback-Templates des Plugins für andere Block-Themes
- Übersicht: aktuelle Förderprojekte und kommende Veranstaltungen mit „Projekt hinzufügen“ und „Veranstaltung anlegen“
- Schnellstart: „Mein erstes Förderprojekt“, „Meine erste Veranstaltung“, „Mein erstes Vorstandsmitglied“
- Beispielinhalte unter „Webseite verwalten › Module“: 3 Projekte, 4 Veranstaltungen, 6 Personen, 6 Partner mit neutralen Bildern; unveränderte Einträge lassen sich wieder entfernen (ADR-021)

### Changed
- Projekt-, Veranstaltungs-, Personen- und Partnerbox werden in ganzen Seiten bei eingeschaltetem Modul durch die automatisch gefüllten Abschnitte ersetzt
- Der Downloads-Block hängt am Modulschalter „Downloads“
- Deinstallation mit ausdrücklich gewählter Datenlöschung entfernt auch Moduldaten, Termin-Tabelle und Rechte

## [0.6.0] – 28.11.2026 (Entwicklungsstand Phase 5b „Ganze Seiten“, Abschluss Phase 5, abgenommen mit Freigabe 12; nicht für den Produktivbetrieb)

### Added
- Neue Kategorie „Seiten“ in der Vorlagenbibliothek: 17 ganze Seiten (Über uns, Vereinsgeschichte, Unsere Ziele, Aktuelles, Blog, Mitglied werden, Spenden, Freunde und Förderer, Kontakt, Bildergalerie, Fragen und Antworten, Downloads, Tätigkeitsberichte, Impressum, Datenschutz, Leichte Sprache, Landingpage), zusammengesetzt aus Abschnitten (ADR-033)
- Fünf neue Startseiten (emotional, Projekte, Spenden, Information, Gemeinschaft) – zusammen acht Aufbauten
- Neue Abschnitte: Seiteneinstieg mit Bild, Vorteile, Mitgliedschaftsarten, Mitgliedsbeiträge (Tabelle), Bankverbindung, Impressum und Datenschutz als gekennzeichnete Vorlage („keine Rechtsberatung“), Leichte Sprache, Beiträge als Liste und als Magazin, Kategorien als Filter, Suche und Hilfe, fünf Download-Abschnitte (Satzung, Anträge, Jahresberichte, Broschüren, Presse); Kategorie „FAQ & Downloads“
- Statisches Vorschaubild für jede der 113 Vorlagen in der Bibliothek und im Schnellstart (die große Vorschau zeigt weiter das aktive Design)
- Templates „Seite ohne Titel“, „Breite Seite“, „Schmale Seite“, „Beitrag ohne Titelbild“, Kategorie, Schlagwort, Autor, Datum; die Landingpage bringt „Seite ohne Titel“ mit
- „Webseite gestalten › Beiträge“: Übersicht als Karten, Liste oder Magazin, Kategorien als Filter, Autor, ähnliche und neueste Beiträge unter einem Beitrag; hervorgehobene Beiträge mit Hinweis; Beitragsnavigation
- Block „Downloads“ im Begleitplugin: Dateien aus der Mediathek mit Format, Größe, Datum und Beschreibung, jede Angabe einzeln abschaltbar; ohne Plugin bleibt eine Linkliste
- Mobile Navigation: vollflächig oder seitlich einfahrend, eigene Gestaltung, aufklappbare Untermenüs
- Logo für dunkle Hintergründe; Öffnungszeiten in den Vereinsdaten
- Fußbereich: Elemente einzeln ein- und ausblendbar, zusätzlich Öffnungszeiten, Social Media, Spendeninformationen mit Schaltfläche, Newsletter-Link und Partnerlogos; Spaltenreihenfolge auch per Ziehen
- Prüfung vor dem Veröffentlichen erkennt nicht ersetzte Textplatzhalter und Beispieleinträge in Downloadlisten
- Große Vorschau einer Slide (Computer/Smartphone); Vererbungsanzeige für Button-Stil und Slider-Einstellungen
- Zahleneinstellungen mit Bereich als Schieberegler mit Zahlenfeld

### Changed
- Einsteigermodus: Der Bereich „Erweitert“ (CSS-Klassen, HTML-Anker) ist ausgeblendet; eigenes CSS gibt es nur im Expertenmodus
- Redakteure können den Layoutschutz im Einsteigermodus nicht abschalten
- Schnellstart „Unterseite“ und Einrichtungsassistent nutzen die neuen Seitenvorlagen
- Karten-Vorlagen aus 0.4.0 nutzen das Kartenraster (gleich hohe Karten)
- Startseite „kompakt“ beginnt mit einem Kopfbereich mit Hauptüberschrift
- Hero mit Informationskarten, Spendenaufruf und Veranstaltungshinweis: Kartenüberschriften als H2 (keine übersprungene Ebene)

### Fixed
- Zeigt die Startseite die neuesten Beiträge, erscheint wieder die Beitragsübersicht (bisher nur ein Beitrag)
- Vorlagen aus dem Theme wurden seit der Umbenennung aus dem Zwischenspeicher statt aus der Datei gelesen (Texte teils in der falschen Sprache)
- Tabellen auf schmalen Bildschirmen: waagerecht scrollbar und per Tastatur erreichbar

## [0.5.0] – 28.11.2026 (Entwicklungsstand Phase 5a „Bausteine“, Freigabe ausstehend; nicht für den Produktivbetrieb)

### Added
- Header `Update URI` in Theme und Plugin (eigener Vertrieb nach ADR-004): WordPress fragt für diese Pakete nicht bei wordpress.org nach Updates; die Paketprüfung lässt genau diese eine Meldung von Theme Check und Plugin Check zu (Freigabe 10)
- Eigene Blöcke im Begleitplugin, statisch gespeichert und ohne Plugin weiter sichtbar (ADR-031): Slider/Karussell mit Slides (Bilder, Hero, Bild-Text, Karten, Infoboxen, Beiträge, Zitate, Erfahrungsberichte), Vorher-Nachher, Galerie mit Filter, Kennzahl mit Hochzählen
- Slider: Pfeile, Punkte, sichtbare Pause, Tastatur, Wischen, Ansage der Position; Autoplay standardmäßig aus; ohne JavaScript eine scrollbare Liste; Slide-Verwaltung mit Miniaturen, Sortieren per Ziehen oder Schaltflächen, Duplizieren, Ausblenden; globale Standards mit markierten Abweichungen
- 56 neue Vorlagen in der Bibliothek (jetzt 74: 71 Abschnitte und 3 Startseiten): 18 Boxentypen, 10 Hero-Layouts (u. a. mit selbst gehostetem Video und Pause), Abschnitte (Zeitleiste, Registerkarten, Akkordeon/FAQ, Downloads, Kontakt, Kartenlink, Beitragsübersicht u. a.), Galerien, Slider; neue Kategorien
- Box-Darstellung: Ecken, Bild seitlich/hinterlegt, Icon seitlich, gleich hohe Boxen mit Subgrid (Buttons auf einer Linie), Hinweis bei deutlich längeren Kartentexten
- Galerien: Stile Kacheln, Masonry, Collage, waagerecht (Tastatur-scrollbar); Bildkategorien und Urheberangabe in der Mediathek (Ausgabe in der Bildunterschrift); Schnellstart „Meine erste Bildergalerie“
- Bildfokus und eigenes Bild für Smartphones an Cover, Bild und Medien-Text; dezente Animationen pro Element, global abschaltbar, auf Smartphones standardmäßig aus, immer aus bei reduzierter Bewegung (ADR-032)
- Experteneinstellungen in „Webseite gestalten“: Schrift und Layout (Größe, Gewicht, Zeilenabstand, Laufweite, fließende Größen, Breiten, Abstände, Button- und Bildstil), Bewegung und Slider, Mobile Darstellung, Barrierefreiheit (u. a. Links immer unterstreichen)
- Kopfbereich: Vereinsname und Untertitel neben dem Logo, Infoleiste mit Telefon, E-Mail und Social Media, Suche, Brotkrumen; Fußbereich: Reihenfolge der Spalten; Vereinsdaten: Social-Media-Adressen

### Fixed
- Vorschaubilder der Fußbereich-Varianten füllen ihre Kachel (waren seit 0.3.0 zu klein)
- Slider: Die Pause-Schaltfläche reagierte in Safari (WebKit) nicht auf Mausklicks

### Changed
- „Banner“ heißt in der Vorlagenbibliothek „Hero und Banner“
- Hilfetext zu Animationen verweist auf „Webseite gestalten › Bewegung und Slider“

## [0.4.1] – 28.11.2026 (Umbenennung; Funktionsumfang wie 0.4.0; nicht für den Produktivbetrieb)

### Changed
- Produktname „Wir-mittendrin“ statt „Vereinswerk“ (der alte Name war nicht frei): Theme `wir-mittendrin`, Begleitplugin `wir-mittendrin-core` („Wir-mittendrin Core“), Text-Domains, PHP-Namensraum `WirMittendrin\`, Konstanten `WIR_MITTENDRIN_*`, Optionen, Metafelder, Hooks und REST-Namensraum `wir-mittendrin/v1` (ADR-030)
- Testinstallationen mit 0.4.0 bitte entfernen und mit 0.4.1 neu aufsetzen; Einstellungen unter den alten Namen werden nicht übernommen

## [0.4.0] – 28.11.2026 (Entwicklungsstand Phase 4b-2, freigegeben am 28.11.2026; nicht für den Produktivbetrieb)

### Added
- Einrichtungsassistent mit neun Bildschirmen (alle 13 Punkte aus A07): überspringbar, später fortsetzbar, erneut startbar; nichts wird überschrieben, neue Seiten als Entwurf, vorher automatische Sicherung; Inhalte in der Sprache der Webseite (ADR-028)
- Schnellstart: Startseite, Unterseite, Beitrag, Navigation in 2–4 Schritten bis zum Entwurf im Editor; einmalige Einführung im Editor
- Vorlagenbibliothek im Editor: 15 Abschnitte und 3 Startseiten in allen vier Designs, Kategorien, Suche, Favoriten, zuletzt verwendet, eigene Vorlagen, große Vorschau für Computer/Tablet/Smartphone, Hinweis bei fehlendem Modul (ADR-029)
- Seitenaufbau: Einfügen unter dem gewählten Abschnitt, „Als Vorlage speichern“, „Eine frühere Version wiederherstellen“, Layoutschutz im Einsteigermodus (ohne Datenänderung)
- Hinweise vor dem Veröffentlichen (Bildbeschreibungen, Platzhalterbilder, Überschriften, Links ohne Ziel, PDF, Kontrast, lange Absätze) und Bildhinweise am Bild-Block – blockieren nie
- Vererbung: „Elemente mit diesem Stil: N (auf M Seiten)“ im Editor; der Link aus „Boxen“ wählt das Element aus
- Webseite gestalten › Startseite und › Seitenlayouts; Hinweis im Website-Editor bei offenem Wir-mittendrin-Entwurf (Q1.05)
- Nutzertest-Runde 1 vorbereitet: Leitfaden, Protokollbogen, Referenzpfade für 14 Szenarien (E2E-geprüft), Startzustands-Werkzeug im Hilfs-Plugin
- REST: `/setup`, `/setup/restart`, `/setup/finish`, `/quickstart/*`, `/library`; Filter `wir_mittendrin_pattern_library`; Aktion `wir_mittendrin_setup_finished`

### Fixed
- Layoutschutz wirkte nach einmaligem Umschalten auch im Expertenmodus weiter
- Seitenaufbau öffnete sich im Einsteigermodus nicht zuverlässig
- Der Link aus „Boxen“ zu einer Seite mit eigener Gestaltung wählte das Element nicht aus
- Seitenlayouts: sichtbarer Text ist Teil des zugänglichen Namens

### Changed
- Experteneinstellungen (Typografie, Layoutwerte, weitere Kopfbereich-Optionen, Reihenfolge im Fußbereich, Expertenmodus im Editor) nach Phase 5 verschoben (Freigabe 8)
- Im Einsteigermodus erscheint im Editor keine allgemeine WordPress-Begrüßung mehr

## [0.3.0] – 28.11.2026 (Entwicklungsstand Phase 4b-1, freigegeben am 28.11.2026; nicht für den Produktivbetrieb)

### Added
- Verwaltung „Wir-mittendrin“ in wp-admin nach den freigegebenen Entwürfen (ADR-027): App-Hülle mit Kopfzeile (Logo, Design-Status, Suche mit Synonymen, Einsteiger/Experte, Vorschau, „Alles veröffentlichen“ mit Zusammenfassung), Navigation nach Rechten, Hinweisbereich für WordPress und andere Plugins, Warnung bei ungespeicherten Änderungen
- Übersicht mit echten Daten: Zähler, letzte Inhalte, Entwürfe, Einrichtungsstand, „Fehlt noch“ (Impressum, Datenschutz, Logo, Kontakt, Bilder ohne Beschreibung, Kontrast, PHP, Maildienst, Suchmaschinen), Schnellaktionen; Hinweise und Bereiche persönlich ausblendbar
- Designs: echte Vorschau (Computer/Tablet/Smartphone), Wechsel mit Übersicht und Rückgängig, Option mit Kontrastwarnung, Zurücksetzen mit automatischer Sicherung
- Farben und Schriften: Farbsets und Schriftpaare (Einsteiger), Einzelfarben mit Kontrastampel (Experte), Entwurf mit Autospeichern, Konfliktauflösung mit dem Website-Editor, Gestaltungsversionen
- Kopfbereich (Logo, Logo-Größe, kompaktes Logo, Aufbau, Button, Fixierung), Fußbereich (Aufbau, „Nach oben“), vereinfachter Menü-Editor, Boxen und Abschnitte mit Vererbungsanzeige
- Webseite verwalten: Vereinsdaten, Module, Modus-Vorgaben je Rolle, Werkzeuge (Sicherungen von Designs und Einstellungen); Hilfe mit Anleitungen
- Rechte-Matrix (`wir_mittendrin_capability_map`), weiche Sperre über Heartbeat, REST-Routen `/cockpit`, `/drafts`, `/usage`, `/designs/{slug}/summary`, `/designs/versions`, `/designs/backups`, `/settings/{bereich}/backups|restore`
- Farbsets in den Design-Manifesten mit Kontrastprüfung in der CI; übersetzbare Manifest-Texte
- Vollständige deutsche Übersetzung der Verwaltung (Du-Form); Bedienbausteine übersetzbar
- Testinstallation: Anleitung und Hilfs-Plugin mit Beispielinhalten (`docs/testinstallation/`)
- Tests: PHPUnit `AdminRestTest`, Vitest Menü-Editor, E2E Verwaltung, Designs, Einstellungen, Designwechsel-Rundreise (Plugin aus/an, Theme-Wechsel), axe aller Bildschirme in vier Breiten

### Changed
- Phase 4a (UX-Entwürfe, freigegeben am 28.11.2026): Bedienbausteine `packages/admin-ui` (ADR-026), klickbarer Verwaltungsentwurf `docs/ux/entwurf/` (`npm run build:ux`), Gestaltungsrichtlinien, Benutzerflüsse, Abgleich der 22 Nutzerszenarien, Einsteiger-Checkliste, Testleitfaden; Prüfung `tests/ux` und CI-Job „UX-Entwürfe“

## [0.2.0] – 28.11.2026 (Entwicklungsstand Phase 3, nicht für den Produktivbetrieb)

### Added
- Vier vollständige Designs in `designs/<slug>/`: Gemeinschaft, Lebensfreude, Klarheit, Tradition – Wir mittendrin (je `theme.json`, Manifest `design.json`, `design.css`); Tradition mit Option „Originalfarbe“
- Token-Modell: 22 Farben mit festen Namen (neu `primary-strong`, `accent-strong`), Flächen-Schemata, Karten-, Hinweis-, Banner-, Fokus-, Typo- und Form-Tokens
- Komponentenbibliothek: 11 Section Styles (Abschnitte, Karten, Hinweise), Block-Styles (Button „Text“, Bildstile, Liste „Punkte in Markenfarbe“, Absatz „Zwei Spalten“/„Großer Text“/„Markenwort“, Überschrift „Markenwort“, Trenner „Welle“, „Welle unten“), Block-CSS nur bei Verwendung
- 7 Kopf- und 7 Fußbereich-Varianten als Patterns, Auswahl pro Design über den Einstellungsbereich „Kopf- und Fußbereich“; fixierter bzw. transparenter Kopfbereich mit kleinem Skript
- Schriften lokal (google/fonts, fester Commit): Figtree, Nunito Sans, Fraunces, Inter, Atkinson Hyperlegible Next, Open Sans; Preload der Hauptschrift
- Vereinsdaten-Bindungen: abgeleitete Schlüssel (Adresse, E-Mail- und Telefon-Link, Copyright, Datenschutz-Link, IBAN/BIC mit Bezeichnung)
- Kontrastprüfung `packages/contrast` + `tools/check-contrast.mjs` (WCAG 2.2 AA, 240 Paare, CI blockierend), Bericht `docs/designs/kontrast.md`
- Bewertungsseite mit eigenen Platzhalterbildern (`npm run seed:review`), visuelle Prüfung `tests/visual/` (120 Seitenaufnahmen + alle Kopf-/Fußbereich-Varianten), E2E zusätzlich in Firefox und WebKit
- ADR-025 Design-System; Entwicklerhandbuch „Design-Tokens und Designs“; Steckbriefe der Designs

### Changed
- Design-Manager: Werkswerte über die Theme-Ebene (Theme-Updates erreichen aktive Designs, keine doppelten Paletten); Snapshots enthalten Layout-Einstellungen und angepasste Kopf-/Fußbereiche (ADR-005)
- Gemeinschaft: Nunito Sans statt Source Sans 3 (Reserved Font Name, ADR-010)
- Templates: Beitragslisten als Karten, Fußbereich bleibt auf kurzen Seiten unten

### Fixed
- Leere Vereinsdaten erzeugen keine leeren Absätze mehr im Fußbereich (Befund Phase 2)

## [0.1.0] – 28.11.2026 (Entwicklungsstand Phase 2, nicht für den Produktivbetrieb)

### Added
- Theme `wir-mittendrin` 0.1.0: theme.json v3 mit semantischen Design-Tokens, Grund-Templates, Kopf-/Fußbereich, Verwaltungsbereich „Wir-mittendrin“ (Übersicht, Inhalte pflegen, Webseite gestalten, Webseite verwalten, Hilfe), Design-Manager (Wechsel mit Snapshots, Entwurf, Vorschau), Editor-Prototypen Seitenaufbau, Einsteigermodus und Vererbungsanzeige
- Plugin `wir-mittendrin-core` 0.1.0: Modul-Registry (Stubs), Einbindung in die Verwaltung, eigenes Menü bei fremdem Theme
- Gemeinsamer Kern: Einstellungs-Registry mit Entwurfsebene und optimistischem Sperren, Vereinsdaten mit IBAN-Prüfung und Block-Bindings, ausgeblendete Abschnitte, Update-Signaturprüfung (Ed25519), Datenschutz-Standards
- Deutsche Übersetzung (Du-Form) für alle Texte
- Entwicklungswerkzeuge: lokale WordPress-Umgebung (SQLite), PHPUnit (43), Vitest (11), Playwright-E2E (13) mit axe, reproduzierbarer ZIP-Build, Paketprüfung mit Theme Check/Plugin Check, CI (GitHub Actions)
- ADR-024 Test- und Entwicklungsumgebung, Spike-Ergebnisse in ADR-005/013/016/018/019/022, Entwicklerhandbuch, Phasenbericht 2

### Changed
- Minimum WordPress 7.1 (ADR-002); Nutzerszenario T-USER-22 ergänzt

## [Phase 1/1b] – 27.11.2026

### Added
- Phase 1b: Backlog (1.562 Einträge), Anforderungsmatrix, Testkatalog (257 Test-IDs), Konsistenzprüfung `tools/projekt/check-backlog.py`, Phasenbericht 1b
- Projektdokumentation Phase 1/1b:
  - Entwicklungsplan in freigegebener Fassung (`docs/entwicklungsplan.md`)
  - Projektauftrag sowie Ergänzungen und Freigaben (`docs/projekt/projektauftrag.md`, `docs/projekt/ergaenzungen-freigaben.md`)
  - Architekturentscheidungen ADR-001 bis ADR-023 mit Index und Vorlage (`docs/adr/`)
  - Lizenzregister als Gerüst (`docs/projekt/lizenzen.md`)
  - Vorlage für Phasenberichte (`docs/berichte/vorlage-phasenbericht.md`)
  - Projektüberblick (`README.md`) und dieses Changelog
