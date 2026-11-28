# ADR-020: Informationsarchitektur der Administrationsoberfläche

| Feld | Wert |
|---|---|
| Status | **bestätigt** (Aufgabenbereiche, ein Ort pro Einstellung); Q4 und Q5 in Phase 4a konkretisiert und mit den UX-Entwürfen am 28.11.2026 **freigegeben** (Freigabe 6) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme (Admin-Shell), Plugin (eingehängte Bereiche), `packages/admin-ui` |

## Kontext

- PA 5 (eigene Administrationsoberfläche), PA 8 (Cockpit), PA 34 (Rollen), PA 39 (integrierte Hilfe).
- E2: drei Aufgabenbereiche „Inhalte pflegen“, „Webseite gestalten“, „Webseite verwalten“; Cockpit mit großen Einstiegen; bestehende Menüstruktur im Hintergrund ohne unnötige Doppelungen; Redakteure sehen standardmäßig nur relevante Funktionen.
- E5: einheitliche Aktionslogik, keine mehrfachen Einstellungsorte, visuelle Entwürfe vor der endgültigen Implementierung; Premium-Optik.
- **Q4 (Freigabe 2):** Die Administrationsoberfläche soll optisch und funktional den Charakter einer eigenständigen Premium-Anwendung erhalten.
- **Q5 (Freigabe 2):** Der Einsteigermodus soll konsequent auf die Bedürfnisse technisch unerfahrener Anwender ausgerichtet sein.

## Entscheidung

**Menüstruktur (bestätigt, Plan 10):**

| WP-Untermenü | Inhalt | Sichtbar für |
|---|---|---|
| Übersicht | Cockpit mit drei Einstiegskacheln, Schnellaktionen, „Fehlt noch“-Liste, Schnellstart-Assistenten | alle Redaktionsrollen (inhaltlich gefiltert) |
| Inhalte pflegen | Seiten (mit „Seitenaufbau“), Beiträge, Projekte, Veranstaltungen, Bilder und Galerien, Team und Vorstand, Partner und Sponsoren | Redaktion, Administrator |
| Webseite gestalten | Designs, Farben und Schriften, Startseite, Seitenlayouts, Kopfbereich, Navigation, Fußbereich, Boxen und Inhaltsabschnitte, Mobile Darstellung | nur `edit_theme_options` |
| Webseite verwalten | Module, Datenschutz, Formulare, Suchmaschinen, Einstellungen, Import und Export, Updates, Werkzeuge, Barrierefreiheit | nur `manage_options` (Einsendungen mit eigener Capability) |
| Hilfe | durchsuchbares Handbuch, Kontexthilfe, Assistent erneut starten | alle |

- **Jede Einstellung hat genau einen Ort**; andere Stellen verlinken nur dorthin. Das Register markiert pro Einstellung ihren Eigentümer; ein CI-Test prüft, dass kein Schlüssel doppelt registriert ist. Farben und Schriften schreiben direkt in die Global Styles.
- CPTs hängen per `show_in_menu => 'wir-mittendrin'` nur unter „Inhalte pflegen“; Seiten und Beiträge bleiben zusätzlich im WP-Standardmenü.
- **Berechtigungen serverseitig:** Menüeinträge, REST-Routen und Seiten prüfen Capabilities einzeln; Ausblenden ist nur Komfort.
- Technik: React-App unter `admin.php?page=wir-mittendrin` mit Hash-Routen, Daten über `wir-mittendrin/v1` und Registry; einheitliche Aktionslogik (Veröffentlichen, Speichern, Vorschau, Abbrechen, Löschen) als Komponente in `packages/admin-ui` (Plan 10.1).
- Suche über einen clientseitigen Index aus der Registry (inkl. Synonyme).

**Q4 – eigenständige Premium-Anwendung (vorgeschlagen, Plan 28):**
- Eigene App-Hülle innerhalb von wp-admin: Vollflächen-Layout, eigene Navigation (drei Aufgabenbereiche), eigene Kopfzeile (Vereinslogo, Design-Status, Vorschau-/Veröffentlichen-Leiste).
- Eigenes Admin-Designsystem (Typografie, Abstände, Farben, Zustände, Mikro-Animationen mit Reduced Motion, Illustrationen für leere Zustände), basierend auf `@wordpress/components`.
- WP-Admin-Menüleiste bleibt erreichbar; Core-Hinweise anderer Plugins werden in einen eigenen Hinweisbereich verschoben.

**Q5 – Einsteigermodus für Laien (vorgeschlagen, Plan 28):**
- Abgeleitet **aus den Nutzertests**, nicht aus der Technik: jede Option im Einsteigermodus braucht eine Begründung aus einem Nutzerszenario.
- Grundsätze: Standard zuerst, maximal 5–7 sichtbare Optionen pro Bereich, Auswahl über Bilder statt Zahlen, keine Einheiten (px/rem) und keine Fachbegriffe, jede Aktion umkehrbar.
- Technische Umsetzung siehe ADR-013.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Ursprünglicher Menüvorschlag als einzige Struktur | ersetzt durch Aufgabenbereiche (E2); die Detailseiten bleiben als Unterseiten erhalten |
| Eigenes UI-Framework für die Admin-App | verworfen (ADR-001, Prinzip 6): Basis `@wordpress/components`, damit Barrierefreiheit und Updates von Core profitieren |
| Mehrere Einstellungsorte für dieselbe Eigenschaft | verworfen (E5) |

## Konsequenzen

**Positiv**
- Orientierung an Aufgaben statt Technik; weniger Suchaufwand für Laien.
- Keine widersprüchlichen Einstellungen durch Doppelorte.

**Negativ / Risiken**
- Eigene App-Hülle muss mit Hinweisen anderer Plugins, Admin-Farbschemata und Core-Änderungen von wp-admin umgehen (Q4).
- Begrenzung auf 5–7 Optionen erfordert konsequente Priorisierung und Nutzertestdaten (Q5).

## Offene Punkte und Validierung

- Phase 4a: klickbare HTML-Entwürfe, Benutzerflüsse und Gestaltungsrichtlinien in `docs/ux/`; **Freigabe durch den Auftraggeber** vor Phase 4b; Abnahme der Premium-Qualität (Q4) anhand der Entwürfe; Einsteiger-Checkliste pro Bildschirm (Q5).
- Phase 4b: Rechte serverseitig getestet; visuelle Regression der Admin-App (Q4).
- Nutzertest-Runden 1–3 (Q5: Fehlklicks, Hilfebedarf).
- Test-IDs für Rechte- und Admin-Tests noch zu vergeben.

## Phase 4a: Konkretisierung von Q4 und Q5 (28.11.2026, Entwurf zur Freigabe)

**Q4 – App-Hülle im Entwurf** (`docs/ux/entwurf/`):
- **Kopfzeile:** Vereinslogo und Name; Designstatus („Design Gemeinschaft · veröffentlicht“ bzw. „Entwurf: n“); Suche mit Synonymen; Schalter Einsteiger/Experte; Vorschau; „Veröffentlichen“ bei offenem Entwurf.
- **Navigation:** Seitennavigation mit den Aufgabenbereichen und ihren Unterseiten; unter 960 px als umbrechende Leiste.
- **Vollbildseiten:** Assistent und Editor-Ansichten ohne App-Navigation.
- **WordPress-Werkzeugleiste:** bleibt sichtbar.
- **Gestaltungsregeln:** `docs/ux/richtlinien.md`, Bausteine und Tokens in ADR-026.

**Q5 – Einsteigermodus im Entwurf:**
- höchstens sechs Einstellungen je Bildschirm (Kopfbereich), sonst zwei bis vier
- Auswahl über Kacheln mit Mini-Vorschau, Standard gekennzeichnet
- Zahlenwerte und Einheiten nur im Expertenmodus
- jede Aktion umkehrbar (Rückgängig, Verwerfen, Versionen)
- Prüfung je Bildschirm: `docs/ux/einsteiger-checkliste.md`; Abgleich mit allen 22 Szenarien: `docs/ux/abgleich-nutzerszenarien.md`

**Rollen:** Redaktion sieht Übersicht (inhaltlich gefiltert), Inhalte pflegen und Hilfe. Gestaltung und Verwaltung zeigen für sie einen Hinweis statt Inhalt; im Produkt sind sie serverseitig gesperrt.

## Verweise

- ADR-026 (Admin-Designsystem und Bedienbausteine), `docs/ux/`
- Plan Abschnitte 6.1, 10, 10.1, 11, 17, 22 (Phase 4a/4b), 28 (Q4, Q5)
- Projektauftrag Abschnitte 5, 8, 34, 39; Ergänzungen E2, E5; Qualitätspunkte Q4, Q5
- Verwandt: ADR-001, ADR-005, ADR-013, ADR-016, ADR-019
