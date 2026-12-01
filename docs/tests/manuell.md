# Manuelle Prüfungen (Phase 8)

| Feld | Wert |
|---|---|
| Stand | 30.11.2026, Version 0.10.3 (Phase 8, Paket 8-0) |
| Grundlage | Testkatalog §4.7 (T-MAN-\*) und §4.8 (T-USER-\*), Plan Phase 8, Freigabe 19 |
| Organisation | **Auftraggeber:** Personen, Termine, Geräte (Freigabe 19). **Claude:** Vorbereitung, Testinstallation, Auswertung |
| Für Helfer aus dem Verein | Aufgabenliste nach Gruppen zum Weitergeben: [aufgaben-verein.md](aufgaben-verein.md) (01.12.2026; Rückmeldungen werden hier in §4 übertragen) |
| Testinstallation | eigene Test-WordPress-Seite nach `docs/testinstallation/README.md`, mit einer Demo-Webseite (Abschnitt 4a). **Nie die Live-Webseite** |

## So wird eingetragen

- Je Prüfung eine Zeile im Protokoll (Abschnitt 4) mit Person, Datum, Gerät, Browser, Hilfstechnik und Ergebnis.
- **Person:** Ein Vorname oder ein Kürzel genügt. Keine weiteren personenbezogenen Daten.
- **Ergebnis:**
  - „bestanden“;
  - „fehlgeschlagen“ mit Befund: was, wo, wie nachstellbar, Bildschirmfoto ohne persönliche Daten;
  - „nicht durchgeführt“ mit Grund.
- Erst mit einem ausgefüllten Protokoll wird ein Test im Backlog als „manuell – bestanden“ geführt. Emulierte Tests ersetzen diese Prüfungen nicht (Testkatalog §2).

## 1. Testmatrix: Prüfungen mit Menschen und echten Geräten

**Spalte „Automatisch vorgeprüft“:** Das deckt die CI bereits ab, **emuliert** mit Playwright. Die Spalte zeigt, worauf die Prüfung von Hand sich konzentrieren soll.

### 1.1 Browser und Geräte

| Test-ID | Was | Womit | Automatisch vorgeprüft | Wer |
|---|---|---|---|---|
| T-MAN-BROWSER | Kernabläufe (Seite bearbeiten, Beitrag veröffentlichen, Design wechseln) und die Demo-Seiten | aktuelle Chrome, Firefox, Edge; Safari unter macOS | E2E in Chromium, Firefox, WebKit | |
| T-MAN-MOBILE-DEVICES | Touch, Wischen im Slider, mobiles Menü, Formulare absenden | ein Android-Smartphone, ein iPhone | Breiten 390/768 px, emuliert | |
| T-MAN-VIEWPORTS | Sichtprüfung aller Seitentypen der Demo. **Zusätzlich (T-1, Paket 8-1):** Demo Lebensfreude, Seiten Projekte, Spenden, Kontakt und Downloads zügig bis zum Ende scrollen. Friert die Seite ein (keine Reaktion mehr)? Wenn ja: Browser, Version und Gerät notieren | Computer, Tablet, Smartphone | Bildvergleich 4 Breiten; im emulierten Chromium blockierte der Renderer in 12 von 90 Läufen | |
| T-MAN-TOOLBAR-BROWSERS | Werkzeugleiste: Funktionen, Vorlesen mit den Stimmen des Geräts | Chrome, Firefox, Safari, Edge; Android, iOS | `toolbar.spec.js` in 3 Engines | |

### 1.2 Bedienung ohne Maus und Hilfstechnik

| Test-ID | Was | Womit | Automatisch vorgeprüft | Wer |
|---|---|---|---|---|
| T-MAN-KEYBOARD | Webseite und Verwaltung nur mit der Tastatur: Reihenfolge, Fokus sichtbar, kein Fokus hinter dem Kopfbereich | Tastatur, ein Browser | Tastaturabläufe in E2E | |
| T-MAN-SCREENREADER | Startseite, Menü, Kontaktformular, Beitrag: Überschriften, Links, Formularfehler | NVDA mit Firefox; VoiceOver mit Safari (macOS und iOS); TalkBack mit Chrome | axe (nur ein Teil der WCAG) | |
| T-MAN-TOOLBAR-SCREENREADER | Werkzeugleiste: Ansage, Zustände (an/aus), Bedienung | wie oben | axe, ARIA-Prüfungen in E2E | |
| T-MAN-TOOLBAR-ZOOM | Browser-Zoom 200 % und 400 %, Umbruch bei 320 CSS-Pixel, Leiste aktiv | echter Browser am Computer | 200 % emuliert | |

### 1.3 Realistische Installation

| Test-ID | Was | Womit | Automatisch vorgeprüft | Wer |
|---|---|---|---|---|
| T-MAN-EXTREME-CONTENT | sehr lange Titel und Menüs, fehlende Bilder, viele Projekte und Beiträge | Testinstallation | `extremdaten.spec.js` (Paket 8-1) | |
| T-MAN-DESIGN-SWITCH | Designwechsel mit selbst angepasster Seite | Testinstallation | T-E2E-DESIGN-SWITCH | |
| T-MAN-IMPORT-EXPORT | Einstellungen von Installation A nach B übertragen | zwei Testinstallationen | T-E2E-IMPORT-EXPORT | |
| T-MAN-UPDATE | Update einer gepflegten Installation von 0.9 auf die neue Version | Testinstallation mit älterem Stand | Update-Test (Paket 8-1) | |
| T-MAN-PLUGIN-DEACTIVATE | Begleitplugin deaktivieren: Was bleibt, was fehlt, kein Fehler | Testinstallation | Test in Paket 8-1 | |
| T-MAN-THEME-SWITCH | Wechsel zu einem Standard-Theme und zurück | Testinstallation | Test in Paket 8-1 | |
| T-MAN-BACKUP-RESTORE | Sicherung und Wiederherstellung auf einem neuen Server, mit Wiederherstellungsschlüssel | UpdraftPlus, zweiter Server | – | |
| T-MAN-PLUGIN-COMPAT | Stichprobe: WPML oder Polylang, Borlabs, GiveWP, The Events Calendar, WooCommerce | Testinstallation | Test-Plugins in der CI (Auswahl) | |
| T-MAN-MIGRATION | Migration auf eine Staging-Seite: Weiterleitungen, Inhalte vollständig, Live-Seite unverändert | Staging-Seite | `tools/migration/` | |

### 1.4 Bewertungen und Reviews

| Test-ID | Was | Wer |
|---|---|---|
| T-MAN-DESIGN-REVIEW | Bewertungsbögen der vier Designs (`docs/designs/abnahme/`) | **Auftraggeber** (Freigabe 15) |
| T-MAN-TRAD-REVIEW | Vergleich Tradition mit der Referenz | Auftraggeber |
| T-MAN-SEC-AUDIT | Sicherheitsaudit | **Claude** (Freigabe 19), Bericht `docs/berichte/phase-8-sicherheitsaudit.md` |
| T-MAN-TEXT-REVIEW, T-MAN-HELP-REVIEW | Texte und Hilfen verständlich, Du-Form | Auftraggeber oder Vereinsmitglied |
| T-MAN-DEMO-REVIEW, T-MAN-LEGAL-PLACEHOLDER | Demo-Medien rechtmäßig, Platzhalter erkennbar | Auftraggeber |

## 2. Nutzertests (T-USER-01 bis T-USER-22)

- Die Runden 1–3 finden in Phase 8 statt (Freigabe 15). Unterlagen: `docs/tests/nutzertests/`.
- **Je Runde:** 3–5 Vereinsmitglieder ohne Technikkenntnisse, die 22 Szenarien aus dem Testkatalog §5.
- **Ziel:**
  - 80 % lösen jedes Szenario ohne Hilfe;
  - die durchschnittliche SEQ liegt bei mindestens 5,5;
  - kein Datenverlust.

## 3. Kurzanleitungen für die Hilfstechnik

**Screenreader**

| Hilfstechnik | Einschalten | Wichtige Tasten |
|---|---|---|
| NVDA (Windows, kostenlos) mit Firefox | NVDA installieren und starten; Strg + Alt + N | H: nächste Überschrift · K: nächster Link · F: nächstes Formularfeld · D: nächster Bereich · Einfg + F7: Liste der Elemente · Strg: Sprache anhalten |
| VoiceOver (macOS) mit Safari | Cmd + F5 | VO = Strg + Option. VO + U: Rotor (Überschriften, Links, Formularfelder) · VO + Pfeiltasten: lesen · Tab: nächstes Bedienelement |
| VoiceOver (iPhone) mit Safari | Einstellungen › Bedienungshilfen › VoiceOver | wischen rechts/links: nächstes/voriges Element · Doppeltippen: auswählen · Rotor: zwei Finger drehen |
| TalkBack (Android) mit Chrome | Einstellungen › Bedienungshilfen › TalkBack | wischen rechts/links: nächstes/voriges Element · Doppeltippen: auswählen · Menü: mit drei Fingern tippen |

**Zoom 400 %:** Am Computer im Browser Strg (Mac: Cmd) und „+“ drücken, bis 400 % angezeigt wird.

- Alle Inhalte müssen lesbar und bedienbar bleiben.
- Seitlich scrollen darf nur in Tabellen nötig sein.

**Was zu notieren ist:**

- Was wird angesagt, und stimmt es?
- Fehlt etwas?
- Wo bleibt man stecken?
- Ist der Fokus immer sichtbar?

## 4. Protokoll

| Datum | Test-ID | Person | Gerät / Betriebssystem | Browser | Hilfstechnik | Ergebnis | Befund |
|---|---|---|---|---|---|---|---|
| | | | | | | | |
