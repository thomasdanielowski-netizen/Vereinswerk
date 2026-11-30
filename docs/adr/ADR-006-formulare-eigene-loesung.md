# ADR-006: Eigene Formularlösung im Plugin, keine Datei-Uploads in 1.0

| Feld | Wert |
|---|---|
| Status | **entschieden**; umgesetzt in 6b mit Absenden per POST an die Seite, Abweichung angenommen (Freigabe 14, 29.11.2026) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam (Verzicht auf Datei-Uploads bestätigt in E10) |
| Betrifft | Plugin (Modul Formulare, Blöcke `wir-mittendrin/form` + `field-*`) |

## Kontext

- PA 25 (Kontakt und Formulare), PA 30 (Datenschutz), PA 33 (Sicherheit).
- E7: sichere Schlüsselverwaltung für gespeicherte Daten, niemals öffentlich erreichbare Einsendungen, Tests mit Seiten-Cache mit und ohne JavaScript, serverseitige Berechtigungen.
- E10 bestätigt den Verzicht auf Datei-Uploads in der ersten Version des öffentlichen Formularsystems.

## Entscheidung

- Eigene Formularlösung im Plugin: Inhaltstyp `vw_form` (Felder als Blöcke; `recipients`, Bestätigungsmeldung/-E-Mail, `store_submissions`, `retention_days`, `form_kind`) und privater Typ `vw_submission` (Plan 7).
- Feldtypen: Text, Mehrzeilig, E-Mail, Telefon, Auswahl, Mehrfachauswahl, Checkbox, Datum, Überschrift, Info. Ohne JS: normaler POST mit serverseitiger Validierung (Plan 12).
- **Keine Datei-Uploads in 1.0** (zu hohes Risiko gegenüber dem Nutzen, Plan 13).
- Schutz: Nonce, Honeypot, Mindestausfüllzeit (signierter Zeitstempel), Rate Limiting pro gehashter IP und Formular, optionale Proof-of-Work-Prüfung ohne externe Dienste, Header-Injection-Schutz bei `wp_mail`; Seiten-Cache-taugliche Tokens (Plan 13, 13.3).
- Speicherung standardmäßig **aus**; wenn aktiv, verschlüsselt (ADR-017) mit Löschfrist (Standard 90 Tage) per Cron; Anbindung an Privacy-API (Exporter/Eraser), Textvorschlag für die Datenschutzerklärung (Plan 14).
- Nicht-Öffentlichkeit von `vw_submission` und Negativtests gemäß Plan 13.2.
- Erweiterungspunkt `wir_mittendrin_form_spam_checks`.

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Fremdes Formular-Plugin als Voraussetzung | nicht gewählt (Entscheidung Plan 0); Begründung im Plan nicht weiter ausgeführt |
| Datei-Uploads in 1.0 | verworfen: zu hohes Risiko gegenüber dem Nutzen (Plan 13); bestätigt in E10 |

## Konsequenzen

**Positiv**
- Volle Kontrolle über Datenschutz (Datenminimierung, Verschlüsselung, Löschfristen) und Barrierefreiheit.
- Keine zwingende Abhängigkeit von Drittplugins (PA 3).

**Negativ / Risiken**
- Sicherheitskritischer Eigenbau; erfordert Security-Audit vor 1.0 (Plan 13) und umfangreiche Negativtests.
- E-Mail-Zustellung hängt von `wp_mail` bzw. SMTP-Plugins ab (Plan 3).
- Kein Upload-Feld in 1.0: Anwendungsfälle mit Anhängen sind nicht abgedeckt.

## Offene Punkte und Validierung

- Testmatrix E2E (Plan 13.3): {Cache aus, WP Super Cache, LiteSpeed-ähnlicher Header-Cache} × {JS an, JS aus} × {gültig, abgelaufen, Spam-Honeypot, Rate-Limit}; E-Mail-Prüfung über Mailpit in wp-env. Test-IDs noch zu vergeben (offen).
- Phase 6 Abnahme: Formular-Sicherheitstests grün.
- Proof-of-Work-Spamschutz ist P2-Kandidat (Plan 22).

## Verweise

- Plan Abschnitte 0, 7, 12, 13, 13.1–13.3, 14, 22
- Projektauftrag Abschnitte 25, 30, 33; Ergänzungen E7, E10
- Verwandt: ADR-017

## Umsetzung (Teilphase 6b, 29.11.2026)

- Inhaltstyp `vw_form` (nicht öffentlich; REST nur mit Bearbeitungsrecht über `FormsController`), Feldblock `wir-mittendrin/form-field` mit Varianten je Feldtyp, Block `wir-mittendrin/form` (Formular wählen, aus einer Vorlage anlegen oder per Formularart aus einer Vorlage). Formulararten: Kontakt, Mitgliedschaftsanfrage, Beitrittsantrag, Veranstaltungsanfrage, Ehrenamt, individuell.
- **Abweichung vom Plan:** Abgeschickt wird – mit und ohne JavaScript – per normalem POST an die Seite selbst (`template_redirect`), nicht an `admin-post.php` und nicht per `fetch`. Vorteil: Fehler und Eingaben erscheinen ohne Zwischenspeicher im Zusammenhang der Seite; es gibt keine zweite öffentliche Absende-Schnittstelle. JavaScript holt nur ein frisches, einmaliges Token (REST, `no-store`), wartet bei sehr schnellem Absenden kurz und rechnet den optionalen Proof-of-Work. Nach Erfolg: Weiterleitung (303) auf `?wm-sent=<id>`; Antworten auf POST und die Bestätigungsseite werden nicht gecacht (`nocache_headers`, `DONOTCACHEPAGE`, LiteSpeed-Hook).
- **Token statt Nonce:** HMAC über Formular-ID und Zeit mit eigenem Geheimnis (Option `wir_mittendrin_form_secret`). Seiten-Token 7 Tage gültig, je Stunde gleich (cachefest, mehrfach verwendbar); frisches Token 2 Stunden, einmalig.
- Schutz: Honeypot (für Bots „Erfolg“, keine E-Mail), Herkunftsprüfung (Origin/Referer, fehlend = erlaubt), Mindestausfüllzeit für frische Token, Rate Limit je Formular (Einstellung, Standard 5 je 10 Minuten) und je Webseite (30), Schlüssel aus täglich wechselndem HMAC der IP, Proof-of-Work optional (Standard aus, Freigabe 13; ohne JavaScript nur die übrigen Prüfungen).
- Versand über `wp_mail`, Reply-To nur geprüft, Kopfzeilen ohne Zeilenumbrüche; Bestätigung an die einsendende Person nur mit dem eingestellten Text (kein Spam-Relais); Testversand aus dem Editor.
- Tests: PHPUnit `FormsTest`, `KeyringTest`; E2E `forms.spec.js` (Cache-Matrix mit WP Super Cache und emuliertem Header-Cache).
