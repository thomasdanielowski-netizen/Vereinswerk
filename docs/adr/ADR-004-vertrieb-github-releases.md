# ADR-004: Vertrieb über GitHub Releases mit eigenem Update-Kanal

| Feld | Wert |
|---|---|
| Status | **entschieden** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam (Entscheidung vor Freigabe 1, im Plan Abschnitt 0 festgehalten) |
| Betrifft | Release, Updates, Admin-Aufteilung |

## Kontext

- PA 45 verlangt installierbare ZIP-Dateien für Theme und Plugin, dokumentierte Releases und einen nachvollziehbaren Update-Prozess.
- E8 verlangt signierte Release-Manifeste, Herkunftsprüfung, Kompatibilitätsprüfung und möglichst native WordPress-Update-Mechanismen.

## Entscheidung

- **Eigener Vertrieb:** ZIP-Pakete über GitHub Releases, eigener Update-Kanal.
- Ein schlanker Wir-mittendrin-Verwaltungsbereich liegt deshalb im Theme, das Plugin ergänzt die Inhaltsmodule (Plan 0, ADR-001).
- Updates laufen über `Update URI` im Theme- und Plugin-Header und die Filter `update_themes_{hostname}` / `update_plugins_{hostname}`; die Umsetzung der Herkunftsprüfung regelt ADR-018.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Vertrieb über die Verzeichnisse auf wordpress.org | vom Auftraggeber nicht gewählt; eine ausführliche Begründung ist im Plan nicht dokumentiert (offen, bei Bedarf nachtragen) |

## Konsequenzen

**Positiv**
- Volle Kontrolle über Release-Zeitpunkt, Release-Manifest und Update-Hinweise.
- Admin-Aufteilung Theme/Plugin kann nach Produktsicht gestaltet werden.

**Negativ / Risiken**
- Update-Endpunkt, Signierung und Schlüsselverwaltung müssen selbst betrieben werden (ADR-018); der Signierschlüssel liegt offline bzw. als geschütztes CI-Secret.
- Keine automatische Sichtbarkeit im wordpress.org-Verzeichnis.
- Theme Check und Plugin Check werden trotzdem als Qualitätswerkzeug eingesetzt (Plan 13, 20).

## Fortschreibung 28.11.2026 (Freigabe 10)

- `Update URI` ist ab 0.5.0 in Theme und Plugin gesetzt (ADR-030 Nr. 4).
- Theme Check und Plugin Check melden den Header als Pflichtfehler; die Paketprüfung lässt genau diese eine Meldung zu. A03.01 und A03.28 sind um diese Ausnahme ergänzt.

## Offene Punkte und Validierung

- Release-Prozess, Schlüsselrotation und Kompromittierungsablauf in `docs/entwickler/release.md` (Phase 9).
- Spike Signaturprüfung in Phase 2 (siehe ADR-018).

## Verweise

- Plan Abschnitte 0, 3 (Zeile „Updates“), 18.1, 22 (Phase 9)
- Projektauftrag Abschnitt 45; Ergänzung E8
- Verwandt: ADR-001, ADR-003, ADR-018
