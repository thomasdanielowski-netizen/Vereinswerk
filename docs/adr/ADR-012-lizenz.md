# ADR-012: Lizenzierung (GPL-2.0-or-later für Code) und Lizenzregister

| Feld | Wert |
|---|---|
| Status | **entschieden** – GPL-2.0-or-later endgültig (Freigabe 14, 29.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam (bestätigt in E10) |
| Betrifft | gesamtes Repository, Installationspakete |

## Kontext

- PA 45: Das Lizenzmodell muss vor der Veröffentlichung festgelegt und auf WordPress- und Drittanbieter-Kompatibilität geprüft werden; GPL-kompatible Lizenzierung bevorzugt; Dokumentation der Abhängigkeiten und Lizenzen.
- E10 bestätigt GPL-2.0-or-later als **vorläufige** Lizenzierung des Codes und verlangt die Dokumentation der Lizenzen aller Abhängigkeiten, Schriften, Icons und Demomedien.

## Entscheidung

- **Code:** GPL-2.0-or-later (vorläufig), `LICENSE` im Repository-Wurzelverzeichnis.
- **Schriften:** OFL (ADR-010).
- **Demomedien:** CC0 oder selbst erstellt (ADR-011).
- **Lizenzregister** `docs/projekt/lizenzen.md` für alle Abhängigkeiten, Schriften, Icons und Medien, mit Spalten Bestandteil, Version, Lizenz, GPL-kompatibel, Quelle/Nachweis, Status.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Nicht GPL-kompatible bzw. proprietäre Lizenz | nicht gewählt: PA 45 bevorzugt GPL-Kompatibilität; keine abweichenden rechtlichen oder geschäftlichen Anforderungen festgelegt |

## Konsequenzen

**Positiv**
- Vereinbar mit WordPress und dem üblichen Plugin-/Theme-Ökosystem.

**Negativ / Risiken**
- Jede gebündelte Abhängigkeit muss GPL-kompatibel sein; Abhängigkeiten, die nur mit GPL-3.0 kompatibel sind (z. B. Apache-2.0), erfordern eine Bewertung, wenn sie ausgeliefert werden.
- Die Festlegung ist vorläufig; eine Änderung vor dem Release bleibt möglich.

## Offene Punkte und Validierung

- Endgültige Lizenzentscheidung vor der Veröffentlichung (PA 45) – offen.
- Phase 3: Lizenzregister für Schriften und Icons; Phase 9: Lizenzübersicht vollständig.
- Lizenzen der Icon-Quelle: offen (Icon-Set noch nicht gewählt).

## Verweise

- Plan Abschnitte 0, 5, 22 (Phase 3, 9), 24
- Projektauftrag Abschnitt 45; Ergänzung E10
- `docs/projekt/lizenzen.md`
- Verwandt: ADR-008, ADR-010, ADR-011
