# ADR-035: Barrierefreiheits-Werkzeugleiste für Besucher

| Feld | Wert |
|---|---|
| Status | **angenommen** (Freigabe 16 vom 29.11.2026; vorgeschlagen in Teilphase 7b-1) |
| Datum | 29.11.2026 |
| Betrifft | Theme `inc/Accessibility/Toolbar.php` (neu), `assets/css/toolbar*.css`, `src/toolbar/`, `inc/Design/Layout.php` (Einhängestellen), `assets/css/base.css` (Schriftstufe, `prefers-contrast`, `forced-colors`), `src/admin/screens/` (Bereich), `packages/admin-ui` (`DevicePreview`, `PageSelect`), `inc/Admin/Cockpit.php`, `src/editor/checks.js`; Plugin `src/Modules/LanguageVersions.php` (neu), `src-js/blocks/slider/view.js` |
| Bezug | Ergänzung W (Backlog W01–W13), A29, A29.29, A29.30, A41.11, ADR-001, ADR-013, ADR-021; Konzept `docs/konzepte/werkzeugleiste.md`; Teil-Freigabe 15 |

## Kontext

- Besucher sollen die Darstellung anpassen können (Schrift, Kontrast, Abstände, Links, Bewegung, Leseführung, Vorlesen, Einfache und Leichte Sprache), in allen vier Designs, ohne fremde Dienste und ohne Overlay (Ergänzung W).
- A29.29 verbietet Overlays als Ersatz für Barrierefreiheit; die Webseite muss ohne Leiste barrierefrei bleiben.
- Das Theme hat bereits Website-Einstellungen für Schriftgröße, Zeilenabstand, Linkunterstreichung und Animationen („Webseite gestalten › Barrierefreiheit“); doppelte Einstellungen sind zu vermeiden (W11.10).
- Teil-Freigabe 15: Leiste standardmäßig aus; Vorlesen nur mit lokalen Stimmen, Online-Stimmen nur nach Wahl des Administrators und Rückfrage.

## Entscheidung

1. **Aufteilung:** Die Leiste mit allen Darstellungsfunktionen, das Vorlesen, der Einstellungsbereich und die Assistenten-Hinweise liegen im **Theme**. Die **Sprachfassungen** (Seiten-Meta, Editor-Feld, Rückverweis, Mehrsprachigkeit) liegen im **Plugin** und erreichen das Theme über den Filter `wir_mittendrin_language_versions`. Ohne Plugin entfällt nur der Sprachbereich.
2. **Ein Einstellungsabschnitt `toolbar`** in der Kernel-Registry (Entwurf, Sicherung, Export, Suche inklusive). Die Website-Einstellungen unter „Barrierefreiheit“ bleiben der Standard; die Leiste speichert keinen davon, sondern rechnet auf ihn auf (Schriftstufe × `type_scale`).
3. **Zustand des Besuchers nur im Browser:** als Attribute an `<html>` (`data-vw-text`, `data-vw-contrast`, …), gesetzt vor dem ersten Zeichnen durch ein Inline-Skript ≤ 1 KB. Speicher: `sessionStorage` nach einer Wahl, `localStorage` nur nach dem Häkchen „auf diesem Gerät merken“; kein Cookie, keine Übertragung.
4. **Kontrastmodi über Tokens:** Die 22 gemeinsamen Farb-Slugs werden je Modus unter `:root[data-vw-contrast]` überschrieben; eine Palette je Modus für alle Designs. Keine Invertierung, Medien unverändert, Titelbilder mit deckender Fläche hinter Text.
5. **Schriftstufen über rem:** `:root { font-size: calc(var(--vw-type-base) * var(--vw-text-step)) }`; ab 150 % zeigt die Navigation den Menü-Button.
6. **Vorlesen mit der Web Speech API**, nur Stimmen mit `localService === true` in der Seitensprache; Online-Stimmen nur bei `speech_online` und nach Rückfrage; eine Äußerung je Absatz; Ende bei `pagehide`; nie automatisch.
7. **Bedienmuster Aufklappen (Disclosure)** statt modalem Dialog für alle Varianten; Escape schließt und gibt den Fokus zurück; Beschriftung nie nur als Symbol.
8. **Laden bei Bedarf:** aus = nichts; an = Grund-CSS ≤ 4 KB und Grund-JS ≤ 6 KB (gzip); Kontrast-CSS, Vorlesen und Leseführung erst bei Nutzung.
9. **Systemeinstellungen** `prefers-contrast` und `forced-colors` werden im Basis-CSS berücksichtigt – auch ohne Leiste.

## Betrachtete Alternativen

- **Fertiges Barrierefreiheits-Plugin oder Overlay-Skript:** widerspricht A29.29 und W01.04–W01.07 (fremde Dienste, Überlagerung statt sauberer Gestaltung).
- **Leiste komplett im Plugin:** Die Darstellung hängt an Kopfbereich, Tokens und Designs des Themes; im Plugin müsste das Plugin Theme-Interna kennen. Verworfen, außer für die inhaltsbezogenen Sprachfassungen.
- **Farbinvertierung per `filter`:** verfälscht Fotos und Logos, liefert keine geprüften Kontraste. Verworfen (W05.06/07).
- **Speicherung im Benutzerprofil oder per Cookie:** würde Server, Anmeldung bzw. Cookie-Hinweis nötig machen und Seiten-Caches stören. Verworfen.
- **Eigene Sprachausgabe oder Cloud-Dienst:** fremde Dienste und Kosten. Verworfen.
- **Modaler Dialog als Bedienfeld:** fängt den Fokus, obwohl Besucher die Wirkung auf der Seite sofort sehen und dort weiterlesen wollen. Für die Fläche von unten auf Smartphones bleibt ein „Schließen“ zusätzlich.

## Konsequenzen

- Neuer Bereich in „Webseite gestalten“, ein Registry-Abschnitt, ein kleines Plugin-Modul, eine Ergänzung im Slider.
- Basis-CSS bekommt Regeln für `prefers-contrast` und `forced-colors`; die Schriftgröße wird auf eine gemeinsame Regel umgestellt (Website-Standard × Besucherstufe).
- Px-Werte im Kopfbereich (Logo, Tradition) werden auf rem umgestellt; das ändert Referenzbilder der visuellen Tests nicht, solange die Werte gleich bleiben.
- Das Vorlesen hängt von den Stimmen des Browsers ab; das muss in Hilfe, Cockpit und Handbüchern stehen.

## Offene Punkte und Validierung

- Freigabe 16 (29.11.2026): Empfehlungen übernommen – Varianten und Paletten wie im Entwurf, Gelb-Modus standardmäßig angeboten, Menü-Button ab 150 % und bei Umbruch der Navigation (OE-11), Logo für dunkle Flächen in dunklen Modi, Smartphone-Standard „Eintrag im Menü“, neue Vorlage „Seite in Einfacher Sprache“.
- Validierung in 7b-2 mit den Tests T-*-TOOLBAR*; Stimmen je Browser, Screenreader und Zoom 400 % in Phase 8.

## Verweise

- Konzept: `docs/konzepte/werkzeugleiste.md`
- Entwürfe: `prototypes/werkzeugleiste/`, `prototypes/admin/` (Bereich „Barrierefreiheits-Werkzeugleiste“)
- Wortlaut der Ergänzung: `docs/projekt/ergaenzungen-freigaben.md`, Abschnitt „Ergänzung W“
