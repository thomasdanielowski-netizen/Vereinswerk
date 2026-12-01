# Nutzertest-Runde 3 – Abschlussrunde (Phase 8)

**Status: vorbereitet, nicht durchgeführt** (Phase 8, 30.11.2026). Es liegen keine Protokolle vor.

**Organisation:**

- Der Auftraggeber organisiert Testpersonen, Termine und Geräte (Freigabe 19).
- Claude bereitet Testinstallation und Unterlagen vor und wertet die Protokolle aus.
- Claude kann die Runde nicht selbst durchführen (BE-01).

## Zweck

Runde 3 ist die Abnahmerunde von Phase 8 (Entwicklungsplan §22, §23). Sie findet **nach** den Runden 1 und 2 statt und nach der Behebung ihrer Befunde. Geprüft werden **alle 22 Szenarien** (T-USER-01 bis T-USER-22) mit neuen Testpersonen, die an Runde 1 und 2 nicht teilgenommen haben.

**Ziele (Testkatalog §5):**

- Mindestens 80 % der Testpersonen lösen jedes Szenario ohne Hilfe.
- Die durchschnittliche SEQ (Bewertung der Schwierigkeit 1–7) liegt bei mindestens 5,5.
- Kein Szenario führt zu Datenverlust.

## Reihenfolge der Runden

| Runde | Szenarien | Unterlagen | Zeitpunkt |
|---|---|---|---|
| 1 | 01, 02, 03, 06, 08, 10, 11, 12, 13, 14, 15, 18, 19, 21 | [runde-1](../runde-1/README.md) | Phase 8, zuerst |
| 2 | 04, 05, 07, 09, 16, 17, 20, 22 | [runde-2](../runde-2/README.md) | Phase 8, mit oder direkt nach Runde 1 |
| 3 | alle 22 | diese Seite | nach Behebung der Befunde aus 1 und 2, mit der Version, die zur Abnahme vorgelegt wird |

Runde 1 und 2 können mit denselben Testpersonen am selben Termin stattfinden: zwei Sitzungen zu je etwa 60 Minuten.

## Startzustand

- Wie in Runde 1 (Szenarien 01–03, 06, 08, 10–15, 18, 19, 21) bzw. Runde 2 (04, 05, 07, 09, 16, 17, 20, 22).
- Paketversion: die zur Abnahme vorgelegte Version, voraussichtlich 0.11.0. Installation nach [docs/testinstallation](../../../testinstallation/README.md).

## Ablauf

1. Leitfaden: [docs/ux/testleitfaden.md](../../../ux/testleitfaden.md). Er regelt Einverständnis, lautes Denken, Eingreifen nur bei Abbruchzeit oder auf Bitte.
2. Je Testperson und Szenario ein [Protokollbogen](../protokoll-vorlage.md).
3. Soll-Schritte zum Vergleich: [referenzpfade.md](../referenzpfade.md).
4. Bildschirmaufzeichnung nur mit schriftlicher Einwilligung. Kein Name im Protokoll, nur ein Kürzel.

## Auswertung (nach den Tests ausfüllen)

| Szenario | Personen | ohne Hilfe | SEQ (Mittel) | Datenverlust | Befunde (Backlog) |
|---|---|---|---|---|---|
| 01 … 22 | | | | | |

## Protokolle

Ablage: `docs/tests/nutzertests/runde-3/protokolle/` (Kürzel statt Namen).
