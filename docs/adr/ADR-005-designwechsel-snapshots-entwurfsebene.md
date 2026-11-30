# ADR-005: Designwechsel mit Snapshots, Global-Styles-Revisionen, Entwurfsebene und sicherer Vorschau

| Feld | Wert |
|---|---|
| Status | **entschieden** (Spike S2, 28.11.2026; Bestätigung durch Auftraggeber mit Phasenbericht 2) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (Design-Manager, Einstellungs-Registry), Admin „Designs“ |

## Kontext

- PA 4 verlangt vier vollständig ausgearbeitete Design-Presets; PA 35 Vorschau und Schutz vor Fehlbedienung.
- E9: Ein Designwechsel muss die vorgesehene Designwelt umsetzen und nicht nur Farben und Schriften tauschen. Individuelle Anpassungen, Seiteninhalte und Navigationsstrukturen dürfen nicht verloren gehen. Die Vorschau darf die veröffentlichte Seite nicht verändern und keine vertraulichen Vorschaudaten öffentlich machen. E9 fordert Tests für alle Wechselrichtungen, mehrfaches Hin und Zurück, individuelle Header/Footer und Abschnitte, globale und lokale Werte, Wiederherstellung designspezifischer Einstellungen, Plugin-Deaktivierung und Theme-Wechsel.
- E5: klare Trennung von Entwurf und veröffentlichter Änderung, sichere Vorschau umfangreicher Designänderungen.
- **Q1 (Freigabe 2):** Die Entwurfsebene der Gestaltungseinstellungen darf nicht mit Änderungen im nativen Site Editor kollidieren.

## Entscheidung

**Was erhalten bleibt (designunabhängig):** alle Inhalte, Medien, Menüs (Navigation-Posts), Projekte, Vereinsdaten, Logo, Formulare, Modul-Einstellungen.

**Was designspezifisch angewendet wird:** Global Styles (Farben, Schriften, Abstände), Header- und Footer-Variante, Kartenstil, Hero-Standard, Animationsstufe, ggf. individuell angepasste Header-/Footer-Template-Parts. Zusätzlich (E9) Section Styles, Button-Form, Bildstil, Hero-Darstellung, Archiv- und Übersichtslayouts (designabhängige Patterns), Navigation-Stil und mobiles Menü. Die Struktur einer Seite ist Inhalt und bleibt erhalten.

**Ablauf beim Wechsel:**
1. Aktuellen Zustand sichern in `wir_mittendrin_design_state[alt]`: Benutzeranpassungen der Global Styles (Inhalt des `wp_global_styles`-Beitrags), IDs und Inhalt angepasster `header`/`footer`-Template-Parts, designspezifische Wir-mittendrin-Einstellungen.
2. Für das Zieldesign vorhandenen Snapshot laden, sonst Werkseinstellungen.
3. Wechsel als Global-Styles-Revision speichern (Rückgängig über WordPress-Bordmittel).

**Vor dem Aktivieren:** Übersicht „Bleibt gleich / Ändert sich / Deine früheren Anpassungen in diesem Design werden wiederhergestellt (Stand: Datum)“. Optional: Startseite zusätzlich im typischen Aufbau des neuen Designs als **Entwurf** anlegen; das Original wird nie überschrieben.

**Design zurücksetzen:** löscht nur Snapshot und Global-Styles-Anpassungen dieses Designs, nach Sicherheitsabfrage und mit automatischem Backup (Werkzeuge).

**Sichere Vorschau:** Live-iframe mit `?vw_preview_design={slug}&_wpnonce=…`, nur für `edit_theme_options`; Einblendung nur für diese Anfrage über `wp_theme_json_data_theme`/`_user`, ohne Datenbankänderung; Ansichten Desktop/Tablet/Smartphone. Keine Schreibvorgänge, `nocache_headers()`, `DONOTCACHEPAGE`, `Cache-Control: private, no-store`, `X-Robots-Tag: noindex`; Entwurfsdaten nie in öffentlichen REST-Antworten.

**Entwurfsebene (Plan 10.1):** Gestaltungs- und globale Einstellungen landen zuerst im Entwurf (`wir_mittendrin_settings_draft`, Design-Entwurf im Design-Manager), sind in der Vorschau sichtbar und werden mit „Veröffentlichen“ übernommen (dabei Revision bzw. Einstellungs-Backup). Automatisches Speichern des Entwurfs nach 2 s Inaktivität, nie automatisches Veröffentlichen. Statusband „Du siehst einen unveröffentlichten Entwurf (n Änderungen)“.

**Q1 – keine Kollision mit dem Site Editor:**
- Der Entwurf speichert die **Basis-Revision** der Global Styles (ID + `post_modified` + Hash des `wp_global_styles`-Inhalts).
- Der Entwurf enthält nur **Differenzen** (geänderte Pfade), kein vollständiges Abbild.
- Beim Veröffentlichen wird die Basis verglichen. Hat sie sich im Site Editor geändert, wird nichts überschrieben; es öffnet sich eine verständliche Zusammenführung pro Eigenschaft („Im Site Editor geändert: Linkfarbe. Dein Entwurf: Buttonfarbe. Beides übernehmen?“).
- Der Site Editor zeigt einen Hinweis, wenn ein Wir-mittendrin-Entwurf existiert.
- Farben und Schriften schreibt Wir-mittendrin direkt in die Global Styles (derselbe Speicher wie der Site Editor, keine Kopie; „ein Ort pro Eigenschaft“, ADR-020).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Nur Style Variation umschalten (Farb-/Schrifttausch) | verworfen: erfüllt E9 nicht („echte Designwelt statt Farbtausch“) |
| Getrennte Templates je Design | verworfen (ADR-001, Prinzip 3) |
| Vorschau durch temporäres Speichern in der Datenbank | verworfen: Vorschau muss folgenlos sein (E9); Einblendung nur pro Anfrage über Filter |
| Entwurf als vollständige Kopie der Global Styles | verworfen (Q1): würde parallele Änderungen im Site Editor beim Veröffentlichen überschreiben; stattdessen Differenzen + Basis-Revision |

## Konsequenzen

**Positiv**
- Wechsel ohne Datenverlust, Rückkehr zu früheren Anpassungen pro Design, Rückgängig über native Revisionen.
- Vorschau ohne Wirkung auf die veröffentlichte Seite und ohne Cache-/Index-Risiko.
- Kein stilles Überschreiben von Site-Editor-Änderungen.

**Negativ / Risiken**
- Template Parts, die im Site Editor frei bearbeitet wurden, werden pro Design gesichert; das Verhalten ist durch einen Spike zu validieren (Plan 8.2, Risiko).
- Zusammenführungsdialog erhöht UI- und Testaufwand.
- Abhängigkeit von internen Strukturen des `wp_global_styles`-Beitrags und der Filter `wp_theme_json_data_*`.

## Offene Punkte und Validierung

- **Spike Phase 2:** Design-Manager-Snapshots inkl. frei bearbeiteter Template Parts; Basis-Revisionsvergleich und Differenzspeicherung (Q1). Ergebnis als Aktualisierung dieser ADR.
- **Pflicht-Testfälle (E2E + PHPUnit, Plan 8.2):** alle 12 gerichteten Wechsel zwischen den 4 Designs, mehrfach hin und zurück (1→2→3→4→1, 4→1→4); individuell bearbeitete Header/Footer und Seitenabschnitte; globale und lokale Werte; Wiederherstellung designspezifischer Einstellungen; Reset; Plugin deaktivieren/reaktivieren; Theme-Wechsel zu Twenty Twenty-Five und zurück. Prüfkriterium: Vergleich von Inhalten, Menüs, Meta, Optionen und Template Parts sowie Screenshot-Vergleich. Test-IDs dafür noch zu vergeben (offen).
- **Vorschau-Test:** anonyme Anfrage mit Vorschauparametern liefert die veröffentlichte Seite; ein Seiten-Cache-Plugin speichert keine Vorschauvariante.
- **Q1:** Phase 4b E2E `T-E2E-DRAFT-CONFLICT`.
- Nutzertest-Szenarien 10 (Designwechsel) und 21 (Änderung zunächst nur in der Vorschau ansehen): `T-USER-10`, `T-USER-21`.

## Ergebnis des Spikes S2 (Phase 2, 28.11.2026)

**Umsetzung:**
- `themes/wir-mittendrin/inc/Design/DesignManager.php`: Snapshots, Wechsel, Zurücksetzen, Entwurf, Vorschau
- `DesignRestController.php`: REST `wir-mittendrin/v1/designs`
- Prototyp-Oberfläche in `src/admin/designs.js`

**Ergebnis: Der Ansatz trägt.**
- **Wechsel mit Snapshot:** Ein Wechsel sichert den Inhalt des Beitrags `wp_global_styles` als Snapshot des bisherigen Designs und spielt den Snapshot bzw. die Werkseinstellung des Zieldesigns ein. Jeder Wechsel erzeugt eine native Global-Styles-Revision.
  - PHPUnit: Wechsel 1→2→1→2 stellt die designspezifischen Anpassungen beider Designs wieder her.
  - PHPUnit: Seiteninhalte bleiben unverändert, und Revisionen sind vorhanden.
- **Entwurf (Q1):** Der Entwurf speichert nur geänderte Pfade samt Basis-Hash und Basis-Kopie.
  - PHPUnit: Ändert jemand im Site Editor **dieselbe** Eigenschaft, wird ein Konflikt (409) gemeldet. Nichts wird überschrieben, und der Entwurf bleibt erhalten.
  - PHPUnit: **Unabhängige** Änderungen werden zusammengeführt.
- **Vorschau:** nur mit `edit_theme_options` und Nonce.
  - PHPUnit: Prüfsummen über Beiträge und Optionen sind vor und nach der Vorschau gleich, es entsteht also kein Schreibzugriff.
  - E2E: `Cache-Control: no-store` und `X-Robots-Tag: noindex` werden gesendet. Anonyme Besucher und Redakteure erhalten keine Vorschau.
- **Im Spike gefundener und behobener Fehler:** Fehlte im Ausgangsstand ein ganzer Teilbaum (z. B. `styles`), meldete der Pfadvergleich den Teilbaum pauschal als geändert. Das löste falsche Konflikte aus. Jetzt wird blattgenau verglichen; ein Regressionstest ist vorhanden.

**Grenzen und offene Punkte:**
- ~~Template Parts sind noch nicht Teil der Snapshots~~ → erledigt in Phase 3 (siehe unten).
- ~~Stub-Variationen~~ → ersetzt durch vier vollständige Designs in Phase 3.
- Zusammenführungsoberfläche bei Konflikten: Phase 4b (UX-Entwurf in 4a).

## Fortschreibung Phase 3 (28.11.2026)

**1. Werkswerte in der Theme-Ebene statt in den Benutzerdaten**
- **Befund:** Bisher schrieb ein Wechsel die vollständigen Werte des Zieldesigns in den Beitrag `wp_global_styles`. Das hatte drei Folgen:
  - Spätere Verbesserungen eines Designs durch Theme-Updates erreichen bestehende Installationen nie, weil die alten Werte in den Benutzerdaten stehen.
  - Paletten erscheinen im Editor doppelt (als Theme- und als eigene Farben).
  - Snapshots enthalten mehr als die eigenen Anpassungen.
- **Entscheidung:** Der Design-Manager blendet die Werkswerte des wirksamen Designs über `wp_theme_json_data_theme` in die Theme-Ebene ein. `wp_global_styles` enthält nur noch echte Anpassungen. Ein Design ohne Snapshot startet mit leeren Benutzerdaten, und „Zurücksetzen“ leert sie.
- **Vorschau:** Sie setzt das wirksame Design für die Anfrage. Vor `init` gibt es keine Vorschau, weil der angemeldete Nutzer dann noch nicht verlässlich feststeht. Die Cache-Gruppe `theme_json` wird in Vorschau-Anfragen nicht persistent geteilt, damit ein Objekt-Cache weder die Vorschau ausliefert noch die Vorschau den veröffentlichten Stand zeigt.
- **Designs** liegen in `designs/<slug>/` statt in `styles/` (ADR-025).
- **Migration:** nicht nötig, da 0.1.0 nicht veröffentlicht wurde.

**2. Snapshots um Layout und Template Parts erweitert (offener Punkt aus Phase 2 erledigt)**
- **Inhalt des Snapshots:**
  - Benutzerdaten
  - Werte des Registry-Bereichs `layout`, also Kopf-/Fußbereich-Variante und Design-Optionen. Der Kopfbereich-Button (Beschriftung, Ziel) ist Inhalt und wechselt mit.
  - Im Site Editor angepasste Template Parts der Bereiche Kopf und Fuß
- **Beim Wechsel** wandern die angepassten Parts des bisherigen Designs in den Papierkorb, denn sie sind im Snapshot gesichert. Die des Zieldesigns werden neu angelegt; ohne Snapshot gelten die Theme-Dateien.
- **„Zurücksetzen“** setzt auch angepasste Kopf-/Fußbereiche zurück, behält aber die Auswahl unter „Kopf- und Fußbereich“.
- **Tests:**
  - PHPUnit `DesignSystemTest` (Template Parts, Layout pro Design, Optionen, Zurücksetzen)
  - E2E `design-system.spec.js` (alle 12 gerichteten Wechsel, angepasster Kopfbereich gehört zu seinem Design)

## Verweise

- ADR-025 (Design-System)
- Plan Abschnitte 8.1, 8.2, 10.1, 22 (Phase 2, 4b), 28 (Q1)
- Projektauftrag Abschnitte 4, 35; Ergänzungen E5, E9; Qualitätspunkt Q1
- Verwandt: ADR-001, ADR-019, ADR-020, ADR-022
