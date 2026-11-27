# ADR-013: Mechanik des Einsteigermodus

| Feld | Wert |
|---|---|
| Status | **Spike in Phase 2 ausstehend** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (Editor-Einstellungen, Admin), Benutzer-Meta `vereinswerk_mode` |

## Kontext

- PA 6 (Einsteiger- und Expertenmodus), PA 35 (Schutz vor Fehlbedienung).
- E5: Bedienkomfort und Fehlbedienungsschutz.
- **Q5 (Freigabe 2):** Der Einsteigermodus soll konsequent auf die tatsächlichen Bedürfnisse technisch unerfahrener Anwender ausgerichtet sein (inhaltliche Regeln siehe ADR-020).

## Entscheidung (Vorschlag)

- Modus pro Benutzer (Benutzer-Meta `vereinswerk_mode`), Standard „Einsteiger“; Administratoren können den Modus für Rollen fest vorgeben; ein Wechsel blendet nur ein oder aus und löscht nichts (Plan 11).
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

## Verweise

- Plan Abschnitte 9, 11, 22 (Phase 2), 28 (Q5)
- Projektauftrag Abschnitte 6, 35; Ergänzung E5; Qualitätspunkt Q5
- Verwandt: ADR-019, ADR-020
