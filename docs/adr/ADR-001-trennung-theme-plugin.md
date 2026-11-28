# ADR-001: Trennung von Theme und Plugin

| Feld | Wert |
|---|---|
| Status | **bestätigt** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam (bestätigt mit Freigabe 1) |
| Betrifft | Theme `wir-mittendrin`, Plugin `wir-mittendrin-core` |

## Kontext

- Der Projektauftrag (PA 3) verlangt eine konsequente Trennung von Darstellung und Funktionalität. Das Theme muss ohne Begleitplugin als vollwertiges Theme nutzbar sein; bei einem Theme-Wechsel dürfen keine Inhalte verloren gehen. Plugin-abhängige Funktionen müssen gekennzeichnet sein.
- PA 41 (Erweiterbarkeit) und E9 (Tests für Plugin-Deaktivierung/-Reaktivierung und Theme-Wechsel zu einem Fremd-Theme und zurück) setzen dieselbe Trennung voraus.
- Freigabe 1 bestätigt ausdrücklich „die Trennung von Theme und Begleitplugin“ und „die gemeinsame Komponentenbibliothek für alle vier Designs“.
- Wegen des eigenen Vertriebs (ADR-004) liegt ein schlanker Verwaltungsbereich im Theme, das Plugin ergänzt die Inhaltsmodule (Plan Abschnitt 0).

## Entscheidung

Es gelten die Kernprinzipien aus Plan Abschnitt 4:

1. **Trennung von Darstellung und Funktion:** Alles, was Inhalte speichert oder bei einem Theme-Wechsel erhalten bleiben muss, liegt im Plugin. Das Theme gestaltet ausschließlich über Core-Blöcke, Block-Styles und Section Styles.
2. **Graceful Degradation:** Ohne Plugin funktionieren alle Templates und Core-Patterns vollständig. Patterns mit Plugin-Blöcken werden nur bei aktivem Plugin registriert und erscheinen sonst im Admin als „Benötigt Wir-mittendrin Core“. Ohne Theme bleiben die Plugin-Blöcke funktionsfähig und bringen ein neutrales Basis-Styling mit.
3. **Eine Komponentenbibliothek für alle Designs:** Designs unterscheiden sich nur über Tokens, Style Variations, Section- und Block-Styles, Template-Part-Varianten und kleines, über Design-Klassen abgegrenztes CSS. Keine getrennten Templates pro Design.
4. **Einstellungs-Registry als einzige Quelle** (Schlüssel, Typ/JSON-Schema, Standard, Bereich, Einsteiger/Experte, Label, Hilfetext, Suchbegriffe, Capability); daraus entstehen REST-Schema, Validierung, Admin-Oberfläche, Suche, Reset, Import/Export und Hilfe-Index.
5. **Frontend:** Interactivity API, natives `<dialog>`, CSS Scroll Snap, IntersectionObserver; Assets pro Block nur bei Verwendung (Details ADR-008).
6. **Admin:** React mit `@wordpress/components`, `@wordpress/data`, `@wordpress/dataviews`; kein eigenes UI-Framework.
7. **Namespaces:** PHP `WirMittendrin\Theme\…` / `WirMittendrin\Core\…` (PSR-4), Blöcke `wir-mittendrin/…`, Optionen/Meta/Hooks mit Präfix `wir_mittendrin_`, Inhaltstypen `vw_…`.
8. **Gemeinsamer Kern:** Vereinsdaten in der Option `wir_mittendrin_organization`, registriert von Theme und Plugin über dieselbe versionsgeführte Klasse (neuere Version gewinnt), nutzbar über die Block-Bindings-Quelle `wir-mittendrin/organization`.

Ergänzend (Plan 6.1/6.2): Das Theme stellt die Admin-Shell „Wir-mittendrin“ als einziges Top-Level-Menü; das Plugin hängt sich über den Filter `wir_mittendrin_admin_sections` und eine JS-Slot-Registry ein. Ohne Theme registriert das Plugin ein eigenes Top-Level-Menü nur für seine Module. Plugin-Module sind einzeln aktivierbar; deaktivierte Module laden weder Code noch Assets, ihre Daten bleiben erhalten.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Alles im Theme (Inhaltstypen, Blöcke, Formulare) | verworfen: widerspricht PA 3, Inhalte und Funktionen gingen bei einem Theme-Wechsel verloren |
| Getrennte Templates je Design | verworfen (Prinzip 3): würde die gemeinsame Komponentenbibliothek und den Designwechsel ohne Strukturverlust (ADR-005) verhindern |
| Gesamte Admin-Oberfläche nur im Plugin | nicht gewählt: Wegen des eigenen Vertriebs liegt der schlanke Verwaltungsbereich im Theme (Plan Abschnitt 0); das Plugin bringt nur ohne Wir-mittendrin-Theme ein eigenes Menü mit |

## Konsequenzen

**Positiv**
- Inhalte, Vereinsdaten und Modul-Daten überstehen Theme-Wechsel und Plugin-Deaktivierung.
- Plugin ist mit jedem Block-Theme nutzbar; Theme ist ohne Plugin vollwertig.
- Ein fünftes Design entsteht ohne Systemumbau (Plan 8.1).

**Negativ / Risiken**
- Zwei getrennt versionierte Pakete brauchen eine Kompatibilitätsprüfung (Integrations-API-Version, ADR-018).
- Die gemeinsame Organisationsklasse in beiden Paketen erfordert sorgfältige Versionierung („neuere Version gewinnt“).
- Bedingte Pattern-Registrierung und Hinweise „Benötigt Wir-mittendrin Core“ erhöhen den Testumfang (Matrix mit/ohne Plugin).
- Geräte-Sichtbarkeit und responsive Werte als Block-Erweiterung nur, sofern Core das nicht leistet – hängt von Spike-Ergebnissen ab.

## Offene Punkte und Validierung

- Phase 2, Abnahmekriterium: Theme ohne Plugin aktivierbar und fehlerfrei; Theme Check ohne Fehler.
- Spike Phase 2: Core-Verfügbarkeit von Block-Sichtbarkeit und responsiven Werten (Plan 4, Fußnote; Verifikation auch in `docs/projekt/core-funktionen.md`, Phase 1b).
- Pflicht-Tests (Plan 8.2, 20): Plugin deaktivieren und reaktivieren, Theme-Wechsel zu Twenty Twenty-Five und zurück, Vergleich von Inhalten, Meta, Optionen und Template Parts. Test-IDs: im Testkatalog noch zu vergeben (offen).

## Verweise

- Plan Abschnitte 0, 3, 4, 6.1, 6.2, 8.1, 8.2, 20
- Projektauftrag Abschnitte 3, 41; Ergänzung E9
- Verwandt: ADR-004, ADR-005, ADR-008, ADR-018
