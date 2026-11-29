# ADR-011: Demomedien nur CC0 oder selbst erstellt, mit Lizenzregister

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026: CC0/Public-Domain-Fotos mit Quellenangabe, sonst gestaltete Platzhalter); **umgesetzt** in Phase 7 (Abschnitt „Umsetzung“) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | `demo/{design}/`, Demo-Import (Plugin-Modul Demo) |

## Kontext

- PA 37 (Demoinhalte), PA 45 (Dokumentation der Abhängigkeiten und Lizenzen).
- E10: Lizenzen der Demomedien dokumentieren.
- Für Design 4 dürfen keine Bilder oder Schriften der Referenzseite ohne Rechtsnachweis verwendet werden (Plan 8.4).

## Entscheidung (Vorschlag)

- Demomedien ausschließlich **CC0** oder selbst erstellt, mit Lizenzliste; Ablage `demo/{design}/` mit Lizenznachweisen (Plan 5, 18).
- Pro Design ein Demo-Set; Design 4 mit einer Demo nahe der Referenzstruktur, aber mit Platzhaltern.
- Inhalte als „Beispiel“ gekennzeichnet (Meta `_wir_mittendrin_demo = {set-id}`), Import optional, Entfernen per Werkzeug (Sicherheitsregeln siehe ADR-021).
- Medien beim Import nur aus dem mitgelieferten Demo-Paket mit Typ-/Endungsprüfung (`wp_check_filetype_and_ext`, Plan 13).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Medien mit Namensnennungspflicht (z. B. CC BY) | im Plan nicht gewählt; Begründung nicht ausgeführt (Ableitung: Nachweispflichten bei Weitergabe an Anwender) |
| Originalbilder der Referenzseite | verworfen ohne Rechtsnachweis (Plan 8.4) |

## Konsequenzen

**Positiv**
- Weitergabe der Pakete ohne Lizenzauflagen für Bilder; einfache Lizenzdokumentation.

**Negativ / Risiken**
- Bildauswahl eingeschränkt; Gestaltungsqualität der Demos hängt von verfügbaren CC0-Motiven ab.
- Herkunftsnachweis je Datei muss gepflegt werden.

## Offene Punkte und Validierung

- Noch keine Demomedien vorhanden (Stand 27.11.2026).
- Phase 7 Abnahme: Demo-Import und -Entfernung rückstandsfrei; Phase 9: Lizenzübersicht vollständig.

## Umsetzung (Phase 7, 29.11.2026)

- **Quelle:** WordPress-Fotoverzeichnis (wordpress.org/photos). Alle Fotos dort stehen unter CC0, die Richtlinien schließen Gesichter aus. Openverse und Wikimedia Commons waren aus der Bauumgebung nicht verlässlich erreichbar (Drosselung, 403/429).
- **Auswahl von Hand:** Kandidaten mit `tools/demo/find-photos.mjs`, Kontaktbogen mit `contact-sheet.py`, IDs in `fetch-media.mjs`. Ausgeschlossen: erkennbare Personen und Marken. Alternativtexte beschreiben, was das Foto zeigt (nicht die Vorlage).
- **Nachweis:** Quelle und Lizenz je Datei in `tools/demo/sets/{set}.credits.json` und `demo/{set}/LIZENZEN.md`; Sammelzeile in `docs/projekt/lizenzen.md`.
- **Budget:** WebP, höchstens 1600 px, höchstens 2 MB je Set (`convert-media.py` bricht sonst ab). Ergebnis: 2,0 / 1,2 / 1,6 MB für Gemeinschaft, Lebensfreude, Klarheit.
- **Tradition:** nur gestaltete Platzhalter (A37.17), reproduzierbar mit `placeholders.py tradition tradition --clubs`.
- **Personen und Partner:** gezeichnete Silhouetten und Logos aus Grundformen (selbst erstellt).
- **Grenze:** Grundlage ist die Lizenzangabe des Verzeichnisses; eine Rechtsprüfung ist das nicht.

## Verweise

- Plan Abschnitte 5, 7, 8.4, 13, 18, 22
- Projektauftrag Abschnitte 37, 45; Ergänzung E10
- `docs/projekt/lizenzen.md`
- Verwandt: ADR-012, ADR-021
