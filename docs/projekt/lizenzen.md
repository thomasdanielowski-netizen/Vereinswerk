# Lizenzregister

Stand: 29.11.2026 · Status: **in Pflege** (Phase 7: Demo-Sets ergänzt; Phase 5b: Vorschaubilder ergänzt; Phase 5a: Vorlagenmedien ergänzt; Phase 3: Schriften, Wellenform, Platzhalterbilder; zuvor Gerüst aus Phase 1b). Grundlage: ADR-012 (Lizenz), ADR-010 (Schriften), ADR-011 (Demomedien), Projektauftrag Abschnitt 45, Ergänzung E10.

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
| Theme `wir-mittendrin` | – (noch kein Release) | GPL-2.0-or-later | ja | ADR-012; endgültig mit Freigabe 14 (29.11.2026) | entschieden |
| Plugin `wir-mittendrin-core` | – (noch kein Release) | GPL-2.0-or-later | ja | ADR-012; endgültig mit Freigabe 14 (29.11.2026) | entschieden |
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
| `markdown-it` – Auslieferung: Entwicklung (PDF der Handbücher) | 14.3.3 | MIT | ja | npm-Registry | Lizenz laut Paket geprüft (01.12.2026) |
| `@lhci/cli` (Lighthouse CI) – Auslieferung: Entwicklung | 0.16.1 | Apache-2.0 | Bewertung zu prüfen; nur Entwicklung | npm-Registry | geplant, Lizenz laut Registry geprüft |
| ESLint, Stylelint, Prettier, Jest – Auslieferung: Entwicklung | über `@wordpress/scripts` | zu prüfen | zu prüfen | – | geplant, Lizenz zu prüfen |
| `smtp-server` (SMTP-Testempfänger, ADR-024) – Auslieferung: Entwicklung | 3.21.7 | MIT-0 | ja | npm-Registry | **verwendet** (Teilphase 6b) |
| `mailparser` (SMTP-Testempfänger) – Auslieferung: Entwicklung | 3.15.0 | MIT | ja | npm-Registry | **verwendet** (Teilphase 6b) |
| `jsqr` (Prüfung der QR-Codes in Vitest und E2E) – Auslieferung: Entwicklung | 1.4.0 | Apache-2.0 | nur Entwicklung, nicht ausgeliefert | npm-Registry | **verwendet** (Teilphase 6b) |
| `@wordpress/*` (alle übrigen Skriptpakete von WordPress in den `package.json` von Theme, Plugin und `packages/admin-ui`, z. B. `@wordpress/a11y`, `@wordpress/api-fetch`, `@wordpress/block-editor`) – Auslieferung: Core (WordPress lädt sie selbst, der Build bündelt sie nicht) | mit WordPress 7.1 | GPL-2.0-or-later | ja | Teil von WordPress; Sammelzeile, geprüft von `tools/check-licenses.mjs` (8-1) | **verwendet** |
| `lighthouse` (Messung, Phase 8-3) – Auslieferung: Entwicklung | 13.6.0 | Apache-2.0 | nur Entwicklung, nicht ausgeliefert | `node_modules/lighthouse/package.json` (01.12.2026) | **verwendet** |
| `chrome-launcher` (Start von Chromium für Lighthouse) – Auslieferung: Entwicklung | 1.2.3 | Apache-2.0 | nur Entwicklung, nicht ausgeliefert | `node_modules/chrome-launcher/package.json` (01.12.2026) | **verwendet** |
| `ajv`, `ajv-formats` (Schema-Prüfung von theme.json) – Auslieferung: Entwicklung | 8.17.1, 3.0.1 | MIT | ja | `node_modules/*/package.json` (01.12.2026) | **verwendet** |
| `vite`, `vitest` (Build der UX-Entwürfe, JS-Unit-Tests) – Auslieferung: Entwicklung | 8.4.0, 5.1.2 | MIT | ja | `node_modules/*/package.json` (01.12.2026) | **verwendet** |
| `react`, `react-dom` (UX-Entwürfe in `prototypes/`) – Auslieferung: Entwicklung | 18.3.1 | MIT | ja | `node_modules/*/package.json` (01.12.2026) | **verwendet** |

## 3. Geplante PHP-Abhängigkeiten (Composer/Packagist)

Lizenzen laut Packagist-Metadaten (`https://repo.packagist.org/p2/<vendor>/<paket>.json`), abgefragt am 27.11.2026; angegeben ist die neueste stabile Version zu diesem Zeitpunkt.

| Bestandteil | Version (Abfrage) | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
| --- | --- | --- | --- | --- | --- |
| `bacon/bacon-qr-code` (EPC-QR-Code, ADR-008) – Auslieferung: Paket (Plugin `lib/bacon-qr-code`, nur Encoder/Common/Exception, Namespace-Prefix `WirMittendrin\Core\Vendor\` via Strauss; einzige Änderung: Kommentarzeile `phpcs:disable` für die Plugin-Check-Regel zu Ausnahmetexten) | 3.0.1 | BSD-2-Clause | ja (Copyright-Hinweis mitgeliefert: `lib/bacon-qr-code/LICENSE`) | Packagist; `tools/vendor/qr/` | **ausgeliefert** (Teilphase 6b) |
| `dasprid/enum` (Abhängigkeit von `bacon/bacon-qr-code`) – Auslieferung: Paket (Plugin `lib/dasprid-enum`, mit Prefix) | 1.0.7 | BSD-2-Clause | ja (Copyright-Hinweis mitgeliefert: `lib/dasprid-enum/LICENSE`) | Packagist | **ausgeliefert** (Teilphase 6b) |
| `brianhenryie/strauss` (Namespace-Prefixing) – Auslieferung: Entwicklung | 0.22.4 | MIT | ja | Packagist; nur in `tools/vendor/qr/composer.json` | **verwendet** (Teilphase 6b) |
| `wp-coding-standards/wpcs` – Auslieferung: Entwicklung | 3.4.1 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `phpcompatibility/phpcompatibility-wp` – Auslieferung: Entwicklung | 2.1.8 | LGPL-3.0-or-later (im minifizierten p2-Format vom Vorgängereintrag geerbt; im Repository zu bestätigen) | Bewertung zu prüfen; nur Entwicklung | Packagist p2 | geplant, Lizenz zu prüfen |
| `phpstan/phpstan` – Auslieferung: Entwicklung | 2.3.7 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `szepeviktor/phpstan-wordpress` – Auslieferung: Entwicklung | v2.0.4 | MIT | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| `phpunit/phpunit` – Auslieferung: Entwicklung | 13.4.8 | BSD-3-Clause | ja | Packagist p2 | geplant, Lizenz laut Registry geprüft |
| WordPress-Testsuite (PHPUnit-Integration in wp-env) – Auslieferung: Entwicklung | – | zu prüfen | zu prüfen | – | geplant, Lizenz zu prüfen |
| `wp-phpunit/wp-phpunit` (WordPress-Testsuite für PHPUnit) – Auslieferung: Entwicklung | 7.1.3 | GPL-2.0-or-later | ja | `vendor/composer/installed.json` (01.12.2026) | **verwendet** |
| `yoast/phpunit-polyfills` – Auslieferung: Entwicklung | 1.1.5 | BSD-3-Clause | ja | `vendor/composer/installed.json` (01.12.2026) | **verwendet** |
| `dealerdirect/phpcodesniffer-composer-installer`, `phpstan/extension-installer` – Auslieferung: Entwicklung | 1.2.1, 1.4.3 | MIT | ja | `vendor/composer/installed.json` (01.12.2026) | **verwendet** |

Hinweis: Die Versionsangaben aus den Registry-Abfragen sind nicht mit der Kompatibilitätsmatrix (ADR-002, z. B. PHP ≥ 8.3) abgeglichen; das geschieht in Phase 2.

## 4. Schriften

Stand 28.11.2026 (Phase 3). **Quelle:** Repository `google/fonts`, fester Commit `5026800714d07231937d92eb4cceabf06e05d74e` (`tools/fonts/fonts.json`). **Verarbeitung:** `tools/fonts/build-fonts.py` (fonttools 4.60.1, brotli 1.1.0): Achsen außer `wght` fixiert, je Schnitt zwei Teilmengen, Latin und Latin-Ext (`*-ext.woff2`, seit Freigabe 21 Teil vom 01.12.2026; Unicode-Bereiche in `fonts.json`), WOFF2 ohne Hinting. Nach OFL-1.1 ist das Ergebnis eine „Modified Version“; keine der gebündelten Familien führt einen Reserved Font Name (geprüft in `OFL.txt`), die Namen dürfen also bleiben. Ausgeliefert wird je Familie `OFL.txt` mit Copyright-Zeile in `themes/wir-mittendrin/assets/fonts/<familie>/`. Die Schriften werden **nicht** über Google Fonts geladen (keine externen Anfragen, geprüft in `tests/visual/`).

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Figtree (Gemeinschaft, Überschriften) | google/fonts `5026800714`, Figtree[wght].ttf → `figtree-normal{,-ext}.woff2` (wght 400–800) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/figtree` am angegebenen Commit; Copyright 2022 The Figtree Project Authors | **ausgeliefert** (Phase 3) |
| Nunito Sans (Gemeinschaft, Text; ersetzt Source Sans 3, ADR-010) | google/fonts `5026800714`, NunitoSans[YTLC,opsz,wdth,wght] + Italic → `nunito-sans-{normal,italic}{,-ext}.woff2` (wght 400–700; opsz 12, YTLC 500, wdth 100 fest) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/nunitosans` am angegebenen Commit; Copyright 2016 The Nunito Sans Project Authors; kein Reserved Font Name | **ausgeliefert** (Phase 3) |
| Fraunces (Lebensfreude, Überschriften) | google/fonts `5026800714`, Fraunces[SOFT,WONK,opsz,wght] → `fraunces-normal{,-ext}.woff2` (wght 400–800; opsz 72, SOFT 50, WONK 0 fest) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/fraunces` am angegebenen Commit; Copyright 2018 The Fraunces Project Authors | **ausgeliefert** (Phase 3) |
| Inter (Lebensfreude, Text) | google/fonts `5026800714`, Inter[opsz,wght] + Italic → `inter-{normal,italic}{,-ext}.woff2` (wght 400–700; opsz 14 fest) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/inter` am angegebenen Commit; Copyright 2020 The Inter Project Authors | **ausgeliefert** (Phase 3) |
| Atkinson Hyperlegible Next (Klarheit) | google/fonts `5026800714`, AtkinsonHyperlegibleNext[wght] + Italic → `atkinson-hyperlegible-next-{normal,italic}{,-ext}.woff2` (wght 400–800) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/atkinsonhyperlegiblenext` am angegebenen Commit; Copyright 2020–2024 The Atkinson Hyperlegible Next Project Authors | **ausgeliefert** (Phase 3) |
| Open Sans (Tradition; ersetzt die Schriftdateien der Referenzseite) | google/fonts `5026800714`, OpenSans[wdth,wght] + Italic → `open-sans-{normal,italic}{,-ext}.woff2` (wght 400–700; wdth 100 fest) | OFL-1.1 | Bündelung mit Software erlaubt bei Beilage des Lizenztexts (OFL-1.1 Bedingung 2); keine Codelizenz-Kollision | `ofl/opensans` am angegebenen Commit; Copyright 2020 The Open Sans Project Authors; kein Reserved Font Name | **ausgeliefert** (Phase 3) |
| Source Sans 3 | – | OFL-1.1, Reserved Font Name „Source“ | – | – | **nicht verwendet** (ersetzt durch Nunito Sans, ADR-010) |

## 5. Icons

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Eigenes lokales Icon-Set (`themes/wir-mittendrin/assets/icons/`, Registrierung über die Icon-API, Plan 3) | – | zu prüfen | zu prüfen | Quelle (selbst erstellt oder Drittset) noch nicht festgelegt | offen; **in Phase 3 werden keine Icons ausgeliefert** (die Designs nutzen keine Symbole). Festlegung mit den Modulen in Phase 5 |
| Icons der WordPress-Oberfläche (`@wordpress/icons`, Menü-Button, Editor) | mit WordPress 7.1 | GPL-2.0-or-later | ja | Teil von WordPress, nicht von Wir-mittendrin ausgeliefert | genutzt |

## 6. Demomedien

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Fotos der Demo-Sets Gemeinschaft, Lebensfreude, Klarheit (`plugins/wir-mittendrin-core/demo/{set}/medien/*.webp`, je 10 Fotos, zusammen 4,6 MB) | Phase 7 | CC0 1.0 (WordPress-Fotoverzeichnis, wordpress.org/photos) | ja | Auswahl von Hand über Kontaktbögen (`tools/demo/find-photos.mjs`), IDs in `tools/demo/fetch-media.mjs`; Quelle je Datei in `tools/demo/sets/{set}.credits.json` und `demo/{set}/LIZENZEN.md`; ohne Gesichter und ohne Marken; zugeschnitten und nach WebP umgewandelt (`tools/demo/convert-media.py`, Budget 2 MB je Set). Grundlage ist die Lizenzangabe des Verzeichnisses, keine Rechtsprüfung | **ausgeliefert** |
| Bilder des Demo-Sets Tradition (`demo/tradition/medien/*.webp`), Logos aller Sets (`demo/{set}/medien/logo.png`) | Phase 7 | CC0 (selbst erstellt) | ja | `tools/demo/placeholders.py`: gestaltete Platzhalter mit sichtbarem Hinweis „Platzhalter“; Tradition bewusst ohne Fotos, weil dort die Bilder des Vereins hingehören (A37.17) | **ausgeliefert** |
| Gemeinsame Dateien der Demo-Sets (`demo/_shared/`: person-1…6.jpg, partner-1…6.png, `dokumente/*.pdf`) | Phase 7 | CC0 (selbst erstellt) | ja | Personenbilder als abstrakte Silhouetten, Partnerlogos aus Grundformen, PDFs mit `tools/demo/make-pdfs.py` (als Beispiel gekennzeichnet) | **ausgeliefert** |
| Platzhalterbilder der Bewertungsseite (`tests/fixtures/review-site/media/*.jpg`, `logo.png`) | Phase 3 | CC0 (selbst erstellt, abstrakte Formen, sichtbarer Platzhalterhinweis) | ja | erzeugt mit `tools/fixtures/make-placeholders.py` (reproduzierbar); nur Testdaten, nicht im Produkt | **vorhanden** |
| Vorschaubild des Themes `themes/wir-mittendrin/screenshot.png` | seit Phase 2 | GPL-2.0-or-later (Teil des Themes) | ja | erzeugt von `tools/theme-screenshot.mjs` aus Theme-Name, Farben und eigenen Schriften (OFL-1.1, nur als Bild) | **verwendet** (Eintrag ergänzt 8-1) |
| Vorschaubilder der Designs `designs/{slug}/preview.jpg` | Phase 4b-1 | GPL-2.0-or-later (Teil des Themes) | ja | Aufnahmen der eigenen Bewertungsseite („Beispielverein Sonnenseite“) mit eigenen Texten und den Platzhalterbildern (CC0) | **verwendet** (Eintrag ergänzt 8-1) |
| Wellenform `themes/wir-mittendrin/assets/images/welle.svg` | Phase 3 | GPL-2.0-or-later (Teil des Themes, selbst gezeichnet; Abweichung A14) | ja | eigene Pfaddefinition, keine Übernahme von der Referenzseite | **ausgeliefert** |
| Platzhalterbilder der Vorlagen `themes/wir-mittendrin/assets/images/vorlagen/*.jpg` (banner, fest, garten, gemeinschaft, hochformat) | Phase 4b-2 | CC0 (selbst erstellt aus den Platzhaltern der Bewertungsseite, abstrakte Formen) | ja | abgeleitet aus `tests/fixtures/review-site/media/` (`tools/fixtures/make-placeholders.py`); die Prüfung vor dem Veröffentlichen erkennt sie als Platzhalter | **ausgeliefert** |
| Bilder der Beispielinhalte `plugins/wir-mittendrin-core/assets/samples/` (avatar-1…6.jpg, logo-1…6.png, projekt-1…3.jpg, termin-1…2.jpg; zusammen 176 KB) | Phase 6a | CC0 (selbst erstellt) | ja | `tools/fixtures/make-module-samples.py`: Personen als abstrakte Silhouetten (keine echten Personen), Logos aus Grundformen ohne Text und ohne echte Marken; Projekt- und Terminbilder sind Kopien der Platzhalterbilder der Vorlagen | **ausgeliefert** |
| Partner-Logos `vorlagen/logo-{1,2,3}.svg` und Kartenbild `vorlagen/karte.svg` | Phase 5a | GPL-2.0-or-later (Teil des Themes, selbst gezeichnet: einfache Formen und Text „Logo“ bzw. stilisierte Karte ohne echte Geodaten) | ja | eigene SVG-Pfade, keine Übernahme fremder Logos oder Kartendienste | **ausgeliefert** |
| Vorlagenvideo `themes/wir-mittendrin/assets/videos/vorlage.mp4` (52 KB, ohne Ton) und Standbild `vorlagen/video-poster.jpg` | Phase 5a | CC0 (selbst erzeugt) | ja | mit FFmpeg aus synthetischen Quellen (`lavfi`, Farbverläufe und Formen) erzeugt, H.264; Standbild = Bild bei Sekunde 2; kein fremdes Material | **ausgeliefert** |
| Vorschaubilder der Vorlagen `themes/wir-mittendrin/assets/previews/*.webp` (113 Dateien, 0,55 MB) und `manifest.json` | Phase 5b | GPL-2.0-or-later (Teil des Themes) | ja | Bildschirmfotos der eigenen Vorlagen im Design „Gemeinschaft“, erzeugt mit `tools/patterns/previews.mjs`; enthalten nur die oben genannten eigenen Platzhalterbilder, eigene Schriften (OFL, siehe oben) und Beispieltexte | **ausgeliefert** |
| Test-PDF `tests/fixtures/files/satzung.pdf` (193 Byte) | Phase 5b | CC0 (selbst erstellt, leere Seite) | ja | minimale PDF-Datei für die E2E-Tests des Blocks „Downloads“; nur Testdaten, nicht im Produkt | **vorhanden** |
| Bildschirmfotos der Handbücher `docs/anwender/bilder/*.png, *.jpg` | 01.12.2026 | GPL-2.0-or-later (eigene Aufnahmen der Oberfläche von WordPress und Wir-mittendrin) | ja | erzeugt mit `tools/handbuch/screenshots.mjs` aus einer Testinstallation mit der Demo „Tradition“ (selbst erstellte Platzhalterbilder, CC0) und WordPress-Oberfläche (GPL); keine Vereins- oder Personendaten | **vorhanden** |

## 7. Referenz-Ressourcen „Wir mittendrin e. V.“

Diese Ressourcen werden **nicht** im Produkt ausgeliefert. Sie dürfen in der Demo bzw. auf der Vereinsseite nur verwendet werden, wenn der Verein die Rechte nachweist (Plan 8.4, 19, 25). Bis dahin werden gekennzeichnete Platzhalter genutzt; Logo und Bilder lädt der Administrator selbst hoch. Es werden keine Ressourcen extern von der Referenzseite geladen und kein TYPO3-Code übernommen.

| Bestandteil | Version | Lizenz | GPL-kompatibel | Quelle/Nachweis | Status |
|---|---|---|---|---|---|
| Logo des Vereins | – | Rechte beim Verein | nicht relevant (keine Auslieferung im Produkt) | Rechtenachweis durch den Verein erforderlich | Nachweis ausstehend |
| Bilder der Referenzseite | – | Rechte beim Verein bzw. bei den Urhebern | nicht relevant (keine Auslieferung im Produkt) | Rechtenachweis durch den Verein erforderlich | Nachweis ausstehend |
| Originalschrift(en) der Referenzseite | – | zu prüfen | zu prüfen | Lizenznachweis durch den Verein erforderlich; sonst OFL-Alternative (ADR-010) | Nachweis ausstehend |
| PDFs und Dokumente der Referenzseite | – | Rechte beim Verein | nicht relevant | Inventar in `docs/migration/bestand.csv` (Phase 1b) | Nachweis ausstehend |
| Screenshots der Referenzseite (`docs/analyse/referenz-wir-mittendrin/`) | – | Rechte am Seiteninhalt beim Verein | nicht relevant (nur Analyse/Dokumentation) | Erstellung in Phase 1b zu Analysezwecken | offen |
