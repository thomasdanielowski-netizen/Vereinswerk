# ADR-013: Mechanik des Einsteigermodus

| Feld | Wert |
|---|---|
| Status | **entschieden** (Spike S3, 28.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (Editor-Einstellungen, Admin), Benutzer-Meta `wir_mittendrin_mode` |

## Kontext

- PA 6 (Einsteiger- und Expertenmodus), PA 35 (Schutz vor Fehlbedienung).
- E5: Bedienkomfort und Fehlbedienungsschutz.
- **Q5 (Freigabe 2):** Der Einsteigermodus soll konsequent auf die tatsächlichen Bedürfnisse technisch unerfahrener Anwender ausgerichtet sein (inhaltliche Regeln siehe ADR-020).

## Entscheidung (Vorschlag)

- Modus pro Benutzer (Benutzer-Meta `wir_mittendrin_mode`), Standard „Einsteiger“; Administratoren können den Modus für Rollen fest vorgeben; ein Wechsel blendet nur ein oder aus und löscht nichts (Plan 11).
- Technik: **theme.json-Settings + Editor-Settings pro Benutzer**, **keine Entfernung von Block-Supports**:
  - eingeschränkte Freiwahl von Farben, Größen und Abständen (nur Palette und Presets) über theme.json-Settings und `block_editor_settings_all`
  - kuratierter Inserter über `allowed_block_types_all`
  - Pattern-Bibliothek im Vordergrund
- Seitenvorlagen setzen Abschnitte als `contentOnly`; im Expertenmodus per Klick entsperrbar (Plan 9).
- Expertenmodus zusätzlich: freie Abstände, Typografie im Detail, Werte pro Gerät, Layoutparameter, CSS-Klassen, individuelles CSS (nur `edit_css`/`unfiltered_html`, über den nativen Mechanismus der Global Styles), erweiterter Kopf-/Fußbereich, Animationsdetails.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Block-Supports serverseitig entfernen | nicht gewählt: Ziel ist, dass bestehende Werte (z. B. Abstände) beim Ausblenden der Regler weiter korrekt gerendert werden; das Ausblenden statt Entfernen ist Gegenstand des Spikes |

## Konsequenzen

**Positiv**
- Kein Datenverlust beim Moduswechsel; Inhalte aus dem Expertenmodus bleiben gültig.
- Nutzung nativer Filter statt eigener Editor-Logik.

**Negativ / Risiken**
- Ausgeblendete Regler können vorhandene Werte verdecken; Anwender sehen ggf. nicht, warum ein Element abweicht (Abmilderung über die Vererbungsanzeige, ADR-019).
- Pro-Benutzer-Editor-Settings müssen mit Caching und REST-Kontext harmonieren (im Spike zu prüfen).

## Offene Punkte und Validierung

- **Spike Phase 2:** Ausblenden der Einsteiger-Regler; bestehende Abstandswerte werden weiter korrekt gerendert (Plan 9). Ergebnis als Aktualisierung dieser ADR.
- Q5: Prüfung über „Einsteiger-Checkliste“ pro Bildschirm (Phase 4a) und Nutzertest-Messwerte (Runden 1–3).

## Ergebnis des Spikes S3 (Phase 2, 28.11.2026)

**Umsetzung:**
- `packages/kernel-php/src/Editor/UserMode.php`: Benutzer-Meta `wir_mittendrin_mode`, Standard „beginner“, änderbar über `/wp/v2/users/me`
- Umschalter im Editor-Menü (`src/editor/index.js`)

**Ergebnis: Der Ansatz trägt.**
- **Einschränkung nur im Editor:** Die Einschränkung wirkt **nur im Editor-Kontext** (`is_admin()` bzw. REST-Anfragen angemeldeter Nutzer) über den Filter `wp_theme_json_data_theme`: keine freien Farben, Schriftgrößen, Abstände oder Mindesthöhen. Block-Supports werden **nicht** entfernt.
  - PHPUnit: Das Frontend gibt gespeicherte Werte (z. B. `padding-top:77px`) unverändert aus.
- **Kein Datenverlust:**
  - E2E: Im Einsteigermodus fehlt der Padding-Regler, das gespeicherte Padding bleibt nach dem Speichern aber erhalten.
  - E2E: Im Expertenmodus ist der Regler wieder da.
- **Kuratierter Inserter:** Im Einsteigermodus über `allowed_block_types_all` (nur `core/edit-post`), mit Filter `wir_mittendrin_beginner_blocks`.
- **Moduswechsel:** Er erfolgt nur bei gespeichertem Beitrag (sonst Hinweis) und löscht nichts.

**Offene Punkte:**
- Feste Vorgaben je Rolle (Filter `wir_mittendrin_user_mode` ist vorbereitet) und Auswahl in der Verwaltung: Phase 4b.
- Die Liste der erlaubten Blöcke wird mit den Nutzertests geschärft (Q5).

## Verweise

- Plan Abschnitte 9, 11, 22 (Phase 2), 28 (Q5)
- Projektauftrag Abschnitte 6, 35; Ergänzung E5; Qualitätspunkt Q5
- Verwandt: ADR-019, ADR-020
