# ADR-021: Sicheres Entfernen von Demoinhalten (Fingerabdruck und Verwendungsprüfung)

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026; gilt auch für Beispieldaten der Module und das Importpaket); **umgesetzt** in Phase 7 (Abschnitt „Umsetzung“) |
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

## Umsetzung (Phase 7, 29.11.2026)

- **Klassen** im Begleitplugin `src/Demo/`:
  - `Fingerprint`: Kennzeichnung und Fingerabdruck.
  - `UsageCheck`: Verwendungsprüfung.
  - `DemoSets`: Sets und Zustand.
  - `Importer`: Demo-Import.
  - `Remover`: Vorschau, Papierkorb, Bilder, Übernehmen.
  - `DemoRest`: REST `wir-mittendrin/v1/demo`.
- **Gemeinsamer Weg:** Die Beispieldaten der Module (`modules-v1`) und das Importpaket „Wir mittendrin“ (`import-wir-mittendrin`) laufen über denselben Ablauf.
- **Fingerabdruck:**
  - Bei Beiträgen: Titel, Inhalt, Auszug, Status, Reihenfolge, Beitragsbild, `wm_*`-Metadaten, Begriffe und `post_modified_gmt` (Präfix `v2:`).
  - Bei Bildern: Titel, Beschriftung, Beschreibung, Alternativtext und sha1 der Datei.
  - Fingerabdrücke aus 0.7/0.8 (ohne Änderungszeit) werden weiter erkannt.
- **Verwendungsprüfung ohne Verwendungsindex (ADR-019):** Der Index zählt nur Blocknamen und Stile, keine IDs. Stattdessen läuft beim Entfernen eine einmalige Abfrage. Sie prüft:
  - Blockverweise (`id`, `ref`, `mediaId`, `postId`, `ids`, `wp-image-N`), Datei-URL und Links auf die Adresse – in allen Beiträgen, Seiten, Mustern, Menüs, Templates und Template-Teilen außer im Papierkorb;
  - Beitragsbild, Menüeinträge und `wm_*`-Verweise;
  - die Optionen Logo, Website-Symbol, Startseite, Beitragsseite und Datenschutzseite;
  - Einstellungen mit `ref`.
- **Eigene Verwendungen des Imports zählen nicht:** Hat der Import selbst Startseite, Logo oder Verweis-Einstellungen gesetzt, und haben sie noch diesen Wert, gelten sie nicht als Verwendung. Sonst bliebe die Demo-Startseite immer stehen.
- **Verwendung reicht weiter:** Auch ein geänderter Demo-Eintrag kann andere halten. Die Berechnung wird wiederholt, bis sich nichts mehr ändert.
- **Zurücknehmen beim Entfernen:**
  - Startseite, Beitragsseite und Datenschutzseite;
  - das Design, wenn der Import es gewechselt hat und es noch aktiv ist;
  - Titel und Untertitel, falls gesetzt (Importpaket);
  - übernommene Einstellungen – nur Werte, die seitdem niemand geändert hat, und zwar auf den Stand vor dem Import.
- **Abweichung vom Vorschlag:** Bilder werden nicht in den Papierkorb gelegt; WordPress hat für Medien standardmäßig keinen Papierkorb. Sie werden erst nach einer eigenen, zweiten Bestätigung endgültig gelöscht.
- **Nachweis:**
  - PHPUnit `DemoTest`: jede Verwendungsart einzeln, Schritte, Zurücknehmen, Rechte.
  - E2E `demo.spec.js` (T-E2E-DEMO-REMOVE).
  - Importpaket auf der Testinstallation: Datenbankvergleich vor Import und nach Entfernen ohne Unterschied außer dem Papierkorb.

## Verweise

- Plan Abschnitte 7, 18, 22 (Phase 7), 28 (Q2)
- Projektauftrag Abschnitt 37; Qualitätspunkt Q2
- Verwandt: ADR-011, ADR-019
