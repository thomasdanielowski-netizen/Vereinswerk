# Sicherheitsaudit Phase 8 (Paket 8-2)

| Feld | Wert |
|---|---|
| Stand | 30.11.2026, Branch `claude/phase-8-qualitaet` (Basis Version 0.10.3) |
| Auftrag | Freigabe 19: Audit **nur durch Claude** (Durchsicht und automatische Prüfungen), kein externer Audit |
| Umfang | PHP-Code von Theme (`themes/wir-mittendrin/inc`), Plugin (`plugins/wir-mittendrin-core/src`, `uninstall.php`) und Kern (`packages/kernel-php/src`); Abhängigkeiten; Repository und Installationspakete |
| Grundlage | OWASP Top 10, WordPress-Richtlinien für Plugins und Themes, Testkatalog `T-SEC-*` |
| Ergebnis | **Kein kritischer und kein hoher Befund.** 1 mittlerer und 3 niedrige Befunde, alle behoben und mit Test abgesichert. 7 Härtungen umgesetzt, 3 Punkte begründet offen |

> **Grenzen:**
>
> - Das Audit ist eine Durchsicht des Quelltexts mit automatischen Tests. Einen Penetrationstest gegen eine laufende Installation, eine Prüfung der Server-Konfiguration oder eine externe Begutachtung ersetzt es nicht.
> - Die Live-Webseite wurde weder aufgerufen noch geprüft.

## 1. Vorgehen

1. **Automatische Prüfungen:**
   - `composer audit` und `npm audit`;
   - neuer Secret-Scan `tools/check-secrets.mjs` über alle 2968 versionierten Dateien und alle 34 ZIP-Pakete in `dist/`;
   - Auswertung aller abgeschalteten Sicherheitsregeln von PHPCS (`phpcs:ignore`).
2. **Unabhängige Durchsicht:** Jeder Pfad wurde von der Eingabe bis zur Ausgabe gelesen:
   - Ausgaben (Escaping), Eingaben (Sanitizing);
   - REST-Rechte, CSRF/Nonces, SQL;
   - Formulare (Spam, Mail-Header, Speicherung), Import, Export und Demo;
   - Schlüssel und Verschlüsselung;
   - Personendaten, Vorschau, Weiterleitungen, Dateizugriffe.
3. **Prüfung und Behebung:** Jeden Befund selbst nachvollzogen, behoben und mit einem Test abgesichert. Gegenprobe: Ohne die Behebung scheitern die Tests (4 von 4 rot).

## 2. Befunde

| ID | Schwere | Befund | Behebung | Test |
|---|---|---|---|---|
| S-1 | mittel | **Kontaktdaten von Personen über Blockbindungen.** E-Mail und Telefon (`wm_email`, `wm_phone`) sind für die Verwaltung per REST lesbar. Die WordPress-Blockbindung `core/post-meta` gibt solche Felder bei öffentlichen Einträgen aus, auch ohne Freigabe „E-Mail veröffentlichen“. Ein Mitarbeiter konnte so in einer Abfrage-Schleife alle Adressen in einer Vorschau sehen; ein Autor konnte sie veröffentlichen | Filter `block_bindings_source_value` (`People\Module::binding_privacy`): Ohne Bearbeitungsrecht gibt die Bindung nur freigegebene Werte aus | `SecurityAuditTest::test_s1_…`: ohne Anmeldung, als Mitarbeiter, als Redaktion |
| S-2 | niedrig | **Kalenderdatei bei passwortgeschützten Terminen.** `?wm-ics=1` lieferte die ersten 60 Wörter und den Ort ohne Passwort | `Events\Module::ics_allowed()` prüft `post_password_required()` | `test_s2_…` |
| S-3 | niedrig | **Titel fremder Einträge über einen Hinweis.** `?wm-moved=<ID>` zeigte auf jeder Verwaltungsseite den Titel eines beliebigen Eintrags, auch eines Entwurfs, für jede angemeldete Person | Hinweis nur in der Liste der sortierbaren Inhalte und nur für bearbeitbare Einträge | `test_s3_…` |
| S-4 | niedrig (Datenschutz) | **Deinstallation mit „Daten löschen“ ließ Formulardaten zurück:** Einsendungen (personenbezogen, verschlüsselt), Formulare, Schlüsselbund mit Ersatzschlüssel in derselben Datenbank, Rechte. Danach löschte keine Frist mehr | `uninstall.php` entfernt auch `vw_form`, `vw_submission`, Schlüssel, Geheimnis, Rechte und geplante Aufträge | `test_s4_…` |

## 3. Härtungen

| Punkt | Umsetzung | Test |
|---|---|---|
| Updates eigener Pakete über unverschlüsseltes HTTP liefen ohne Signaturprüfung durch | Abgelehnt mit verständlicher Meldung; lokale, manuell hochgeladene Pakete bleiben unberührt | `SignatureVerifierTest::test_own_packages_over_plain_http_are_refused` |
| Zurückstufen auf eine ältere, ebenfalls signierte Version | Abgelehnt, wenn die angebotene Version älter ist als die installierte | `test_older_signed_release_is_refused` |
| Stil-Entwurf von Personen ohne `edit_css` (z. B. Website-Administratoren in Multisite) wurde unbereinigt gespeichert | `DesignManager::safe_changes()`: `styles.*` ohne unsichere Werte (`WP_Theme_JSON::remove_insecure_properties`) | `SecurityAuditTest::test_style_draft_is_sanitized_without_edit_css` |
| Aufbewahrungsfrist der Einsendungen griff nicht bei ausgeschaltetem Formularmodul | Löschauftrag wird auch dann registriert | `test_retention_purge_runs_while_forms_module_is_off` |
| Array-Parameter (`?wm-month[]=`) erzeugten PHP-Warnungen | `is_string()`-Prüfung in `Calendar::month()` und `Query::selected()` | PHPStan, PHPCS |
| Lösen eines Termins aus einer Serie entfernte Backslashes im Inhalt (Datenintegrität) | `wp_slash()` vor `wp_insert_post()` | – |
| Kein Secret-Scan | `tools/check-secrets.mjs` (Repository und Pakete), CI-Job „Sicherheit“ und Schritt im Paket-Job | Lauf: 0 Funde |

## 4. Lücken im Testkatalog geschlossen

| Test | Vorher | Jetzt |
|---|---|---|
| T-SEC-PREVIEW | nicht automatisiert | `SecurityAuditTest::test_preview_needs_login_capability_and_valid_nonce`, `…sticky_preview…`: Vorschau nur mit Anmeldung, `edit_theme_options` und gültigem Nonce |
| T-SEC-NONCE-CSRF | nicht automatisiert | `test_ordering_needs_nonce_and_capability`: Die einzige schreibende Admin-Aktion braucht Nonce und Recht; es gibt keine AJAX-Aktionen |
| T-SEC-XSS | einzelne Tests | `test_dynamic_blocks_escape_attack_values_in_every_text_attribute`: **alle** dynamischen Blöcke von Theme und Plugin mit Angriffswerten in jedem Text-Attribut |
| T-SEC-SQLI | nicht automatisiert | PHPCS-Regel `WordPress.DB.PreparedSQL` blockierend in der CI; Durchsicht aller `$wpdb`-Aufrufe ohne Fund |
| T-SEC-DEPS | nicht automatisiert | CI-Job „Sicherheit“: `composer audit --locked`, `npm audit --omit=dev` |
| T-SEC-SECRETS | nicht automatisiert | `tools/check-secrets.mjs` in der CI (Repository und ZIPs) |
| T-SEC-STATIC | – | PHPCS mit dem vollständigen WordPress-Regelsatz und PHPStan, blockierend in der CI (bestand schon) |

## 5. Ergebnisse der automatischen Prüfungen

**Abhängigkeiten**

| Prüfung | Ergebnis |
|---|---|
| `composer audit` | keine bekannten Schwachstellen |
| `npm audit --omit=dev` (ausgelieferte Pakete) | 0 |
| `npm audit` (mit Entwicklungswerkzeugen) | 37 Meldungen (2 hoch, 32 mittel, 3 niedrig), **nur in Entwicklungswerkzeugen** |

Die beiden hohen Meldungen betreffen `isomorphic-git` (über `@wordpress/env`) und `katex` (über `markdownlint` in `@wordpress/scripts`). Diese Werkzeuge laufen nur auf Entwicklerrechnern und in der CI; in den Paketen sind sie nicht enthalten. Behebung mit dem nächsten Update der WordPress-Werkzeuge.

**Secret-Scan:** 2968 Dateien und 34 Pakete ohne Zugangsdaten. Ein Fehlalarm (Optionsname `wir_mittendrin_form_secret`) wurde durch ein genaueres Muster beseitigt.

**Abgeschaltete PHPCS-Sicherheitsregeln:** Alle Stellen wurden geprüft.

| Regel | Anzahl | Befund |
|---|---|---|
| `EscapeOutput` | 100 | 96 statisches Block-Markup in Vorlagen, mit `esc_html__` darin. 4 begründet: ICS als `text/calendar` mit maskierten Werten; SEO-Tags; Leiste; Ausnahme ohne Ausgabe |
| `NonceVerification` | 20 | lesende Parameter (Ansicht, Filter) oder Prüfung danach (Vorschau, Reihenfolge, Formular-Token) |
| `PreparedSQL` | 1 | Platzhalterliste mit `array_fill`, korrekt |

## 6. Bewusst offen (mit Begründung)

| Punkt | Begründung | Empfehlung |
|---|---|---|
| Spamschutz der Formulare: Seiten-Token 7 Tage verwendbar, Rate-Limit nach `REMOTE_ADDR`, nicht atomare Zähler | Bewusste Abwägung (Phase 6b): Seiten-Caches müssen funktionieren | Hinter einem Reverse Proxy die echte Adresse über den Filter `wir_mittendrin_form_client_ip` liefern (Administratorhandbuch, Phase 9) |
| Ersatzschlüssel (KEK) in der Datenbank, wenn die Konstante fehlt | Das Cockpit warnt bereits; ohne Zugriff auf `wp-config.php` gibt es keine andere Ablage | Konstante `WIR_MITTENDRIN_ENCRYPTION_KEY` im Handbuch deutlicher empfehlen |
| Update-Quelle | Es ist noch keine Update-Quelle angebunden; nur `Update URI` | Mit dem Release-Prozess (Phase 9) Schlüssel eintragen und Ablauf erneut prüfen |

## 7. Bewertung

- Es gibt keine offenen kritischen oder hohen Befunde. Das erfüllt das Abnahmekriterium „Security-Audit ohne offene kritische/hohe Befunde“ (Entwicklungsplan §22).
- Der Teststatus der `T-SEC-*` steht im Testkatalog. Nachweis ist der CI-Lauf nach diesem Paket.
- Dieses Audit ist **kein externes Audit** (Freigabe 19). `T-MAN-SEC-AUDIT` ist damit durch Claude durchgeführt; eine externe Prüfung bleibt möglich.
