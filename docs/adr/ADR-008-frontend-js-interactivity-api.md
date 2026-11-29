# ADR-008: Frontend-JavaScript auf Basis der Interactivity API, keine Drittbibliotheken

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 14, 29.11.2026; umgesetzt seit Phase 5a, QR-Bibliothek in 6b) |
| Datum | 27.11.2026 |
| Entscheider | Auftraggeber/Projektteam |
| Betrifft | Theme und Plugin (alle interaktiven Blöcke) |

## Kontext

- PA 12 (Slideshow/Karussell), PA 14 (Galerien/Lightbox), PA 27 (Animationen), PA 29 (Barrierefreiheit), PA 32 (Performance).
- E6: zugängliche Bedienung ohne zwingendes Drag-and-drop.
- Performance-Budget: JS < 30 kB auf Seiten ohne interaktive Blöcke (Plan 16).

## Entscheidung (Vorschlag)

- Alle interaktiven Blöcke basieren auf der **Interactivity API**; dazu natives `<dialog>`, CSS Scroll Snap und IntersectionObserver.
- **Keine jQuery- oder Slider-Bibliotheken.**
- Skripte und Styles pro Block nur bei Verwendung (`viewScriptModule`, `wp_enqueue_block_style`, `should_load_separate_core_block_assets`).
- Jeder interaktive Block hat eine definierte Darstellung ohne JavaScript (Plan 12, Spalte „Ohne JS“), z. B. Slider als horizontale Scroll-Snap-Liste.
- **Ausnahme:** serverseitige QR-Code-Bibliothek für den EPC-QR-Code (GiroCode) im Spendenblock, z. B. `bacon/bacon-qr-code` (BSD), eingebunden mit Namespace-Prefix via Strauss; Ausgabe als gecachtes SVG (Plan 16).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| jQuery bzw. etablierte Slider-/Lightbox-Bibliotheken | verworfen (Plan 3, Zeile „Frontend-Interaktion“): zusätzliche Abhängigkeiten und Gewicht; Interactivity API ist Core-Mechanismus |
| QR-Code clientseitig erzeugen | im Plan nicht gewählt; serverseitige Erzeugung als gecachtes SVG vorgesehen |

## Konsequenzen

**Positiv**
- Geringes JS-Gewicht, Laden nach Bedarf, Core-konformer Ansatz.
- Funktionsfähige Fallbacks ohne JavaScript.

**Negativ / Risiken**
- Barrierefreie Muster (Slider, Dialog, Tabs, Akkordeon) werden selbst umgesetzt und müssen nach APG getestet werden (Plan 15).
- Abhängigkeit vom Funktionsumfang der Interactivity API (inkl. Router) der Mindestversion.
- Die QR-Bibliothek ist eine Drittabhängigkeit im Paket und muss ins Lizenzregister.

## Offene Punkte und Validierung

- Phase 1b: Interactivity API inkl. Router an Primärquellen verifizieren (`docs/projekt/core-funktionen.md`, ADR-002).
- Lizenz `bacon/bacon-qr-code`: laut Packagist-Metadaten (Abruf 27.11.2026) Version v3.1.1 BSD-2-Clause, Abhängigkeit `dasprid/enum` BSD-2-Clause; Status „geplant“, siehe `docs/projekt/lizenzen.md`. Endgültige Bibliothekswahl offen.
- Phase 5: Slider-Tastatur- und Reduced-Motion-Tests grün (Abnahmekriterium). Test-IDs noch zu vergeben.

## Verweise

- Plan Abschnitte 3, 4 (Prinzip 5), 12, 15, 16, 22
- Projektauftrag Abschnitte 12, 14, 27, 29, 32; Ergänzung E6
- Verwandt: ADR-001, ADR-012

## Umsetzung QR-Bibliothek (Teilphase 6b, 29.11.2026)

- `bacon/bacon-qr-code` 3.0.1 (BSD-2-Clause) mit `dasprid/enum` (BSD-2-Clause), Namensraum-Präfix `WirMittendrin\Core\Vendor\` per Strauss 0.22.4; übernommen nur Encoder, Common und Exception (`plugins/wir-mittendrin-core/lib/`, neu erzeugen mit `tools/vendor/qr/update.sh`). Die SVG-Ausgabe ist eigener Code (`Donations\Qr`), gecacht als Transient.
- Plugin Check meldet in der Bibliothek Ausnahmetexte ohne Maskierung (`WordPress.Security.EscapeOutput.ExceptionNotEscaped`). `Donations\Qr` fängt alle Ausnahmen ab und gibt nie einen Ausnahmetext aus; deshalb schaltet `update.sh` genau diese Regel am Anfang jeder Bibliotheksdatei ab (`phpcs:disable … -- Begründung`). Der übrige Code der Bibliothek bleibt unverändert.
- Frontend-Skripte der 6b-Blöcke (Formular, Spendenbox, Einbettungen) nutzen die Interactivity API; die Einbettungen laden ein Skriptmodul ohne Build-Schritt nur, wenn ein Platzhalter vorkommt.
