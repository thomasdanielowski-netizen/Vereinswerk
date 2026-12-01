# Anforderungsmatrix Wir-mittendrin

Stand: 29.11.2026 · Projektphase: 7 (Teststatus aus dem Backlog neu berechnet) · Pflege gemäß Entwicklungsplan Abschnitt 27.2

Verwandte Dokumente: [Backlog](backlog.md) (Einzelanforderungen mit Abnahmekriterien) · [Testkatalog](../tests/testkatalog.md) (Beschreibung aller Test-IDs) · [Projektauftrag](projektauftrag.md) · [Ergänzungen und Freigaben](ergaenzungen-freigaben.md) · [Entwicklungsplan](../entwicklungsplan.md)

## 1. Zweck und Lesehilfe

Die Matrix ordnet die Anforderungen des ursprünglichen Projektauftrags (A01–A47), der Ergänzungen aus Freigabe 1 (E01–E12) und der Qualitätspunkte aus Freigabe 2 (Q1–Q6) den geplanten **Komponenten**, **Entwicklungsphasen** und **Abnahmetests** zu (Ergänzung 12, Plan §27.2).

- **Anforderungs-ID-Bereich:** alle Backlog-Zeilen des Bereichs (Details, Abnahmekriterien und Abhängigkeiten je Zeile im Backlog).
- **Komponenten:** Vereinigung der Komponenten aller Zeilen des Bereichs (Kategorien Theme, Plugin, Theme+Plugin, Doku, Build/CI, Prozess; Legende im Backlog §3.6).
- **Phase(n):** alle Phasen, in denen Zeilen des Bereichs bearbeitet werden (Plan §22).
- **Abnahmetests:** Vereinigung der Test-IDs aller Zeilen; Beschreibung im Testkatalog.
- **Teststatus-Zusammenfassung:** Anzahl der Zeilen je Teststatus („–“ = Dokumentations-/Prozesspunkt ohne eigenen Test).

Die Matrix wird aus dem Backlog abgeleitet und mit jedem Phasenbericht aktualisiert. Bei Abweichungen gilt das Backlog.

## 2. Test-ID-Schema

| Präfix | Art | Werkzeug / Durchführung | Gegenstand |
|---|---|---|---|
| T-UNIT-\* | automatisiert | PHPUnit (WP-Testsuite in wp-env), Jest, statische Prüfungen (PHPCS, ESLint, Stylelint, Theme/Plugin Check, Prüfskripte) | Logik, Registry, Datenmodell, Validierung, Lint/Build-Prüfungen |
| T-E2E-\* | automatisiert | Playwright + @wordpress/e2e-test-utils-playwright gegen wp-env | Abläufe in Admin, Editor und Frontend |
| T-A11Y-\* | automatisiert | @axe-core/playwright, Playwright-Tastaturabläufe, emulierte Medienabfragen | Barrierefreiheit (WCAG 2.2 AA, automatisierbarer Anteil) |
| T-VIS-\* | automatisiert | Playwright-Screenshots (4 Designs × Viewports), Vergleich mit Baselines/Referenz | Visuelle Regression, Designabnahme-Material |
| T-PERF-\* | automatisiert | Lighthouse CI gegen wp-env mit festen Demoinhalten, Asset-Inventar | Core Web Vitals, Budgets, bedarfsabhängiges Laden |
| T-SEC-\* | automatisiert | PHPUnit-/Playwright-Negativtests, PHPCS-Security, PHPStan, composer/npm audit, Secret-Scan | Sicherheit und Nicht-Öffentlichkeit |
| T-MAN-\* | manuell | Checklisten (docs/tests/manuell.md), echte Browser/Geräte/Hilfstechnik, Reviews | Was nicht (vollständig) automatisierbar ist |
| T-USER-01 … T-USER-22 | Nutzertest | Protokolle in docs/tests/nutzertests/ mit 3–5 realen Testpersonen ohne Technikkenntnisse | Benutzerfreundlichkeit (12 Szenarien PA 43 + 9 Szenarien E11) |

Wildcard-Verweise in anderen Dokumenten (z. B. ADRs) bedeuten: `T-VIS-SITE-*` = T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION; `T-UNIT-DEMO-*` = T-UNIT-DEMO-FINGERPRINT, T-UNIT-DEMO-USAGE.

## 3. Zuordnung je Auftragsabschnitt (A01–A47)

| Anforderungs-ID-Bereich | Anz. | Thema | Komponenten | Phase(n) | Abnahmetests (Test-IDs) | Teststatus-Zusammenfassung |
|---|---|---|---|---|---|---|
| A01: A01.01–A01.10 | 10 | Projektbeschreibung und Zielsetzung | Theme+Plugin; Prozess; Theme (Style Variation tradition); Doku (docs/analyse/referenz-wir-mittendrin/); Prozess (Nutzertests) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-DESIGN-REVIEW, T-MAN-CODE-REVIEW, T-VIS-TRAD-COMPARE, T-UNIT-NO-HARDCODE, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-USER-01, T-USER-10, T-USER-13, T-MAN-UX-REVIEW, T-USER-06, T-USER-11, T-MAN-PROCESS-REVIEW | 8× geplant · 1× automatisiert – bestanden · 1× – |
| A02: A02.01–A02.26 | 26 | Vorgehensweise | Prozess; Doku (docs/entwicklungsplan.md); Doku (docs/analyse/referenz-wir-mittendrin/); Doku (docs/adr/) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-CODE-REVIEW | 1× geplant · 25× – |
| A03: A03.01–A03.40 | 40 | Technische Grundarchitektur | Theme; Theme+Plugin; Doku (docs/projekt/core-funktionen.md); Doku (Plan §2); Build/CI (tools/requirements.json); Theme (Style Variations, Design-Manager); Theme (Templates); Theme (Template Parts); Theme (Patterns); Theme (theme.json, Global Styles); Theme (Block-Styles, Section Styles); Theme (Block-Styles); Plugin; Plugin (Blöcke wir-mittendrin/*); Plugin (Modul Projekte); Plugin (Modul Veranstaltungen); Plugin (Modul Personen); Plugin (Modul Partner); Plugin (Modul Formulare); Plugin (wir-mittendrin/gallery-filter, before-after, Lightbox über Core seit 7.0); Plugin (Module Downloads, Spenden, Mitgliedschaft); Theme (Vorlagenbibliothek, Admin-Shell); Prozess | 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-UNIT-THEMECHECK, T-E2E-THEME-NO-PLUGIN, T-MAN-CODE-REVIEW, T-SEC-REST-PERMISSIONS, T-UNIT-CAPABILITIES, T-UNIT-REQUIREMENTS-SYNC, T-E2E-INSTALL-ZIP, T-E2E-THEME-SWITCH, T-E2E-PLUGIN-DEACTIVATE, T-VIS-DESIGNS, T-VIS-PAGE-TEMPLATES, T-VIS-HEADER-FOOTER, T-VIS-PATTERNS, T-E2E-GLOBAL-STYLES, T-VIS-BOX, T-VIS-RESPONSIVE, T-E2E-PLUGIN-NO-THEME, T-UNIT-PLUGINCHECK, T-E2E-PATTERNS-INSERT, T-UNIT-CPT-PROJECT, T-UNIT-CPT-EVENT, T-UNIT-CPT-PERSON, T-UNIT-CPT-PARTNER, T-E2E-FORM-SUBMIT, T-E2E-LIGHTBOX, T-UNIT-DOWNLOADS, T-E2E-MODULES, T-MAN-THEME-SWITCH, T-E2E-LIBRARY, T-UNIT-HOOKS-DOC | 15× geplant · 24× automatisiert – bestanden · 1× – |
| A04: A04.01–A04.99 | 99 | Vier vollständig ausgearbeitete Design-Presets | Theme (Style Variations, Design-Manager); Theme (Style Variations, design.json); Theme (Template Parts header-\*); Theme (Section Styles); Theme (Template Parts footer-\*); Theme (Style Variation gemeinschaft); Theme (Style Variation lebensfreude); Theme (Style Variation klarheit); Theme (Style Variation tradition, header-klassisch, footer-klassisch); Doku (docs/analyse/referenz-wir-mittendrin/); Doku (docs/designs/tradition.md); Theme (Style Variation tradition); Theme (Style Variations, Section Styles); Theme (Design-Manager) | 1b, 3, 4b, 5, 6, 7, 8 | T-VIS-DESIGNS, T-E2E-DESIGN-SWITCH, T-MAN-DESIGN-REVIEW, T-UNIT-CONTRAST, T-VIS-RESPONSIVE, T-VIS-PAGE-TEMPLATES, T-VIS-PATTERNS, T-UNIT-TOKENS, T-A11Y-CONTRAST, T-E2E-WIZARD, T-PERF-HERO-IMAGE, T-E2E-ANIMATION, T-MAN-EXTREME-CONTENT, T-VIS-TRAD-COMPARE, T-MAN-TRAD-REVIEW, T-MAN-CODE-REVIEW, T-E2E-NO-EXTERNAL, T-MAN-LICENSE-REVIEW, T-UNIT-LICENSE-REGISTER, T-E2E-HEADER, T-MAN-DEMO-REVIEW, T-A11Y-TEMPLATES, T-PERF-LIGHTHOUSE, T-USER-10, T-UNIT-DESIGN-SNAPSHOT, T-MAN-DESIGN-SWITCH, T-E2E-DESIGN-SUMMARY, T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW, T-E2E-DESIGN-RESET, T-UNIT-DESIGN-RESET | 56× geplant · 22× automatisiert – bestanden · 21× – |
| A05: A05.01–A05.51 | 51 | Eigene Administrationsoberfläche | Theme (Admin-Shell); Theme (Cockpit); Theme+Plugin (Einrichtungsassistent, Schnellstart-Assistenten); Theme (Design-Manager); Theme (Admin-Shell, Global Styles); Theme (Seitenaufbau-Panel); Theme (Vorlagenbibliothek); Plugin (Modul Projekte); Plugin (Modul Veranstaltungen); Plugin (Modul Personen); Plugin (Modul Partner); Plugin (Module Spenden, Mitgliedschaft); Plugin (Modul Formulare); Theme+Plugin (Admin-Shell, Modul Datenschutz-Einbettung); Plugin (Modul SEO-Basis); Theme+Plugin (Hilfe-System); Theme+Plugin (Admin-Shell, Filter wir_mittendrin_admin_sections); Theme (Einstellungs-Registry, Admin-Shell); Theme (packages/admin-ui); Theme (Einstellungs-Registry, Hilfe-System); Theme+Plugin (alle Oberflächentexte); Theme (packages/admin-ui, Einsteigermodus) | 4b, 5, 6 | T-E2E-ADMIN-NAV, T-USER-01, T-E2E-PLUGIN-DEACTIVATE, T-UNIT-REGISTRY-OWNER, T-VIS-ADMIN, T-MAN-UX-REVIEW, T-MAN-TEXT-REVIEW, T-UNIT-I18N, T-UNIT-HELP-INDEX, T-E2E-HELP, T-E2E-DESIGN-PREVIEW, T-E2E-RESPONSIVE-PREVIEW, T-E2E-ADMIN-CONTROLS, T-E2E-ADMIN-SAVE, T-A11Y-DIALOG, T-E2E-ADMIN-SEARCH, T-UNIT-SEARCH-SETTINGS, T-E2E-ADMIN-RESET-SETTING, T-E2E-MODE-SWITCH | 27× geplant · 24× automatisiert – bestanden |
| A06: A06.01–A06.22 | 22 | Einsteiger- und Expertenmodus | Theme (Einsteigermodus); Prozess (Nutzertests); Plugin (Block-Erweiterung responsive Werte); Theme (Template Parts, Admin-Shell); Plugin (Block-Erweiterung Animation) | 2, 4b, 5, 8 | T-E2E-MODE-SWITCH, T-UNIT-MODE, T-E2E-BEGINNER-EDITOR, T-MAN-UX-REVIEW, T-VIS-DESIGNS, T-UNIT-HELP-INDEX, T-E2E-LIBRARY, T-E2E-GLOBAL-STYLES, T-E2E-LOCKING, T-USER-11, T-USER-19, T-E2E-EXPERT-CSS, T-SEC-CAPS | 9× geplant · 13× automatisiert – bestanden |
| A07: A07.01–A07.30 | 30 | Schnellstart und Einrichtungsassistent | Theme (Einrichtungsassistent); Theme (Einrichtungsassistent, Organisationskern); Theme+Plugin (Schnellstart-Assistenten, Seitenaufbau-Panel); Plugin (Schnellstart-Assistenten); Theme+Plugin (Einrichtungsassistent, Schnellstart-Assistenten) | 4b, 5, 6, 7 | T-E2E-WIZARD, T-USER-02, T-E2E-WIZARD-NO-OVERWRITE, T-MAN-TEXT-REVIEW, T-USER-01, T-E2E-QUICKSTART, T-USER-04, T-USER-06, T-USER-09, T-USER-08 | 6× geplant · 24× automatisiert – bestanden |
| A08: A08.01–A08.23 | 23 | Administrations-Cockpit | Theme (Cockpit); Plugin (Cockpit-Widgets, Modul Projekte); Plugin (Cockpit-Widgets, Modul Veranstaltungen) | 4b, 6 | T-E2E-COCKPIT, T-E2E-MEDIA-HINTS, T-MAN-UX-REVIEW | 2× geplant · 21× automatisiert – bestanden |
| A09: A09.01–A09.38 | 38 | Design- und Layoutbibliothek | Theme (Vorlagenbibliothek); Theme (Patterns: Ganze Seiten); Theme (Templates single-vw_project); Theme (Templates single-vw_event); Theme (Templates search); Theme (Templates 404); Theme (Patterns: Startseiten) | 4b, 5, 6 | T-E2E-LIBRARY, T-VIS-PATTERNS, T-VIS-PAGE-TEMPLATES, T-A11Y-PATTERNS, T-MAN-LEGAL-PLACEHOLDER, T-VIS-STARTPAGES | 38× automatisiert – bestanden |
| A10: A10.01–A10.56 | 56 | Modularer Seitenbaukasten | Theme (Seitenaufbau-Panel, Patterns); Theme (Seitenaufbau-Panel); Prozess; Theme (Patterns); Theme+Plugin (Patterns, wir-mittendrin/slider); Theme+Plugin (Patterns, Modul Projekte); Theme+Plugin (Patterns, wir-mittendrin/event-list); Theme+Plugin (Patterns, Modul Personen); Theme+Plugin (Patterns, Modul Partner); Theme+Plugin (Patterns, wir-mittendrin/slider, Modul Partner); Theme+Plugin (Patterns, wir-mittendrin/counter); Theme+Plugin (Patterns, wir-mittendrin/progress); Theme+Plugin (Patterns, wir-mittendrin/donation); Theme+Plugin (Patterns, wir-mittendrin/membership-tiers); Theme+Plugin (Patterns, wir-mittendrin/downloads); Theme (Patterns, Core-Tabs-Block seit 7.1); Theme (Patterns, Organisationskern); Theme+Plugin (Patterns, wir-mittendrin/form); Theme+Plugin (Patterns, wir-mittendrin/privacy-embed); Theme+Plugin (Patterns, wir-mittendrin/map-link); Theme (Seitenaufbau-Panel, Vorlagenbibliothek); Plugin (Block-Erweiterung responsive Werte); Theme+Plugin (Block-Supports, Block-Erweiterungen); Plugin (Block-Erweiterung Geräte-Sichtbarkeit); Plugin (Block-Erweiterung Animation); Theme (Einsteigermodus) | 4b, 5, 6 | T-E2E-PAGE-STRUCTURE, T-USER-13, T-MAN-UX-REVIEW, T-MAN-CODE-REVIEW, T-VIS-PATTERNS, T-A11Y-PATTERNS, T-UNIT-PROGRESS, T-A11Y-ACCORDION-TABS, T-E2E-PRIVACY-EMBED, T-E2E-SECTION-SUPPORTS, T-UNIT-VISIBILITY, T-E2E-ANIMATION, T-E2E-BEGINNER-EDITOR, T-MAN-DESIGN-REVIEW | 2× geplant · 54× automatisiert – bestanden |
| A11: A11.01–A11.27 | 27 | Hero- und Kopfbereiche | Theme (Patterns: Kopfbereiche, Cover-Block); Theme+Plugin (Patterns, wir-mittendrin/slider); Theme+Plugin (Patterns, wir-mittendrin/donation); Theme+Plugin (Patterns, wir-mittendrin/event-list); Theme+Plugin (Cover-Block, wir-mittendrin/privacy-embed); Theme+Plugin (Cover-Block, Block-Erweiterungen) | 5 | T-VIS-HERO, T-A11Y-PATTERNS, T-PERF-HERO-IMAGE, T-A11Y-CONTRAST, T-E2E-PRIVACY-EMBED, T-E2E-HERO | 1× geplant · 26× automatisiert – bestanden |
| A12: A12.01–A12.44 | 44 | Professionelles Slideshow- und Karussellsystem | Plugin (wir-mittendrin/slider) | 5, 6 | T-E2E-SLIDER-CREATE, T-A11Y-SLIDER, T-PERF-CONDITIONAL-ASSETS, T-E2E-SLIDER-QUERY, T-VIS-SLIDER, T-VIS-LOGOS, T-A11Y-KEYBOARD, T-E2E-SLIDER-CONFIG, T-UNIT-SLIDER-ATTR, T-A11Y-REDUCED-MOTION, T-MAN-MOBILE-DEVICES, T-E2E-SLIDER-KEYBOARD, T-MAN-SCREENREADER, T-A11Y-FOCUS, T-E2E-SLIDER-NOJS, T-PERF-BUDGET-ASSETS | 8× geplant · 35× automatisiert – bestanden · 1× manuell – bestanden |
| A13: A13.01–A13.46 | 46 | Boxen- und Kartensystem | Theme (Patterns: Boxen, Section Styles); Theme+Plugin (Patterns, Modul Projekte); Theme+Plugin (Patterns, Modul Veranstaltungen); Theme+Plugin (Patterns, Modul Personen); Theme (Patterns, Organisationskern); Theme+Plugin (Patterns, wir-mittendrin/donation); Theme+Plugin (Patterns, wir-mittendrin/downloads); Theme+Plugin (Patterns, wir-mittendrin/counter); Theme+Plugin (Patterns, Modul Partner); Theme (Block-Styles) | 5, 6 | T-E2E-BOX, T-VIS-BOX, T-USER-07, T-A11Y-CONTRAST, T-SEC-PERSON-DATA, T-VIS-RESPONSIVE, T-VIS-CARDS-EXTREME, T-A11Y-REDUCED-MOTION, T-UNIT-CARD-EXCERPT | 11× geplant · 35× automatisiert – bestanden |
| A14: A14.01–A14.32 | 32 | Bilder, Galerien und Medien | Theme (Galerie-Block-Styles, Patterns); Plugin (wir-mittendrin/slider); Plugin (wir-mittendrin/before-after); Plugin (wir-mittendrin/gallery-filter); Theme (Core-Lightbox seit 7.0, Styling); Plugin (Medien-Metadaten Urheber); Prozess; Theme+Plugin (Editor-Plugin „Wir-mittendrin-Hilfe“); Theme (Editor-Plugin „Wir-mittendrin-Hilfe“, Cockpit) | 4b, 5 | T-VIS-GALLERY, T-MAN-DESIGN-REVIEW, T-E2E-GALLERY, T-E2E-BEFORE-AFTER, T-A11Y-KEYBOARD, T-E2E-GALLERY-FILTER, T-E2E-LIGHTBOX, T-A11Y-LIGHTBOX, T-E2E-MEDIA-HINTS, T-PERF-IMAGES, T-MAN-MOBILE-DEVICES, T-MAN-CODE-REVIEW, T-E2E-PRE-PUBLISH-CHECKS | 7× geplant · 25× automatisiert – bestanden |
| A15: A15.01–A15.36 | 36 | Kopfbereich und Navigation | Theme (Template Parts header-\*); Theme (Template Parts top-bar); Theme (Template Parts, Organisationskern); Theme+Plugin (Core-Breadcrumbs-Block seit 7.0 mit Styling, JSON-LD im SEO-Modul); Theme (Template Parts header-\*, Design-Tokens) | 3, 4b, 5, 7 | T-E2E-HEADER, T-VIS-HEADER-FOOTER, T-A11Y-CONTRAST, T-USER-02, T-A11Y-FOCUS, T-A11Y-NAV, T-E2E-BREADCRUMBS, T-E2E-NAV-MOBILE, T-A11Y-TARGET-SIZE, T-A11Y-KEYBOARD, T-VIS-RESPONSIVE, T-E2E-HEADER-STICKY, T-VIS-HEADER-STICKY, T-UNIT-HEADER-STICKY | 6× geplant · 30× automatisiert – bestanden |
| A16: A16.01–A16.24 | 24 | Fußbereich | Theme (Template Parts footer-\*); Theme (Template Parts, Organisationskern); Theme+Plugin (Template Parts, Modul Partner) | 3, 4b, 5 | T-E2E-FOOTER, T-VIS-HEADER-FOOTER, T-A11Y-KEYBOARD | 2× geplant · 22× automatisiert – bestanden |
| A17: A17.01–A17.37 | 37 | Farben, Typografie und globale Gestaltung | Theme (theme.json, Global Styles); Theme (Kontrast-Validator packages/contrast, Admin-Shell) | 3, 4b, 5 | T-E2E-GLOBAL-STYLES, T-USER-03, T-UNIT-TOKENS, T-UNIT-PATTERN-LINT, T-VIS-DESIGNS, T-UNIT-CONTRAST, T-VIS-RESPONSIVE, T-E2E-NO-EXTERNAL, T-UNIT-LICENSE-REGISTER, T-E2E-ANIMATION | 24× geplant · 13× automatisiert – bestanden |
| A18: A18.01–A18.32 | 32 | Förderprojekte | Plugin (Modul Projekte); Theme+Plugin (Patterns, Modul Projekte); Theme+Plugin (Templates archive-vw_project, Modul Projekte); Plugin (wir-mittendrin/query-filter); Theme+Plugin (Templates single-vw_project, Modul Projekte); Plugin (wir-mittendrin/progress) | 6 | T-UNIT-CPT-PROJECT, T-E2E-MODULES, T-E2E-PROJECT, T-VIS-ARCHIVES, T-A11Y-KEYBOARD, T-UNIT-PROGRESS, T-USER-04 | 32× automatisiert – bestanden |
| A19: A19.01–A19.19 | 19 | Aktuelles, Blog und Neuigkeiten | Prozess; Theme (Templates, Patterns: Aktuelles); Theme+Plugin (Patterns, Query Loop); Plugin (wir-mittendrin/query-filter); Plugin (wir-mittendrin/slider) | 5 | T-MAN-CODE-REVIEW, T-VIS-ARCHIVES, T-E2E-POSTS, T-PERF-QUERIES, T-USER-06 | 19× automatisiert – bestanden |
| A20: A20.01–A20.30 | 30 | Veranstaltungen | Plugin (Modul Veranstaltungen); Plugin (wir-mittendrin/event-calendar); Theme+Plugin (Patterns, wir-mittendrin/event-list); Plugin (wir-mittendrin/slider); Theme+Plugin (Templates single-vw_event, Modul Veranstaltungen); Plugin (wir-mittendrin/event-ics) | 6 | T-UNIT-CPT-EVENT, T-E2E-MODULES, T-E2E-EVENT, T-UNIT-EVENT-RECURRENCE, T-E2E-EVENT-CALENDAR, T-A11Y-KEYBOARD, T-VIS-ARCHIVES, T-UNIT-EVENT-ICS, T-UNIT-HOOKS-DOC, T-MAN-PLUGIN-COMPAT | 30× automatisiert – bestanden |
| A21: A21.01–A21.21 | 21 | Team, Vorstand und Ansprechpartner | Plugin (Modul Personen); Theme+Plugin (Patterns, Modul Personen); Theme+Plugin (Templates single-vw_person, Modul Personen) | 6 | T-UNIT-CPT-PERSON, T-E2E-PERSON, T-E2E-MODULES, T-SEC-PERSON-DATA, T-VIS-ARCHIVES | 21× automatisiert – bestanden |
| A22: A22.01–A22.14 | 14 | Partner, Sponsoren und Unterstützer | Plugin (Modul Partner); Theme+Plugin (Patterns, Modul Partner) | 6 | T-UNIT-CPT-PARTNER, T-E2E-MODULES, T-E2E-PARTNER, T-VIS-ARCHIVES, T-VIS-LOGOS | 14× automatisiert – bestanden |
| A23: A23.01–A23.17 | 17 | Spenden und Unterstützung | Theme+Plugin (Patterns, wir-mittendrin/donation); Plugin (Modul Spenden, wir-mittendrin/donation); Plugin (wir-mittendrin/donation, Organisationskern) | 5, 6 | T-VIS-PATTERNS, T-E2E-DONATION, T-A11Y-KEYBOARD, T-UNIT-DONATION, T-MAN-TEXT-REVIEW, T-SEC-PAYMENT, T-UNIT-HOOKS-DOC, T-MAN-PLUGIN-COMPAT | 17× automatisiert – bestanden |
| A24: A24.01–A24.13 | 13 | Mitgliedschaft | Theme+Plugin (Patterns, Modul Mitgliedschaft); Plugin (Modul Mitgliedschaft); Plugin (wir-mittendrin/membership-tiers); Plugin (wir-mittendrin/downloads); Plugin (Modul Formulare); Plugin (Modul Formulare, Modul Mitgliedschaft); Prozess | 5, 6 | T-VIS-PATTERNS, T-E2E-MEMBERSHIP, T-UNIT-MEMBERSHIP, T-MAN-CODE-REVIEW, T-UNIT-HOOKS-DOC | 1× geplant · 12× automatisiert – bestanden |
| A25: A25.01–A25.36 | 36 | Kontakt und Formulare | Plugin (Modul Formulare, wir-mittendrin/form) | 6 | T-E2E-FORM-SUBMIT, T-E2E-MODULES, T-E2E-FORM-BUILDER, T-UNIT-FORM-VALIDATION, T-A11Y-FORMS, T-MAN-UX-REVIEW, T-UNIT-FORM-SPAM, T-SEC-FORMS, T-SEC-NONCE-CSRF, T-E2E-FORM-CACHE, T-UNIT-FORM-RATELIMIT, T-UNIT-MAIL-HEADER, T-UNIT-FORM-RETENTION, T-UNIT-CRYPTO-KEYRING, T-E2E-NO-EXTERNAL, T-E2E-PLUGIN-COMPAT | 36× automatisiert – bestanden |
| A26: A26.01–A26.17 | 17 | FAQ, Downloads und Informationsbereiche | Theme (Patterns); Theme (Core-Tabs-Block seit 7.1, Styling und Patterns); Plugin (Modul Downloads, wir-mittendrin/downloads); Theme+Plugin (Patterns, wir-mittendrin/downloads); Plugin (wir-mittendrin/downloads); Theme+Plugin | 5, 6 | T-E2E-PATTERNS-INSERT, T-VIS-PATTERNS, T-A11Y-ACCORDION-TABS, T-E2E-ACCORDION-TABS, T-E2E-DOWNLOADS, T-UNIT-DOWNLOADS, T-A11Y-KEYBOARD | 17× automatisiert – bestanden |
| A27: A27.01–A27.13 | 13 | Animationen und visuelle Effekte | Plugin (Block-Erweiterung Animation); Plugin (wir-mittendrin/counter); Theme+Plugin (Einstellungs-Registry, Block-Erweiterung Animation) | 5 | T-MAN-DESIGN-REVIEW, T-E2E-ANIMATION, T-PERF-LIGHTHOUSE, T-A11Y-REDUCED-MOTION, T-MAN-UX-REVIEW | 7× geplant · 6× automatisiert – bestanden |
| A28: A28.01–A28.18 | 18 | Responsive Design | Theme; Theme+Plugin; Theme (Admin-Shell, Design-Manager); Plugin (Block-Erweiterung responsive Werte) | 3, 4b, 5 | T-VIS-DESIGNS, T-VIS-RESPONSIVE, T-MAN-VIEWPORTS, T-MAN-CODE-REVIEW, T-PERF-IMAGES, T-A11Y-TARGET-SIZE, T-E2E-NAV-MOBILE, T-E2E-HERO, T-VIS-GALLERY, T-A11Y-FORMS, T-MAN-MOBILE-DEVICES, T-E2E-RESPONSIVE-PREVIEW, T-E2E-SECTION-SUPPORTS | 2× geplant · 16× automatisiert – bestanden |
| A29: A29.01–A29.30 | 30 | Barrierefreiheit | Prozess; Theme+Plugin; Plugin (wir-mittendrin/form); Plugin (wir-mittendrin/slider); Theme (Core-Lightbox seit 7.0, Styling); Theme (Editor-Plugin „Wir-mittendrin-Hilfe“); Theme (Patterns: Ganze Seiten); Doku (Barrierefreiheitserklärung-Vorlage) | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-PROCESS-REVIEW, T-A11Y-TEMPLATES, T-A11Y-PATTERNS, T-A11Y-ADMIN, T-A11Y-HEADINGS, T-A11Y-KEYBOARD, T-MAN-KEYBOARD, T-A11Y-FOCUS, T-E2E-PRE-PUBLISH-CHECKS, T-A11Y-CONTRAST, T-UNIT-CONTRAST, T-MAN-SCREENREADER, T-A11Y-FORMS, T-E2E-MEDIA-HINTS, T-A11Y-NAV, T-A11Y-DIALOG, T-A11Y-SLIDER, T-A11Y-ACCORDION-TABS, T-A11Y-LIGHTBOX, T-A11Y-REDUCED-MOTION, T-A11Y-ZOOM, T-MAN-CODE-REVIEW, T-E2E-HELP, T-VIS-PAGE-TEMPLATES, T-E2E-NO-EXTERNAL, T-MAN-DOC-REVIEW | 7× geplant · 23× automatisiert – bestanden |
| A30: A30.01–A30.17 | 17 | Datenschutz und externe Dienste | Prozess; Theme+Plugin; Theme (assets/fonts); Theme (assets/icons); Plugin (Modul Formulare); Plugin (Modul Datenschutz-Einbettung); Plugin (Modul Datenschutz-Einbettung, wir-mittendrin/privacy-embed); Theme+Plugin (Admin-Shell, Bereich Datenschutz) | 2, 3, 4b, 6 | T-MAN-CODE-REVIEW, T-E2E-NO-EXTERNAL, T-E2E-FORM-SUBMIT, T-UNIT-FORM-RETENTION, T-UNIT-PRIVACY-API, T-E2E-PRIVACY-EMBED, T-E2E-PLUGIN-COMPAT, T-E2E-ADMIN-NAV, T-MAN-LEGAL-PLACEHOLDER | 4× geplant · 13× automatisiert – bestanden |
| A31: A31.01–A31.17 | 17 | Suchmaschinenoptimierung und Social Media | Plugin (Modul SEO-Basis); Theme (Templates); Theme (Templates, Patterns); Theme (title-tag); Theme (Core); Theme+Plugin (Core-Breadcrumbs-Block seit 7.0 mit Styling, JSON-LD im SEO-Modul); Theme+Plugin (Ähnliche Beiträge, Breadcrumbs); Prozess | 3, 6 | T-E2E-SEO, T-A11Y-HEADINGS, T-UNIT-SEO-DETECT, T-SEC-SUBMISSIONS-PRIVATE, T-UNIT-SCHEMA-JSONLD, T-E2E-BREADCRUMBS, T-E2E-PLUGIN-COMPAT, T-MAN-CODE-REVIEW | 1× geplant · 16× automatisiert – bestanden |
| A32: A32.01–A32.18 | 18 | Performance | Theme+Plugin; Build/CI (Lighthouse CI); Doku (docs/tests/performance.md) | 2, 3, 4a, 4b, 5, 6, 7, 8 | T-PERF-LIGHTHOUSE, T-PERF-BUDGET-ASSETS, T-PERF-CONDITIONAL-ASSETS, T-MAN-CODE-REVIEW, T-PERF-IMAGES, T-PERF-HERO-IMAGE, T-PERF-QUERIES, T-PERF-CACHE, T-E2E-FORM-CACHE, T-E2E-NO-EXTERNAL, T-PERF-FONTS, T-UNIT-LICENSE-REGISTER | 18× geplant |
| A33: A33.01–A33.18 | 18 | Sicherheit | Theme+Plugin; Prozess; Doku (docs/sicherheit/audit-1.0.md, SECURITY.md) | 2, 3, 4a, 4b, 5, 6, 7, 8 | T-SEC-STATIC, T-MAN-SEC-AUDIT, T-UNIT-REGISTRY, T-UNIT-FORM-VALIDATION, T-UNIT-ESCAPING, T-SEC-XSS, T-SEC-NONCE-CSRF, T-SEC-CAPS, T-SEC-REST-PERMISSIONS, T-SEC-UPLOAD, T-SEC-SQLI, T-E2E-CONCURRENCY, T-SEC-SUBMISSIONS-PRIVATE, T-SEC-PERSON-DATA, T-SEC-SECRETS, T-SEC-IMPORT, T-SEC-DEFAULTS | 18× geplant |
| A34: A34.01–A34.21 | 21 | Benutzerrollen und redaktionelle Pflege | Theme+Plugin (Capability-Matrix); Theme+Plugin (Core-Rollen); Theme (Patterns, Templates); Theme (Patterns, Einsteigermodus) | 2, 4b, 5, 6 | T-E2E-CONCURRENCY, T-E2E-ADMIN-ROLES, T-SEC-CAPS, T-UNIT-CAPABILITIES, T-E2E-LOCKING, T-USER-19 | 11× geplant · 10× automatisiert – bestanden |
| A35: A35.01–A35.13 | 13 | Vorschau und Schutz vor Fehlbedienung | Theme (Design-Manager, Admin-Shell); Theme (packages/admin-ui) | 4b | T-USER-11, T-USER-19, T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW, T-E2E-PREVIEW-UNPUBLISHED, T-MAN-TEXT-REVIEW, T-E2E-ADMIN-SAVE, T-A11Y-DIALOG, T-E2E-REVISIONS, T-UNIT-BACKUP-SETTINGS, T-E2E-ADMIN-RESET-SETTING, T-E2E-PUBLISH-GUARD, T-E2E-DRAFT-PUBLISH, T-VIS-ADMIN, T-MAN-UX-REVIEW | 10× geplant · 3× automatisiert – bestanden |
| A36: A36.01–A36.14 | 14 | Import, Export und Übertragbarkeit | Plugin (ImportExport); Theme (Werkzeuge, Design-Export); Plugin (Modul Demo); Doku (Administratorhandbuch); Prozess | 7, 9 | T-E2E-IMPORT-EXPORT, T-SEC-IMPORT, T-UNIT-EXPORT-FORMAT, T-UNIT-IMPORT-VALIDATION, T-E2E-DEMO-IMPORT, T-UNIT-BACKUP-SETTINGS, T-MAN-DOC-REVIEW, T-MAN-CODE-REVIEW | 2× geplant · 12× automatisiert – bestanden |
| A37: A37.01–A37.21 | 21 | Demoinhalte | Plugin (Modul Demo) | 7 | T-E2E-DEMO-IMPORT, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW, T-MAN-TRAD-REVIEW, T-UNIT-LICENSE-REGISTER, T-MAN-DEMO-REVIEW, T-E2E-WIZARD, T-E2E-DEMO-REMOVE, T-UNIT-DEMO-FINGERPRINT | 3× geplant · 18× automatisiert – bestanden |
| A38: A38.01–A38.17 | 17 | Migration der bestehenden Webseite | Doku (docs/migration/); Prozess; Build/CI (wp-env, Staging); Theme+Plugin | 1b, 7 | T-MAN-MIGRATION, T-E2E-NO-EXTERNAL, T-MAN-CODE-REVIEW | 5× geplant · 1× automatisiert – bestanden · 11× – |
| A39: A39.01–A39.16 | 16 | Integrierte Hilfe | Prozess; Theme (Hilfe-System, Einstellungs-Registry); Theme+Plugin (Hilfe-System) | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-HELP-REVIEW, T-MAN-PROCESS-REVIEW, T-UNIT-HELP-INDEX, T-E2E-HELP, T-MAN-TEXT-REVIEW | 13× geplant · 3× automatisiert – bestanden |
| A40: A40.01–A40.47 | 47 | Dokumentation | Doku; Doku (docs/anwender/); Doku (docs/administrator/); Doku (docs/entwickler/); Prozess | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-DOC-REVIEW, T-UNIT-REQUIREMENTS-SYNC, T-UNIT-HOOKS-DOC, T-MAN-PROCESS-REVIEW | 47× geplant |
| A41: A41.01–A41.18 | 18 | Erweiterbarkeit und Zukunftssicherheit | Prozess; Theme+Plugin; Theme; Theme (Design-Manager, design.json); Theme+Plugin (Organisationskern) | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-CODE-REVIEW, T-UNIT-MIGRATION-SCHEMA, T-E2E-UPDATE, T-UNIT-HOOKS-DOC, T-UNIT-DESIGN-MANIFEST, T-UNIT-PATTERN-META, T-UNIT-I18N, T-E2E-PLUGIN-COMPAT, T-VIS-RTL, T-E2E-CHILD-THEME, T-SEC-REST-PERMISSIONS, T-UNIT-NO-HARDCODE, T-UNIT-ORG, T-E2E-WIZARD | 15× geplant · 3× automatisiert – bestanden |
| A42: A42.01–A42.14 | 14 | Kompatibilität mit anderen Plugins | Theme+Plugin (Integrationen); Doku (Administratorhandbuch, ADR-015); Prozess | 6, 8, 9 | T-E2E-PLUGIN-COMPAT, T-MAN-PLUGIN-COMPAT, T-MAN-DOC-REVIEW, T-MAN-CODE-REVIEW | 10× geplant · 4× automatisiert – bestanden |
| A43: A43.01–A43.44 | 44 | Teststrategie und Qualitätssicherung | Doku (Plan §20, docs/tests/testkatalog.md); Build/CI (GitHub Actions); Prozess (docs/tests/manuell.md); Prozess (docs/tests/nutzertests/); Prozess | 1, 2, 3, 4a, 4b, 5, 6, 7, 8 | T-UNIT-REGISTRY, T-UNIT-CONTRAST, T-UNIT-DESIGN-SNAPSHOT, T-UNIT-CPT-PROJECT, T-E2E-DESIGN-SWITCH, T-E2E-WIZARD, T-UNIT-LINT-PHP, T-UNIT-LINT-JS, T-UNIT-LINT-CSS, T-UNIT-THEMECHECK, T-UNIT-PLUGINCHECK, T-SEC-STATIC, T-SEC-DEPS, T-A11Y-TEMPLATES, T-VIS-DESIGNS, T-MAN-BROWSER, T-MAN-MOBILE-DEVICES, T-MAN-VIEWPORTS, T-USER-12, T-MAN-KEYBOARD, T-MAN-SCREENREADER, T-MAN-EXTREME-CONTENT, T-MAN-DESIGN-SWITCH, T-MAN-IMPORT-EXPORT, T-MAN-UPDATE, T-MAN-PLUGIN-DEACTIVATE, T-MAN-THEME-SWITCH, T-USER-01, T-USER-02, T-USER-03, T-USER-04, T-USER-05, T-USER-06, T-USER-07, T-USER-08, T-USER-09, T-USER-10, T-USER-11, T-MAN-PHASE-REPORT | 34× geplant · 9× automatisiert – bestanden · 1× – |
| A44: A44.01–A44.59 | 59 | Entwicklungsphasen | Prozess; Theme; Plugin; Theme (theme.json); Build/CI; Build/CI (wp-env, CI); Theme (Templates); Theme (Section Styles, Block-Styles); Theme (Style Variations); Theme (Template Parts header-\*); Theme (Template Parts footer-\*); Theme (Admin-Shell); Theme (Cockpit); Plugin (Schnellstart-Assistenten); Theme (Einrichtungsassistent); Theme (Einsteigermodus); Theme+Plugin (Hilfe-System); Theme (Patterns); Theme (Patterns: Ganze Seiten); Theme (Patterns: Kopfbereiche, Cover-Block); Theme (Patterns: Boxen, Section Styles); Plugin (wir-mittendrin/slider); Theme (Galerie-Block-Styles, Patterns); Plugin (Modul Projekte); Plugin (Modul Veranstaltungen); Plugin (Modul Personen); Plugin (Modul Partner); Plugin (Modul Spenden, wir-mittendrin/donation); Plugin (Modul Mitgliedschaft); Plugin (Modul Formulare, wir-mittendrin/form); Plugin (Modul Demo); Theme (Style Variation tradition); Doku (docs/migration/); Plugin (ImportExport); Theme (Werkzeuge, Design-Export); Doku (docs/anwender/); Doku (docs/administrator/); Doku (docs/entwickler/); Build/CI (build-zip); Build/CI (requirements.json, CHANGELOG); Doku (docs/entwickler/release.md); Doku (Plan §22) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-UNIT-THEMECHECK, T-E2E-THEME-NO-PLUGIN, T-UNIT-PLUGINCHECK, T-E2E-PLUGIN-NO-THEME, T-UNIT-TOKENS, T-UNIT-BUILD-ZIP, T-UNIT-LINT-PHP, T-UNIT-LINT-JS, T-UNIT-LINT-CSS, T-MAN-PHASE-REPORT, T-VIS-PATTERNS, T-VIS-DESIGNS, T-VIS-HEADER-FOOTER, T-E2E-GLOBAL-STYLES, T-PERF-FONTS, T-UNIT-CONTRAST, T-VIS-RESPONSIVE, T-E2E-ADMIN-NAV, T-E2E-COCKPIT, T-E2E-QUICKSTART, T-E2E-WIZARD, T-E2E-MODE-SWITCH, T-E2E-HELP, T-VIS-PAGE-TEMPLATES, T-VIS-HERO, T-VIS-BOX, T-E2E-SLIDER-CREATE, T-E2E-SLIDER-QUERY, T-E2E-GALLERY, T-E2E-PROJECT, T-E2E-EVENT, T-E2E-PERSON, T-E2E-PARTNER, T-E2E-DONATION, T-E2E-MEMBERSHIP, T-E2E-FORM-SUBMIT, T-E2E-DEMO-IMPORT, T-VIS-TRAD-COMPARE, T-MAN-MIGRATION, T-E2E-IMPORT-EXPORT, T-MAN-SEC-AUDIT, T-A11Y-TEMPLATES, T-MAN-SCREENREADER, T-PERF-LIGHTHOUSE, T-MAN-MOBILE-DEVICES, T-E2E-PLUGIN-COMPAT, T-MAN-BROWSER, T-MAN-DOC-REVIEW, T-E2E-INSTALL-ZIP, T-UNIT-REQUIREMENTS-SYNC, T-MAN-RELEASE | 22× geplant · 30× automatisiert – bestanden · 7× – |
| A45: A45.01–A45.15 | 15 | Versionsverwaltung und Veröffentlichung | Prozess; Build/CI; Doku (CHANGELOG.md); Doku (GitHub Releases, docs/entwickler/release.md); Doku (docs/projekt/lizenzen.md); Theme+Plugin (Update-Endpunkt); Build/CI (Release) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-PROCESS-REVIEW, T-MAN-RELEASE, T-UNIT-UPDATE-AUTO, T-UNIT-BUILD-ZIP, T-E2E-INSTALL-ZIP, T-SEC-SECRETS, T-UNIT-LICENSE-REGISTER, T-MAN-LICENSE-REVIEW, T-E2E-UPDATE | 14× geplant · 1× – |
| A46: A46.01–A46.39 | 39 | Verbindliche Qualitäts- und Abnahmekriterien | Prozess; Prozess (Nutzertests); Theme (Style Variation tradition); Doku (docs/designs/tradition.md) | 7, 8, 9 | T-MAN-PHASE-REPORT, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-E2E-DESIGN-SWITCH, T-MAN-DESIGN-SWITCH, T-E2E-THEME-NO-PLUGIN, T-VIS-PAGE-TEMPLATES, T-VIS-PATTERNS, T-UNIT-HELP-INDEX, T-MAN-HELP-REVIEW, T-E2E-THEME-SWITCH, T-MAN-THEME-SWITCH, T-MAN-TEXT-REVIEW, T-MAN-DESIGN-REVIEW, T-VIS-BOX, T-MAN-MOBILE-DEVICES, T-VIS-RESPONSIVE, T-USER-01, T-USER-10, T-USER-13, T-USER-14, T-USER-05, T-USER-20, T-E2E-GALLERY, T-USER-22, T-USER-04, T-USER-06, T-USER-09, T-USER-07, T-USER-03, T-USER-11, T-USER-19, T-MAN-SEC-AUDIT, T-SEC-DEPS, T-E2E-NO-ERRORS, T-E2E-NO-EXTERNAL, T-MAN-CODE-REVIEW, T-MAN-DOC-REVIEW, T-UNIT-LICENSE-REGISTER, T-E2E-UPDATE, T-PERF-LIGHTHOUSE, T-VIS-TRAD-COMPARE, T-MAN-TRAD-REVIEW | 38× geplant · 1× automatisiert – bestanden |
| A47: A47.01–A47.24 | 24 | Übergeordnete Entwicklungsgrundsätze | Prozess; Plugin (Modulsystem); Theme (Admin-Shell); Doku (docs/adr/); Doku (Backlog, Phasenberichte); Prozess (Nutzertests); Theme (Style Variations); Theme (Style Variation tradition) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-PROCESS-REVIEW, T-E2E-MODULES, T-MAN-UX-REVIEW, T-USER-01, T-MAN-CODE-REVIEW, T-MAN-DESIGN-REVIEW, T-USER-11, T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-VIS-TRAD-COMPARE, T-A11Y-TEMPLATES | 20× geplant · 1× automatisiert – bestanden · 3× – |

## 4. Zuordnung je Ergänzung (E01–E12)

| Anforderungs-ID-Bereich | Anz. | Thema | Komponenten | Phase(n) | Abnahmetests (Test-IDs) | Teststatus-Zusammenfassung |
|---|---|---|---|---|---|---|
| E01: E01.01–E01.16 | 16 | Vereinfachte visuelle Seitenverwaltung („Seitenaufbau“) | Theme (Seitenaufbau-Panel); Prozess (Spike); Theme (Templates front-page, Einrichtungsassistent) | 2, 4b | T-E2E-PAGE-STRUCTURE, T-USER-13, T-USER-14, T-A11Y-KEYBOARD, T-UNIT-VISIBILITY, T-USER-15, T-A11Y-DIALOG, T-MAN-CODE-REVIEW, T-MAN-PHASE-REPORT, T-E2E-WIZARD-NO-OVERWRITE | 7× geplant · 9× automatisiert – bestanden |
| E02: E02.01–E02.29 | 29 | Administrationsoberfläche nach Benutzeraufgaben | Theme (Admin-Shell); Plugin (Modul Projekte); Plugin (Modul Veranstaltungen); Plugin (Modul Personen); Plugin (Modul Partner); Theme (Design-Manager); Theme (Seitenaufbau-Panel); Theme (Vorlagenbibliothek); Plugin (Modulsystem); Plugin (Modul Formulare); Plugin (Modul SEO-Basis); Plugin (ImportExport); Theme+Plugin (Update-Endpunkt); Theme+Plugin (Hilfe-System); Theme (Cockpit) | 4b, 5, 6, 7, 9 | T-E2E-ADMIN-NAV, T-E2E-NAV-SIMPLE-EDITOR, T-E2E-MODULES, T-E2E-COCKPIT, T-UNIT-REGISTRY-OWNER, T-E2E-ADMIN-ROLES, T-SEC-CAPS | 10× geplant · 19× automatisiert – bestanden |
| E03: E03.01–E03.14 | 14 | Hochwertige visuelle Vorlagenbibliothek | Theme (Vorlagenbibliothek); Theme (Vorlagenbibliothek, Metadaten-Register) | 4b | T-E2E-LIBRARY, T-USER-18, T-VIS-PATTERNS, T-UNIT-PATTERN-META, T-E2E-THEME-NO-PLUGIN | 6× geplant · 8× automatisiert – bestanden |
| E04: E04.01–E04.15 | 15 | Globale und individuelle Einstellungen (Vererbung) | Theme+Plugin (Vererbungsanzeige, Einstellungs-Registry); Plugin (wir-mittendrin/slider, Einstellungs-Registry); Theme+Plugin (Verwendungsindex) | 2, 4b | T-UNIT-INHERITANCE, T-E2E-INHERITANCE, T-USER-16, T-USER-17, T-UNIT-USAGE-INDEX | 2× geplant · 13× automatisiert – bestanden |
| E05: E05.01–E05.14 | 14 | Bedienkomfort und Fehlbedienungsschutz | Theme (packages/admin-ui, Admin-Shell); Theme (Einstellungs-Registry, Hilfe-System); Theme (Einstellungs-Registry, Entwurfsebene); Theme (Einrichtungsassistent); Theme (Einstellungs-Registry); Theme (Design-Manager); Doku (docs/ux/) | 4a, 4b | T-VIS-ADMIN, T-MAN-UX-REVIEW, T-E2E-ADMIN-SAVE, T-UNIT-HELP-INDEX, T-MAN-TEXT-REVIEW, T-E2E-WHERE-VISIBLE, T-E2E-DRAFT-PUBLISH, T-E2E-REVISIONS, T-USER-11, T-E2E-EMPTY-STATES, T-E2E-WIZARD, T-UNIT-REGISTRY-OWNER, T-UNIT-REGISTRY-DRAFT, T-E2E-DESIGN-PREVIEW, T-SEC-PREVIEW, T-USER-21 | 11× geplant · 3× automatisiert – bestanden |
| E06: E06.01–E06.11 | 11 | Slideshow, Galerien und Boxen | Prozess; Plugin (wir-mittendrin/slider); Theme+Plugin (wir-mittendrin/slider, Cover-Block-Erweiterung); Theme (Patterns: Boxen, Section Styles) | 5 | T-MAN-PROCESS-REVIEW, T-E2E-SLIDER-QUERY, T-E2E-SLIDER-CREATE, T-E2E-SLIDER-CONFIG, T-E2E-HERO, T-E2E-INHERITANCE, T-A11Y-KEYBOARD, T-VIS-CARDS-EXTREME, T-UNIT-CARD-EXCERPT | 3× geplant · 8× automatisiert – bestanden |
| E07: E07.01–E07.14 | 14 | Sicherheit und Formulardaten | Doku (Plan §13.1, ADR-017); Plugin (Modul Formulare, Schlüsselverwaltung); Doku (Administratorhandbuch); Theme+Plugin (REST wir-mittendrin/v1, Admin-Shell) | 1, 6, 9 | T-UNIT-CRYPTO-KEYRING, T-UNIT-MIGRATION-SCHEMA, T-MAN-BACKUP-RESTORE, T-MAN-DOC-REVIEW, T-SEC-SUBMISSIONS-PRIVATE, T-SEC-REST-PERMISSIONS, T-SEC-CAPS, T-E2E-FORM-CACHE | 2× geplant · 11× automatisiert – bestanden · 1× – |
| E08: E08.01–E08.12 | 12 | Updates und Wiederherstellung | Theme+Plugin (Update-Endpunkt); Doku (Administratorhandbuch) | 2, 9 | T-UNIT-UPDATE-SIGNATURE, T-UNIT-RELEASE-MANIFEST, T-E2E-UPDATE-NEGATIVE, T-UNIT-UPDATE-COMPAT, T-E2E-UPDATE, T-MAN-TEXT-REVIEW, T-UNIT-UPDATE-AUTO, T-UNIT-MIGRATION-SCHEMA, T-MAN-UPDATE, T-MAN-DOC-REVIEW | 8× geplant · 4× automatisiert – bestanden |
| E09: E09.01–E09.13 | 13 | Designwechsel und Vorlagen | Theme (Design-Manager); Doku (docs/designs/tradition.md) | 1b, 3, 4b | T-VIS-DESIGNS, T-MAN-DESIGN-REVIEW, T-E2E-DESIGN-SWITCH, T-UNIT-DESIGN-SNAPSHOT, T-E2E-DESIGN-CUSTOM-PARTS, T-E2E-INHERITANCE, T-E2E-PLUGIN-DEACTIVATE, T-E2E-THEME-SWITCH, T-SEC-PREVIEW, T-UNIT-PREVIEW-NOWRITE | 2× geplant · 10× automatisiert – bestanden · 1× – |
| E10: E10.01–E10.09 | 9 | Kompatibilität und technische Entscheidungen | Doku (docs/projekt/core-funktionen.md); Build/CI (tools/requirements.json); Theme+Plugin (languages/); Doku (ADR-012); Doku (docs/projekt/lizenzen.md); Plugin (Modul Formulare) | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-UNIT-REQUIREMENTS-SYNC, T-UNIT-I18N, T-MAN-TEXT-REVIEW, T-UNIT-LICENSE-REGISTER, T-MAN-LICENSE-REVIEW, T-SEC-UPLOAD | 3× geplant · 2× automatisiert – bestanden · 4× – |
| E11: E11.01–E11.13 | 13 | Nutzertests und Abnahmekriterien | Prozess; Prozess (docs/tests/nutzertests/); Doku (Backlog, Testkatalog) | 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-UX-REVIEW, T-USER-13, T-USER-14, T-USER-15, T-USER-16, T-USER-17, T-USER-18, T-USER-19, T-USER-20, T-USER-21, T-MAN-PHASE-REPORT, T-MAN-SCREENREADER, T-MAN-MOBILE-DEVICES | 13× geplant |
| E12: E12.01–E12.35 | 35 | Projektsteuerung | Doku (docs/projekt/backlog.md); Prozess; Doku (docs/projekt/anforderungsmatrix.md); Build/CI (tools/check-backlog); Doku (docs/berichte/); Doku (docs/berichte/vorlage-phasenbericht.md) | 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 | T-MAN-PROCESS-REVIEW, T-UNIT-BACKLOG-CONSISTENCY | 3× geplant · 32× – |

## 5. Zuordnung je Qualitätspunkt (Q1–Q6)

| Anforderungs-ID-Bereich | Anz. | Thema | Komponenten | Phase(n) | Abnahmetests (Test-IDs) | Teststatus-Zusammenfassung |
|---|---|---|---|---|---|---|
| Q1: Q1.01–Q1.05 | 5 | Entwurfsebene kollidiert nicht mit dem Site Editor | Theme (Einstellungs-Registry, Design-Manager) | 2, 4b | T-UNIT-REGISTRY-DRAFT, T-E2E-DRAFT-CONFLICT | 5× automatisiert – bestanden |
| Q2: Q2.01–Q2.06 | 6 | Demo entfernen löscht nichts Produktives | Plugin (Modul Demo) | 7 | T-UNIT-DEMO-FINGERPRINT, T-UNIT-DEMO-USAGE, T-E2E-DEMO-REMOVE | 6× automatisiert – bestanden |
| Q3: Q3.01–Q3.06 | 6 | Gleichzeitige Bearbeitung ohne stilles Überschreiben | Theme+Plugin (Core-Beitragssperre); Doku (docs/projekt/core-funktionen.md); Theme+Plugin (Einstellungs-Registry, REST wir-mittendrin/v1); Plugin (Module Formulare, Projekte, Veranstaltungen) | 1b, 2, 4b, 6 | T-E2E-CONCURRENCY, T-UNIT-OPTIMISTIC-LOCK | 1× geplant · 4× automatisiert – bestanden · 1× – |
| Q4: Q4.01–Q4.06 | 6 | Administration als eigenständige Premium-Anwendung | Theme (Admin-Shell, packages/admin-ui); Doku (docs/ux/) | 4a, 4b | T-VIS-ADMIN, T-A11Y-ADMIN, T-MAN-CODE-REVIEW, T-E2E-ADMIN-NAV, T-MAN-UX-REVIEW | 5× geplant · 1× automatisiert – bestanden |
| Q5: Q5.01–Q5.08 | 8 | Einsteigermodus konsequent für Laien | Theme (Einsteigermodus); Prozess (Nutzertests) | 4a, 4b, 6, 8 | T-MAN-UX-REVIEW, T-E2E-BEGINNER-EDITOR, T-MAN-TEXT-REVIEW, T-E2E-REVISIONS, T-USER-01, T-USER-13, T-USER-16, T-USER-18, T-USER-20 | 8× geplant |
| Q6: Q6.01–Q6.07 | 7 | Designbewertung an vollständigen Webseiten | Theme (Style Variations); Plugin (Modul Demo); Build/CI (wp-env, Staging); Prozess | 3, 7, 8 | T-VIS-SITE-GEMEINSCHAFT, T-VIS-SITE-LEBENSFREUDE, T-VIS-SITE-KLARHEIT, T-VIS-SITE-TRADITION, T-MAN-DESIGN-REVIEW, T-VIS-PATTERNS, T-VIS-DESIGNS | 2× geplant · 5× automatisiert – bestanden |

## 5a. Zuordnung Ergänzung W aus Freigabe 15 (W01–W13)

Barrierefreiheits-Werkzeugleiste für Besucher (Wortlaut in [Ergänzungen und Freigaben](ergaenzungen-freigaben.md)). Hauptkomponente: Barrierefreiheits-Werkzeugleiste (Theme und Begleitplugin, Aufteilung per ADR). Phasen vorläufig (Vorschlag Teilphase 7b, Prüfung in Phase 8, Handbücher in Phase 9).

| Anforderungs-ID-Bereich | Anz. | Thema | Komponenten | Phase(n) | Abnahmetests (Test-IDs) | Teststatus-Zusammenfassung |
|---|---|---|---|---|---|---|
| W01: W01.01–W01.16 | 16 | Grundanforderungen der Werkzeugleiste | Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens) | 7, 8 | T-E2E-TOOLBAR-VARIANTS, T-VIS-TOOLBAR, T-MAN-CODE-REVIEW, T-SEC-TOOLBAR-PRIVACY, T-E2E-TOOLBAR-KEYBOARD, T-A11Y-TOOLBAR, T-MAN-TOOLBAR-SCREENREADER, T-UNIT-TOOLBAR-SETTINGS, T-PERF-TOOLBAR | 7× geplant · 9× automatisiert – bestanden |
| W02: W02.01–W02.08 | 8 | Darstellungsvarianten | Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens); Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Theme (Admin-Shell, Bereich Barrierefreiheits-Werkzeugleiste) | 7, 8 | T-E2E-TOOLBAR-VARIANTS, T-VIS-TOOLBAR, T-UNIT-TOOLBAR-SETTINGS, T-E2E-TOOLBAR-ADMIN | 8× automatisiert – bestanden |
| W03: W03.01–W03.24 | 24 | Vorlesefunktion | Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens); Doku (docs/konzepte/werkzeugleiste); Doku (Handbücher) | 7, 8, 9 | T-E2E-TOOLBAR-SPEECH, T-UNIT-TOOLBAR-SPEECH, T-MAN-TOOLBAR-CONCEPT, T-SEC-TOOLBAR-PRIVACY, T-MAN-TOOLBAR-BROWSERS, T-MAN-DOC-REVIEW | 3× geplant · 21× automatisiert – bestanden |
| W04: W04.01–W04.06 | 6 | Schriftgrößenanpassung | Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens) | 7, 8 | T-E2E-TOOLBAR-FONTSIZE, T-MAN-CODE-REVIEW, T-VIS-TOOLBAR, T-MAN-TOOLBAR-ZOOM | 2× geplant · 4× automatisiert – bestanden |
| W05: W05.01–W05.18 | 18 | Kontrastmodi | Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens) | 7, 8 | T-E2E-TOOLBAR-CONTRAST, T-A11Y-TOOLBAR, T-VIS-TOOLBAR, T-MAN-CODE-REVIEW | 2× geplant · 16× automatisiert – bestanden |
| W06: W06.01–W06.11 | 11 | Weitere Lese- und Bedienungshilfen | Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens); Theme+Plugin (Barrierefreiheits-Werkzeugleiste) | 7, 8 | T-E2E-TOOLBAR-READING, T-A11Y-TOOLBAR, T-VIS-TOOLBAR | 11× automatisiert – bestanden |
| W07: W07.01–W07.09 | 9 | Einfache Sprache und Leichte Sprache | Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Theme+Plugin (Editor, Sprachfassungen); Theme (Patterns: Ganze Seiten) | 7, 8 | T-E2E-TOOLBAR-LANGUAGE, T-UNIT-TOOLBAR-LANGVERSIONS, T-VIS-PATTERNS, T-MAN-CODE-REVIEW | 1× geplant · 8× automatisiert – bestanden |
| W08: W08.01–W08.12 | 12 | Einstellungen für Besucher | Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Doku (Konzept, Datenschutz-Checkliste) | 7, 8, 9 | T-E2E-TOOLBAR-PERSIST, T-SEC-TOOLBAR-PRIVACY, T-MAN-DOC-REVIEW | 1× geplant · 11× automatisiert – bestanden |
| W09: W09.01–W09.19 | 19 | Administrationsoberfläche | Theme (Admin-Shell, Bereich Barrierefreiheits-Werkzeugleiste) | 7, 8 | T-E2E-TOOLBAR-ADMIN, T-E2E-ADMIN-NAV, T-UNIT-TOOLBAR-SETTINGS, T-MAN-UX-REVIEW, T-E2E-MODE-SWITCH | 1× geplant · 18× automatisiert – bestanden |
| W10: W10.01–W10.08 | 8 | Verbindung zum Barrierefreiheits-Assistenten | Theme (Editor-Hilfen, Barrierefreiheits-Assistent); Doku (Handbücher) | 7, 8 | T-UNIT-TOOLBAR-ASSISTANT, T-E2E-TOOLBAR-FONTSIZE, T-MAN-DOC-REVIEW | 1× geplant · 7× automatisiert – bestanden |
| W11: W11.01–W11.10 | 10 | Technische Architektur der Werkzeugleiste | Theme+Plugin (Barrierefreiheits-Werkzeugleiste); Doku (ADR); Theme (Barrierefreiheits-Werkzeugleiste, Design-Tokens); Theme (Admin-Shell, Bereich Barrierefreiheits-Werkzeugleiste); Theme+Plugin (Editor, Sprachfassungen); Doku | 7, 8, 9 | T-MAN-CODE-REVIEW, T-MAN-TOOLBAR-CONCEPT, T-UNIT-TOOLBAR-SETTINGS, T-E2E-TOOLBAR-ADMIN, T-MAN-DOC-REVIEW | 9× geplant · 1× automatisiert – bestanden |
| W12: W12.01–W12.19 | 19 | Tests und Qualitätssicherung der Werkzeugleiste | Build/CI (Tests Werkzeugleiste); Theme+Plugin (Barrierefreiheits-Werkzeugleiste) | 7, 8 | T-E2E-TOOLBAR-VARIANTS, T-MAN-TOOLBAR-SCREENREADER, T-VIS-TOOLBAR, T-A11Y-TOOLBAR, T-E2E-TOOLBAR-FONTSIZE, T-E2E-TOOLBAR-CONTRAST, T-E2E-TOOLBAR-READING, T-E2E-TOOLBAR-KEYBOARD, T-MAN-TOOLBAR-BROWSERS, T-E2E-TOOLBAR-SPEECH, T-E2E-TOOLBAR-PERSIST, T-MAN-TOOLBAR-ZOOM, T-PERF-TOOLBAR, T-SEC-TOOLBAR-PRIVACY, T-E2E-TOOLBAR-NOJS | 7× geplant · 12× automatisiert – bestanden |
| W13: W13.01–W13.15 | 15 | Dokumentation und Projektsteuerung der Werkzeugleiste | Doku (docs/entwicklungsplan.md); Doku (docs/projekt/backlog.md); Doku (docs/projekt/anforderungsmatrix.md); Doku (docs/adr/); Doku (Anwenderhandbuch); Doku (Administratorhandbuch); Doku (Entwicklerhandbuch); Doku (docs/tests/testkatalog.md); Doku (CHANGELOG.md); Doku (docs/konzepte/werkzeugleiste); Doku (prototypes/werkzeugleiste); Prozess; Theme+Plugin (Barrierefreiheits-Werkzeugleiste) | 7, 8, 9 | T-MAN-TOOLBAR-CONCEPT, T-MAN-DOC-REVIEW, T-MAN-PROCESS-REVIEW, T-MAN-DESIGN-REVIEW | 7× geplant · 1× manuell – bestanden · 7× – |

## 6. Komponente → Anforderungs-IDs

Zuordnung jeder Einzelkomponente (Namen gemäß Plan §4–§12, z. B. Design-Manager, Einstellungs-Registry, Seitenaufbau-Panel, Vorlagenbibliothek, `wir-mittendrin/slider`, Modul Projekte) zu den Backlog-Zeilen, in denen sie genannt ist. Zusammenhängende IDs werden als Bereich „von–bis“ angegeben; eine Zeile kann mehreren Komponenten zugeordnet sein. „(allgemein)“ = Kategorie ohne nähere Komponentenangabe (z. B. Querschnittsanforderungen an Theme oder Prozess).

### 6.1 Hauptkomponenten (≥ 5 Anforderungen) – 79 Komponenten

| Komponente | Kategorie(n) | Anz. | Anforderungs-IDs | Phase(n) |
|---|---|---|---|---|
| Admin-Shell | Theme, Theme+Plugin | 62 | A03.39, A05.01–A05.03, A05.07–A05.08, A05.11–A05.12, A05.14, A05.20–A05.23, A05.25–A05.26, A05.28–A05.29, A06.20, A17.16, A28.16, A30.17, A35.01–A35.12, A44.21, A47.14, E02.01–E02.03, E02.06, E02.10, E02.13–E02.17, E02.19, E02.22, E02.25, E02.28–E02.29, E05.01–E05.02, E05.04, E05.06–E05.07, E05.12, E07.14, Q4.01–Q4.05 | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 |
| Block-Styles | Theme | 14 | A03.24–A03.25, A13.20–A13.30, A44.14 | 3, 5 |
| Cockpit | Theme | 23 | A05.04, A08.01–A08.05, A08.08–A08.15, A08.18–A08.23, A14.32, A44.22, E02.27 | 4b, 5 |
| Cover-Block | Theme, Theme+Plugin | 25 | A11.01–A11.06, A11.08, A11.11–A11.27, A44.29 | 5 |
| Design-Export | Theme | 12 | A36.01–A36.07, A36.09–A36.12, A44.44 | 7 |
| Design-Manager | Theme | 42 | A03.19, A04.01, A04.94–A04.99, A05.06, A28.16, A35.01–A35.12, A41.16, E02.09, E05.11, E09.01–E09.12, Q1.01–Q1.05 | 2, 3, 4b |
| design.json | Theme | 16 | A04.02–A04.04, A04.06–A04.09, A04.11–A04.16, A04.18–A04.19, A41.16 | 2, 3, 5, 6, 8 |
| Editor-Plugin „Wir-mittendrin-Hilfe“ | Theme, Theme+Plugin | 7 | A14.31–A14.32, A29.23–A29.27 | 4b, 5 |
| Einrichtungsassistent | Theme, Theme+Plugin | 24 | A05.05, A07.01–A07.19, A07.30, A44.24, E01.16, E05.08 | 4b, 7 |
| Einsteigermodus | Theme | 29 | A05.51, A06.01–A06.10, A06.12–A06.14, A06.16–A06.19, A06.22, A10.55, A34.21, A44.25, Q5.01–Q5.07 | 2, 4a, 4b, 5, 8 |
| Einstellungs-Registry | Theme, Theme+Plugin, Plugin | 35 | A05.29, A05.33, A05.50, A27.09, A39.02–A39.06, E04.01–E04.14, E05.03, E05.05, E05.09–E05.10, Q1.01–Q1.05, Q3.03–Q3.05 | 2, 4b, 5 |
| Galerie-Block-Styles | Theme | 19 | A14.01–A14.06, A14.09, A14.14–A14.18, A14.20–A14.25, A44.33 | 5 |
| Global Styles | Theme | 38 | A03.23, A05.07, A17.01–A17.15, A17.17–A17.37 | 3, 4b |
| Hilfe-System | Theme, Theme+Plugin | 22 | A05.27, A05.33–A05.34, A05.50, A39.02–A39.16, A44.26, E02.26, E05.03 | 4b |
| Organisationskern | Theme, Theme+Plugin, Plugin | 14 | A07.03–A07.04, A07.09, A10.35, A13.13, A15.16–A15.18, A16.11–A16.13, A16.18, A23.05, A41.18 | 2, 3, 4b, 5, 6 |
| packages/admin-ui | Theme | 30 | A05.30–A05.32, A05.35–A05.48, A05.51, A35.13, E05.01–E05.02, E05.04, E05.06–E05.07, E05.12, Q4.01–Q4.05 | 4a, 4b |
| Patterns | Theme, Theme+Plugin | 105 | A03.22, A03.26, A10.01, A10.04–A10.41, A10.56, A11.07, A11.09–A11.10, A13.10–A13.15, A13.17–A13.18, A14.01–A14.06, A14.09, A14.14–A14.18, A14.20–A14.25, A18.23–A18.26, A19.10, A20.20–A20.24, A21.16–A21.19, A22.09–A22.13, A23.01, A24.01, A26.01–A26.03, A26.06–A26.10, A31.03, A34.20–A34.21, A44.27, A44.33 | 3, 4b, 5, 6 |
| Patterns: Aktuelles | Theme | 15 | A19.02–A19.09, A19.11–A19.13, A19.15–A19.17, A19.19 | 5 |
| Patterns: Boxen | Theme | 29 | A13.01–A13.09, A13.16, A13.19, A13.31–A13.46, A44.30, E06.10 | 5 |
| Patterns: Ganze Seiten | Theme | 26 | A09.03–A09.09, A09.11–A09.13, A09.15–A09.27, A09.30, A29.28, A44.28 | 5, 6 |
| Patterns: Kopfbereiche | Theme | 9 | A11.01–A11.06, A11.08, A11.27, A44.29 | 5 |
| Patterns: Startseiten | Theme | 8 | A09.31–A09.38 | 5 |
| Section Styles | Theme | 33 | A03.24, A04.10, A04.92, A13.01–A13.09, A13.16, A13.19, A13.31–A13.46, A44.14, A44.30, E06.10 | 3, 5 |
| Seitenaufbau-Panel | Theme, Theme+Plugin | 23 | A05.09, A07.20, A10.01–A10.02, A10.42–A10.45, E01.01–E01.14, E02.11 | 4b, 5 |
| Style Variation gemeinschaft | Theme | 17 | A04.20–A04.36 | 3 |
| Style Variation klarheit | Theme | 12 | A04.49–A04.60 | 3 |
| Style Variation lebensfreude | Theme | 12 | A04.37–A04.48 | 3, 5 |
| Style Variation tradition | Theme | 15 | A01.03, A04.61, A04.83–A04.90, A04.93, A44.42, A46.38–A46.39, A47.22 | 1b, 3, 5, 7, 8 |
| Style Variations | Theme | 25 | A03.19, A04.01–A04.04, A04.06–A04.09, A04.11–A04.16, A04.18–A04.19, A04.92, A44.15, A47.21, Q6.01–Q6.03, Q6.05, Q6.07 | 3, 5, 6, 7, 8 |
| Template Parts | Theme, Theme+Plugin | 10 | A03.21, A06.20, A15.16–A15.18, A16.11–A16.13, A16.18–A16.19 | 3, 4b |
| Template Parts footer-\* | Theme | 21 | A04.17, A16.01–A16.10, A16.14–A16.17, A16.20–A16.24, A44.17 | 3, 4b |
| Template Parts header-\* | Theme | 29 | A04.05, A15.01–A15.14, A15.19–A15.21, A15.23–A15.32, A44.16 | 3, 4b |
| Templates | Theme | 20 | A03.20, A19.02–A19.09, A19.11–A19.13, A19.15–A19.17, A19.19, A31.02–A31.03, A34.20, A44.13 | 2, 3, 5 |
| Theme (allgemein) | Theme | 22 | A03.01, A03.27, A03.38, A28.01–A28.13, A28.15, A28.18, A41.12, A41.14, A44.07, A44.20 | 2, 3, 5, 8 |
| theme.json | Theme | 40 | A03.23, A17.01–A17.15, A17.17–A17.37, A44.09, A44.18–A44.19 | 2, 3, 4b |
| Vorlagenbibliothek | Theme | 20 | A03.39, A05.10, A09.01–A09.02, A10.45, E02.12, E03.01–E03.14 | 4b, 5 |
| Werkzeuge | Theme | 12 | A36.01–A36.07, A36.09–A36.12, A44.44 | 7 |
| Block-Erweiterung Animation | Theme+Plugin, Plugin | 14 | A06.21, A10.54, A27.01–A27.05, A27.07–A27.13 | 4b, 5 |
| Block-Erweiterungen | Theme+Plugin | 21 | A10.47–A10.52, A11.12–A11.26 | 5 |
| Block-Supports | Theme+Plugin | 6 | A10.47–A10.52 | 5 |
| Capability-Matrix | Theme+Plugin | 17 | A34.01–A34.05, A34.07–A34.08, A34.10–A34.19 | 2, 4b, 6 |
| Integrationen | Theme+Plugin | 11 | A42.01–A42.11 | 6, 8 |
| Modul Datenschutz-Einbettung | Theme+Plugin, Plugin | 5 | A05.23, A30.12–A30.15 | 4b, 6 |
| Modul Mitgliedschaft | Theme+Plugin, Plugin | 10 | A03.36, A05.18, A24.01–A24.03, A24.06, A24.09, A24.11, A24.13, A44.39 | 4b, 5, 6 |
| Modul Partner | Theme+Plugin, Plugin | 22 | A03.33, A05.17, A10.22–A10.23, A13.18, A16.19, A22.01–A22.14, A44.37, E02.08 | 3, 4b, 5, 6 |
| Modul Personen | Theme+Plugin, Plugin | 28 | A03.32, A05.16, A10.20–A10.21, A13.12, A21.01–A21.21, A44.36, E02.07 | 4b, 5, 6 |
| Modul Projekte | Theme+Plugin, Plugin | 38 | A03.30, A05.13, A08.06, A08.16, A10.17, A13.10, A18.01–A18.27, A18.29, A18.32, A44.34, E02.04, Q3.06 | 4b, 5, 6 |
| Modul Veranstaltungen | Theme+Plugin, Plugin | 30 | A03.31, A05.15, A08.07, A08.17, A13.11, A20.01–A20.18, A20.26, A20.28–A20.30, A44.35, E02.05, Q3.06 | 4b, 5, 6 |
| Schnellstart-Assistenten | Theme+Plugin, Plugin | 13 | A05.05, A07.20–A07.30, A44.23 | 4b, 5, 6 |
| Theme+Plugin (allgemein) | Theme+Plugin | 92 | A01.01, A01.04–A01.05, A01.07, A03.02–A03.13, A03.16–A03.18, A03.37, A26.17, A28.14, A29.02–A29.11, A29.13–A29.16, A29.18, A29.20–A29.22, A30.02–A30.04, A30.07, A30.09, A32.01–A32.16, A32.18, A33.01–A33.16, A38.17, A41.02–A41.11, A41.13, A41.15, A41.17 | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 |
| Update-Endpunkt | Theme+Plugin | 13 | A45.15, E02.24, E08.01–E08.10, E08.12 | 2, 4b, 9 |
| wir-mittendrin/donation | Theme+Plugin, Plugin | 21 | A10.29, A11.09, A13.14, A23.01–A23.17, A44.38 | 5, 6 |
| wir-mittendrin/downloads | Theme+Plugin, Plugin | 16 | A10.31, A13.15, A24.07–A24.08, A26.05–A26.16 | 5, 6 |
| wir-mittendrin/event-list | Theme+Plugin | 7 | A10.19, A11.10, A20.20–A20.24 | 5, 6 |
| wir-mittendrin/form | Theme+Plugin, Plugin | 39 | A10.36, A25.01–A25.36, A29.12, A44.40 | 3, 5, 6, 8 |
| wir-mittendrin/slider | Theme+Plugin, Plugin | 63 | A10.05, A10.16, A10.23, A11.07, A12.01–A12.44, A14.07–A14.08, A19.18, A20.25, A29.17, A44.31–A44.32, E04.12, E06.03–E06.09 | 3, 4b, 5, 6, 8 |
| Vererbungsanzeige | Theme+Plugin | 13 | E04.01–E04.11, E04.13–E04.14 | 2, 4b |
| ImportExport | Plugin | 11 | A36.01–A36.03, A36.06–A36.07, A36.09–A36.12, A44.44, E02.23 | 4b, 7 |
| Modul Demo | Plugin | 34 | A36.08, A37.01–A37.21, A44.41, Q2.01–Q2.06, Q6.01–Q6.03, Q6.05, Q6.07 | 3, 7, 8 |
| Modul Formulare | Plugin | 58 | A03.34, A05.19, A24.10–A24.11, A25.01–A25.36, A30.08, A30.10–A30.11, A44.40, E02.20, E07.02–E07.06, E07.08–E07.13, E10.09, Q3.06 | 4b, 5, 6 |
| Modul SEO-Basis | Plugin | 12 | A05.24, A31.01, A31.06–A31.10, A31.12, A31.14–A31.16, E02.21 | 3, 4b, 6 |
| Modul Spenden | Plugin | 18 | A03.36, A05.18, A23.02–A23.04, A23.06–A23.17, A44.38 | 4b, 6 |
| Schlüsselverwaltung | Plugin | 11 | E07.02–E07.06, E07.08–E07.13 | 6 |
| Core-Lightbox (seit 7.0) | Plugin | 7 | A03.35, A14.13, A14.26–A14.29, A29.19 | 3, 5, 8 |
| Build/CI (allgemein) | Build/CI | 8 | A44.10–A44.11, A45.04, A45.07–A45.11 | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 |
| GitHub Actions | Build/CI | 10 | A43.02–A43.11 | 2, 3 |
| docs/administrator/ | Doku | 12 | A40.23–A40.33, A44.53 | 9 |
| docs/anwender/ | Doku | 22 | A40.02–A40.22, A44.52 | 8 (Entwurf), 9 |
| docs/berichte/ | Doku | 10 | E12.13–E12.21, E12.33 | 1b |
| docs/designs/tradition.md | Doku | 24 | A04.63–A04.82, A04.91, A46.38–A46.39, E09.13 | 1b, 7, 8 |
| docs/entwickler/ | Doku | 14 | A40.34–A40.46, A44.54 | 9 |
| docs/entwicklungsplan.md | Doku | 21 | A02.02, A02.04–A02.23 | 1 |
| docs/migration/ | Doku | 14 | A38.01–A38.13, A44.43 | 1b, 7 |
| docs/projekt/backlog.md | Doku | 9 | E12.01–E12.09 | 1b |
| docs/projekt/core-funktionen.md | Doku | 5 | A03.14, E10.01–E10.03, Q3.02 | 1b, 2 |
| docs/tests/manuell.md | Prozess | 19 | A43.12–A43.30 | 8 |
| docs/tests/nutzertests/ | Prozess | 24 | A43.31–A43.43, E11.02–E11.11, E11.13 | 2, 3, 4a, 4b, 5, 6, 7, 8, 9 |
| Nutzertests | Prozess | 16 | A01.06, A01.08, A06.11, A46.18–A46.28, A47.20, Q5.08 | 4b, 6, 8 |
| Prozess (allgemein) | Prozess | 106 | A01.02, A01.09–A01.10, A02.01, A02.24, A02.26, A03.40, A10.03, A14.30, A19.01, A24.12, A29.01, A29.29, A30.01, A30.16, A31.17, A33.17, A36.14, A38.14, A38.16, A39.01, A40.47, A41.01, A42.13–A42.14, A43.44, A44.01–A44.06, A44.45–A44.51, A44.59, A45.01–A45.03, A45.13–A45.14, A46.01–A46.17, A46.29–A46.37, A47.01–A47.12, A47.15, A47.17, A47.19, A47.23–A47.24, E06.01–E06.02, E06.11, E11.01, E12.10, E12.23–E12.32, E12.34–E12.35, Q6.06 | 1, 1b, 2, 3, 4a, 4b, 5, 6, 7, 8, 9 |

### 6.2 Weitere Komponenten (< 5 Anforderungen) – 86 Komponenten

| Komponente | Kategorie(n) | Anz. | Anforderungs-IDs |
|---|---|---|---|
| assets/fonts | Theme | 1 | A30.05 |
| assets/icons | Theme | 1 | A30.06 |
| Core | Theme | 1 | A31.05 |
| Entwurfsebene | Theme | 2 | E05.05, E05.10 |
| footer-klassisch | Theme | 2 | A04.61, A04.83 |
| header-klassisch | Theme | 2 | A04.61, A04.83 |
| Kontrast-Validator packages/contrast | Theme | 1 | A17.16 |
| Metadaten-Register | Theme | 3 | E03.05–E03.07 |
| Template Parts top-bar | Theme | 1 | A15.15 |
| Templates 404 | Theme | 1 | A09.29 |
| Templates front-page | Theme | 1 | E01.16 |
| Templates search | Theme | 1 | A09.28 |
| Templates single-vw_event | Theme, Theme+Plugin | 2 | A09.14, A20.26 |
| Templates single-vw_project | Theme, Theme+Plugin | 2 | A09.10, A18.29 |
| title-tag | Theme | 1 | A31.04 |
| Core-Breadcrumbs (7.0) | Theme | 2 | A15.22, A31.11 |
| alle Oberflächentexte | Theme+Plugin | 1 | A05.49 |
| Bereich Datenschutz | Theme+Plugin | 1 | A30.17 |
| Breadcrumbs | Theme+Plugin | 1 | A31.13 |
| Core-Beitragssperre | Theme+Plugin | 1 | Q3.01 |
| Core-Rollen | Theme+Plugin | 2 | A34.06, A34.09 |
| Cover-Block-Erweiterung | Theme+Plugin | 1 | E06.06 |
| Filter wir_mittendrin_admin_sections | Theme+Plugin | 1 | A05.28 |
| languages/ | Theme+Plugin | 2 | E10.05–E10.06 |
| Query Loop | Theme+Plugin | 1 | A19.10 |
| REST wir-mittendrin/v1 | Theme+Plugin | 4 | E07.14, Q3.03–Q3.05 |
| Templates archive-vw_project | Theme+Plugin | 1 | A18.27 |
| Templates single-vw_person | Theme+Plugin | 1 | A21.20 |
| wir-mittendrin/counter | Theme+Plugin, Plugin | 3 | A10.26, A13.17, A27.06 |
| wir-mittendrin/map-link | Theme+Plugin | 1 | A10.38 |
| wir-mittendrin/membership-tiers | Theme+Plugin, Plugin | 3 | A10.30, A24.04–A24.05 |
| wir-mittendrin/privacy-embed | Theme+Plugin, Plugin | 3 | A10.37, A11.11, A30.13 |
| wir-mittendrin/progress | Theme+Plugin, Plugin | 3 | A10.28, A18.30–A18.31 |
| Core-Tabs (7.1) | Theme+Plugin, Plugin | 2 | A10.33, A26.04 |
| Verwendungsindex | Theme+Plugin | 1 | E04.15 |
| Ähnliche Beiträge | Theme+Plugin | 1 | A31.13 |
| Block-Erweiterung Geräte-Sichtbarkeit | Plugin | 1 | A10.53 |
| Block-Erweiterung responsive Werte | Plugin | 3 | A06.15, A10.46, A28.17 |
| Blöcke wir-mittendrin/* | Plugin | 1 | A03.29 |
| Cockpit-Widgets | Plugin | 4 | A08.06–A08.07, A08.16–A08.17 |
| Medien-Metadaten Urheber | Plugin | 1 | A14.19 |
| Modul Downloads | Plugin | 2 | A03.36, A26.05 |
| Modulsystem | Plugin | 2 | A47.13, E02.18 |
| Plugin (allgemein) | Plugin | 2 | A03.28, A44.08 |
| wir-mittendrin/before-after | Plugin | 2 | A03.35, A14.10 |
| wir-mittendrin/event-calendar | Plugin | 1 | A20.19 |
| wir-mittendrin/event-ics | Plugin | 1 | A20.27 |
| wir-mittendrin/gallery-filter | Plugin | 3 | A03.35, A14.11–A14.12 |
| wir-mittendrin/query-filter | Plugin | 2 | A18.28, A19.14 |
| build-zip | Build/CI | 1 | A44.55 |
| CHANGELOG | Build/CI | 1 | A44.56 |
| CI | Build/CI | 1 | A44.12 |
| Lighthouse CI | Build/CI | 1 | A32.17 |
| Release | Build/CI | 1 | A45.15 |
| requirements.json | Build/CI | 1 | A44.56 |
| Staging | Build/CI | 2 | A38.15, Q6.04 |
| tools/check-backlog | Build/CI | 1 | E12.12 |
| tools/requirements.json | Build/CI | 2 | A03.15, E10.04 |
| wp-env | Build/CI | 3 | A38.15, A44.12, Q6.04 |
| Administratorhandbuch | Doku | 4 | A36.13, A42.12, E07.07, E08.11 |
| ADR-012 | Doku | 1 | E10.07 |
| ADR-015 | Doku | 1 | A42.12 |
| ADR-017 | Doku | 1 | E07.01 |
| Backlog | Doku | 2 | A47.18, E11.12 |
| Barrierefreiheitserklärung-Vorlage | Doku | 1 | A29.30 |
| CHANGELOG.md | Doku | 1 | A45.05 |
| docs/adr/ | Doku | 2 | A02.25, A47.16 |
| docs/analyse/referenz-wir-mittendrin/ | Doku | 3 | A01.03, A02.03, A04.62 |
| docs/berichte/vorlage-phasenbericht.md | Doku | 1 | E12.22 |
| docs/entwickler/release.md | Doku | 2 | A44.57, A45.06 |
| docs/projekt/anforderungsmatrix.md | Doku | 1 | E12.11 |
| docs/projekt/lizenzen.md | Doku | 2 | A45.12, E10.08 |
| docs/sicherheit/audit-1.0.md | Doku | 1 | A33.18 |
| docs/tests/performance.md | Doku | 1 | A32.17 |
| docs/tests/testkatalog.md | Doku | 1 | A43.01 |
| docs/ux/ | Doku | 3 | E05.13–E05.14, Q4.06 |
| Doku (allgemein) | Doku | 1 | A40.01 |
| GitHub Releases | Doku | 1 | A45.06 |
| Phasenberichte | Doku | 1 | A47.18 |
| Plan §13.1 | Doku | 1 | E07.01 |
| Plan §2 | Doku | 1 | A03.15 |
| Plan §20 | Doku | 1 | A43.01 |
| Plan §22 | Doku | 1 | A44.58 |
| SECURITY.md | Doku | 1 | A33.18 |
| Testkatalog | Doku | 1 | E11.12 |
| Spike | Prozess | 1 | E01.15 |

### 6.3 Verteilung nach Kategorie

| Kategorie | Anforderungen (mind. eine Komponente dieser Kategorie) |
|---|---|
| Theme | 612 |
| Theme+Plugin | 262 |
| Plugin | 354 |
| Build/CI | 28 |
| Doku | 161 |
| Prozess | 166 |

## 7. Phase → Anzahl Anforderungen

| Phase | Anforderungen (Phase genannt) | davon erste Phase | P1 / P2 / P3 (erste Phase) |
|---|---|---|---|
| 1 | 36 | 36 | 36 / 0 / 0 |
| 1b | 85 | 85 | 85 / 0 / 0 |
| 2 | 158 | 153 | 153 / 0 / 0 |
| 3 | 318 | 237 | 237 / 0 / 0 |
| 4a | 74 | 2 | 2 / 0 / 0 |
| 4b | 375 | 269 | 269 / 0 / 0 |
| 5 | 490 | 321 | 315 / 6 / 0 |
| 6 | 415 | 240 | 237 / 2 / 1 |
| 7 | 136 | 44 | 44 / 0 / 0 |
| 8 | 211 | 69 | 69 / 0 / 0 |
| 9 | 121 | 68 | 67 / 0 / 1 |

Stand: Phase 7 (29.11.2026), aus dem Backlog neu berechnet (Einträge A und E; Phasenangaben „a–b“ zählen jede Phase dazwischen).

## 8. P2-Umfang (Verschiebung nach 1.1 nur mit Abstimmung)

| ID | Anforderung | Phase | Test-IDs |
|---|---|---|---|
| A14.03 | Galerievariante: Masonry-Galerie | 5 | T-E2E-GALLERY, T-VIS-GALLERY |
| A14.05 | Galerievariante: Collage | 5 | T-E2E-GALLERY, T-VIS-GALLERY |
| A14.10 | Galerievariante: Vorher-Nachher-Vergleich | 5 | T-E2E-BEFORE-AFTER, T-A11Y-KEYBOARD, T-VIS-GALLERY |
| A14.11 | Galerievariante: Galerie mit Kategorien | 5 | T-E2E-GALLERY-FILTER, T-VIS-GALLERY |
| A14.12 | Galerievariante: Galerie mit Filterfunktion | 5 | T-E2E-GALLERY-FILTER, T-A11Y-KEYBOARD |
| A20.19 | Darstellung: Kalenderansicht | 5, 6 | T-E2E-EVENT-CALENDAR, T-A11Y-KEYBOARD, T-VIS-ARCHIVES |
| A25.35 | Optionale Proof-of-Work-Prüfung ohne externe Dienste | 6 | T-UNIT-FORM-SPAM, T-A11Y-FORMS |
| A27.08 | Optionaler Effekt: Optionaler Parallax-Effekt | 5 → **verschoben → 1.1** (Freigabe 12) | T-E2E-ANIMATION, T-PERF-LIGHTHOUSE |

## 9. P3 (außerhalb des Auftragsumfangs bzw. nach 1.0)

| ID | Anforderung | Hinweis |
|---|---|---|
| A42.11 | Zusammenarbeit mit Plugins für: WooCommerce, sofern technisch sinnvoll | P3 lt. Plan 22 (WooCommerce-Styling nach 1.0) |
| E10.06 | Formelle Übersetzung de_DE_formal | P3: aus Plan ADR-009, keine Auftragsanforderung |

## 10. Pflege und Konsistenzprüfung

- Die Matrix wird nach jeder Phase zusammen mit dem Backlog aktualisiert (Teststatus, Phasen, neue Test-IDs).
- Konsistenzregeln (Plan §27.2): jede Backlog-ID-Gruppe kommt in dieser Matrix vor; jede Test-ID aus Backlog und Matrix existiert im Testkatalog; IDs sind eindeutig.
- Prüfung am 27.11.2026 per Skript (einmalig in Phase 1b): bestanden. Ab Phase 2 übernimmt `tools/check-backlog` (Test T-UNIT-BACKLOG-CONSISTENCY) die Prüfung in der CI.

## Änderungsprotokoll

| Datum | Änderung |
|---|---|
| 27.11.2026 | Erstanlage aus dem Backlog (A01–A47, E01–E12, Q1–Q6) |
| 29.11.2026 | Phase 7: Teststatus-Zusammenfassung aus dem Backlog neu berechnet (A01, A04, A06, A36–A38, A44, A46, A47, E02, Q2, Q6); Phasenübersicht Abschnitt 7 unverändert |
| 29.11.2026 | Ergänzung W (Barrierefreiheits-Werkzeugleiste): Abschnitt 5a mit W01–W13 (171 Einträge); Phasenübersicht Abschnitt 7 zählt weiter nur A und E |
| 29.11.2026 | Teilphase 7b-2: Teststatus W01–W13 aus dem Backlog neu berechnet |
| 30.11.2026 | Freigabe 17: Teilphase 7b abgenommen; Teststatus W01–W13 unverändert |
| 30.11.2026 | Änderung W-1 (0.10.1): W03.21–W03.24 neu (Schnellfunktion „Vorlesen“ in der Leiste); W03 jetzt 24 Einträge |
| 30.11.2026 | Änderung K-1 (0.10.2): A15.33–A15.36 neu (Kopfbereich beim Scrollen); A15 jetzt 36 Einträge; neue Tests T-UNIT-HEADER-STICKY, T-E2E-HEADER-STICKY, T-VIS-HEADER-STICKY |
| 30.11.2026 | Freigabe 15 und 18: Phase 7, W-1 und K-1 abgenommen; Teststatus unverändert |
| 30.11.2026 | Freigabe 19: Phase 8 begonnen; Testmatrix `docs/tests/manuell.md` angelegt |
