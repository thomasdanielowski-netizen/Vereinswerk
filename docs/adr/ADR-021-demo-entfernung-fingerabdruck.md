# ADR-021: Sicheres Entfernen von Demoinhalten (Fingerabdruck und Verwendungsprüfung)

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026; gilt auch für Beispieldaten der Module und das Importpaket); Umsetzung Phase 7 |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Plugin (Modul Demo, Werkzeuge), Demo-Sets `demo/{design}/` |

## Kontext

- PA 37 (Demoinhalte): Import optional, Entfernen per Werkzeug.
- **Q2 (Freigabe 2):** Beim Entfernen von Demoinhalten dürfen keine Medien oder Inhalte gelöscht werden, die inzwischen Bestandteil der produktiven Webseite geworden sind.
- Bisheriger Stand (Plan 7): Meta `_wir_mittendrin_demo = {set-id}` an allen importierten Beiträgen, Begriffen und Medien.

## Entscheidung (Vorschlag)

- Beim Import werden pro Objekt `_wir_mittendrin_demo` und ein **Fingerabdruck** gespeichert (Hash von Inhalt bzw. Datei, `post_modified`).
- Entfernt wird nur, was **unverändert** ist **und** nirgends außerhalb von Demo-Inhalten verwendet wird.
- Die Verwendungsprüfung umfasst Block-Referenzen, Beitragsbilder, Galerien, Menüs, Template Parts, Optionen, Patterns und Meta.
- Alles Veränderte oder Verwendete wird **behalten und aufgelistet**, mit der Option „Demo-Kennzeichnung entfernen (als eigenen Inhalt übernehmen)“.
- Vor dem Löschen: Vorschau mit Liste. Inhalte wandern in den Papierkorb; Medien werden erst nach erneuter Bestätigung gelöscht.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Alles mit Demo-Kennzeichnung löschen | verworfen (Q2): würde inzwischen produktiv genutzte oder veränderte Inhalte und Medien entfernen |

## Konsequenzen

**Positiv**
- Kein versehentlicher Verlust produktiver Inhalte; nachvollziehbare Entscheidung je Objekt.

**Negativ / Risiken**
- Verwendungsprüfung über viele Speicherorte ist aufwendig und muss bei neuen Referenzarten erweitert werden.
- „Rückstandsfreie“ Entfernung (Abnahme Phase 7) gilt nur für unveränderte, unbenutzte Objekte; verbleibende Objekte werden aufgelistet.

## Offene Punkte und Validierung

- Phase 7: PHPUnit `T-UNIT-DEMO-*`, E2E `T-E2E-DEMO-REMOVE`.
- Abnahme Phase 7: Demo-Import und -Entfernung rückstandsfrei (im Sinne dieser ADR).
- Ob der Verwendungsindex aus ADR-019 (`_wir_mittendrin_usage`) für die Prüfung mitgenutzt wird: offen.

## Verweise

- Plan Abschnitte 7, 18, 22 (Phase 7), 28 (Q2)
- Projektauftrag Abschnitt 37; Qualitätspunkt Q2
- Verwandt: ADR-011, ADR-019
