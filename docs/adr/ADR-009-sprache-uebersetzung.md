# ADR-009: Englische Quellstrings mit vollständiger deutscher Übersetzung in Du-Form

| Feld | Wert |
|---|---|
| Status | **bestätigt** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam (bestätigt in E10) |
| Betrifft | Theme, Plugin, Hilfe und Dokumentation |

## Kontext

- Zielgruppe sind überwiegend technisch unerfahrene, deutschsprachige Vereinsmitglieder (PA 1).
- E10 bestätigt „die englische Sprache der Quellstrings mit vollständiger deutscher Übersetzung in Du-Form“.

## Entscheidung

- Quellstrings auf Englisch (WordPress-i18n-Funktionen, Textdomains für Theme und Plugin).
- Vollständige Übersetzung `de_DE` in **Du-Form**; Fachbegriffe nur als Zusatz, z. B. „Kopfbereich (Header)“ (Plan 11).
- `de_DE_formal` ist P3 (Erweiterung außerhalb des Auftrags).
- i18n-Werkzeuge in `tools/` (Plan 5).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Deutsche Quellstrings | nicht gewählt; Begründung im Plan nicht ausgeführt (offen). Englische Quellstrings entsprechen der WordPress-Konvention |
| Sie-Form als Standard | nicht gewählt; Du-Form vom Auftraggeber bestätigt; Sie-Form als `de_DE_formal` in P3 |

## Konsequenzen

**Positiv**
- Übersetzbarkeit in weitere Sprachen ohne Codeänderung.
- Einheitliche, zugängliche Tonalität für die Zielgruppe.

**Negativ / Risiken**
- Die deutsche Übersetzung muss mit jeder neuen Zeichenkette vollständig gepflegt werden (Definition of Done).

## Offene Punkte und Validierung

- CI-Prüfung auf vollständige Übersetzung: im Plan nicht festgelegt (offen).

## Verweise

- Plan Abschnitte 0, 5, 11, 22 (P3)
- Projektauftrag Abschnitt 1; Ergänzung E10
