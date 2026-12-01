# Performance Phase 8 (Paket 8-3)

| Feld | Wert |
|---|---|
| Stand | 30.11.2026, Branch `claude/phase-8-qualitaet` |
| Auftrag | Freigabe 19: Lighthouse in der eigenen CI, ohne fremde Dienste |
| Budgets | Entwicklungsplan §16 und A32, mobil: Performance ≥ 90, LCP < 2,5 s, CLS < 0,1, JS < 30 kB ohne interaktive Blöcke, Theme-CSS < 35 kB (gzip), keine fremden Hosts |
| Messung | `tools/perf/lighthouse.mjs`: 4 Demo-Webseiten × 4 Seiten (Start, Projektliste, Beitrag, Kontakt) × mobil und Computer = 32 Messungen. Protokoll: [phase-8/lighthouse-messung.md](phase-8/lighthouse-messung.md) |
| Teststatus | **emuliert**: Lighthouse mit simulierter Drosselung gegen die lokale Testumgebung. Werte echter Besucher (Felddaten, INP) liegen nicht vor |

## 1. Einrichtung

**Messskript `tools/perf/lighthouse.mjs`:**

- Es arbeitet mit der Node-Schnittstelle von Lighthouse und dem Chromium von Playwright.
- Je Design importiert es die Demo, misst die Seiten ohne Anmeldung und entfernt die Demo danach wieder.
- Ergebnisse: HTML-Berichte, `summary.json`, `summary.md`.
- Kein Upload, kein fremder Dienst.
- Abweichung vom Plan: `@lhci/cli` war nicht nötig. Das Skript prüft die Budgets selbst und braucht keinen Lighthouse-Server.

**Komprimierung in der Testumgebung:**

- Der eingebaute PHP-Server komprimiert nicht. Mit `WIR_MITTENDRIN_COMPRESS=1` liefert der lokale Router Text und HTML mit gzip aus, wie ein üblicher Webhoster.
- Ohne das wären die Größen 3- bis 5-mal zu hoch gemessen worden: CSS 75–120 kB statt 16–25 kB.

**CI-Job „Performance (Lighthouse, Demo-Webseiten)“:**

- Er läuft vorerst nicht blockierend (`continue-on-error`).
- Bericht als Artefakt `lighthouse`.
- Blockierend wird er, wenn die Messwerte in der CI stabil sind (Zwischenbericht, Frage P-2).

## 2. Befunde und Behebungen

| ID | Befund | Ursache | Behebung | Wirkung (gemessen) |
|---|---|---|---|---|
| P-1 | **Layoutverschiebung am Computer 0,38** auf allen Seiten (erlaubt < 0,1) | Das Menü-Skript (OE-11) lief direkt nach dem Menü, bevor Suche und Buttons daneben im HTML standen. Es maß „passt“, dann brach das Menü um, und der Kopf sprang nach dem ersten Bild von zwei Zeilen auf eine | Skript nach dem ganzen Kopfbereich (`MobileNav::print_nav_fit`) | CLS 0,38 → **0** |
| P-2 | **Banner ohne Priorität und ohne `srcset`** | Cover-Blöcke mit Bildadresse ohne Bild-ID; WordPress ergänzt dann nichts | `Media::cover()`: erstes Cover-Bild mit `fetchpriority="high"`, `srcset` aus der Mediathek (auch für Vorlagen) | LCP-Bild 768 statt 1024 px |
| P-3 | **Startseite mobil 1,2 MB**, Galeriebilder in 1024 px für 181 px breite Vorschauen | Die Demo-Inhalte hatten keine Bild-IDs (`wp-image-<ID>`): kein `srcset`, keine Größen, kein `loading="lazy"`. Zusätzlich lädt WordPress die ersten drei Bilder immer sofort | Demo-Import verknüpft Bild- und Cover-Blöcke mit dem Anhang (wie beim Einfügen im Editor). Nach einem Banner laden weitere Bilder bei Bedarf | Gemeinschaft Start mobil: 1,17 MB → 0,78 MB, Score **77 → 93**, LCP 6,4 → 3,2 s; Lebensfreude Start 85 → 95 |
| P-3a | Folge von P-3 (gefunden im Demo-Bildvergleich) | Mit Bild-ID setzt WordPress bei später geladenen Bildern `sizes="auto"`; der Browser gibt ihnen `contain: size`. In Galerien mit Bildunterschrift unter dem Bild (Smartphone) und im Stil „Masonry“ verloren sie ihre Höhe | Theme-CSS: Höhe aus Breite und Seitenverhältnis (Zwischenbericht G-1); `sizes="auto"` und die Ladezeit-Verbesserung bleiben | alle Galeriebilder sichtbar, Regressionstest |
| P-4 | 8 blockierende Stylesheets | Theme-CSS ohne Pfadangabe, WordPress konnte es nicht einbetten | `modules.css` und `design.css` mit `path`: werden eingebettet (Limit von WordPress, 40 kB) | 2 Anfragen weniger |

## 3. Ergebnis (mobil)

| Design | Start | Projektliste | Beitrag | Kontakt |
|---|---|---|---|---|
| Gemeinschaft | 93 · 3,2 s | 87 · 4,0 s | 97 · 2,6 s | 100 · 1,2 s |
| Lebensfreude | 95 · 2,9 s | 93 · 3,2 s | 96 · 2,9 s | 100 · 1,2 s |
| Klarheit | 91 · 3,5 s | 88 · 3,9 s | 96 · 2,7 s | 100 · 1,2 s |
| Tradition | 99 · 2,2 s | 99 · 2,0 s | 100 · 1,8 s | 100 · 1,2 s |

Je Zelle: Performance-Score und LCP.

**Am Computer** erreichen alle 16 Seiten 98–100 Punkte, LCP ≤ 1,05 s.

**In allen 32 Messungen im Budget:**

- CLS ≤ 0,001;
- JS 22–28 kB;
- CSS 16–25 kB;
- 2 Schriftdateien;
- keine fremden Hosts.

**Nicht im Budget:** LCP mobil auf 9 Seiten mit großen Fotos (2,55–3,98 s); Score 87 und 88 auf zwei Projektlisten.

## 4. Offene Punkte (zur Entscheidung)

| ID | Punkt | Ursache | Vorschlag |
|---|---|---|---|
| P-5 | LCP mobil über 2,5 s auf Seiten mit großen Fotos | Die Demo-Fotos sind in 768 px als WebP 110–190 KB groß. Die simulierte Mobilverbindung (1,6 Mbit/s) braucht dafür etwa 1 s; Dokument, CSS und Schriften kommen hinzu | **a)** nur die Demo-Medien stärker komprimieren (betrifft keine eigenen Bilder des Vereins); **b)** die Qualität der Zwischengrößen für alle Uploads senken (WordPress-Standard 82/86 → z. B. 75; sichtbar bei Fotos). Empfehlung: a), b) nur nach deiner Entscheidung |
| P-6 | Klarheit-Startseite: 100 → 91 Punkte, LCP 1,2 → 3,5 s | Das Banner ist hier Text. Seit die Demo-Bilder ihre ID haben, gibt WordPress (Standardregel) dem ersten großen Bild weiter unten hohe Priorität: ein Hochformat-Foto mit 191 KB. Es konkurriert mit Schriften und CSS. Echte Seiten mit Bildern aus dem Editor verhalten sich genauso | Ohne Banner-Bild hohe Priorität nur vergeben, wenn das Bild im ersten Abschnitt steht. Das ist ein Eingriff in eine WordPress-Standardregel und braucht deine Zustimmung |
| P-7 | Antwortzeit des Servers etwa 0,2 s | Eingebauter PHP-Server mit SQLite, ohne Seiten-Cache | Auf echtem Hosting mit Seiten-Cache geringer. Kompatibilität mit Cache-Plugins prüft T-PERF-CACHE (Paket 8-5) |

## 5. Grenzen

- Alle Werte sind **emuliert**: simulierte Drosselung, lokale Testumgebung. Echte Geräte, Mobilfunk und Felddaten (INP) gehören zu Paket 8-5 und zum Betrieb.
- Die Messung schwankt: Score ± 2 Punkte und LCP ± 0,1 s zwischen zwei Läufen derselben Seite (eigene Wiederholungen).
- Zwei frühere Messläufe habe ich verworfen, weil sie sich überlagert hatten (Fehler im Ablauf, kein Befund).
