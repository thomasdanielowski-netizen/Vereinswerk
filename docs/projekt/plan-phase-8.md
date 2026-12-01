# Plan Phase 8 – Qualitätssicherung (zur Freigabe)

| Feld | Wert |
|---|---|
| Stand | 30.11.2026, Version 0.10.3 |
| Grundlage | Entwicklungsplan §20 (Teststrategie), §22 (Phase 8), §23 (Abnahmekriterien); Backlog; Testkatalog |
| Status | **Freigegeben (Freigabe 19, 30.11.2026).** In Arbeit: Pakete 8-0 bis 8-3, danach Zwischenbericht und Halt. |
| Branch | `claude/phase-8-qualitaet`, abgezweigt vom Stand des PR #1 (noch nicht zusammengeführt) |

## 1. Ziel und Abnahmekriterien (Entwicklungsplan §22)

- **Sicherheit:** Das Security-Audit hat keine offenen kritischen oder hohen Befunde.
- **Performance:** Die Budgets sind erfüllt (A32), gemessen mit Lighthouse.
- **Manuelle Prüfungen:** Die Testmatrix ist dokumentiert (Browser, Geräte, Screenreader, Zoom 400 %). Jeder Eintrag nennt Person, Datum, Gerät und Hilfstechnik.
- **Nutzertests:** Runden 1–3 mit den 22 Szenarien (§23):
  - 80 % der Testpersonen lösen jedes Szenario ohne Hilfe;
  - die durchschnittliche SEQ liegt bei mindestens 5,5;
  - kein Szenario führt zu Datenverlust.
  - Als Nachweis zählen nur ausgefüllte Protokolle realer Tests.
- **Fehler:** Alle in Phase 8 gefundenen Fehler sind behoben oder mit Begründung und deiner Zustimmung zurückgestellt.

## 2. Umfang laut Backlog (Stand 30.11.2026)

| Kennzahl | Wert |
|---|---|
| offene Einträge gesamt (offen oder in Arbeit) | 413 |
| davon mit Phase 8 beteiligt | 218 |
| davon mit Startphase 9 (Doku und Release; **nicht** Teil dieses Plans) | 71 |
| geplante Tests (Teststatus „geplant“) | 354 manuell (`T-MAN-*`), 223 E2E, 124 visuell, 91 Nutzertest-Szenarien (`T-USER-*`), 78 Unit, 34 Sicherheit, 27 Performance, 19 axe |

**Bereiche mit den meisten offenen Einträgen in Phase 8:**

| Bereich | Offene Einträge |
|---|---|
| A46 Abnahmekriterien | 39 |
| A43 Teststrategie | 33 |
| A29 Barrierefreiheit | 21 |
| A47 Entwicklungsgrundsätze | 21 |
| A32 Performance | 18 |
| A33 Sicherheit | 18 |
| E11 Nutzertests | 12 |
| A42 Plugin-Kompatibilität | 9 |

## 3. Arbeitspakete

| Paket | Inhalt | Wer | Ergebnis |
|---|---|---|---|
| **8-0 Start** | Freigabe 19 dokumentieren, Branch anlegen, Testmatrix aus dem Testkatalog ableiten (`docs/tests/manuell.md`) | Claude | Matrix mit allen `T-MAN-*`, je Zeile: was, womit, wer |
| **8-1 Funktion und Regression** | geplante E2E- und Unit-Tests aus dem Testkatalog nachziehen (Schwerpunkte A43, A46), Extremdaten (lange Texte und Menüs, fehlende Bilder, viele Projekte und Beiträge), Updates von 0.9 auf 0.10, Wechsel auf ein Core-Theme und Deaktivierung des Plugins ohne Datenverlust | Claude | Teststatus „automatisiert – bestanden“ mit CI-Lauf |
| **8-2 Sicherheit** | Audit nach A33 und OWASP: REST-Rechte, Nonces, Escaping und Sanitizing (PHPCS-Regeln plus Durchsicht), Formulare (Spamschutz, Dateiuploads, Mail-Header), Import (JSON, Prüfsumme), Schlüsselverwaltung, Abhängigkeiten (`composer audit`, `npm audit`) | Claude (Durchsicht und automatische Tests); ein **externer Audit** ist optional (deine Entscheidung) | Auditbericht mit Befunden nach Schwere, behobene Befunde mit Test |
| **8-3 Performance** | Lighthouse (Mobil und Desktop) für Startseite, Beitrag, Projektliste und Kontakt in 4 Designs; Budgets aus A32; Größe von CSS und JS, Bilder, Schriften; keine fremden Hosts | Claude (lokal; Lighthouse CI in GitHub Actions, wenn freigegeben) | Messprotokoll, Befunde, Optimierungen |
| **8-4 Barrierefreiheit** | axe über alle Templates × Designs × Breiten (vorhanden, ergänzen); **manuell:** Tastatur, Screenreader (NVDA mit Firefox, VoiceOver mit Safari unter macOS und iOS, TalkBack mit Chrome), Zoom 200/400 %, Kontrastmodi, Werkzeugleiste (T-MAN-TOOLBAR-*), Kopfbereich beim Scrollen | Claude bereitet Protokolle und Prüfseiten vor; **die manuellen Prüfungen machen Menschen** mit echten Geräten | Protokolle mit Person, Datum, Gerät, Hilfstechnik |
| **8-5 Kompatibilität** | Browser (Chrome, Firefox, Safari, Edge – aktuelle und vorige Version), Geräte (Android, iOS, Tablet), WordPress 7.1 auf PHP 8.3–8.6, MariaDB und MySQL, Plugins aus A42 (SEO, Cache, Sicherheit, Backup, Mehrsprachigkeit: Polylang, WPML grundsätzlich) | Claude automatisiert, was emulierbar ist; echte Geräte durch Menschen | Kompatibilitätsmatrix `docs/projekt/kompatibilitaet.md` aktualisiert |
| **8-6 Nutzertests Runde 1–3** | 22 Szenarien mit 3–5 Vereinsmitgliedern ohne Technikkenntnisse je Runde; Unterlagen in `docs/tests/nutzertests/`. Runde 1 und 2 laut Freigabe 15 jetzt in Phase 8 | **du und Testpersonen** (Termine, Personen); Claude bereitet Testinstallation, Protokolle und Auswertungsvorlage vor und wertet die Protokolle aus | ausgefüllte Protokolle, Auswertung, Befunde im Backlog |
| **8-7 Fehlerbehebung und Abschluss** | Befunde aus 8-1 bis 8-6 beheben; Backlog, Matrix, Testkatalog nachführen; Bericht Phase 8, Version 0.11.0 | Claude | Bericht, ZIPs, CI grün, Freigabe 21 (die Nummer 20 wurde für die Entscheidungen zum Zwischenbericht vergeben) |

## 4. Reihenfolge und Zwischenstopps

1. **8-0, 8-1, 8-2 und 8-3** laufen ohne Menschen. Danach folgt ein Zwischenbericht mit den Befunden aus Sicherheit und Performance.
2. **8-4, 8-5 (Geräte) und 8-6** brauchen Menschen. Ich bereite alles vor und warte auf die Protokolle; Ergebnisse trage ich ehrlich ein.
3. **8-7:** Fehlerbehebung, danach Abschlussbericht und Freigabe.

**Stand 01.12.2026:** Die Fragen aus Paket 8-1 sind mit **Freigabe 21 (Teil)** entschieden (`ergaenzungen-freigaben.md`): LCP-Maßnahmen, `help_anchor` streichen, Migrationsprüfung zurückstellen, Design-Entwurf wie bisher, sieben Teilnachweise jetzt schließen, Demo-Hänger an echten Geräten prüfen. Die Freigabe 21 zum Abschluss (8-7) bleibt offen.

## 5. Grenzen und ehrliche Kennzeichnung

- **Was ich nicht selbst tun kann:** reale Nutzertests, Screenreader-Prüfungen und Tests auf echten Mobilgeräten (Entwicklungsplan §20). Diese Einträge bleiben „geplant“ oder „nicht durchgeführt“, bis Protokolle vorliegen.
- **Externe Dienste:** Nur nach deiner Freigabe; es werden keine Inhalte oder personenbezogenen Daten an externe Dienste geschickt. Lighthouse läuft lokal bzw. in der eigenen CI.
- **Live-Webseite:** wird nicht verändert und nicht belastet (keine Last- oder Sicherheitstests gegen wir-mittendrin.de).

## 6. Fragen zur Freigabe 19

1. **Plan Phase 8** wie beschrieben freigeben?
2. **Security-Audit:** nur durch mich (Durchsicht und automatische Prüfungen) oder zusätzlich durch eine externe Person?
3. **Lighthouse CI** in GitHub Actions einrichten (läuft in der eigenen CI, keine fremden Dienste)?
4. **Nutzertests:** Wer organisiert Termine und Testpersonen, und gibt es schon einen Zeitraum?
5. **Manuelle Prüfungen mit Screenreadern und echten Geräten:** Wer übernimmt sie (du, Vereinsmitglieder, externe Prüfperson)? Welche Geräte stehen zur Verfügung?

**Antworten (Freigabe 19, 30.11.2026):**

1. Plan freigegeben.
2. Sicherheitsaudit nur durch Claude.
3. Lighthouse CI in GitHub Actions einrichten.
4. und 5. Der Auftraggeber organisiert Nutzertests und manuelle Prüfungen (Personen, Termine, Geräte); Claude bereitet die Unterlagen vor.

Wortlaut in `docs/projekt/ergaenzungen-freigaben.md`, Abschnitt „Freigabe 19“.
