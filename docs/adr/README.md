# Architekturentscheidungen (ADRs)

Stand: 29.11.2026 (Abschluss Phase 7) · Quelle der Liste: Entwicklungsplan Abschnitt 24 (ADR-001 bis ADR-020) und Abschnitt 28 (Qualitätspunkte Q1–Q6 aus Freigabe 2, aufgenommen in ADR-005, ADR-020 sowie ADR-021 bis ADR-023).

## Index

| Nr. | Titel | Status | Datei |
|---|---|---|---|
| ADR-001 | Trennung von Theme und Plugin | bestätigt | [ADR-001-trennung-theme-plugin.md](ADR-001-trennung-theme-plugin.md) |
| ADR-002 | Kompatibilität (WordPress-, PHP- und Browser-Mindestversionen) | entschieden (28.11.2026) | [ADR-002-kompatibilitaet.md](ADR-002-kompatibilitaet.md) |
| ADR-003 | Repository-Struktur als Monorepo | entschieden (Freigabe 14) | [ADR-003-repo-struktur-monorepo.md](ADR-003-repo-struktur-monorepo.md) |
| ADR-004 | Vertrieb über GitHub Releases mit eigenem Update-Kanal | entschieden | [ADR-004-vertrieb-github-releases.md](ADR-004-vertrieb-github-releases.md) |
| ADR-005 | Designwechsel mit Snapshots, Global-Styles-Revisionen, Entwurfsebene und sicherer Vorschau (inkl. Q1) | entschieden (Spike S2), fortgeschrieben Phase 3 (Theme-Ebene, Template Parts) | [ADR-005-designwechsel-snapshots-entwurfsebene.md](ADR-005-designwechsel-snapshots-entwurfsebene.md) |
| ADR-006 | Eigene Formularlösung im Plugin, keine Datei-Uploads in 1.0 | entschieden; umgesetzt in 6b (Absenden per POST an die Seite, angenommen mit Freigabe 14) | [ADR-006-formulare-eigene-loesung.md](ADR-006-formulare-eigene-loesung.md) |
| ADR-007 | Veranstaltungen als Inhaltstyp mit eigener Termin-Tabelle | entschieden (Freigabe 13) | [ADR-007-termine-termin-tabelle.md](ADR-007-termine-termin-tabelle.md) |
| ADR-008 | Frontend-JavaScript auf Basis der Interactivity API | entschieden (Freigabe 14); QR-Bibliothek umgesetzt in 6b | [ADR-008-frontend-js-interactivity-api.md](ADR-008-frontend-js-interactivity-api.md) |
| ADR-009 | Englische Quellstrings mit deutscher Übersetzung in Du-Form | bestätigt | [ADR-009-sprache-uebersetzung.md](ADR-009-sprache-uebersetzung.md) |
| ADR-010 | Schriften lokal eingebunden, OFL-lizenziert | entschieden (Phase 3, Nunito Sans statt Source Sans 3) | [ADR-010-schriften-lokal-ofl.md](ADR-010-schriften-lokal-ofl.md) |
| ADR-011 | Demomedien nur CC0 oder selbst erstellt | entschieden (Freigabe 14: CC0/Public-Domain-Fotos mit Quellenangabe), umgesetzt Phase 7 (WordPress-Fotoverzeichnis) | [ADR-011-demomedien-cc0.md](ADR-011-demomedien-cc0.md) |
| ADR-012 | Lizenzierung (GPL-2.0-or-later) und Lizenzregister | entschieden, endgültig (Freigabe 14) | [ADR-012-lizenz.md](ADR-012-lizenz.md) |
| ADR-013 | Mechanik des Einsteigermodus | entschieden (Spike S3) | [ADR-013-einsteigermodus-mechanik.md](ADR-013-einsteigermodus-mechanik.md) |
| ADR-014 | SEO-Basis nur ohne erkanntes SEO-Plugin | entschieden, umgesetzt in 6b (Freigabe 14) | [ADR-014-seo-basis.md](ADR-014-seo-basis.md) |
| ADR-015 | Unterstützte Integrationen mit anderen Plugins | teilweise umgesetzt in 6b (Matrix Phase 8) | [ADR-015-unterstuetzte-integrationen.md](ADR-015-unterstuetzte-integrationen.md) |
| ADR-016 | Vereinfachte Seitenabschnittsverwaltung „Seitenaufbau“ | entschieden (Spike S1: Variante A + B, metadata) | [ADR-016-seitenaufbau-panel.md](ADR-016-seitenaufbau-panel.md) |
| ADR-017 | Schlüsselverwaltung für Formulardaten (Umschlagverschlüsselung, `wp_salt` verworfen) | entschieden, umgesetzt in 6b (Freigabe 14) | [ADR-017-schluesselverwaltung-formulardaten.md](ADR-017-schluesselverwaltung-formulardaten.md) |
| ADR-018 | Updates mit Ed25519-signierten Manifesten und Paketen | entschieden für die Prüfung (Spike S5); Signierung Phase 9 | [ADR-018-updates-signierte-manifeste.md](ADR-018-updates-signierte-manifeste.md) |
| ADR-019 | Vererbung globaler und individueller Gestaltung | entschieden (Spike S4) | [ADR-019-vererbung-gestaltung.md](ADR-019-vererbung-gestaltung.md) |
| ADR-020 | Informationsarchitektur der Administrationsoberfläche (inkl. Q4, Q5) | bestätigt; Q4/Q5 mit den UX-Entwürfen freigegeben (Freigabe 6) | [ADR-020-admin-informationsarchitektur.md](ADR-020-admin-informationsarchitektur.md) |
| ADR-021 | Sicheres Entfernen von Demoinhalten (Q2) | entschieden (Freigabe 14), umgesetzt Phase 7 | [ADR-021-demo-entfernung-fingerabdruck.md](ADR-021-demo-entfernung-fingerabdruck.md) |
| ADR-022 | Gleichzeitige Bearbeitung, optimistisches Sperren (Q3) | entschieden für Einstellungen (Spike S6) | [ADR-022-gleichzeitige-bearbeitung-optimistisches-sperren.md](ADR-022-gleichzeitige-bearbeitung-optimistisches-sperren.md) |
| ADR-023 | Designabnahme an vollständigen Webseiten (Q6) | entschieden (Freigabe 14); umgesetzt Phase 7 (vier Demo-Webseiten, Bögen vorausgefüllt); Bewertung durch den Auftraggeber ausstehend | [ADR-023-designabnahme-vollstaendige-webseiten.md](ADR-023-designabnahme-vollstaendige-webseiten.md) |
| ADR-024 | Test- und Entwicklungsumgebung (lokal SQLite, CI-Matrix, wp-env/MariaDB als Vorschau) | entschieden (Phase 2) | [ADR-024-test-und-entwicklungsumgebung.md](ADR-024-test-und-entwicklungsumgebung.md) |
| ADR-025 | Design-System: Tokens, Section Styles, Kopf-/Fußbereich-Varianten, Kontrast als Build-Regel | entschieden, bestätigt 28.11.2026 | [ADR-025-design-system.md](ADR-025-design-system.md) |
| ADR-026 | Admin-Designsystem und Bedienbausteine (`packages/admin-ui`, eigene Meldungen statt Snackbar) | entschieden (Freigabe 6) | [ADR-026-admin-designsystem-bausteine.md](ADR-026-admin-designsystem-bausteine.md) |
| ADR-027 | Architektur der Verwaltungs-App (Routen, Rechte-Matrix, Entwürfe, Konflikte, weiche Sperre, Hinweisbereich, Sicherungen) | entschieden (Freigabe 8) | [ADR-027-verwaltungs-app-architektur.md](ADR-027-verwaltungs-app-architektur.md) |
| ADR-028 | Einrichtungsassistent und Schnellstart (Zustand statt Sofortänderung, Abschluss mit Sicherung, nichts überschreiben, Sprache der Webseite) | entschieden (Freigabe 9) | [ADR-028-einrichtungsassistent-schnellstart.md](ADR-028-einrichtungsassistent-schnellstart.md) |
| ADR-029 | Vorlagenbibliothek, Layoutschutz, Vererbungsanzeige und Hinweise vor dem Veröffentlichen | entschieden (Freigabe 9) | [ADR-029-vorlagenbibliothek.md](ADR-029-vorlagenbibliothek.md) |
| ADR-030 | Produktname „Wir-mittendrin“ statt „Vereinswerk“ (Schreibweisen, keine Migration, `Update URI` nach ADR-004) | entschieden (28.11.2026; Freigaben 9 und 10) | [ADR-030-produktname-wir-mittendrin.md](ADR-030-produktname-wir-mittendrin.md) |
| ADR-031 | Eigene Blöcke im Begleitplugin: statisch gespeichert, Skript-Module, Sperre ohne Plugin | entschieden (Freigabe 11) | [ADR-031-plugin-bloecke.md](ADR-031-plugin-bloecke.md) |
| ADR-032 | Smartphone-Bildfokus und Animationen als Erweiterung von Core-Blöcken | entschieden (Freigabe 11) | [ADR-032-bildfokus-animationen.md](ADR-032-bildfokus-animationen.md) |
| ADR-033 | Ganze Seiten als zusammengesetzte Vorlagen, Beitragsdarstellung über Klassen, statische Vorschaubilder | entschieden (Freigabe 12) | [ADR-033-seitenvorlagen-vorschaubilder.md](ADR-033-seitenvorlagen-vorschaubilder.md) |
| ADR-034 | Inhaltsmodule: Start, Rechte, Darstellung über Abfrage-Loop und dynamische Blöcke, Beispieldaten | entschieden (Freigabe 13) | [ADR-034-inhaltsmodule.md](ADR-034-inhaltsmodule.md) |
| ADR-035 | Barrierefreiheits-Werkzeugleiste für Besucher | vorgeschlagen (Teilphase 7b-1, Entscheidung mit Freigabe 16) | [ADR-035-barrierefreiheits-werkzeugleiste.md](ADR-035-barrierefreiheits-werkzeugleiste.md) |

Zuordnung der Qualitätspunkte aus Freigabe 2: Q1 → ADR-005 · Q2 → ADR-021 · Q3 → ADR-022 · Q4 → ADR-020 · Q5 → ADR-020 (Inhalt) und ADR-013 (Mechanik) · Q6 → ADR-023.

## Statuswerte

| Status | Bedeutung |
|---|---|
| vorgeschlagen | Vorschlag des Projektteams, noch nicht ausdrücklich durch den Auftraggeber bestätigt bzw. noch nicht validiert |
| Spike in Phase X ausstehend | Richtung festgelegt, technische Machbarkeit wird in Phase X per Spike/Prototyp geprüft; das Ergebnis wird in der ADR nachgetragen |
| entschieden | Entscheidung getroffen (z. B. vor Freigabe 1 im Plan Abschnitt 0 festgehalten) |
| bestätigt | ausdrücklich durch den Auftraggeber bestätigt (Freigabe 1 bzw. Ergänzungen E1–E12) |
| ersetzt durch ADR-nnn | nicht mehr gültig; die Datei bleibt erhalten |

## ADR-Prozess (Vorschlag)

1. **Anlass:** Jede wesentliche technische Entscheidung (Plan Abschnitt 21) – insbesondere Architektur, Datenmodell, Sicherheit, Kompatibilität, Abhängigkeiten und Lizenzen, Anhebung der Mindestversion (Entscheidungsregel in ADR-002).
2. **Anlegen:** neue Datei `ADR-nnn-kurzer-titel.md` (fortlaufende Nummer, Kebab-Case, deutsch) nach der Vorlage unten, Status „vorgeschlagen“, Eintrag in den Index.
3. **Validieren:** Spikes, Prototypen und Primärquellen-Prüfungen werden in „Offene Punkte und Validierung“ verlinkt; Ergebnisse werden in derselben ADR nachgetragen.
4. **Entscheiden:** Statuswechsel mit Datum; bei Entscheidungen des Auftraggebers mit Verweis auf die Freigabe.
5. **Ändern:** Bestehende ADRs werden nicht inhaltlich umgeschrieben, sondern durch eine neue ADR ersetzt („ersetzt durch ADR-nnn“). Kleinere Präzisierungen werden mit Datum am Ende der ADR vermerkt.
6. **Nachverfolgung:** Backlog-Einträge verweisen in der Spalte „Offene Entscheidung“ auf die ADR (Plan 27.1); Phasenberichte nennen geänderte ADRs (Plan 27.3, Punkt 2).

**Abkürzungen in den ADRs:** „PA n“ = Projektauftrag Abschnitt n (`docs/projekt/projektauftrag.md`); „E1–E12“ = Ergänzungen aus Freigabe 1, „Q1–Q6“ = Qualitätspunkte aus Freigabe 2 (`docs/projekt/ergaenzungen-freigaben.md`); „Plan n“ = Abschnitt n in `docs/entwicklungsplan.md`.

## Vorlage

```markdown
# ADR-nnn: Titel

| Feld | Wert |
|---|---|
| Status | vorgeschlagen \| entschieden \| bestätigt \| Spike in Phase X ausstehend \| ersetzt durch ADR-nnn |
| Datum | TT.MM.JJJJ |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Komponenten |

## Kontext

Problem und relevante Anforderungen (PA n, E1–E12, Q1–Q6, Plan-Abschnitte).

## Entscheidung

Konkrete Festlegung.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| … | verworfen/nicht gewählt, weil … |

## Konsequenzen

**Positiv**
- …

**Negativ / Risiken**
- …

## Offene Punkte und Validierung

- Spike/Prototyp, Primärquellen, Test-IDs (T-…), Phase

## Verweise

- Plan-Abschnitte, Projektauftrag, Ergänzungen, verwandte ADRs
```
