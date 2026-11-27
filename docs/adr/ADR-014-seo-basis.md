# ADR-014: SEO-Basis nur ohne erkanntes SEO-Plugin

| Feld | Wert |
|---|---|
| Status | **vorgeschlagen** |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Plugin (Modul SEO-Basis), Theme (Breadcrumbs) |

## Kontext

- PA 31 (Suchmaschinenoptimierung und Social Media), PA 42 (Kompatibilität, keine unnötigen Funktionsüberschneidungen).
- WordPress-Core liefert Titel-Tag, Canonical, XML-Sitemaps und Permalinks (Plan 3).

## Entscheidung (Vorschlag)

- Open Graph und JSON-LD werden **nur ausgegeben, wenn kein SEO-Plugin erkannt wird**: Yoast SEO, Rank Math, SEOPress, The SEO Framework, AIOSEO.
- Breadcrumbs mit strukturierten Daten (Core-Block, falls vorhanden, sonst eigener Block, Plan 12).
- JSON-LD wird mit `wp_json_encode` ausgegeben (Plan 13).
- Strukturierte Daten für FAQ optional (Plan 3); Veranstaltungsstatus wird auf schema.org eventStatus abgebildet (Plan 7).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Vollständige SEO-Funktionen (Kopie eines SEO-Plugins) | verworfen: „Bewusst nicht entwickelt“ (Plan 3) |
| Keine eigene SEO-Ausgabe | nicht gewählt: Basisausgabe für Installationen ohne SEO-Plugin vorgesehen |

## Konsequenzen

**Positiv**
- Keine doppelten Meta-Tags bei aktivem SEO-Plugin.

**Negativ / Risiken**
- Erkennungsliste muss gepflegt werden; nicht erkannte SEO-Plugins können zu Doppelausgaben führen (Abmilderung: Abschalten im Modul).

## Offene Punkte und Validierung

- Erkennungsmethode (Konstante, Klasse, Plugin-Slug) noch nicht festgelegt (offen, Phase 6).
- Tests mit Yoast SEO und Rank Math (getestete Integrationen, ADR-015). Test-IDs noch zu vergeben.

## Verweise

- Plan Abschnitte 3, 7, 12, 13, 24
- Projektauftrag Abschnitte 31, 42
- Verwandt: ADR-015
