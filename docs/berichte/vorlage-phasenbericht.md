# Phasenbericht Phase <n> – <Kurztitel>

> Vorlage gemäß Entwicklungsplan Abschnitt 27.3. Ablage als `docs/berichte/phase-<n>.md`, zusätzlich eine Zusammenfassung im Chat.

| Feld | Wert |
|---|---|
| Phase | <n> – <Name laut Plan Abschnitt 22> |
| Zeitraum | TT.MM.JJJJ – TT.MM.JJJJ |
| Branch | `<branch>` |
| Stand (Commit) | `<hash>` |
| Verfasst von | <Name/Rolle> |
| Freigabe für nächste Phase | ausstehend \| erteilt am TT.MM.JJJJ durch <Name> |

## Hinweis zur Kennzeichnung des Teststatus (verbindlich)

Jeder Test trägt **genau einen** der folgenden Status (Plan Abschnitt 20):

| Status | Pflichtangaben |
|---|---|
| `geplant` | – |
| `automatisiert – bestanden` / `automatisiert – fehlgeschlagen` | CI-Lauf (Link) bzw. Commit |
| `manuell – bestanden` / `manuell – fehlgeschlagen` | Person, Datum, Gerät/Browser/Hilfstechnik |
| `nicht durchgeführt` | Grund |

- Reale Nutzertests, Screenreader-Tests und Tests auf echten Mobilgeräten werden **nur** als bestanden markiert, wenn ein ausgefülltes Protokoll vorliegt (`docs/tests/nutzertests/` bzw. `docs/tests/manuell.md`). Claude kann diese Tests in der Entwicklungsumgebung nicht selbst durchführen.
- Tests mit emulierten Geräten (Playwright) heißen ausdrücklich „emuliert“.
- Geplante, aber nicht durchgeführte Tests werden nicht weggelassen, sondern mit `geplant` oder `nicht durchgeführt` (mit Grund) aufgeführt.

---

## 1. Umgesetzte Funktionen

| Backlog-ID | Funktion | Komponente | Status (`umgesetzt`, `abgenommen`, …) | Bemerkung |
|---|---|---|---|---|
| Axx.yy / Exx.yy | | | | |

## 2. Technische Entscheidungen

| ADR | Titel | Änderung in dieser Phase (neu, Status geändert, ersetzt) | Ergebnis (z. B. Spike) |
|---|---|---|---|
| ADR-nnn | | | |

## 3. Durchgeführte Tests

| Test-ID | Art (Unit/E2E/A11y/Visual/Perf/manuell/Nutzertest) | Umfang (Designs × Viewports × Browser) | Umgebung |
|---|---|---|---|
| T-… | | | |

## 4. Testergebnisse

| Test-ID | Status (siehe Hinweis oben) | Nachweis (CI-Link/Commit bzw. Person, Datum, Gerät/Browser/Hilfstechnik bzw. Grund) | Bemerkung |
|---|---|---|---|
| T-… | | | |

Zusammenfassung: <Anzahl> automatisiert bestanden · <Anzahl> automatisiert fehlgeschlagen · <Anzahl> manuell bestanden · <Anzahl> manuell fehlgeschlagen · <Anzahl> geplant · <Anzahl> nicht durchgeführt.

## 5. Gefundene und behobene Fehler

| Nr. | Beschreibung | Schwere | Ursache | Behebung (Commit) | Status |
|---|---|---|---|---|---|
| | | | | | |

## 6. Verbleibende Einschränkungen

| Einschränkung | Auswirkung | Backlog-ID | Geplante Lösung/Phase |
|---|---|---|---|
| | | | |

## 7. Offene Anforderungen

| Backlog-ID | Anforderung | Grund | Geplante Phase | Abstimmung nötig (ja/nein) |
|---|---|---|---|---|
| | | | | |

Hinweis: Eine Verschiebung von P2-Anforderungen nach 1.1 oder eine Änderung des Umfangs erfolgt nur mit Vermerk im Backlog (Datum, Begründung) und ausdrücklicher Zustimmung des Auftraggebers (Plan 22, 27.1).

## 8. Nächste Entwicklungsschritte

1.
2.
3.

## 9. Git-Commits

| Hash | Nachricht |
|---|---|
| `<hash>` | <Nachricht> |
