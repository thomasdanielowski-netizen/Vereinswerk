# Bericht: Umbenennung „Vereinswerk“ → „Wir-mittendrin“ (Version 0.4.1)

| Feld | Wert |
|---|---|
| Anlass | Der vorläufige Name „Vereinswerk“ ist nicht frei; es gibt bereits ein gleichnamiges WordPress-Plugin (Hinweis des Auftraggebers, 28.11.2026). |
| Vorgabe | „Ersetze Vereinswerk durch Wir-mittendrin“ (Auftraggeber, 28.11.2026) |
| Branch | `claude/umbenennung-wir-mittendrin` (von `claude/phase-4b-einrichtung-editor`) |
| Entscheidung | ADR-030 |
| Funktionsumfang | unverändert gegenüber 0.4.0 (Phase 4b-2) |
| Live-Webseite | nicht berührt |

## 1. Was umbenannt wurde

| Art | alt | neu |
|---|---|---|
| Name sichtbar | Vereinswerk, Vereinswerk Core | **Wir-mittendrin**, **Wir-mittendrin Core** |
| Theme (Ordner, Kurzname, Text-Domain) | `vereinswerk` | `wir-mittendrin` |
| Plugin (Ordner, Kurzname, Text-Domain) | `vereinswerk-core` | `wir-mittendrin-core` |
| Hilfs-Plugin Testinstallation | `vereinswerk-beispielinhalte` | `wir-mittendrin-beispielinhalte` |
| PHP-Namensraum | `Vereinswerk\` | `WirMittendrin\` |
| Konstanten | `VEREINSWERK_*` | `WIR_MITTENDRIN_*` |
| Optionen, Metafelder, Hooks, Rechte | `vereinswerk_*`, `_vereinswerk_*` | `wir_mittendrin_*`, `_wir_mittendrin_*` |
| REST | `vereinswerk/v1` | `wir-mittendrin/v1` |
| Muster, Kategorien, Block-Metadaten | `vereinswerk/…`, `vereinswerk-…`, `metadata.vereinswerk` | `wir-mittendrin/…`, `wir-mittendrin-…`, `metadata["wir-mittendrin"]` |
| JavaScript, npm | `window.vereinswerk*`, `@vereinswerk/*` | `window.wirMittendrin*`, `@wir-mittendrin/*` |

**Umfang:**
- 329 Dateien mit etwa 3.850 Ersetzungen
- 2 Ordner und 8 Dateien umbenannt
- Übersetzungen (POT, PO, MO, JSON) neu erzeugt, keine fehlende Übersetzung

**Bewusst unverändert:**
- die Kürzel `vw-` und `vwa-` in CSS-Klassen
- die Adresse des GitHub-Repositorys (`…/Vereinswerk`)
- der Wortlaut des Projektauftrags (Original; mit Nachtrag zum neuen Namen)
- die Angabe zum vorläufigen Namen in A01.02 (ergänzt um den neuen Namen)

## 2. Zusätzlich

- **Schutz vor fremden Updates: offen.**
  - Den Header `Update URI` hatte ich ergänzt. Der Theme Check in der CI hat ihn als Pflichtfehler gemeldet (Lauf 46154130468), weil er nur für Themes außerhalb des wordpress.org-Verzeichnisses gedacht ist. Plugin Check behandelt ihn ebenso.
  - Das widerspricht A03.01 und A03.28 („Theme Check / Plugin Check ohne Fehler“). Deshalb habe ich ihn wieder entfernt und die Frage in ADR-030 Nr. 4 als Entscheidung für dich festgehalten.
- **Verfügbarkeit geprüft (28.11.2026):** `wir-mittendrin` und `wir-mittendrin-core` sind im Plugin- und im Theme-Verzeichnis von wordpress.org frei; die Suche nach „mittendrin“ findet dort nichts. **Markenrecht und Domain sind nicht geprüft.**
- **Version 0.4.1** in allen Versionsangaben (Theme, Plugin, Kernel, Pakete, Hilfs-Plugin).
- **Dokumentation:**
  - ADR-030
  - CHANGELOG 0.4.1
  - Anleitung Testinstallation mit Abschnitt „Umstieg von Vereinswerk“
  - Nachtrag im Bericht 4b-2

## 3. Teststatus

| Prüfung | Ergebnis |
|---|---|
| PHPUnit lokal | **86 / 86** |
| Vitest lokal | **50 / 50** |
| PHPCS, PHPStan, JS-/CSS-Lint lokal | ohne Fehler (nur die bekannten Warnungen) |
| Projektprüfungen lokal | OK (Kernel synchron, theme.json gültig, Kontrast, Backlog, Matrix) |
| E2E lokal, Chromium, Gesamtlauf | **54 / 54** |
| Pakete | reproduzierbar gebaut (zwei Bauläufe, gleiche Prüfsummen) |
| CI Lauf 46154130468 | abgebrochen durch neuen Push; vorher zwei Befunde: Kernel-Kopie nicht synchron (Formatierung, behoben) und Theme Check: `Update URI` unzulässig (entfernt, siehe oben) |
| CI Baseline-Lauf | Lauf **46154893212** (Commit `50c4d8d`, `[visual-baseline]`): **alle 16 Jobs grün**, darunter E2E Chromium/Firefox/WebKit und Paketbau mit Theme Check und Plugin Check. Neue Baseline: 64 Verwaltungsaufnahmen geändert (Name in der Kopfzeile, 16 Bildschirme × 2 Modi × 2 Breiten); Aufnahmen der Webseiten unverändert (eine Aufnahme mit Abweichungen nur in der Kantenglättung, unter der Prüfschwelle, nicht übernommen) |
| CI Prüflauf | Lauf gegen die übernommene Baseline: Ergebnis im Nachtrag |

**Visuelle Baseline:** Die Aufnahmen der Verwaltung zeigen den Namen in Menü und Kopfzeile und werden deshalb in der CI neu erzeugt (`[visual-baseline]`) und übernommen.

## 4. Pakete

| Datei | SHA-256 |
|---|---|
| `wir-mittendrin-0.4.1.zip` | `1d5b75a27781972a72259c465a1a4308d49c40036e1c6dd6e708b39f03e9f4c4` |
| `wir-mittendrin-core-0.4.1.zip` | `e6de2bc97bde3839d6cf99c0f6fcefc815740333c11559071472face813de338` |
| `wir-mittendrin-beispielinhalte-0.4.1.zip` | `5b8144c3c62606e3c0652e9abc9ef206511f35808e13ef41c4c4e92717695e76` |

**Testinstallation:**
- WordPress erkennt das umbenannte Theme und Plugin als **neue** Pakete.
- Ablauf: neues Theme aktivieren, dann „Vereinswerk“, „Vereinswerk Core“ und gegebenenfalls das alte Beispielinhalte-Plugin löschen.
- Einstellungen unter dem alten Namen werden nicht übernommen. Der Startzustand „Beispielverein“ stellt die Testdaten wieder her.

## 5. Hinweise und Risiken

- **Verwechslung Produkt und Verein:** Das Produkt heißt „Wir-mittendrin“ (mit Bindestrich), der erste Anwendungsfall „Wir mittendrin e. V.“. Wenn das Produkt später auch anderen Vereinen angeboten wird, trägt es den Namen eines bestimmten Vereins – das ist bei Marke und Vermarktung zu bedenken.
- **GitHub-Repository:** heißt weiter „Vereinswerk“. Es kann in den Repository-Einstellungen auf GitHub umbenannt werden; GitHub leitet alte Adressen weiter. Danach passe ich `Theme URI` und `Plugin URI` an.
- **Nebenbefund:** Beim Abschluss von 4b-2 war versehentlich ein lokaler Symlink `node_modules` in einen Commit geraten. Er ist entfernt; das Ignoriermuster deckt jetzt auch Symlinks ab.

## 6. Entscheidungen für dich

1. ~~Schreibweise~~ **bestätigt** (Freigabe 9: „Schreibweise passt“).
2. Soll das GitHub-Repository ebenfalls umbenannt werden (machst du in den GitHub-Einstellungen)?
3. **Schutz vor fremden Updates (ADR-030 Nr. 4):** Sollen Theme und Plugin später außerhalb von wordpress.org verteilt werden (dann `Update URI` mit einer begründeten Ausnahme bei Theme Check / Plugin Check) oder über das Verzeichnis? Mein Vorschlag: mit dem Update-Weg in Phase 9 entscheiden; bis dahin bleibt alles prüffrei.
4. ~~Freigabe von 4b-2~~ **erteilt** (Freigabe 9).
