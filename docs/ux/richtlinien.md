# Gestaltungsrichtlinien der Verwaltung

Stand Phase 4a (28.11.2026) · Umsetzung: `packages/admin-ui` (Tokens in `src/tokens.scss`) · Entscheidung: ADR-026

## 1. Grundsätze

1. **Aufgaben statt Technik:**
   - Die Navigation folgt den drei Aufgaben „Inhalte pflegen“, „Webseite gestalten“ und „Webseite verwalten“ (ADR-020).
   - Jede Einstellung hat genau einen Ort.
2. **Standard zuerst:**
   - Jede Auswahl zeigt den empfohlenen Wert mit dem Abzeichen „Standard“ bzw. „Empfohlen“.
   - „Standard wiederherstellen“ ist überall möglich.
3. **Sehen statt lesen:**
   - Auswahl über Bildkacheln mit Mini-Vorschau, nicht über Zahlen.
   - Rechts steht eine Vorschau, die sofort reagiert.
4. **Nichts geht verloren:**
   - Entwurf vor Veröffentlichung.
   - „Rückgängig“ direkt nach Aktionen, Gestaltungsversionen für später.
   - Destruktive Aktionen immer mit Klartext-Rückfrage.
5. **Premium durch Ruhe:** viel Weißraum, klare Hierarchie, Karten mit leichtem Schatten, wenige Farben, ruhige Bewegung.

## 2. Typografie

| Stufe | Größe | Verwendung |
|---|---|---|
| `--vwa-text-3xl` | 32 px / 600 | Seitentitel (H1) |
| `--vwa-text-2xl` | 26 px | Titel im Assistenten |
| `--vwa-text-xl` | 20 px / 600 | Kacheltitel, Abschnittstitel |
| `--vwa-text-lg` | 16 px / 600 | Kartentitel (H2), Beschreibung unter dem Seitentitel |
| `--vwa-text-md` | 14 px | Fließtext (wie wp-admin) |
| `--vwa-text-sm` | 13 px | Hinweise, Metadaten |

- **Schrift:** Systemschrift wie wp-admin, Zeilenhöhe 1,55.
- **Länge:** Beschreibungen höchstens zwei Zeilen (≈ 62 Zeichen je Zeile).

## 3. Farben

| Token | Wert | Verwendung | Kontrast |
|---|---|---|---|
| `--vwa-accent` | Admin-Farbschema (Standard `#3858e9`) | Primäraktionen, Auswahl, Fokus | ≥ 4,5 : 1 auf Weiß |
| `--vwa-ink` | `#1e1e1e` | Text | 16 : 1 |
| `--vwa-muted` | `#50575e` | Nebeninformationen | 7,6 : 1 |
| `--vwa-canvas` | `#f4f5f7` | Seitenhintergrund | – |
| `--vwa-surface` | `#fff` | Karten | – |
| `--vwa-good` / `--vwa-warn` / `--vwa-bad` | `#007017` / `#8a5a00` / `#cc1818` | Status (immer mit Text oder Symbol, nie nur Farbe) | ≥ 4,5 : 1 |
| Entwurf | `#fff8e5` + `#dba617` | Entwurfsband, Abzeichen „Entwurf“ | Text `#1e1e1e` |

Das Admin-Farbschema der Benutzerin oder des Benutzers bleibt erhalten (`--wp-admin-theme-color`).

## 4. Abstände, Formen, Schatten

- **Abstände:** 4er-Raster (`--vwa-space-1` … `-7`: 4, 8, 12, 16, 24, 32, 48 px). Karten haben 24 px Innenabstand, zwischen Karten liegen 24 px.
- **Radien:** 6 px (Felder, kleine Elemente), 10 px (Kacheln), 16 px (Karten).
- **Schatten:** `--vwa-shadow` für Karten; `--vwa-shadow-lg` nur für schwebende Elemente (Suche, Meldungen) und beim Überfahren von Kacheln.
- **Bedienelemente:** mindestens 44 × 44 px (Kacheln, Schalter) bzw. 32 px (Symbol-Schaltflächen in Listen, WCAG 2.5.8 erfüllt).

## 5. Zustände

| Zustand | Darstellung |
|---|---|
| Ausgewählt | 2-px-Rahmen in der Akzentfarbe |
| Fokus | 2–3-px-Umriss in der Akzentfarbe mit Abstand; immer sichtbar (`:focus-visible`) |
| Deaktiviert | Schaltfläche bleibt fokussierbar (`accessibleWhenDisabled`), damit Screenreader den Grund finden |
| Entwurf | gelbes Statusband „Du siehst einen unveröffentlichten Entwurf (n Änderungen)“, Kopfzeile „Entwurf: n“ |
| Global / Individuell | graues Abzeichen „Global“, gelbes Abzeichen „Individuell“ + „Globale Einstellung verwenden“ |
| Leer | Illustration, ein Satz Erklärung, genau eine nächste Aktion |

## 6. Aktionslogik (Plan §10.1, Baustein `ActionBar`)

| Aktion | Darstellung | Regel |
|---|---|---|
| Veröffentlichen | primär, Häkchen | nur aktiv bei Änderungen |
| Entwurf speichern | sekundär | Entwürfe speichern sich zusätzlich automatisch |
| Vorschau | sekundär, Auge | öffnet die sichere Vorschau |
| Änderungen verwerfen | Textlink | nur sichtbar bei Änderungen |
| Zurücksetzen / Löschen | rot, rechts, räumlich getrennt | immer mit Rückfrage `ConfirmDialog`: Folgen in Klartext, Hinweis auf Sicherung bzw. Rückgängig |

## 7. Meldungen

- **Kurze Rückmeldung nach Aktionen:** Baustein `Notices`, unten mittig, über eine `aria-live`-Region angekündigt.
- **Aktion „Rückgängig“:** Meldungen damit bleiben stehen, bis sie geschlossen werden; reine Hinweise verschwinden nach 8 s.
- **Fehler:** stehen am Feld, in ganzen Sätzen, mit Lösungsweg („Die IBAN hat einen Tippfehler. Prüfe die letzten Ziffern.“).
- **Fremde Hinweise:** Hinweise anderer Plugins landen im Hinweisbereich der Übersicht, nicht über der App.

## 8. Bewegung

- **Dauer:** 160 ms, Kurve `cubic-bezier(0.2, 0, 0, 1)`; nur Farbe, Schatten und leichte Hebung (2 px).
- **Weniger Bewegung:** Bei `prefers-reduced-motion: reduce` sind alle Dauern 0.

## 9. Tonalität

- **Anrede:** Du-Form, freundlich, kurz, aktiv („Lege ein Projekt an“ statt „Es kann ein Projekt angelegt werden“).
- **Keine Fachbegriffe im Einsteigermodus:**
  - „Kopfbereich“ statt „Header“, „Abschnitt“ statt „Block“, „Bildbeschreibung“ statt „Alt-Text“
  - keine Einheiten wie px oder rem
- **Folgen benennen:** „Deine Inhalte bleiben unverändert.“, „Das alte Logo bleibt in der Mediathek.“
- **Hilfe auf jeder Einstellungsseite:** Hilfeblock mit den fünf Fragen aus Anforderung 39:
  - Was kann ich hier einstellen?
  - Was bewirkt eine Änderung?
  - Was wird empfohlen?
  - Wo sehe ich die Änderung?
  - Wie mache ich sie rückgängig?

## 10. Einsteiger- und Expertenmodus

- **Einsteiger:**
  - höchstens 5–7 sichtbare Einstellungen je Bereich, Auswahl über Kacheln
  - Weiteres unter „Erweitert“ (zugeklappt) oder „Weitere Varianten zeigen“
- **Experte:** zusätzlich Einzelfarben mit Kontrastampel, Zahlenwerte mit Einheit, erweiterte Slideshow-Optionen, Links in den Website-Editor.
- **Wechsel:** Der Moduswechsel ändert nie gespeicherte Werte und meldet das ausdrücklich (ADR-013).
