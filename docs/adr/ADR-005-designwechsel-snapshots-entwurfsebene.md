# ADR-005: Designwechsel mit Snapshots, Global-Styles-Revisionen, Entwurfsebene und sicherer Vorschau

| Feld | Wert |
|---|---|
| Status | **Spike in Phase 2 ausstehend** |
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
1. Aktuellen Zustand sichern in `vereinswerk_design_state[alt]`: Benutzeranpassungen der Global Styles (Inhalt des `wp_global_styles`-Beitrags), IDs und Inhalt angepasster `header`/`footer`-Template-Parts, designspezifische Vereinswerk-Einstellungen.
2. Für das Zieldesign vorhandenen Snapshot laden, sonst Werkseinstellungen.
3. Wechsel als Global-Styles-Revision speichern (Rückgängig über WordPress-Bordmittel).

**Vor dem Aktivieren:** Übersicht „Bleibt gleich / Ändert sich / Deine früheren Anpassungen in diesem Design werden wiederhergestellt (Stand: Datum)“. Optional: Startseite zusätzlich im typischen Aufbau des neuen Designs als **Entwurf** anlegen; das Original wird nie überschrieben.

**Design zurücksetzen:** löscht nur Snapshot und Global-Styles-Anpassungen dieses Designs, nach Sicherheitsabfrage und mit automatischem Backup (Werkzeuge).

**Sichere Vorschau:** Live-iframe mit `?vw_preview_design={slug}&_wpnonce=…`, nur für `edit_theme_options`; Einblendung nur für diese Anfrage über `wp_theme_json_data_theme`/`_user`, ohne Datenbankänderung; Ansichten Desktop/Tablet/Smartphone. Keine Schreibvorgänge, `nocache_headers()`, `DONOTCACHEPAGE`, `Cache-Control: private, no-store`, `X-Robots-Tag: noindex`; Entwurfsdaten nie in öffentlichen REST-Antworten.

**Entwurfsebene (Plan 10.1):** Gestaltungs- und globale Einstellungen landen zuerst im Entwurf (`vereinswerk_settings_draft`, Design-Entwurf im Design-Manager), sind in der Vorschau sichtbar und werden mit „Veröffentlichen“ übernommen (dabei Revision bzw. Einstellungs-Backup). Automatisches Speichern des Entwurfs nach 2 s Inaktivität, nie automatisches Veröffentlichen. Statusband „Du siehst einen unveröffentlichten Entwurf (n Änderungen)“.

**Q1 – keine Kollision mit dem Site Editor:**
- Der Entwurf speichert die **Basis-Revision** der Global Styles (ID + `post_modified` + Hash des `wp_global_styles`-Inhalts).
- Der Entwurf enthält nur **Differenzen** (geänderte Pfade), kein vollständiges Abbild.
- Beim Veröffentlichen wird die Basis verglichen. Hat sie sich im Site Editor geändert, wird nichts überschrieben; es öffnet sich eine verständliche Zusammenführung pro Eigenschaft („Im Site Editor geändert: Linkfarbe. Dein Entwurf: Buttonfarbe. Beides übernehmen?“).
- Der Site Editor zeigt einen Hinweis, wenn ein Vereinswerk-Entwurf existiert.
- Farben und Schriften schreibt Vereinswerk direkt in die Global Styles (derselbe Speicher wie der Site Editor, keine Kopie; „ein Ort pro Eigenschaft“, ADR-020).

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

## Verweise

- Plan Abschnitte 8.1, 8.2, 10.1, 22 (Phase 2, 4b), 28 (Q1)
- Projektauftrag Abschnitte 4, 35; Ergänzungen E5, E9; Qualitätspunkt Q1
- Verwandt: ADR-001, ADR-019, ADR-020, ADR-022
