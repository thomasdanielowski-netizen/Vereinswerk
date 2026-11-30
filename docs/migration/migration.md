# Migrationskonzept „Wir mittendrin“ – TYPO3 → WordPress/Wir-mittendrin

Stand: 29.11.2026 (Phase 1b: Inventar und Entwurf; Phase 7: Weiterleitungen, Vergleich, Ablauf Schritte 6–8)

**Grundsätze:**
- Die Live-Seite wird nicht verändert. Gearbeitet wird ausschließlich gegen eine separate Staging-Installation.
- Es gibt keine dauerhafte Abhängigkeit von TYPO3, und es wird kein TYPO3-Code übernommen.
- Nicht-öffentliche Inhalte werden nur übernommen, wenn der Verein Zugänge bereitstellt.

## 1. Dateien

| Datei | Inhalt |
|---|---|
| `bestand.csv` | alle 10 öffentlichen Seiten: URL, Änderungsdatum, Titel, Meta-Description, Überschriften, Bausteine, Bilder, fehlende Alt-Texte, Dokumente, Formulare, externe Links |
| `medien.csv` | 49 Bilder und Dokumente mit Pfad, Alt-Text, ausgelieferter Größe, Verwendung, Hinweisen (Stockfoto, Alt-Text fehlt) |
| `url-mapping.csv` | Zuordnung alt → neu, Inhaltstyp, Weiterleitung |
| `../analyse/referenz-wir-mittendrin/` | Gestaltungsanalyse und Screenshots |

## 2. Alte Seitenstruktur

```
/ (Startseite)
├─ /anna-roles-haus/
├─ /ueber-uns/
├─ /foerderprojekte/        (3 Projekte als Abschnitte)
├─ /freunde-foerderer/
├─ /kontakt/                (Formular leer, 2 PDF-Downloads)
├─ /spenden/                (Hauptmenü als Button „Jetzt Spenden“)
├─ /impressum/   /datenschutz/   /sitemap/   (Fußzeile)
```

## 3. Vorgeschlagene neue Struktur

```
/ (Startseite – statische Seite, bearbeitbar im Seitenaufbau)
├─ /anna-roles-haus/
├─ /ueber-uns/              (+ Vorstand aus dem Personen-Modul)
├─ /foerderprojekte/        (Projektübersicht, Filter nach Status)
│   ├─ /foerderprojekte/snoezelraum/
│   ├─ /foerderprojekte/huehner/
│   └─ /foerderprojekte/karnevals-fussgruppe/
├─ /freunde-foerderer/      (Partner-Modul oder Dankesliste)
├─ /mitglied-werden/        (neu, optional: Infos, Antrag-Download, Anfrageformular)
├─ /spenden/                (Spendenbox: IBAN kopieren, EPC-QR, PayPal)
├─ /kontakt/                (funktionierendes Formular + Downloads)
└─ /impressum/  /datenschutz/  (/sitemap/ optional)
```

Optional in einer späteren Ausbaustufe: Aktuelles (Beiträge) und Veranstaltungen. Diese gibt es heute nicht; der Verein entscheidet, ob er sie pflegen möchte.

**Die Slugs bleiben gleich.** Dadurch sind für Seiten **keine Weiterleitungen** nötig. Weiterleitungen braucht es nur für `sitemap.xml`, Dateien unter `/fileadmin/` und TYPO3-Parameter-URLs.

## 4. Weiterleitungen

- Umsetzung über das etablierte Plugin **Redirection** oder über Serverregeln beim Hoster. Ein eigenes Weiterleitungsmodul entsteht nicht.
- **CSV für „Redirection“ (Phase 7):** Das Importpaket erzeugt sie nach dem Import unter „Werkzeuge › Wir mittendrin importieren › Weiterleitungen als CSV herunterladen“ (Spalten `source`, `target`, `regex`, `code`; alle 301). Die Ziele der Dateien stehen erst nach dem Import fest (Upload-Pfad mit Jahr und Monat), deshalb entsteht die Datei in WordPress und nicht beim Paketbau. Enthalten: die beiden PDF-Dokumente, der Logo-Download (`/fileadmin/wirmittendrin/logo.svg` → Logo als PNG), `/sitemap.xml` → `/wp-sitemap.xml` und `/sitemap/` → Startseite (Vorschlag; die Seite wird nicht importiert – Entscheidung des Vereins).
- Einlesen: Plugin „Redirection“ installieren, „Werkzeuge › Redirection › Import/Export“, Datei wählen, Gruppe „Weiterleitungen“. Danach jede Zeile einmal im Browser aufrufen (Status 301, Ziel erreichbar).
- Vor dem Umzug sollten Server-Logs bzw. die Google Search Console des Vereins ausgewertet werden, welche `/fileadmin/`-Dateien von außen verlinkt sind.

## 5. Technische Abhängigkeiten der Altseite und ihr Ersatz

| Alt | Neu |
|---|---|
| Powermail | Wir-mittendrin-Formular (Plugin) |
| slick-Slider, jQuery, Modernizr | `wir-mittendrin/slider` (Interactivity API) |
| Mapbox mit Einwilligungsschalter | `wir-mittendrin/map-link` bzw. `privacy-embed` (Standard: Link + Platzhalter) |
| Matomo (selbst gehostet) | nicht Teil des Themes. Wenn gewünscht, über ein etabliertes Plugin mit datenschutzkonformer Konfiguration (Entscheidung des Vereins) |
| TYPO3-Bildverarbeitung | WordPress-Bildgrößen, WebP/AVIF je nach Server |
| Favicons (TYPO3-Extension) | WordPress „Website-Icon“ (Customizer/Site Editor) |

## 6. Möglicherweise veraltete Inhalte (Prüfung durch den Verein, keine Rechtsberatung)

- **Impressum und Haftungstexte** verweisen auf das TMG, das seit 14.05.2024 durch das DDG abgelöst ist.
- **Datenschutzerklärung:**
  - Sie erwähnt Google Fonts, die Seite lädt die Schriften aber lokal.
  - Sie muss für die neue Technik (WordPress, Formular, Einbettungen, ggf. Statistik) neu erstellt werden.
- **„Freunde & Förderer“:** Die Unterstützerliste muss auf Aktualität geprüft werden.
- **Spenden:**
  - Der Hinweis zur 300-€-Grenze ohne Spendenbescheinigung ist zu prüfen.
  - Die Steuernummer bzw. der Freistellungsbescheid ist zu aktualisieren.
- **Förderprojekte:** Für jedes Projekt sind Projektstatus (geplant/laufend/abgeschlossen), Datum und Bilder festzulegen.
- **Mitgliedsantrag:** Das PDF trägt das Datum 03.11.2025, die Aktualität ist zu prüfen.

## 7. Fehlende Informationen (für Wir-mittendrin-Module)

- Projekte: Status, Start- und Enddatum, ggf. Finanzierungsziel (nur echte Zahlen)
- Vorstand: Freigabe der Veröffentlichung von Namen und Funktionen; Kontaktdaten nur mit ausdrücklicher Freigabe
- Partner: Logos und Freigabe zur Nennung
- Mitgliedschaft: Beitragshöhen, Mitgliedschaftsarten, Satzung (PDF)
- Kontaktformular: Empfängeradresse(n), gewünschte Felder, ob Einsendungen gespeichert werden sollen
- Alternativtexte für ca. 40 Bilder (siehe `medien.csv`)

## 8. Benötigte Originalressourcen

Siehe `docs/designs/tradition.md`, Abschnitt 12 (Logo-Varianten, Fotos in Originalauflösung mit Rechten und Einverständnissen, Lizenz des AdobeStock-Hintergrunds, PDFs, Kartenplatzhalter).

## 9. Ablauf der Migration

1. Staging-Installation mit Wir-mittendrin + Core, Design „Tradition“.
2. Vereinsdaten, Logo und Menüs per Einrichtungsassistent anlegen.
3. Seiten mit den Tradition-Patterns aufbauen; Texte aus der Altseite übernehmen (manuell bzw. halbautomatisch aus dem gespeicherten HTML, **nur öffentliche Inhalte**), Bilder aus den vom Verein gelieferten Originalen.
4. Projekte, Personen und Partner als strukturierte Inhalte anlegen.
5. Formular konfigurieren und Testversand durchführen.
6. Weiterleitungen importieren (CSV aus dem Importpaket, Abschnitt 4), Links prüfen: `node tools/migration/wir-mittendrin/check.mjs <Basis-URL> <Admin-Adresse>` (alle internen Links und Downloads erreichbar, kein 404).
7. Visueller Vergleich: `node tools/migration/wir-mittendrin/compare.mjs <Basis-URL>` gegen die Messwerte der Analyse; Ergebnis und Abweichungsliste in `docs/designs/tradition.md` §13a (Stand 29.11.2026: 32 erklärte Abweichungen) und `docs/designs/abnahme/tradition-vergleich/`.
8. Abnahme durch den Verein: Texte, Bilder (Originale und Rechte), Impressum und Datenschutzerklärung (aktualisieren lassen), Liste „Bitte prüfen“ im Importbildschirm. Umzug in die Live-Umgebung erst nach Freigabe (DNS/Hoster durch den Verein); die Live-Seite wird bis dahin nicht verändert.

## 10. Importpaket für die Testinstallation (Vorgriff, 29.11.2026)

Auf Wunsch des Auftraggebers gibt es schon vor Phase 7 ein Importpaket, das die Seite mit den Wir-mittendrin-Bausteinen auf einer **Testinstallation** nachbaut: `dist/wir-mittendrin-import-wir-mittendrin-<version>.zip`.

- **Neu bauen:**
  1. `node tools/migration/wir-mittendrin/extract.mjs` (liest die Live-Seite, nur lesend)
  2. `python3 tools/migration/wir-mittendrin/build.py`
- **Prüfen:** `node tools/migration/wir-mittendrin/check.mjs <Basis-URL> <Admin-Adresse>`.
- **Im Repository** stehen nur Werkzeuge und Zuordnung. Texte, Bilder und Dokumente des Vereins liegen im Cache `.local/migration/` und im ZIP.
- **Zuordnung, Prüfergebnis und Liste „Bitte prüfen“:** `import-bericht.md`.

Die Schritte 1–5 aus Abschnitt 9 sind damit für eine Testinstallation vorbereitet. **Phase 7:** Weiterleitungen (Schritt 6) und Vergleich (Schritt 7) sind vorbereitet; der Umzug auf die Staging-Instanz des Vereins und dessen Abnahme (Schritt 8) liegen beim Verein. Entfernen geht wie bei den Demo-Webseiten (ADR-021): Vorschau, Papierkorb, Bilder erst nach Bestätigung; geänderte Inhalte bleiben stehen.

