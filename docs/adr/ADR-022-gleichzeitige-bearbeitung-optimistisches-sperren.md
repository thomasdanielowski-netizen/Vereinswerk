# ADR-022: Gleichzeitige Bearbeitung ohne stilles Überschreiben (optimistisches Sperren)

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Einstellungs-Registry und REST-API `vereinswerk/v1`, Design-Manager, Assistenten |

## Kontext

- PA 34 (Rollen und redaktionelle Pflege, mehrere Bearbeitende), PA 35 (Schutz vor Fehlbedienung).
- **Q3 (Freigabe 2):** Bei gleichzeitiger Bearbeitung durch mehrere Benutzer müssen Konflikte und unbeabsichtigtes Überschreiben möglichst verhindert werden.

## Entscheidung (Vorschlag)

- **Inhalte:** native Beitragssperre („wird gerade von … bearbeitet“) und gegebenenfalls die Echtzeit-Zusammenarbeit aus WP 7.0 (in Phase 1b zu verifizieren). Formular-, Projekt- und Termin-Meta laufen über den Beitrags-Lock.
- **Vereinswerk-Einstellungen, Designs und Assistenten: optimistisches Sperren.** Jede Schreib-API verlangt die gelesene `revision`/ETag (`If-Match`). Bei Abweichung antwortet sie mit **HTTP 409** und einer verständlichen Meldung („Anna hat diese Einstellungen vor 2 Minuten geändert – Änderungen ansehen / zusammenführen“).
- Zusätzlich **weiche Sperre** per Heartbeat-API mit Anzeige, wer einen Bereich gerade geöffnet hat.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| „Letzter Schreiber gewinnt“ ohne Prüfung | verworfen (Q3): stilles Überschreiben |
| Nur harte Sperre per Heartbeat | nicht gewählt: Heartbeat ist nur ergänzende, weiche Sperre; maßgeblich ist die serverseitige Revisionsprüfung |

## Konsequenzen

**Positiv**
- Kein stilles Überschreiben; verständliche Konfliktmeldung mit Zusammenführung.
- Serverseitige Durchsetzung unabhängig von der Oberfläche.

**Negativ / Risiken**
- Jede Schreib-API und jeder Client muss Revisionen/ETags korrekt führen.
- Zusammenführungsdialoge erhöhen UI-Aufwand; Überschneidung mit Q1-Zusammenführung (ADR-005) – gemeinsame Komponente sinnvoll (offen).

## Offene Punkte und Validierung

- Phase 1b: Echtzeit-Zusammenarbeit in WP 7.0 an Primärquellen verifizieren (`docs/projekt/core-funktionen.md`, ADR-002).
- Phase 2: Registry-API mit Revisionsprüfung.
- Phase 4b: E2E mit 2 Browser-Kontexten `T-E2E-CONCURRENCY`.

## Verweise

- Plan Abschnitte 10, 10.1, 22 (Phase 2, 4b), 28 (Q3)
- Projektauftrag Abschnitte 34, 35; Qualitätspunkt Q3
- Verwandt: ADR-002, ADR-005, ADR-020
