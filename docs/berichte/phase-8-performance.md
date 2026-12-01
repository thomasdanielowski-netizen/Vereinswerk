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

## 6. Nachtrag Paket 8-1: P-5, P-6 und Budget mit Toleranz (01.12.2026, Freigabe 20)

**Umsetzung:**

- **P-5:** Der Demo-Import verkleinert Fotos mit Bildqualität 70 statt 86 (`Demo/Importer::IMAGE_QUALITY`, Filter `wp_editor_set_quality` nur während des Imports; PHPUnit `DemoTest::test_p5_…`). Gemessen an allen Demo-Fotos in 768 px: 3,2 MB → 2,1 MB (−35 %). Qualität 75 spart 31 %, 60 spart 41 %. Im Sichtvergleich bei 1 : 1 ist zwischen 86 und 70 kein Unterschied zu sehen, bei 60 werden feine Strukturen weicher. Eigene Uploads eines Vereins bleiben unverändert.
- **P-6:** Ohne Banner verlieren Bilder ab dem zweiten Abschnitt des Seiteninhalts die hohe Ladepriorität (`Design/Media`: Abschnitte zählen, Bilder ab Abschnitt 2 markieren, `fetchpriority="high"` nach `wp_filter_content_tags` entfernen; PHPUnit `HeroImageTest::test_p6_…`). Die erste Fassung setzte stattdessen `fetchpriority="auto"`. WordPress zählte diese Bilder dann nicht mehr als Inhaltsbilder und lud alle weiteren Bilder sofort statt bei Bedarf. Gefunden hat das der Galerie-Test in der CI; behoben in b7d496b, mit Regressionstest `test_p6_images_further_down_still_load_lazily` (Gegenprobe: 6 statt 3 sofort geladene Bilder).
- **Werkzeug:** Budget für jede Messung (mobil und Computer), Score mit 2 Punkten Toleranz (≥ 88), LCP, CLS, JS, CSS und fremde Hosts ohne Toleranz, Exit-Code 1 bei Verstoß.

**Messung** (Protokoll `phase-8/lighthouse-messung-8-1.md`, emuliert, mobil; vorher → nachher):

| Seite | Score | LCP (s) | übertragen (kB) |
|---|---|---|---|
| Klarheit Startseite (P-6) | 91 → **100** | 3,45 → **1,20** | 427 → 297 |
| Gemeinschaft Startseite | 93 → 97 | 3,15 → 2,63 | 783 → 544 |
| Projektlisten (Gemeinschaft, Klarheit) | 87/88 → 92 | 3,98/3,91 → 3,30 | 527/530 → 386/398 |
| Beiträge (drei Designs) | 96–97 → 97–99 | 2,55–2,85 → 2,25–2,55 | −15 bis −25 % |
| Lebensfreude Startseite | 95 → 93 | 2,93 → 3,15 | 382 → 443 |

**Ergebnis:** 26 von 32 Messungen im Budget (vorher 23). Alle Scores ≥ 92. Außerhalb liegt nur noch der LCP mobil auf sechs Seiten: drei Projektlisten (3,0–3,3 s), Startseiten Gemeinschaft (2,63 s) und Lebensfreude (3,15 s), Beitrag Lebensfreude (2,55 s).

**Ursachen der Rest-Überschreitungen:**

- **Projektlisten:** Auf dem Smartphone laden die drei Kartenbilder gleichzeitig mit mittlerer Priorität (WordPress lädt die ersten drei Bilder sofort); das größte Bild der ersten Karte teilt sich die Leitung mit den beiden anderen.
- **Lebensfreude:** Die beiden Schriften (Inter 82 kB, Fraunces 54 kB) sind zusammen größer als das Bannerbild; sie laden vor dem Bild.
- **Schwankung:** Die Kontaktseiten (ohne Bilder, ohne Änderung im Code) lagen bei 1,8 statt 1,2 s; Lebensfreude Startseite wurde trotz kleinerer Bilder langsamer. Die Messung in der CI (§7) bestätigt das: dort lagen die Kontaktseiten schon vorher bei 1,2 s.

**Performance-Job:** Weil nicht alle 32 Messungen im Budget liegen, bleibt der Job nach Plan **berichtend** (`continue-on-error`). Er meldet Verstöße jetzt mit Exit-Code, die Liste steht im Artefakt. Weitere Maßnahmen (Kartenbilder auf Listen nach dem ersten bei Bedarf laden; Schriften der Designs auf die benötigten Zeichen reduzieren) gehen über P-5/P-6 hinaus und sind Frage zur Freigabe 21.

## 7. Messung in der CI nach P-5 und korrigiertem P-6 (01.12.2026)

Die lokale Messung in §6 entstand mit der ersten P-6-Fassung. Maßgeblich ist deshalb die Messung des CI-Jobs „Performance“ mit der korrigierten Fassung (Lauf 46650719521, Protokoll `phase-8/lighthouse-ci-8-1.md` und `.json`). Verglichen wird sie mit dem Kontrolllauf 46620129845 vor P-5/P-6: gleiche Umgebung, gleiches Werkzeug, emuliert.

| Seite (mobil) | Score | LCP (s) | übertragen (kB) |
|---|---|---|---|
| Gemeinschaft Startseite | 94 → 97 | 3,09 → 2,56 | 751 → 520 |
| Gemeinschaft Projekte | 88 → 93 | 3,91 → 3,16 | 504 → 366 |
| Gemeinschaft Beitrag | 97 → 99 | 2,56 → **2,26** | 264 → 214 |
| Lebensfreude Startseite | 92 → 93 | 3,38 → 3,16 | 559 → 433 |
| Lebensfreude Projekte | 93 → 95 | 3,24 → 2,86 | 372 → 311 |
| Lebensfreude Beitrag | 96 → 97 | 2,78 → 2,63 | 310 → 271 |
| Klarheit Startseite | 100 → 100 | 1,21 → 1,21 | 409 → 283 |
| Klarheit Projekte | 88 → 93 | 3,91 → 3,23 | 514 → 380 |
| Klarheit Beitrag | 97 → 99 | 2,63 → **2,25** | 278 → 204 |
| Tradition (vier Seiten) | 99–100, unverändert | 1,2–2,2, im Budget | 0 bis −5 % |
| Kontaktseiten (vier Designs) | 99–100 → 100 | 1,2–1,9 → 1,2 | unverändert |

**Ergebnis:**

- **26 von 32 Messungen** im Budget, vorher 24.
- Alle Scores ≥ 93; das Score-Budget (≥ 88 mit Toleranz) halten alle 32 Messungen.
- CLS, JS, CSS und fremde Hosts sind überall im Budget.
- Außerhalb liegt nur der LCP mobil auf sechs Seiten:
  - drei Projektlisten mit 2,86–3,23 s;
  - die Startseiten Gemeinschaft (2,56 s) und Lebensfreude (3,16 s);
  - der Beitrag in Lebensfreude (2,63 s).
- Am Computer liegen alle 16 Messungen im Budget.

**Performance-Job:** Er bleibt berichtend (`continue-on-error`), wie in Freigabe 20 für diesen Fall vereinbart. Die verbleibenden Maßnahmen sind Frage zur Freigabe 21:

- Kartenbilder auf Listen nach dem ersten erst bei Bedarf laden;
- Schriften von Lebensfreude auf die benötigten Zeichen reduzieren (136 kB, größer als das Bannerbild).

## 8. Nach Freigabe 21 (Teil): Kartenbilder und Schriften (01.12.2026)

Maßnahmen:
- Auf Listen lädt nur das erste Kartenbild sofort.
- Die Schriften sind in Latin und Latin-Ext geteilt (`unicode-range`); vorgeladen wird nur Latin.

Messung: CI-Lauf 46704790442 (Protokoll `phase-8/lighthouse-ci-f21.md` und `.json`), verglichen mit Lauf 46650719521 (§7). Alles emuliert.

| Seite (mobil) | Score | LCP (s) | Schriften (kB) |
|---|---|---|---|
| Gemeinschaft Startseite | 97 → 97 | 2,56 → **2,48** | 57 → 41 |
| Gemeinschaft Projekte | 93 → 96 | 3,16 → 2,71 | 57 → 41 |
| Lebensfreude Startseite | 93 → 97 | 3,16 → 2,63 | 136 → 83 |
| Lebensfreude Projekte | 95 → 98 | 2,86 → **2,40** | 136 → 83 |
| Lebensfreude Beitrag | 97 → 98 | 2,63 → **2,41** | 136 → 83 |
| Klarheit Projekte | 93 → 97 | 3,23 → 2,63 | 32 → 26 |
| Tradition Startseite | 99 → 99 | 2,11 → 1,88 | 75 → 53 |

**Ergebnis:**
- **29 von 32 Messungen** im Budget (vorher 26), alle Scores ≥ 96.
- Außerhalb liegt nur noch der LCP mobil auf drei Seiten:
  - Projekte Gemeinschaft (2,71 s);
  - Startseite Lebensfreude (2,63 s);
  - Projekte Klarheit (2,63 s).
- Die Schriftmenge sinkt in allen Designs um 19 bis 39 %.

**Performance-Job:** Er bleibt **dauerhaft berichtend** (`continue-on-error`). Das hat der Auftraggeber am 01.12.2026 entschieden: Die drei Seiten bleiben, wie sie sind (bekannte Einschränkung BE-15 im Backlog).

**Verbleibende Ursache:** Auf den drei Seiten ist das größte Element ein Foto in voller Breite (Banner bzw. erstes Kartenbild). Bei der emulierten Drosselung (1,6 Mbit/s) brauchen allein seine Daten etwa 1 s. Weitere Maßnahmen (kleinere Bilder für Smartphones, stärkere Kompression) sind nach der Entscheidung vom 01.12.2026 nicht vorgesehen.
