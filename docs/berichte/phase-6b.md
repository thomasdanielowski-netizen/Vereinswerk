# Phasenbericht Teilphase 6b – Formulare, Spenden, Datenschutz, SEO-Basis, Integrationen

| Feld | Wert |
|---|---|
| Phase | 6b – zweiter und letzter Teil von Phase 6 „Module“ (Plan §6.2, §7, §12, §13–13.3, §14, §16, §22; Plan „Teilphase 6b“ mit Freigabe 13) |
| Zeitraum | 29.11.2026 |
| Branch | `claude/phase-6b-formulare` (von `claude/phase-6a-module`) |
| Freigabe | **freigegeben am 29.11.2026 (Freigabe 14)**, mit Korrektur 0.8.1; Prüfung auf der Testinstallation durch den Auftraggeber bestätigt |
| Stand | Version **0.8.0**; CI-Lauf **46236345107** mit Baseline: **16 von 16 Jobs grün** (GitHub Actions läuft wieder), Referenzbilder übernommen; Prüflauf **46238957537**: **16 von 16 grün** (Abschnitt 4) |
| Verfasst von | Claude (Projektteam) |
| Freigabe von 6b | ausstehend |

> **Hinweis zum Teststatus:** Alle Tests in diesem Bericht sind automatisiert. Sie liefen lokal und in der CI in nachgebildeten Browsern (Chromium, Firefox, WebKit) – „emuliert“ –, lokal mit SQLite, in der CI zusätzlich mit MariaDB. Es gab keine Tests mit Menschen, keine Screenreader-Stichproben und keine echten Geräte. Der Header-Cache (LiteSpeed-ähnlich) ist **emuliert**; WP Super Cache, Yoast SEO, Complianz und WP Mail SMTP liefen als **echte Plugins**.

---

## Kurzfassung

- **Formulare ohne fremde Dienste:** Formulare entstehen im Editor aus Feldblöcken (Text, mehrzeilig, E-Mail, Telefon, Auswahlliste, Mehrfachauswahl, Kontrollkästchen, Datum, Datenschutz-Einwilligung) – mit Vorlagen für Kontakt, Mitgliedschaftsanfrage, Beitrittsantrag, Veranstaltungsanfrage, Ehrenamt und „individuell“. Absenden klappt **mit und ohne JavaScript** und **mit Seiten-Cache**; Fehler stehen am Feld und in einer Übersicht, die Eingaben bleiben erhalten.
- **Spamschutz ohne Captcha:** signiertes Token (cachefest), Honeypot, Mindestausfüllzeit, Herkunftsprüfung, Rate Limit mit gehashter IP; Proof-of-Work als Zusatz, **standardmäßig aus** (Freigabe 13).
- **Speichern ist standardmäßig aus.** Eingeschaltet werden Nachrichten **verschlüsselt** gespeichert (XChaCha20-Poly1305, Schlüssel mit eigenem Hauptschlüssel aus der `wp-config.php`) und nach einer Frist automatisch gelöscht. Schlüsselwechsel und Wiederherstellungsschlüssel sind getestet; Einsendungen sind auf keinem geprüften Weg öffentlich.
- **Spendenbox** mit Bankverbindung aus den Vereinsdaten, „IBAN kopieren“ und **GiroCode (EPC-QR)** – serverseitig als SVG, ohne Zahlungsdaten. Der QR-Code wurde in den Tests zurückgelesen und inhaltlich geprüft.
- **Datenschutz:** YouTube, Vimeo, Karten und andere Einbettungen laden **erst nach einem Klick** (vorher keine Anfrage an fremde Hosts); mit Complianz übernimmt das Einwilligungs-Plugin. Neue **Datenschutz-Checkliste** in der Verwaltung („keine Rechtsberatung“).
- **SEO-Basis** (Beschreibung, Vorschaubild, strukturierte Daten) nur, solange kein SEO-Plugin aktiv ist – mit Yoast SEO keine doppelten Angaben.
- **Verwaltung:** vier neue Bildschirme (Formulare, Spenden, Datenschutz, Suchmaschinen), Hinweise im Cockpit, Schnellstart „Kontaktseite“ und „Spendenseite“, zehn neue Vorlagen.
- **Tests (lokal):** PHPUnit 262 (Abdeckung der Modul-Logik **86,0 %**), Vitest 87, E2E Chromium 102/102 (alle Specs), neue Specs zusätzlich in Firefox und WebKit; visuelle Prüfung der neuen Vorlagen in 4 Designs × 5 Breiten.
- **CI wieder verfügbar:** Lauf 46236345107 mit allen 16 Jobs grün (PHPUnit unter PHP 8.3/8.4/8.5, Abdeckung 86,1 %; E2E in drei Engines; MariaDB). Der MariaDB-Job ist jetzt **blockierend** und prüft zusätzlich Formularspeicherung und Termin-Tabelle.
- **Offen:** Nutzertest-Runde 2 (vorbereitet), Screenreader, echte Geräte.

---

## 1. Umgesetzte Funktionen

### 1.1 Webseite (Bildschirmfotos, 1440 px bzw. 390 px, emuliert in Chromium)

| Bild | Inhalt |
|---|---|
| ![Kontakt](phase-6b/01-kontakt-gemeinschaft.jpg) | Seitenvorlage „Kontakt mit Formular“ (Gemeinschaft): Anschrift und Ansprechpersonen, Kontaktformular mit Pflichtangaben und Datenschutz-Einwilligung |
| ![Fehler](phase-6b/02-formular-fehler-klarheit.jpg) | Formular nach dem Absenden mit Fehlern (Klarheit, 390 px): Übersicht mit Sprunglinks oben, Fehlertext am Feld, Eingaben bleiben stehen |
| ![Gesendet](phase-6b/03-formular-gesendet-lebensfreude.jpg) | Nach dem Absenden (Lebensfreude): Bestätigung an der Stelle des Formulars, Fokus springt dorthin |
| ![Spenden](phase-6b/04-spenden-tradition.jpg) | Seitenvorlage „Spenden online“ (Tradition): Spendenbox mit IBAN in Vierergruppen, „IBAN kopieren“, GiroCode, Beispielbeträge als Hinweis, Spendenbescheinigung |
| ![Beitritt](phase-6b/05-beitrittsantrag-klarheit.jpg) | Abschnitt „Beitrittsantrag“ (Klarheit): eigene Pflichtangaben und Hinweis „verbindlich“ (die Mitgliedschaftsanfrage ist ausdrücklich unverbindlich) |
| ![Einbettung](phase-6b/06-einbettung-gemeinschaft.jpg) | Eingebettetes Video vor dem Klick: Dienstname, Hinweis mit Link zur Datenschutzerklärung, „Inhalt von YouTube laden“, Link zum Dienst |

### 1.2 Verwaltung und Editor

| Bild | Inhalt |
|---|---|
| ![Editor](phase-6b/07-editor-formular.jpg) | Formular im Editor: Feldblöcke, rechts „Versand und Speicherung“ (Empfänger, Meldung nach dem Absenden, Bestätigungs-E-Mail, Speicherung, Testversand) |
| ![Formulare](phase-6b/08-verwalten-formulare.jpg) | Webseite verwalten › Formulare: Standard-Empfänger und Speicherdauer (Rate Limit und Proof-of-Work im Expertenmodus), Verschlüsselung (Hinweis zur wp-config.php, Wiederherstellungsschlüssel, Datenschlüssel wechseln), gespeicherte Nachrichten |
| ![Datenschutz](phase-6b/09-datenschutz-checkliste.jpg) | Webseite verwalten › Datenschutz: Einbettungsmodus und Checkliste, was die Webseite lädt und speichert (mit erkannten Plugins) |
| ![Schnellstart](phase-6b/10-schnellstart-kontaktseite.jpg) | Schnellstart „Meine Kontaktseite“: Titel und Empfänger, dann ein Entwurf mit neuem Kontaktformular |

- **Feldblock** mit neun Varianten; je Feld Beschriftung, Platzhalter, Hilfetext, Pflicht, Auswahlmöglichkeiten bzw. frühester/spätester Tag. Der technische Name entsteht aus der Beschriftung. Reihenfolge per Ziehen und über die Pfeile (E2E). **Kein Datei-Upload** (E10.09).
- **Block „Formular“** auf Seiten: vorhandenes Formular wählen oder eines aus einer Vorlage anlegen. In Vorlagen genügt die Formularart; dann wird das erste passende Formular gezeigt.
- **Spendenbox** mit Verwendungszweck (auf Projektseiten der Projekttitel), Beispielbeträgen nur als Text, PayPal- und Plattform-Links, Hinweisen zu Bescheinigung und Gemeinnützigkeit aus den Vereinsdaten.
- **Feld „Beschreibung für Suchmaschinen“** im Editor (nur ohne SEO-Plugin), mit Zeichenzähler.
- **Cockpit:** Karte „Neue Nachrichten“ (nur Administration), Hinweise „Schlüssel nicht in wp-config.php“, „Wiederherstellungsschlüssel fehlt“, „Schlüssel passt nicht“, „sodium fehlt“, „letzter Versand fehlgeschlagen“.
- **Schnellstart** „Meine Kontaktseite“ und „Meine Spendenseite“ (A07.27/28) – jetzt zehn Abläufe.
- **Vorlagen (10 neu, 149 Vorschaubilder, 0,82 MB):** Abschnitte Kontakt mit Formular, Kontaktformular, Ehrenamt, Veranstaltungs-/Raumanfrage, Mitgliedschaftsanfrage, Beitrittsantrag, Spendenbox; Seiten „Kontakt mit Formular“, „Spenden online“, „Mitglied werden mit Formular“. Die statischen Fassungen aus Phase 5 bleiben; in ganzen Seiten werden „Bankverbindung“ und „Kontakt“ bei eingeschaltetem Modul gegen die Fassung mit Spendenbox bzw. Formular getauscht.

### 1.3 Serverseite und Schnittstellen

- **Schlüsselverwaltung** (`Modules/Forms/Crypto/Keyring`, ADR-017): Datenschlüssel je Generation, mit dem Hauptschlüssel verpackt; Hauptschlüssel aus `WIR_MITTENDRIN_ENCRYPTION_KEY` (sonst Zufallsschlüssel in der Datenbank mit Hinweis), **nie aus den WordPress-Salts**; automatisches Umpacken beim Hauptschlüsselwechsel (`…_PREVIOUS`); Wechsel des Datenschlüssels mit Neuverschlüsselung in Stapeln per Cron; Wiederherstellungsschlüssel (`WMR1-…`) über ein Schlüsselpaar, das auch spätere Datenschlüssel abdeckt. WP-CLI `wp wir-mittendrin keys status|generate-constant|rotate-dek|rotate-kek|recovery-key|restore`.
- **Formular-REST:** `GET /forms/{id}/token` (frisches Token, `no-store`), `POST /forms` (aus Vorlage), `POST /forms/{id}/test` (Testversand), `GET|DELETE /forms/submissions[/{id}]` (nur Administration, `no-store`), `/keys…`. Abgeschickt wird per normalem POST an die Seite selbst (Abweichung, Abschnitt 2).
- **Einsendungen** (`vw_submission`): privat, eigenes Recht nur für Administratoren, nicht in REST, Suche, Feed, Sitemap, oEmbed, WXR; täglicher Löschlauf; Datenschutz-Export und -Löschung je E-Mail-Adresse über einen HMAC der Adresse; Textbaustein für die Datenschutzerklärung.
- **Spenden:** EPC069-12-Inhalt (Version 002, UTF-8, ohne Betrag), QR-Code mit `bacon/bacon-qr-code` (Namensraum per Strauss präfixiert, nur Encoder), SVG als Pfad, gecacht.
- **Mitgliedschaft:** Modul mit zwei Formulararten und Filter `wir_mittendrin_membership_providers` (externes Plugin übernimmt den Platz); Mitgliederverwaltung, SEPA und Beitragseinzug bleiben bewusst außen vor (Plan §3, OE-04).
- **Einbettungen:** `render_block` für `core/embed`, externe `core/video` und iframes in `core/html`; Platzhalter ohne Anfrage an den Dienst; nach dem Klick `youtube-nocookie.com`; Modus „Zwei Klicks“ (Standard), „Einwilligungs-Plugin“, „Direkt“ (mit Warnung).
- **SEO-Basis und Integrationen:** gemeinsame Erkennung von SEO-, Einwilligungs-, Cache-, Mehrsprachigkeits- und SMTP-Plugins; Polylang (übersetzbare Inhaltstypen), `wpml-config.xml`; Seiten mit Formularen sind cachefest, Token- und Einsendungsrouten senden `no-store`.
- **Filter (dokumentiert):** `wir_mittendrin_form_spam_checks`, `wir_mittendrin_encryption_key`, `wir_mittendrin_donation_providers`, `wir_mittendrin_membership_providers`, `wir_mittendrin_seo_plugin` u. a. (`docs/entwickler/schnittstellen.md`).

### 1.4 Testumgebung und Dokumentation

- **SMTP-Testempfänger** in Node (`tools/local-env/smtp-sink.mjs`), weil Mailpit hier nicht herunterladbar ist (ADR-024); E-Mails landen als JSON in `.local/mail/`.
- **Echte Plugins** in den E2E-Tests (von downloads.wordpress.org): WP Super Cache 3.1.5, Yoast SEO 28.9, Complianz 7.5.9, WP Mail SMTP 4.10.5. **Header-Cache emuliert** über einen kleinen Proxy (`tools/local-env/cache-proxy.mjs`).
- **Doku:** ADR-006/008/014/015/017/024 (Umsetzung 6b), `schnittstellen.md`, neue Anleitungen `docs/testinstallation/schluesselverwaltung.md` (für Administratoren, E07.07) und `integrationen.md` (getestet / grundsätzlich möglich, A42.12), Lizenzregister, CHANGELOG 0.8.0, readme-Dateien, Testkatalog „Ergebnisse 6b“, Backlog und Matrix.
- **Nutzertest-Runde 2 vorbereitet:** `docs/tests/nutzertests/runde-2/` mit den Szenarien 4, 5, 7, 9, 16, 17, 20, 22, Ablauf, Protokollvorlage und Testinhalten.

---

## 2. Technische Entscheidungen

| Entscheidung | Begründung | Beleg |
|---|---|---|
| **Abweichung:** Absenden per normalem POST an die Seite selbst (mit und ohne JavaScript), nicht an `admin-post.php` und nicht per `fetch` | ein Weg für alle Fälle; Fehler und Eingaben erscheinen im Zusammenhang der Seite ohne Zwischenspeicher; keine zweite öffentliche Absende-Schnittstelle. JavaScript holt nur ein frisches, einmaliges Token. | ADR-006 „Umsetzung“, `forms.spec.js` |
| Zwei Token-Arten: Seiten-Token 7 Tage, je Stunde gleich (cachefest, mehrfach verwendbar); frisches Token 2 Stunden, einmalig, mit Mindestzeit | Seiten-Caches liefern dieselbe Seite an viele Besucher; ohne JavaScript bleibt das Formular trotzdem nutzbar | `FormsTest`, Cache-Matrix in `forms.spec.js` |
| Eigenes Geheimnis für Tokens und eigener Hauptschlüssel – nie `wp_salt()` | Wechsel der WordPress-Sicherheitsschlüssel macht weder Formulare noch gespeicherte Nachrichten unbrauchbar (E07.02) | `KeyringTest` (Salt-Wechsel) |
| **Geändert gegenüber dem ADR-Vorschlag:** Wiederherstellung über ein Schlüsselpaar (`crypto_box_seal`) | der Wiederherstellungsschlüssel bleibt auch nach späteren Datenschlüssel-Wechseln gültig; er muss nur einmal aufbewahrt werden | ADR-017, `KeyringTest` |
| Unlesbare Einträge werden markiert, nie gelöscht | ein falscher Schlüssel darf keine Daten zerstören (E07.04) | `KeyringTest` |
| Ein Feldblock mit neun Varianten statt neun Blöcke | eine Stelle für Beschriftung, Pflicht, Hilfe und Prüfung; Umwandeln zwischen Feldtypen im Editor | ADR-006, `FormsTest`, T-E2E-FORM-BUILDER |
| Formulare als eigener, nicht öffentlicher Inhaltstyp; Server prüft nur die gespeicherte Definition | manipulierte Felder im Browser haben keine Wirkung; ein Formular kann auf mehreren Seiten stehen | `FormsTest` |
| QR-Code serverseitig mit präfixierter Bibliothek, SVG-Ausgabe eigener Code | keine JavaScript-Bibliothek im Frontend, keine Namenskonflikte mit anderen Plugins | ADR-008, Vitest `donation-qr` (jsQR liest zurück) |
| Einbettungen: Platzhalter mit `<template>`, Skript nur bei Bedarf | null Anfragen an fremde Hosts vor dem Klick; ohne JavaScript ein Link | T-E2E-PRIVACY-EMBED |
| SEO-Ausgabe nur ohne SEO-Plugin, eine gemeinsame Erkennung | keine doppelten Angaben; schließt die Lücke bei The SEO Framework aus 6a | ADR-014, T-E2E-SEO mit Yoast |
| SMTP-Testempfänger in Node statt Mailpit | Mailpit hier nicht herunterladbar; gleich lokal und in der CI | ADR-024 |

---

## 3. Durchgeführte Tests

| Test | Umfang | Art |
|---|---|---|
| PHPUnit | 262 Tests (neu: `KeyringTest` 12, `FormsTest` 20, `DonationsTest` 6, `PrivacySeoTest` 8, `Admin6bTest` 3, `RestPermissionsTest` 4 – alle Routen von Theme und Plugin mit echter Rechteprüfung; angepasst `ModulesTest`, `ContentModulesTest`); Abdeckung der Modul-Logik mit pcov | automatisiert, lokal |
| Vitest | 87 Tests (neu: `donation-qr.test.js` – QR-Codes mit jsQR zurückgelesen und mit dem EPC-Inhalt verglichen; `form-pow.test.js` 4) | automatisiert, lokal |
| E2E neu | `forms.spec.js` (8): ohne JavaScript absenden mit beiden E-Mails; mit JavaScript frisches Token nur einmal; Fehlerübersicht, `aria-invalid`, Eingaben bleiben; Honeypot, abgelaufenes Token, Rate Limit; **Cache-Matrix** {Header-Cache emuliert, WP Super Cache} × {JavaScript an, aus}; Formular im Editor aufbauen mit Testversand; Einsendungen auf 9 öffentlichen Wegen geprüft. `modules-6b.spec.js` (7): Spendenbox (IBAN kopieren, QR-Code gelesen), Einbettung ohne Anfrage vor dem Klick, Complianz, Yoast SEO, WP Mail SMTP, Verwaltungsbildschirme mit axe, Schnellstart Kontakt- und Spendenseite | automatisiert, emuliert, lokal |
| E2E angepasst | `quick-start.spec.js` (zehn Abläufe) | automatisiert, emuliert, lokal |
| T-VIS-PATTERNS, T-A11Y-FORMS (`forms.visual.js`) | 6 Vorlagen mit Formular bzw. Spendenbox, Einbettung, Formular mit Fehlern × 4 Designs × 1440/1024/768/390/320 px: Überlauf, fremde Hosts; axe bei 1440 und 390; genau eine H1, keine Ebenensprünge; Pixelvergleich 390 px (noch ohne Referenzbilder) | automatisiert, emuliert, lokal |
| Bestehende Prüfungen | Lint (JS, CSS), PHPCS, PHPStan, Vorlagen-Prüfung (177 Muster gültig), Projektprüfungen (Backlog), Paketbau mit Paketprüfung | automatisiert, lokal |
| Screenreader, echte Geräte, Designbewertung, Nutzertests, Sicherheitsaudit durch Dritte | – | **nicht durchgeführt** |

---

## 4. Testergebnisse

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **262 / 262 bestanden** |
| Abdeckung lokal | Modul-Logik **86,0 %** (4.104 von 4.770 Anweisungen; Mindestwert 80 %). Neu: Token, Guard, Validator, EPC 100 %, Keyring 94,6 %, Submissions 94,2 %, Mailer 95,6 %. Niedriger: `Forms/Handler` 66 % (der Absendeweg ist vor allem per E2E geprüft), Einstellungsdefinitionen, WP-CLI (0 %, nur Aufrufe des Schlüsselbunds). |
| Vitest lokal | **87 / 87 bestanden** |
| E2E Chromium (alle Specs) | Gesamtlauf: 99 von 101 bestanden; die zwei Fehlschläge betrafen `quick-start.spec.js` (erwartete noch acht Abläufe; Vorlagenname nicht mehr eindeutig) – angepasst, danach 6 / 6. Neuer Test T-E2E-FORM-BUILDER bestanden. **Damit 102 / 102.** |
| E2E Firefox / WebKit | `forms`, `modules-6b`, `quick-start`: Firefox **21 / 21**, WebKit **21 / 21** (die übrigen Specs liefen in Firefox/WebKit zuletzt in der CI zu 6a) |
| Visuell (`forms.visual.js`) | 4 Designs × 7 Ziele × 5 Breiten (Formular mit Fehlern in 3 Breiten): **kein** Befund bei Überlauf, fremden Hosts (auch nicht vom eingebetteten Video), axe (1440, 390), H1 und Überschriftenebenen. Gemeldet wurden nur die 32 fehlenden Referenzbilder (390 px) – sie entstehen im nächsten CI-Lauf mit `[visual-baseline]`; lokal erzeugte Bilder habe ich verworfen (Schriftglättung lokal ≠ CI, ADR-023). Durchsicht der Ganzseiten-Aufnahmen: zwei Gestaltungsfehler gefunden (Abschnitt 5). |
| PHPCS, PHPStan, Lint | ohne Befund |
| Vorlagen | 177 Muster gültig, 149 Vorschaubilder aktuell (0,82 MB) |
| Pakete | `wir-mittendrin-0.8.0.zip` (490 Dateien), `wir-mittendrin-core-0.8.0.zip` (227 Dateien, QR-Bibliothek mit Präfix und Lizenzen in `lib/`), `wir-mittendrin-beispielinhalte-0.8.0.zip`. Frische Installation (SQLite): **Theme Check** nur mit der zugelassenen Meldung zu „Update URI“; **Plugin Check** ohne Fehler außer „Update URI“, dazu die zwei bekannten Leistungshinweise zu `post__not_in` (6a). Erst gemeldet: 26 Fehler „Ausnahmetext nicht maskiert“ in der QR-Bibliothek – die Texte werden nie ausgegeben; die Regel ist nur für diese Bibliotheksdateien abgeschaltet (ADR-008). **Durchlauf mit dem ZIP per WP-CLI:** Kontaktformular mit Speicherung abgeschickt (kein Klartext in der Datenbank), Datenschlüssel gewechselt (Einsendung danach mit `d2` lesbar), Plugin deaktiviert (Einsendungen und Schlüsselbund bleiben), wieder aktiviert (lesbar); deutsche Übersetzung aus dem ZIP („Formular aktualisiert.“). |
| CI 1 (Baseline) | Lauf **46236345107** (Commit `f9aa472`, `[visual-baseline]`): **16 von 16 Jobs grün** – PHPUnit unter PHP 8.3/8.4/8.5 (262 Tests; Abdeckung der Modul-Logik mit PHP 8.3 **86,1 %**, Prüfung ≥ 80 % bestanden), PHPCS/PHPStan (PHP 8.3–8.6), **E2E Chromium, Firefox und WebKit (alle Specs)**, Lint/Unit/Build, Paketbau mit Theme- und Plugin-Check, UX-Entwurf, Projektprüfungen, visuelle Prüfung, wp-env mit **MariaDB 12.3**. Die vorher gesperrten Läufe 46212110193 und 46229220082 (Abrechnung im GitHub-Konto) sind damit erledigt. |
| Baseline | Aus Lauf 46236345107 übernommen: **169 Referenzbilder**. Neu (96): die 24 fehlenden Veranstaltungs- und Kalenderbilder aus 6a, 32 aus `forms.visual` (390 px), 40 für die zehn neuen Vorlagen. Geändert (73), durchgesehen: neuer Menüpunkt „Formulare“ in der WordPress-Seitenleiste (alle Verwaltungsbilder, 0,13 %), vier neue Unterpunkte unter „Webseite verwalten“ (768 px: Menü bricht um), zehn statt acht Schnellstart-Abläufe, sonst Kantenglättung der Schrift unter 1 % (Inhaltsvorlagen „Veranstaltung“ und „Projekt“: 1–4 %, eine Zeile 1 px höher; Beitragslisten). Keine ungewollte Änderung. |
| MariaDB blockierend | Nach dem grünen Lauf ohne `continue-on-error`. Neu im Job: Formularmodul (verschlüsselt speichern ohne Klartext, Datenschlüssel wechseln, Plugin deaktivieren und wieder aktivieren – Nachricht lesbar) und Termin-Tabelle (wöchentliche Serie über die Sommerzeit-Umstellung in UTC). Beide Schritte vorher lokal mit genau den Befehlen aus dem Workflow geprüft. |
| CI 2 (Prüflauf) | Lauf **46238957537** (Commit `7c9785f`, mit den übernommenen Referenzbildern): **16 von 16 Jobs grün**, visuelle Prüfung ohne Abweichung. MariaDB-Job **blockierend** und grün: Termin-Tabelle (21.03. und 28.03.2030 18:00 UTC, 04.04. und 11.04.2030 17:00 UTC – Sommerzeit richtig), Nachricht verschlüsselt gespeichert, Datenschlüssel gewechselt, nach Deaktivieren und erneutem Aktivieren lesbar. |

---

## 5. Gefundene und behobene Fehler

| Fehler | Fundstelle | Status |
|---|---|---|
| Neuverschlüsselung hätte bei einem unlesbaren Eintrag endlos dieselben Einträge wieder versucht | PHPUnit `KeyringTest` | behoben (Eintrag wird markiert und übersprungen, nie gelöscht) |
| Absender `wordpress@localhost` wurde von PHPMailer als ungültig abgelehnt – in der Testumgebung kam keine E-Mail an | E2E | behoben in der Testumgebung (mu-plugin); auf echten Domains tritt das nicht auf |
| Nach dem Laden der Interactivity API ging der Fokus auf der Fehlerübersicht bzw. Bestätigung verloren | E2E T-A11Y-FORMS | behoben (`data-wp-init`) |
| Complianz wurde nicht erkannt (falscher Name der Konstante) | E2E mit Complianz 7.5.9 | behoben (`CMPLZ_VERSION`) |
| Vorschaubilder der Formularvorlagen zeigten englische Feldnamen (Formulare vor den Übersetzungen angelegt) | Durchsicht der Vorschaubilder | behoben (neu erzeugt) |
| Nach dem Speichern eines Formulars, Projekts, Termins, einer Person oder eines Partners meldete der Editor „Beitrag aktualisiert“ | E2E T-E2E-FORM-BUILDER | behoben für alle fünf Inhaltstypen („Formular aktualisiert.“ usw.) |
| Testzugang `request` war in E2E-Tests angemeldet – Seiten-Caches lieferten deshalb nie aus | E2E Cache-Matrix | behoben (eigene Anfragen ohne Anmeldung) |
| WP Super Cache legt erst nach dem zweiten Aufruf eine Cache-Datei an; der Hinweis steht nach `</html>` | E2E | Test wartet jetzt auf den Cache und liest die Antwort selbst |
| Schnellstart-Test: acht statt zehn Abläufe, Vorlagenname „Mitglied werden“ nicht mehr eindeutig | E2E-Gesamtlauf | angepasst |
| Fehlerübersicht wiederholte den ganzen Einwilligungstext und zeigte doppelte Satzzeichen („…verwendet werden.: Bitte bestätige …“) | Durchsicht der Aufnahmen (`forms.visual.js`) | behoben (bei der Einwilligung nur der Fehler, lange Beschriftungen gekürzt), PHPUnit |
| Verwaltung › Formulare: Schaltflächen „Wiederherstellungsschlüssel erzeugen“ und „Datenschlüssel wechseln“ ohne Abstand | Durchsicht der Bildschirmfotos | behoben |
| Die Rechteprüfung aller REST-Routen (Plan 6b, Schritt 10) fehlte noch | Abgleich mit dem Plan | ergänzt (`RestPermissionsTest`) – ohne Befund |
| CSS-Prüfung: eine zu lange Zeile in `modules.css` aus der Kontrast-Korrektur von 6a | Lint (lokal) | behoben |
| `tools/vendor/qr/` (Rezept zum Nachbauen der QR-Bibliothek) war nicht im Repository, weil `.gitignore` alle Ordner `vendor/` ausschließt | Durchsicht vor dem Commit | behoben (Ausnahme in `.gitignore`) |
| Plugin Check: 26 Fehler „Ausnahmetext nicht maskiert“ in der mitgelieferten QR-Bibliothek | Paketprüfung | Regel nur für die Bibliotheksdateien abgeschaltet (Texte werden nie ausgegeben), in `tools/vendor/qr/update.sh` festgehalten; ADR-008 |

---

## 6. Verbleibende Einschränkungen

- **MariaDB:** geprüft werden Aktivierung, Formularmodul und Termin-Tabelle; die übrigen Abfragen laufen in PHPUnit und E2E nur mit SQLite.
- **Proof-of-Work** ist standardmäßig aus; ohne JavaScript gelten nur die übrigen Prüfungen (dokumentiert).
- **sodium:** Fehlt die Erweiterung beim Hoster, bleibt das Speichern gesperrt (Hinweis im Cockpit), Nachrichten gehen per E-Mail.
- **Einbettungen mit Einwilligungs-Plugin:** automatisch geprüft nur mit Complianz; Real Cookie Banner in Phase 8, Borlabs (kostenpflichtig) nicht in der CI.
- **Integrationen:** Rank Math, LiteSpeed Cache, Real Cookie Banner, Polylang, UpdraftPlus und Wordfence (OE-04) werden in Phase 8 geprüft (Matrix). Mitgliederverwaltung: nur die Schnittstelle (Freigabe 13).
- **Nicht automatisiert prüfbar:** Screenreader, echte Smartphones und Tablets, Designbewertung, Nutzertests (Runde 2 vorbereitet), Sicherheitsaudit durch Dritte (vor 1.0).

---

## 7. Offene Anforderungen

| Bereich | Stand nach 6b |
|---|---|
| A25 (36), A23 (16), A31, E07.02–14, A30.08/10–15, A24.10/11/13, A03.34, A07.27/28, A10.36, A44.38–40, E10.09 | umgesetzt, Abnahme ausstehend (102 Einträge) |
| A33.07 (Absicherung der REST-Endpunkte) | in Arbeit: Rechteprüfung aller Routen automatisiert (RestPermissionsTest); `args`-Schema und Sicherheitsprüfung in Phase 8 |
| A42 (Integrationen), A41.11 (Mehrsprachigkeit), A30.15, A31.15 | in Arbeit: in 6b mit den vier gewählten Plugins geprüft; Matrix in Phase 8 |
| Q3.06 (Metadaten über die Beitragssperre) | Formulare angeschlossen |
| A43.31–43, E11.05/06/09 (Nutzertest-Runde 2) | vorbereitet; Durchführung nur mit Menschen |
| CI-Nachweise (MariaDB blockierend, Referenzbilder 6a und 6b) | erledigt (Läufe 46236345107 und 46238957537, beide 16/16 grün) |

**Backlog gesamt:** 350 offen · 119 in Arbeit · 102 umgesetzt · 990 abgenommen · 1 verschoben → 1.1 (von 1562). Teststatus: 824 automatisiert – bestanden, 1 manuell – bestanden, 627 geplant, 110 ohne Test („–“).

### Bilanz Phase 6 (6a + 6b)

- **Module im Begleitplugin:** Förderprojekte, Veranstaltungen, Team und Vorstand, Partner und Sponsoren (6a); Formulare, Spenden, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen (6b) – alle einzeln abschaltbar, Inhalte bleiben beim Ausschalten und beim Theme-Wechsel erhalten.
- **Vorlagen:** 177 Muster (36 davon neu in Phase 6: 26 in 6a, 10 in 6b); 149 Vorschaubilder.
- **Schnellstart:** zehn Abläufe.
- **Tests:** PHPUnit von 140 (Ende Phase 5) über 209 (6a) auf 262; E2E 102 Tests je Engine, in der CI in Chromium, Firefox und WebKit grün; Abdeckung der Modul-Logik 87,6 % (6a) bzw. 86,1 % (6b, CI).
- **Abweichungen vom Plan:** 6a in ADR-034 (angenommen mit Freigabe 13); 6b: Absendeweg (ADR-006), Wiederherstellung per Schlüsselpaar (ADR-017), Mail-Empfänger in Node (ADR-024).

---

## 8. Nächste Schritte (nach deiner Freigabe)

1. **Phase 7 planen:** Demoinhalte und Migration (Demos je Design, Feinschliff Tradition, Mapping der Referenzseite, Import und Export) laut Plan §22.

**Bitte prüfen und entscheiden:**
1. **Freigabe von 6b:** Probier auf deiner Testinstallation (ZIP-Pakete 0.8.0 kommen mit diesem Bericht):
   - Schnellstart › „Meine Kontaktseite“, veröffentlichen und abschicken (auch mit ausgeschaltetem JavaScript).
   - Im Formular „Nachrichten auch auf der Webseite speichern“ einschalten; unter Webseite verwalten › Formulare den Wiederherstellungsschlüssel anlegen.
   - Schnellstart › „Meine Spendenseite“ und den GiroCode mit deiner Banking-App lesen.
   - Ein YouTube-Video einbetten und prüfen, dass erst der Klick lädt.
   - Anleitung: `docs/testinstallation/schluesselverwaltung.md`.
2. **ADR-006 und ADR-017:** Einverstanden mit dem Absendeweg (POST an die Seite statt `admin-post.php`/`fetch`) und der Wiederherstellung per Schlüsselpaar?
3. **Nutzertest-Runde 2:** Die Unterlagen liegen in `docs/tests/nutzertests/runde-2/`. Möchtest du die Runde vor Phase 7 durchführen oder gemeinsam mit Runde 3?

---

## 9. Git-Commits (Branch `claude/phase-6b-formulare`)

| Commit | Inhalt |
|---|---|
| `551de37` | Freigabe 13 dokumentiert (6a abgenommen, ADR-034/007 entschieden, OE-04, Plan 6b) |
| `b8a2099` | CI-Lauf mit Baseline für die fehlenden 6a-Bilder (nicht gestartet: Abrechnung im GitHub-Konto, später nachgeholt) |
| `d1156af` | Schlüsselverwaltung und Formularmodul |
| `649bfcc` | Spendenbox mit EPC-QR-Code, Modul Mitgliedschaft, Editor-Panel der Formulare |
| `57beb29` | Vorlagen mit Formular und Spendenbox, Formularblock mit Formularart |
| `90fe163` | Zwei-Klick-Einbettungen, SEO-Basis, Integrationen |
| `21c666b` | Verwaltung, Cockpit, Schnellstart Kontakt- und Spendenseite |
| `74daa44` | deutsche Übersetzungen, Vorschaubilder |
| `66b2cdd` | E2E Formulare (Cache-Matrix, Spamschutz, Einsendungen privat) |
| `7a4136d` | E2E Spenden, Einbettungen, SEO, Complianz, Yoast, WP Mail SMTP, Verwaltung, Schnellstart |
| `3d66344` | E2E Formularaufbau im Editor, Rechteprüfung aller REST-Routen, visuelle Prüfung, Korrekturen (Fehlerübersicht, Meldungen nach dem Speichern, Plugin Check) |
| `ceca8ab` | Doku, Backlog, Testkatalog, Version 0.8.0, Bericht mit Bildschirmfotos |
| `f9aa472` | CI-Lauf 46236345107 mit Baseline (16/16 grün) |
| `cbb3234` | MariaDB-Job blockierend, prüft Formularmodul und Termin-Tabelle |
| `7c9785f` | 169 Referenzbilder aus Lauf 46236345107, Bericht, Backlog und Testkatalog mit CI-Ergebnis; Prüflauf 46238957537 (16/16 grün) |
| (dieser) | Ergebnis des Prüflaufs im Bericht |

---

## Nachtrag: Korrektur 0.8.1 (29.11.2026)

Beim Importpaket „Wir mittendrin“ fiel auf, dass kein Fußbereich das Impressum verlinkt. Auf deinen Auftrag ist das behoben:

- Alle sieben Fußbereich-Varianten zeigen „Impressum“ neben „Datenschutzerklärung“, sobald eine Impressum-Seite veröffentlicht ist.
- Erkannt wird automatisch die Seite /impressum/; unter Webseite verwalten › Vereinsdaten › Rechtliches lässt sich eine andere Seite wählen.
- Der Schalter „Rechtliche Links“ gilt für beide Links. Der Cockpit-Hinweis „Impressum“ nutzt dieselbe Erkennung.
- Grenze: Ein im Site Editor selbst gespeicherter Fußbereich bleibt unverändert; dort den Absatz mit der Bindung `imprint_link` einfügen oder den Fußbereich unter Webseite gestalten › Fußbereich neu wählen.
- Tests: PHPUnit `ImprintLinkTest` (7), E2E „Impressum-Link automatisch und gewählt“.
- Ebenfalls in 0.8.1 (Rückmeldungen aus der Testinstallation):
  - Das Logo für dunkle Flächen und das kompakte Logo tragen jetzt den Namen des Logo-Links. Vorher hatte der Link im Fußbereich keinen zugänglichen Namen (axe „link-name“).
  - Das Vorschaubild unter Design › Themes zeigte noch „Vereinswerk“. Es wird jetzt mit `npm run screenshot` aus dem Theme-Namen erzeugt (`ThemeScreenshotTest`).
- Importpaket (Branch `claude/migration-wir-mittendrin`, kein Produktcode):
  - Interne Links folgen der Permalink-Struktur der Installation (auch `/index.php/…`).
  - Banner- und Download-Blöcke melden im Editor keinen ungültigen Inhalt mehr.
  - `check.mjs` öffnet jetzt jeden importierten Inhalt im Editor.

### Prüfergebnis 0.8.1 (emuliert, keine echten Nutzer, Screenreader oder Geräte)

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | 271 Tests ohne Fehler (269 + 2 `ThemeScreenshotTest`) |
| E2E lokal (Chromium) | 103/103 vor der Logo-Korrektur; danach Seiten, Barrierefreiheit, Verwaltung 18/18 |
| CI-Lauf 46252125078 (Commit c41195b, `[visual-baseline]`) | 16/16 Jobs grün: PHP 8.3–8.6, PHPUnit WP 7.1 mit PHP 8.3–8.5, JS/CSS, Paketprüfung, wp-env mit MariaDB, E2E Chromium, Firefox und WebKit, visuelle Prüfung |
| Visuelle Baseline | 928 Bilder, 11 mit Abweichungen innerhalb der Toleranz (Kantenglättung bei Platzhalterbildern, Logo-Kante, 1 px am Schieberegler). Durchgesehen; Referenzbilder bleiben unverändert |
| Paketprüfung (`check-packages.sh`) | Theme Check ohne Pflichtverstöße, Plugin Check ohne Fehler (außer der zugelassenen Meldung zu „Update URI“) |
| Theme-Muster im Editor (177) | alle gültig |
| Importpaket (`check.mjs`) | keine Befunde; 16 Inhalte im Editor gültig; interne Links mit `/%postname%/` und `/index.php/%postname%/` |

Der Commit mit dem neuen Vorschaubild (c4690e9) lief nicht durch die CI (`[skip ci]`). Er ändert nur das Bild, den Generator und einen PHPUnit-Test; die Tests sind lokal gelaufen.

