# ADR-034: Inhaltsmodule – Start, Rechte, Darstellung über Abfrage-Loop und dynamische Blöcke, Beispieldaten

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 13, 29.11.2026; Abweichungen vom Plan 6a angenommen) |
| Datum | 29.11.2026 |
| Betrifft | Plugin `src/Modules/*`, `src/Demo/ModuleSamples.php`, Blöcke `details`, `progress`, `event-calendar`, `query-filter`; Theme `templates/*-vw_*.html`, `patterns/abschnitt-*`, `seite-*`, `inhalt-*`, `hidden-*` (Generator `tools/patterns/gen_modules.py`), `inc/Admin/Cockpit.php`, `inc/Editor/PatternLibrary.php` |
| Bezug | ADR-001, ADR-007, ADR-021, ADR-029, ADR-031, ADR-033; A03.29–37, A18, A20, A21, A22, A34, A07.22/25/26, A08.06/07/16/17, A09.07–10/13/14/18, A10.17–23/28, A12.08–12, Q3.06; Freigabe 12 |

## Kontext

- Phase 6 verlangt Förderprojekte, Veranstaltungen, Personen und Partner als strukturierte, einzeln abschaltbare Inhalte (Plan §6.2, §7), die in vielen Darstellungen erscheinen (Karten, Liste, Karussell, hervorgehoben, Kalender, Logoraster) und mit jedem Design funktionieren.
- Die Darstellungen sollen Redakteure ohne Programmierkenntnisse anpassen können; neue Einträge erscheinen ohne Zutun (A18.32).
- Inhalte dürfen beim Abschalten eines Moduls, beim Deaktivieren des Plugins oder beim Theme-Wechsel nicht verloren gehen (A03.37, Plan §22).
- Kontaktdaten von Personen sind besonders schutzwürdig (A21.21, Plan §14).

## Entscheidung

1. **Modulklassen mit Schnittstelle.** Jedes Modul ist eine Klasse (`ModuleInterface`: `boot()`, `blocks()`, `post_types()`), registriert in `ModuleRegistry::definitions()`. Ein ausgeschaltetes Modul registriert weder Inhaltstyp noch Taxonomie, Metadaten, Hooks oder Blöcke; seine Blöcke werden nach dem Registrieren wieder abgemeldet. Die Daten bleiben in der Datenbank. Permalinks werden neu geschrieben, wenn sich die eingeschalteten Module ändern.
2. **Eigene Rechte wie bei Beiträgen.** Jeder Inhaltstyp hat eigene Rechte (`capability_type` je Typ, `map_meta_cap`). Administrator und Redakteur dürfen alles, Autoren eigene Einträge inklusive Veröffentlichen, Mitarbeiter eigene Entwürfe. Rechte werden beim Aktivieren und bei neuer Version verteilt und nur bei der ausdrücklich gewählten Deinstallation entfernt. Metadaten sind typisiert, bereinigt und nur mit `edit_post` schreibbar.
3. **Darstellung über den Core-Block „Abfrage-Loop“** statt eigener Listen-Blöcke: Übersichten, Karten, Listen und Karussells (Slider aus 5a mit innerem Abfrage-Loop) sind Vorlagen aus Core-Blöcken. Zusatzschlüssel im Attribut `query` (`wmScope` kommende/vergangene Termine aus der Termin-Tabelle, `wmFeatured`, `wmStatus`, `wmGroup`, `wmRelated`) wertet der Filter `query_loop_block_query_vars` aus. **Abweichung von Plan §12:** `event-list` entfällt (Abfrage-Loop mit `wmScope`, eine Karte je Veranstaltung mit ihrem nächsten Termin), `event-ics` entfällt als eigener Block (Angabe „Kalender“ im Block „Angaben“).
4. **Ein Block „Angaben“** (`wir-mittendrin/details`, dynamisch) zeigt die Felder eines Eintrags – auf der Detailseite als beschriftete Liste, in Karten als Zeile. Leere Angaben entfallen. Dazu dynamisch: `progress` (nur mit echtem Ziel), `event-calendar` (Monatsraster ohne JavaScript, Freigabe 12), `query-filter` (GET-Formular im Abfrage-Loop, ohne JavaScript).
5. **Kontaktdaten nur mit Freigabe** – in der Ausgabe, in der öffentlichen REST-API (ohne `edit_post` werden E-Mail und Telefon entfernt, freigegebene Werte bleiben), im Feed; E-Mail-Adressen verschleiert. Personen ohne „eigene Seite“ haben keine öffentliche Detailseite (404, nicht in der Sitemap).
6. **Templates:** Das Theme bringt `single-`/`archive-`/`taxonomy-vw_*` mit versteckten Vorlagen; das Plugin registriert schlichte Fallback-Templates (`register_block_template`) für jedes andere Block-Theme. Theme-Templates gleichen Namens haben Vorrang.
7. **Statische Boxen werden modulgebunden:** In ganzen Seiten (Assistent, Schnellstart, Bibliothek) ersetzt `PatternLibrary::bound_to_module()` die Projekt-, Veranstaltungs-, Personen- und Partnerbox aus Phase 5 durch den automatisch gefüllten Abschnitt, wenn das Modul eingeschaltet ist.
8. **Beispieldaten** (Freigabe 12): `Demo\ModuleSamples` legt 3 Projekte, 4 Veranstaltungen, 6 Personen und 6 Partner mit selbst erstellten Bildern an, in der Sprache der Webseite. Alles trägt `_wir_mittendrin_demo = modules-v1` und einen Fingerabdruck (Titel, Texte, Status, Reihenfolge, Bild, Metadaten, Begriffe). „Entfernen“ löscht nur unveränderte Einträge und ihre Beispielbilder; geänderte bleiben und werden genannt (ADR-021).
9. **URL-Teile in der Sprache der Webseite** (`Content::slug()`), nicht in der Sprache der angemeldeten Person – sonst wären Permalinks je nach Verwaltungssprache verschieden.
10. **Reihenfolge** von Personen und Partnern über „Seiten-Attribute › Reihenfolge“ und die Zeilenaktionen „Nach oben/Nach unten“ in der Liste (Tastatur, ohne JavaScript). **Abweichung vom Plan 6a:** kein Ziehen in der Liste.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Je Darstellung ein eigener dynamischer Block (`project-list`, `event-list` …) | verworfen: viele Blöcke mit eigenen Einstellungen; Core-Abfrage-Loop ist bekannt, in jedem Design gestaltet und im Editor bearbeitbar |
| Block-Bindings (`core/post-meta`) für jede Angabe | verworfen für Termine und Kontaktdaten: Datum/Uhrzeit, Wiederholung und Freigabe brauchen Logik; für einfache Texte bleibt die Möglichkeit offen |
| Kontaktdaten in eigener, nicht öffentlicher Tabelle | verworfen: Metadaten mit Rechteprüfung und REST-Filter genügen; die Freigabe bleibt am Eintrag sichtbar |
| Beispieldaten als WXR-Import | verworfen: Bilder, Termine relativ zu heute und Fingerabdrücke brauchen ohnehin Code; Demo-Import für ganze Designs folgt in Phase 7 |

## Konsequenzen

- Positiv: Darstellungen sind Vorlagen und damit in der Bibliothek, im Seitenaufbau und in allen Designs nutzbar; ohne Plugin oder Modul sind sie gesperrt (Metadatum `module`). Inhalte überstehen Abschalten, Deaktivieren und Theme-Wechsel (PHPUnit `ModulesTest`).
- Negativ: Ein Abfrage-Loop mit `wmScope` zeigt im Editor die Einträge nach Datum, nicht nach Termin (die Ausgabe auf der Webseite stimmt). Kein Ziehen zum Sortieren.
- Tests: PHPUnit `RecurrenceTest`, `EventsTest`, `ModulesTest`, `ContentModulesTest`, `ThemeModulesTest` (Abdeckung der Modul-Logik ≥ 80 %, gemessen in der CI), Vitest `recurrence.test.js`, E2E `module.spec.js`, visuell `modules.visual.js`.
