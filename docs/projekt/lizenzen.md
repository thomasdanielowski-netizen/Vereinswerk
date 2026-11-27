# Lizenzregister

Stand: 27.11.2026 · Status: **Gerüst** (Phase 1b). Es ist noch kein Code und keine Abhängigkeit im Repository installiert. Grundlage: ADR-012 (Lizenz), ADR-010 (Schriften), ADR-011 (Demomedien), Projektauftrag Abschnitt 45, Ergänzung E10.

## Regeln

- Jeder Bestandteil, der im Repository liegt oder in den Installationspaketen ausgeliefert wird, steht in diesem Register.
- Eine Lizenz wird nur eingetragen, wenn sie an einer genannten Quelle geprüft wurde; sonst steht dort „zu prüfen“.
- „GPL-kompatibel“ bezieht sich auf die Kombination mit GPL-2.0-or-later. Für reine Entwicklungswerkzeuge, die **nicht** in den ZIP-Paketen ausgeliefert werden, ist die Kompatibilität weniger kritisch, wird aber trotzdem bewertet.
- Angabe **Auslieferung** (in der Spalte Bestandteil): „Paket“ = in einer ZIP-Datei enthalten, „Entwicklung“ = nur im Repository/CI, „Core“ = zur Laufzeit von WordPress bereitgestellt (Einordnung je Paket in Phase 2 zu bestätigen).
- Statuswerte: `geplant, Lizenz zu prüfen` · `geplant, Lizenz laut Registry geprüft` · `eingebunden` · `verworfen`.
- Vor jedem Release (Phase 9) wird das Register mit den tatsächlichen Lockfiles (`package-lock.json`, `composer.lock`) abgeglichen, inklusive transitiver Abhängigkeiten der ausgelieferten Pakete.

## 1. Eigener Code

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Theme `vereinswerk` | – (noch kein Release) | GPL-2.0-or-later | ja | ADR-012; Bestätigung in E10 | vorläufig bestätigt |
| Plugin `vereinswerk-core` | – (noch kein Release) | GPL-2.0-or-later | ja | ADR-012; Bestätigung in E10 | vorläufig bestätigt |
| Interne Pakete `packages/*` (admin-ui, tokens, contrast, icons) | – | GPL-2.0-or-later (vorgesehen) | ja | Plan Abschnitt 5, ADR-012 | geplant |
| Dokumentation `docs/` | – | offen (eigene Lizenz für Doku nicht festgelegt) | – | – | offen |

## 2. Geplante JavaScript-Abhängigkeiten (npm)

Lizenzen laut `npm view <paket> license`, abgefragt am 27.11.2026 (angegeben ist die zu diesem Zeitpunkt aktuelle Version; die eingesetzte Version wird in Phase 2 festgelegt).

| Bestandteil | Version (Abfrage) | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
| --- | --- | --- | --- | --- | --- |
| `@wordpress/scripts` – Auslieferung: Entwicklung | 37.2.0 | GPL-2.0-or-later | ja | npm-Registry (`npm view`) | geplant, Lizenz laut Registry geprüft |
| `@wordpress/env` – Auslieferung: Entwicklung | 12.2.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@wordpress/components` – Auslieferung: Core (zu bestätigen) | 45.0.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@wordpress/data` – Auslieferung: Core (zu bestätigen) | 11.2.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@wordpress/dataviews` – Auslieferung: zu bestätigen (Core oder gebündelt) | 22.1.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@wordpress/interactivity` – Auslieferung: Core (zu bestätigen) | 8.2.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@wordpress/e2e-test-utils-playwright` – Auslieferung: Entwicklung | 3.3.0 | GPL-2.0-or-later | ja | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@playwright/test` – Auslieferung: Entwicklung | 1.65.1 | Apache-2.0 | Bewertung zu prüfen; nur Entwicklung | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@axe-core/playwright` – Auslieferung: Entwicklung | 4.14.1 | MPL-2.0 | Bewertung zu prüfen; nur Entwicklung | npm-Registry | geplant, Lizenz laut Registry geprüft |
| `@lhci/cli` (Lighthouse CI) – Auslieferung: Entwicklung | 0.16.1 | Apache-2.0 | Bewertung zu prüfen; nur Entwicklung | npm-Registry | geplant, Lizenz laut Registry geprüft |
| ESLint, Stylelint, Prettier, Jest – Auslieferung: Entwicklung | über `@wordpress/scripts` | zu prüfen | zu prüfen | – | geplant, Lizenz zu prüfen |

## 3. Geplante PHP-Abhängigkeiten (Composer/Packagist)

Lizenzen laut Packagist-Metadaten (`https://repo.packagist.org/p2/<vendor>/<paket>.json`), abgefragt am 27.11.2026; angegeben ist die neueste stabile Version zu diesem Zeitpunkt.

| Bestandteil | Version (Abfrage) | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
| --- | --- | --- | --- | --- | --- |
| `bacon/bacon-qr-code` (EPC-QR-Code, ADR-008) – Auslieferung: Paket (Plugin, mit Namespace-Prefix via Strauss) | v3.1.1 | BSD-2-Clause | ja (permissive Lizenz; Copyright-Hinweis mitliefern) | Packagist p2 | geplant, Lizenz laut Registry geprüft; Bibliothekswahl noch offen |
| `dasprid/enum` (Abhängigkeit von `bacon/bacon-qr-code` laut `require`) – Auslieferung: Paket (transitiv) | 1.0.7 | BSD-2-Clause | ja (Copyright-Hinweis mitliefern) | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `brianhenryie/strauss` (Namespace-Prefixing) – Auslieferung: Entwicklung | 0.32.0 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `wp-coding-standards/wpcs` – Auslieferung: Entwicklung | 3.4.1 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `phpcompatibility/phpcompatibility-wp` – Auslieferung: Entwicklung | 2.1.8 | LGPL-3.0-or-later (im minifizierten p2-Format vom Vorgängereintrag geerbt; im Repository zu bestätigen) | Bewertung zu prüfen; nur Entwicklung | Packagist p2 | geplant, Lizenz zu prüfen |
| `phpstan/phpstan` – Auslieferung: Entwicklung | 2.3.7 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `szepeviktor/phpstan-wordpress` – Auslieferung: Entwicklung | v2.0.4 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `phpunit/phpunit` – Auslieferung: Entwicklung | 13.4.8 | BSD-3-Clause | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| WordPress-Testsuite (PHPUnit-Integration in wp-env) – Auslieferung: Entwicklung | – | zu prüfen | zu prüfen | – | geplant, Lizenz zu prüfen |

Hinweis: Die Versionsangaben aus den Registry-Abfragen sind nicht mit der Kompatibilitätsmatrix (ADR-002, z. B. PHP ≥ 8.3) abgeglichen; das geschieht in Phase 2.

## 4. Schriften

Geprüft am 27.11.2026 im Repository `google/fonts` (Branch `main`): `ofl/<familie>/METADATA.pb` (Feld `license: "OFL"`) und `ofl/<familie>/OFL.txt` („licensed under the SIL Open Font License, Version 1.1“). Die Schriften werden **nicht** über Google Fonts geladen, sondern lokal ausgeliefert (ADR-010). Bezugsquelle und Version der gebündelten Dateien werden in Phase 3 festgelegt.

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Figtree (Design 1, Überschriften) | offen | OFL-1.1 | nicht als Codelizenz zu bewerten; OFL-1.1 erlaubt die Bündelung mit Software bei Beilage des Lizenztexts (Bedingung 2 der OFL-1.1) – Einordnung zu bestätigen | google/fonts `ofl/figtree`; Upstream github.com/erikdkennedy/figtree; Copyright 2022 The Figtree Project Authors | geplant, Lizenz geprüft |
| Source Sans 3 (Design 1, Text) | offen | OFL-1.1, **Reserved Font Name „Source“** | wie Figtree; **zusätzlich zu prüfen:** ob ein Subset (Latin + Latin-Ext, Plan 16) als „Modified Version“ den reservierten Namen nicht tragen darf (Bedingung 3 der OFL-1.1: gilt nur für den primären, Nutzern angezeigten Schriftnamen) | google/fonts `ofl/sourcesans3`; Upstream github.com/adobe-fonts/source-sans; Copyright 2010–2020 Adobe | geplant, Lizenz geprüft, RFN-Frage offen |
| Fraunces (Design 2, Überschriften) | offen | OFL-1.1 | wie Figtree | google/fonts `ofl/fraunces`; Upstream github.com/undercasetype/Fraunces; Copyright 2018 The Fraunces Project Authors | geplant, Lizenz geprüft |
| Inter (Design 2, Text) | offen | OFL-1.1 | wie Figtree | google/fonts `ofl/inter`; Upstream github.com/rsms/inter; Copyright 2020 The Inter Project Authors | geplant, Lizenz geprüft |
| Atkinson Hyperlegible Next (Design 3) | offen | OFL-1.1 | wie Figtree | google/fonts `ofl/atkinsonhyperlegiblenext`; Upstream github.com/googlefonts/atkinson-hyperlegible-next; Copyright 2020–2024 The Atkinson Hyperlegible Next Project Authors | geplant, Lizenz geprüft |
| Open Sans (Design 4 „Tradition“, Text und Überschriften; ersetzt die Schriftdateien der Referenzseite) | offen (variable Schrift `OpenSans[wdth,wght]`) | OFL-1.1 (kein Reserved Font Name im Lizenztext) | wie Figtree | google/fonts `ofl/opensans` (METADATA.pb `license: "OFL"`, OFL.txt: „Copyright 2020 The Open Sans Project Authors“), geprüft am 27.11.2026 | geplant, Lizenz geprüft |
| Schrift Design 4 „Tradition“ | offen | zu prüfen | zu prüfen | ergibt sich aus der Analyse der Referenzseite (Phase 1b); Originalschrift nur bei nachgewiesener Lizenz, sonst OFL-Alternative | offen |

Bei Auslieferung: `assets/fonts/{familie}/LICENSE` (OFL-Text inkl. Copyright-Zeile) je Familie (Plan Abschnitt 5).

## 5. Icons

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Eigenes lokales Icon-Set (`themes/vereinswerk/assets/icons/`, Registrierung über die Icon-API, Plan 3) | – | zu prüfen | zu prüfen | Quelle (selbst erstellt oder Drittset) noch nicht festgelegt | offen |

## 6. Demomedien

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Demo-Sets `demo/{design}/` | – | CC0 oder selbst erstellt (ADR-011) | – | Lizenznachweis je Datei in `demo/{design}/` | noch keine Medien vorhanden |

## 7. Referenz-Ressourcen „Wir mittendrin e. V.“

Diese Ressourcen werden **nicht** im Produkt ausgeliefert. Sie dürfen in der Demo bzw. auf der Vereinsseite nur verwendet werden, wenn der Verein die Rechte nachweist (Plan 8.4, 19, 25). Bis dahin werden gekennzeichnete Platzhalter genutzt; Logo und Bilder lädt der Administrator selbst hoch. Es werden keine Ressourcen extern von der Referenzseite geladen und kein TYPO3-Code übernommen.

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Logo des Vereins | – | Rechte beim Verein | nicht relevant (keine Auslieferung im Produkt) | Rechtenachweis durch den Verein erforderlich | Nachweis ausstehend |
| Bilder der Referenzseite | – | Rechte beim Verein bzw. bei den Urhebern | nicht relevant (keine Auslieferung im Produkt) | Rechtenachweis durch den Verein erforderlich | Nachweis ausstehend |
| Originalschrift(en) der Referenzseite | – | zu prüfen | zu prüfen | Lizenznachweis durch den Verein erforderlich; sonst OFL-Alternative (ADR-010) | Nachweis ausstehend |
| PDFs und Dokumente der Referenzseite | – | Rechte beim Verein | nicht relevant | Inventar in `docs/migration/bestand.csv` (Phase 1b) | Nachweis ausstehend |
| Screenshots der Referenzseite (`docs/analyse/referenz-wir-mittendrin/`) | – | Rechte am Seiteninhalt beim Verein | nicht relevant (nur Analyse/Dokumentation) | Erstellung in Phase 1b zu Analysezwecken | offen |
