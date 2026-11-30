# Technisches Konzept: Barrierefreiheits-Werkzeugleiste für Besucher

| Feld | Wert |
|---|---|
| Stand | 30.11.2026, Teilphase 7b abgeschlossen (Freigabe 16 und 17 erteilt, Empfehlungen übernommen; §16, §18) |
| Auftrag | Ergänzung W vom 29.11.2026 (Wortlaut: [Ergänzungen und Freigaben](../projekt/ergaenzungen-freigaben.md), Abschnitt „Ergänzung W“); Backlog W01–W13 |
| Entscheidungen | Teil-Freigabe 15: Teilphase 7b; Leiste standardmäßig **aus**; Vorlesen **nur mit lokalen Stimmen**, Online-Stimmen nur nach Wahl des Administrators und Rückfrage beim Besucher |
| Architektur | [ADR-035](../adr/ADR-035-barrierefreiheits-werkzeugleiste.md) (angenommen, Freigabe 16) |
| Entwürfe | `prototypes/werkzeugleiste/` (Leiste auf Demo-Seiten der vier Designs), `prototypes/admin/` (Einstellungsbereich); Build nach `docs/ux/werkzeugleiste/` und `docs/ux/entwurf/` |
| Umsetzung | Teilphase 7b-2, Version 0.10.0 |

Die Zahlen in eckigen Klammern verweisen auf Backlog-Einträge (z. B. [W03.18]). Anhang A ordnet jeden der 171 Einträge einem Abschnitt zu.

---

## 1. Ziel und Grenzen

**Ziel:** Besucher passen die Darstellung der Webseite an ihre Bedürfnisse an – größere Schrift, mehr Kontrast, mehr Abstand, Links deutlicher, weniger Bewegung, Vorlesen, Fassungen in Einfacher und Leichter Sprache. Die Leiste fügt sich in jedes der vier Designs ein und wirkt wie ein Teil der Webseite, nicht wie ein fremdes Widget [W01.02, W01.03].

**Grenzen (verbindlich):**
- **Kein Accessibility-Overlay** [W01.06, A29.29]. Die Leiste ändert nur die Darstellung, und nur auf Wunsch des Besuchers. Sie „repariert“ keine Inhalte, schreibt keine Alternativtexte, verändert keine Struktur und meldet nichts an Screenreader, was die Seite nicht selbst bietet.
- **Die Webseite bleibt ohne Leiste barrierefrei** [W01.16, A29.01]. Alle Anforderungen aus A29 gelten unabhängig von der Leiste; mit abgeschalteter Leiste liefern axe- und Tastaturtests dieselben Ergebnisse.
- **Kein Nachweis der WCAG-Konformität** [W10.08, A29.30]. Verwaltung, Assistent und Handbücher sagen das ausdrücklich.
- **Keine fremden Dienste, keine Plugins, keine Kosten, keine Übertragung** [W01.04, W01.05, W01.07]. Alles läuft im Browser des Besuchers; die Leiste lädt nichts von fremden Hosts.
- **Kein Ersatz für Screenreader** [W03.20]. Das Vorlesen ist eine Komfortfunktion für Menschen, die lieber zuhören; es steht so in der Hilfe der Leiste.

## 2. Aufteilung Theme und Plugin (ADR-035)

Die Erweiterung verlangt: „Die optische Gestaltung liegt im Theme. Funktionale Bestandteile werden … dem Begleitplugin zugeordnet, sofern dies für Wiederverwendbarkeit und Unabhängigkeit sinnvoll ist“ [W11.02].

| Teil | Ort | Begründung |
|---|---|---|
| Leiste (Markup, CSS, Varianten), Kontrastmodi, Schriftstufen, Lesehilfen, Leseführung, Vorlesen | **Theme** (`inc/Accessibility/Toolbar.php`, `assets/css/toolbar*.css`, `src/toolbar/`) | Reine Darstellung im Frontend; hängt an Kopfbereich, Tokens und Designs des Themes. Ohne das Theme ergibt die Leiste keinen Sinn. |
| Einstellungsbereich „Barrierefreiheits-Werkzeugleiste“ | **Theme** (Abschnitt `toolbar` der Registry, Bildschirm `/gestalten/werkzeugleiste`) | Gehört zu „Webseite gestalten“ wie Kopf- und Fußbereich. |
| Hinweise im Cockpit und im Editor | **Theme** (`Cockpit.php`, `src/editor/checks.js`) | Der Barrierefreiheits-Assistent (A29.23–A29.28) liegt schon im Theme. |
| **Sprachfassungen** (Zuordnung Einfache/Leichte Sprache, Editor-Feld, Rückverweis, Polylang/WPML) | **Plugin** (`src/Modules/LanguageVersions.php`, `src-js/modules/language-versions.js`) | Inhaltsbezug: Die Zuordnung muss einen Theme-Wechsel überstehen (A03.37) und wie das SEO-Feld (`Modules/Seo/Seo.php`) als Seiten-Meta gepflegt werden. |
| Pause aller Slider bei „Bewegung aus“ | **Plugin** (`src-js/blocks/slider/view.js`, kleines Ereignis) | Der Slider ist ein Plugin-Block. |

**Schnittstelle Theme ↔ Plugin:** Das Plugin liefert über den Filter `wir_mittendrin_language_versions` (`array( 'simple' => url|null, 'easy' => url|null, 'original' => url|null, 'site_simple' => url|null, 'site_easy' => url|null )`) die Links für die aktuelle Seite. Ohne Plugin ist der Filter leer, die Leiste zeigt dann keinen Sprachbereich; alle übrigen Funktionen bleiben.

## 3. Einstellungen (ein Abschnitt, keine Doppelung)

Neuer Abschnitt `toolbar` in der Kernel-Registry (`register_section( 'toolbar', [ 'owner' => 'theme', 'area' => 'design', 'capability' => edit_theme_options ] )`) [W11.04, W11.08]. Damit gelten automatisch Entwurf/Veröffentlichen, Sicherung, Wiederherstellen, Export und Import sowie die Suche der Verwaltung.

| Schlüssel | Typ | Standard | Modus | Bedeutung | Backlog |
|---|---|---|---|---|---|
| `enabled` | boolean | **false** | Einsteiger | Leiste auf der Webseite zeigen | W09.02, Teil-Freigabe 15 |
| `variant` | enum `leiste`, `navigation`, `seitlich`, `symbol` | `leiste` | Einsteiger | Darstellung auf Computer und Tablet | W02.01–05, W09.06 |
| `mobile_variant` | enum `symbol`, `menue` | `menue` | Einsteiger | Smartphone: Eintrag im mobilen Menü (Standard, Freigabe 16) oder Schaltfläche am Rand; ohne mobiles Menü automatisch die Schaltfläche | W02.06, W09.05 |
| `position` | enum `rechts`, `links` | `rechts` | Experte | Seite für „seitlich“ und „Symbol“ (Computer) | W09.04 |
| `mobile_position` | enum `unten-rechts`, `unten-links` | `unten-rechts` | Experte | Ort der Schaltfläche auf Smartphones | W09.05 |
| `f_text`, `f_contrast`, `f_spacing`, `f_links`, `f_motion`, `f_guide`, `f_speech`, `f_language` | boolean | `true` | Einsteiger | Funktionen einzeln an/aus | W01.14, W09.03 |
| `contrast_yellow` | boolean | `true` | Experte | zusätzlicher Modus „Gelb auf Schwarz“ | W05.04 (P2) |
| `labels` | enum `symbol-text`, `text` | `symbol-text` | Experte | Symbol mit Text oder nur Text (nie nur Symbol) | W01.12, W09.07 |
| `color_bg`, `color_text`, `color_icon` | string (Farb-Slug oder Hex) | leer = Design | Experte | Farben der Leiste, mit Kontrastprüfung | W02.07/08, W09.08–10 |
| `size` | enum `klein`, `mittel`, `gross` | `mittel` | Experte | Größe der Bedienelemente (nie unter 24 × 24 px) | W09.11 |
| `spacing` | enum `kompakt`, `normal`, `weit` | `normal` | Experte | Abstände in der Leiste | W09.12 |
| `scroll` | enum `mit-seite`, `mitlaufend` | `mit-seite` | Experte | Leiste scrollt mit der Seite weg oder bleibt oben (nur Variante „leiste“) | W09.13 |
| `remember` | boolean | `true` | Einsteiger | Besuchern „Auf diesem Gerät merken“ anbieten | W08.01, W09.14 |
| `speech_online` | boolean | **false** | Experte | Online-Stimmen nach Rückfrage erlauben | W03.18, Teil-Freigabe 15 |
| `simple_page`, `easy_page` | integer (`ref: page`) | 0 | Einsteiger | allgemeine Informationsseite in Einfacher bzw. Leichter Sprache | W07.05, W09.15 |

**Keine Doppelung mit „Barrierefreiheit“ [W11.10]:** Die Seite „Webseite gestalten › Barrierefreiheit“ bleibt der **Standard der Webseite** (`layout.type_scale`, `layout.line_height`, `layout.links_underlined`, `effects.animations`). Die Leiste speichert **nichts** davon, sondern ändert nur die Ansicht eines Besuchers und rechnet auf den Standard auf: Schriftstufe 150 % auf einer Seite mit „groß“ (112,5 %) ergibt 168,75 %. Ist „Links unterstreichen“ für die Webseite schon an, zeigt die Leiste diesen Schalter als „an (Standard der Webseite)“ und nicht abschaltbar.

**Einsteiger/Experte [W09.17, W09.18]:** Einsteiger sehen An/Aus, Variante, Smartphone-Variante, Funktionen, Speichern und Sprachseiten. Farben, Größe, Abstände, Position, Scrollverhalten, Beschriftung, Gelb-Modus und Online-Stimmen stehen im Expertenmodus (Kennzeichnung „N weitere Einstellungen im Expertenmodus“ wie überall).

## 4. Zustand des Besuchers

Alle Wahlen eines Besuchers stehen als Attribute an `<html>`; CSS reagiert nur darauf:

| Attribut | Werte | Wirkung |
|---|---|---|
| `data-vw-text` | `125`, `150`, `175`, `200` (fehlt = 100) | Schriftstufe (§7) |
| `data-vw-contrast` | `hell`, `dunkel`, `gelb` (fehlt = Standard) | Kontrastmodus (§8) |
| `data-vw-read` | Liste aus `zeilen`, `buchstaben`, `woerter` | Abstände (§9) |
| `data-vw-links` | Liste aus `hervorheben`, `unterstreichen` | Links (§9) |
| `data-vw-motion` | `aus` | Bewegung aus (§9) |
| `data-vw-guide` | `linie` | Leseführung (§9) |

**Ohne Aufblitzen [W08.03]:** Ein kleines Inline-Skript im `<head>` (≤ 1 KB, `wp_print_inline_script_tag`, nur wenn die Leiste an ist) liest den Speicher (§5) und setzt die Attribute, **bevor** die Seite gezeichnet wird. Fehlt der Speicher oder ist er gesperrt, passiert nichts (try/catch).

**Wiedergabegeschwindigkeit und Stimme** stehen nur im Speicher, nicht als Attribut.

## 5. Speicherung und Datenschutz

| Fall | Speicher | Inhalt |
|---|---|---|
| Besucher wählt etwas, ohne „merken“ | `sessionStorage` (nur dieser Tab, endet mit dem Schließen) | Zustand aus §4 + Tempo |
| Besucher hakt „Einstellungen auf diesem Gerät merken“ an [W08.01] | `localStorage`, Schlüssel `wir-mittendrin-bedienungshilfen` | `{ "v": 1, "text": 150, "contrast": "dunkel", … }` |
| „Alle Einstellungen zurücksetzen“ [W08.12] | beide Schlüssel gelöscht, Attribute entfernt | – |
| Speicher gesperrt oder voll [W08.11] | nur für die aktuelle Seite (im Arbeitsspeicher) | alle Funktionen bleiben nutzbar |

- **Kein Cookie, keine Anfrage an den Server, kein Tracking, kein Profil** [W08.09]. Der Server erfährt nichts von den Wahlen; Seiten-Caches bleiben gültig, weil die Ausgabe für alle gleich ist.
- **Gespeichert werden** Schriftstufe, Kontrastmodus, Abstände, Links, Bewegung, Leseführung, Tempo und gewählte Stimme [W08.02–W08.08]. Versionsfeld `v` erlaubt spätere Änderungen.
- **Rechtliche Einordnung (keine Rechtsberatung)** [W08.10]:
  - **§ 25 Abs. 2 Nr. 2 TDDDG:** Das Speichern auf dem Endgerät ist ohne Einwilligung zulässig, wenn es unbedingt erforderlich ist, damit ein vom Nutzer **ausdrücklich gewünschter** Dienst bereitgestellt wird. Die Sitzungsspeicherung entsteht erst, wenn der Besucher eine Hilfe einschaltet, und dient nur dazu, dass sie auf der nächsten Seite weiter gilt. Die dauerhafte Speicherung geschieht nur nach dem eigenen Häkchen des Besuchers.
  - **DSGVO:** Es werden keine personenbezogenen Daten an den Betreiber übertragen; die Werte bleiben im Browser.
  - **Datenschutzerklärung:** Textbaustein „Bedienungshilfen“ (Was wird gespeichert, wo, wie lange, wie löschen) für die vorhandene Vorlage; neuer Punkt in der Datenschutz-Checkliste (`Modules/Privacy/Checklist.php`): „Werkzeugleiste speichert Wahlen der Besucher nur im Browser“.
  - **Online-Stimmen (§10):** Liest eine Online-Stimme, überträgt der **Browser** den Text an den Anbieter der Stimme. Deshalb Standard aus, nur nach Wahl des Administrators und nach ausdrücklicher Rückfrage beim Besucher; die Datenschutz-Checkliste nennt das dann als eigenen Punkt.

## 5a. Was ohne JavaScript geschieht [W12.18]

Die Leiste wird im HTML mit dem Attribut `hidden` ausgegeben und erst vom Skript gezeigt. Ohne JavaScript erscheint also keine Schaltfläche, die nichts tut. Die Links zu Fassungen in Einfacher und Leichter Sprache funktionieren ohne Skript: Sie stehen zusätzlich als normale Links im `<noscript>`-Bereich der Leiste bzw. in der Seite (Rückverweis, §11). Browser-Zoom und Systemeinstellungen (`prefers-reduced-motion`, `prefers-contrast`, `forced-colors`) wirken immer.

## 6. Darstellungsvarianten und Bedienung

### 6.1 Varianten

| Variante | Ort | Aufbau |
|---|---|---|
| **Leiste über der Navigation** (Standard) [W02.01, W02.05] | über dem Kopfbereich, Einhängestelle `Layout::header_bars()` (vor der Infoleiste) | schmale Zeile (≈ 2,5 rem): Bezeichnung „Bedienungshilfen“, Schrift „A− 100 % A+“, Kontrast, Vorlesen, Sprache (nur wenn vorhanden), „Mehr …“ öffnet das volle Bedienfeld darunter. **„Vorlesen“ ist eine eigene Schnellfunktion (Änderung W-1, §10.1):** ein Klick startet, hält an oder setzt fort, ohne das Bedienfeld zu öffnen |
| **In der Navigation** [W02.02] | Schaltfläche „Bedienungshilfen“ in `Layout::header_extras()` (vor dem Kopf-Button), im mobilen Menü als letzter Eintrag | Bedienfeld klappt unter dem Kopfbereich in voller Breite auf |
| **Seitlich aufklappbar** [W02.03] | Lasche am rechten (oder linken) Rand, senkrecht mittig, waagerechte Beschriftung | Bedienfeld fährt als Leiste (22 rem breit) vom Rand ein; überdeckt Inhalt nur, solange es offen ist |
| **Symbol mit Menü** [W02.04] | runde bzw. Pillen-Schaltfläche unten rechts (oder links) | Bedienfeld öffnet als Kasten über der Schaltfläche |
| **Smartphone** [W02.06] | `mobile_variant = symbol`: Schaltfläche „Hilfen“ unten am Rand; `menue`: Eintrag im mobilen Menü | Bedienfeld als Fläche von unten (max. 80 % Höhe, scrollbar) bzw. im Menü |

**Ein Bedienfeld für alle Varianten:** Die Gruppen sind überall gleich, nur der Rahmen unterscheidet sich (Abschnitt 6.3). Funktionen, die der Administrator abgeschaltet hat, entfallen samt Code [W01.14].

**Nichts verdecken:** Die feste Schaltfläche (Symbol, Smartphone) bekommt einen Abstand zum Inhalt (`scroll-padding-bottom`, Polster am Seitenende), damit der Fokus nie darunter verschwindet (WCAG 2.4.11). Die Variante „mitlaufend“ ist nur für die Leiste möglich und hält dann nur die schmale Zeile fest.

### 6.2 Bedienmuster [W01.09–W01.12, W12.07, W12.09]

- **Aufklappen statt Dialog:** Die Schaltfläche („Bedienungshilfen“, „Mehr …“) ist ein `<button aria-expanded aria-controls>`, das Bedienfeld ein beschrifteter Bereich (`role="region"`, `aria-labelledby`). Kein Fokusfang; Tab führt durch das Feld und weiter in die Seite. **Escape** schließt und setzt den Fokus auf die Schaltfläche zurück. Auf dem Smartphone (Fläche von unten) schließt zusätzlich „Schließen“ oben im Feld.
- **Gruppen** mit `fieldset`/`legend`: Schrift, Kontrast, Lesen, Bewegung, Vorlesen, Sprache, Speichern.
- **Schalter** als `button aria-pressed`; **Kontrast** als Optionsgruppe (`input type=radio`); **Schriftstufe** als drei Schaltflächen plus Anzeige.
- **Ansagen** über eine höfliche Live-Region („Schrift 150 %“, „Kontrast: hell“, „Alle Einstellungen zurückgesetzt“) – nur nach Aktionen, nie beim Laden.
- **Beschriftung immer sichtbar** [W01.12]: Symbol plus Text; die Einstellung „nur Text“ ist möglich, „nur Symbol“ nicht. Auf Smartphones lautet der Text „Hilfen“.
- **Zielgrößen** mindestens 24 × 24 px (WCAG 2.5.8); Größe „mittel“ = 2,75 rem wie die übrigen Bedienelemente des Themes.
- **Fokus** mit dem Fokus-Token des Designs (`--vw-focus`), in jedem Kontrastmodus mit mindestens 3 : 1 [W01.11, W05.16].
- **Sprache der Leiste** ist die Sprache der Webseite (Übersetzungsdateien des Themes, Du-Form).

### 6.3 Gestaltung je Design [W01.02, W01.03, W11.03]

Die Leiste nutzt nur Tokens des aktiven Designs:

| Teil | Token |
|---|---|
| Hintergrund der Leiste | `header-bg` bzw. `base-alt` (Leiste), `surface` (Bedienfeld) – oder `color_bg` |
| Text | `header-text` bzw. `text` – oder `color_text` |
| Symbole | `primary` bzw. `color_icon` |
| Gewählter Zustand | `button-bg`/`button-text` |
| Ecken, Rand, Schatten | `custom.radius`, `border`, `custom.card` |
| Schrift | Schrift des Designs (`body`), Größe `small` bzw. `medium` |

So entsteht in jedem Design eine eigene, passende Leiste ohne eigene Farbwerte: Gemeinschaft hell mit Dunkelblau und Orange, Lebensfreude dunkel mit Koralle, Klarheit sachlich mit Blau, Tradition weiß mit Orange und runden Formen.

**Kontrastprüfung [W02.08]:** Wählt der Administrator eigene Farben, prüft der Einstellungsbereich Text gegen Hintergrund (≥ 4,5 : 1) und Symbole gegen Hintergrund (≥ 3 : 1) mit `packages/contrast` und zeigt `ContrastLight`. Unter dem Grenzwert erscheint eine Warnung; Veröffentlichen ist erst nach Bestätigung möglich, und der Assistent meldet die Konfiguration (§13).

## 7. Schriftgröße

- **Stufen** 100, 125, 150, 175, 200 % [W04.01]; Schaltflächen „Verkleinern“, „Vergrößern“, „Zurücksetzen“, an den Grenzen deaktiviert (mit Hinweis per `aria-disabled` und Text) [W04.02].
- **Technik:** Das Theme skaliert alles über rem. Heute setzt `layout.type_scale` die Grundgröße per `:root:has(body.vw-type-…)`. Neu wird daraus **eine** Regel: `:root { font-size: calc(var(--vw-type-base, 100%) * var(--vw-text-step, 1)); }`. `type_scale` setzt `--vw-type-base`, die Leiste `--vw-text-step` (1,25 … 2). So wirken Website-Standard und Besucherwahl zusammen, ohne sich zu überschreiben [W04.03, W11.10].
- **Betroffen** sind alle Texte, Überschriften, Navigation, Schaltflächen und Formularfelder, weil sie in rem oder em gesetzt sind (fließende Größen haben rem-Grenzen) [W04.04]. Prüfung in 7b-2 je Stufe per Messung.
- **Risikostellen bei 175–200 %** (aus der Erkundung) und Lösung [W04.05]:

| Stelle | Heute | Lösung |
|---|---|---|
| Kopfzeile | `flex-wrap: nowrap` (`base.css`), Kopf-Button `white-space: nowrap` | Ab Stufe 150 % zeigt die Navigation den **Menü-Button** (Overlay des Core-Navigationsblocks per CSS sichtbar, Liste ausgeblendet); der Kopf darf umbrechen |
| Logo | Breiten in px (40/64/96 px), Tradition 70 px mit `!important` | Breiten in rem; Tradition-Werte in rem umrechnen |
| Inhaltsbreite | 620/720/860 px | bleibt (Zeilenlänge bleibt lesbar, Text bricht um) |
| Hero-Mindesthöhen | Tradition 250–830 px mit `!important` | Mindesthöhe, keine feste Höhe – Text darf die Fläche vergrößern; prüfen |
| Slider-Punkte, Symbole | 10 px, 24 px | Punkte in rem; Zielfläche ≥ 24 px |

- **Browser-Zoom bleibt frei** [W04.06]: kein `user-scalable=no`, kein `maximum-scale`; Prüfung bis 400 % in Phase 8 (T-MAN-TOOLBAR-ZOOM).
- **OE-11 (Hauptmenü zweizeilig), entschieden mit Freigabe 16:** Derselbe Mechanismus gilt auch ohne Leiste. Ein kleines Skript misst, ob die Liste der Hauptnavigation in eine Zeile passt; wenn nicht, bekommt der Kopf die Klasse `vw-nav-collapsed` und zeigt den Menü-Button. Ohne JavaScript bleibt es beim Umbruch.

## 8. Kontrastmodi

- **Modi** [W05.01–W05.04]: Standard (Design), **Hell** (fast schwarz auf weiß), **Dunkel** (fast weiß auf schwarz), **Gelb** (gelb auf schwarz, P2, abschaltbar).
- **Token-Konzept statt Invertierung** [W05.05, W05.06]: Alle vier Designs nutzen dieselben 22 Farb-Slugs (`primary`, `text`, `link`, `button-bg`, `header-bg`, `footer-bg`, `focus`, `success`, `danger` …), und die Farbschemata (`custom.scheme.*`) verweisen auf diese Slugs. Ein Modus überschreibt deshalb nur die Werte unter `:root[data-vw-contrast="…"]` – eine Palette je Modus, gleich für alle Designs. Kein `filter: invert`, keine Bildbearbeitung.

| Slug-Gruppe | Hell | Dunkel | Gelb |
|---|---|---|---|
| `base`, `base-alt`, `surface`, `header-bg`, `footer-bg` | `#FFFFFF` / `#F2F2F2` | `#000000` / `#121212` | `#000000` / `#121212` |
| `text`, `heading`, `header-text`, `footer-text` | `#000000` | `#FFFFFF` | `#FFFF00` |
| `link` | `#0000C8` (unterstrichen) | `#9FD3FF` (unterstrichen) | `#FFFF00` (unterstrichen) |
| `primary`, `secondary`, `accent*` | `#000000` | `#FFFFFF` | `#FFFF00` |
| `button-bg` / `button-text` | `#000000` / `#FFFFFF` | `#FFFFFF` / `#000000` | `#FFFF00` / `#000000` |
| `border` | `#000000` | `#FFFFFF` | `#FFFF00` |
| `focus` | `#C00000` 3 px | `#FFBF00` 3 px | `#00FFFF` 3 px |
| `success` / `warning` / `danger` | `#006400` / `#6B4500` / `#A00000` | `#7CFC00` / `#FFD27F` / `#FF8A80` | wie Dunkel |

Alle Textpaare mindestens 7 : 1 (berechnet mit `packages/contrast` am 29.11.2026: Text 17,5–21 : 1, Links 10,2–13,2 : 1, Statusfarben 7,4–14,1 : 1), Fokusfarben mindestens 3 : 1 (6,5–16,8 : 1). In 7b-2 werden die Werte im Browser gemessen (T-E2E-TOOLBAR-CONTRAST). Die genauen Werte sind ein Vorschlag zur Freigabe 16.

- **Bilder, Logos, Videos bleiben unverändert** [W05.07]. Ausnahme nach Freigabe 16: In „Dunkel“ und „Gelb“ zeigt der Kopf statt des Logos das hinterlegte „Logo für dunkle Flächen“ (kein Eingriff ins Bild, nur die zweite vorhandene Datei). **Titelbilder (Cover)** bekommen in den Modi eine fast deckende Fläche hinter dem Text (Schleier 85–90 % in der Hintergrundfarbe des Modus), damit Text auf Fotos lesbar bleibt.
- **Behandlung der Bausteine** [W05.08–W05.17]:

| Baustein | Behandlung |
|---|---|
| Navigation, mobiles Menü | Farben aus den Slugs; aktiver Eintrag unterstrichen statt nur farbig |
| Schaltflächen | sichtbarer Rand 2 px; Kontur-Buttons mit Randfarbe = Text |
| Links | immer unterstrichen; besuchte Links nicht farbig abgesetzt |
| Formulare | Felder mit Rand 2 px, Fehler mit Symbol und Text (nicht nur rot), Pflichtangaben mit Text |
| Karten und Boxen | Rand statt Schatten; Hintergrund `surface` |
| Slideshows | Steuerung und Punkte mit Rand, Texte auf Bildern mit deckender Fläche |
| Galerien | Bildunterschriften auf deckender Fläche; Filter-Schaltflächen wie Schaltflächen |
| Statusmeldungen | Rand + Symbol + Text (Erfolg/Hinweis/Fehler) |
| Fokus | 3 px in der Fokusfarbe des Modus, Abstand 2 px |
| Dialoge (Lightbox, mobiles Menü, Leiste) | Hintergrund des Modus, Abdunklung 90 %, Schließen mit Rand |
| Dekor (Wellen, Formen) | ausgeblendet bzw. in Randfarbe |

- **Systemeinstellungen** [W05.18] (wirken auch **ohne** Leiste, im Basis-CSS):
  - `prefers-contrast: more`: Fokus dicker, Links unterstrichen, Ränder an Karten und Feldern. Die Leiste schlägt beim ersten Öffnen „Hoher Kontrast hell“ vor, schaltet aber nichts ungefragt um.
  - `forced-colors: active`: eigene Bedienelemente (Leiste, Slider-Steuerung, Schalter) bekommen sichtbare Ränder in Systemfarben (`ButtonText`, `Highlight`); die Kontrastmodi der Leiste sind dann ausgeblendet, weil das System die Farben bestimmt.

## 9. Lese- und Bedienungshilfen

| Hilfe | Wirkung | Backlog |
|---|---|---|
| Zeilenabstand | Fließtext `line-height` mindestens 1,8, Absatzabstand 2 em (WCAG 1.4.12) | W06.01 |
| Buchstabenabstand | `letter-spacing: 0.12em` | W06.02 |
| Wortabstand | `word-spacing: 0.16em` | W06.03 |
| Links hervorheben | Hintergrund und Rand in der Linkfarbe, fett | W06.04 |
| Links unterstreichen | alle Links in Inhalten unterstrichen (Fließtext, Listen, Karten); Navigation bleibt wie im Design | W06.05 |
| Bewegung aus | `data-vw-motion="aus"` setzt dieselben Regeln wie `prefers-reduced-motion` (keine Übergänge, keine Animationen, Videos angehalten); Ereignis `wir-mittendrin:motion` lässt alle Slider anhalten | W06.06, W06.07 |
| Leseführung | waagerechtes Lineal (Höhe ≈ 3 Zeilen) folgt Maus und Tastaturfokus; Rest leicht abgedunkelt; `pointer-events: none`, Escape blendet aus | W06.08, W06.09 |

- **Ohne Überlauf:** Die Abstände gelten für Inhalte (`main`), nicht für feste Bedienelemente; Texte in Schaltflächen dürfen umbrechen. Prüfung bei 1440 und 390 px in 7b-2 [W06.11].
- **Systemeinstellung** `prefers-reduced-motion` gilt schon heute; die Leiste zeigt „Bewegung aus“ dann als „an (Einstellung deines Geräts)“ [W06.10].
- **Slider:** Heute hat jeder Slider seinen eigenen Zustand (`plugins/…/slider/view.js`). Ergänzung in 7b-2: Der Slider hört auf `document` auf `wir-mittendrin:motion` und prüft beim Start `document.documentElement.dataset.vwMotion`; dann kein automatischer Wechsel, Steuerung bleibt [W06.07].
- **Alle Hilfen sind kombinierbar** [W06.11]; feste Kombinationen werden in 7b-2 getestet (z. B. 200 % + Dunkel + alle Abstände + Leseführung).

## 10. Vorlesen

**Technik:** Web Speech API des Browsers (`speechSynthesis`, `SpeechSynthesisUtterance`) [W03.01, W03.17]. Keine eigene Sprachausgabe, kein Server.

- **Stimmen [W03.11, W03.18]:**
  - Erlaubt sind Stimmen mit `voice.localService === true` (der Browser meldet: Ausgabe auf dem Gerät).
  - Passend zur Sprache: `lang` der Seite bzw. des Abschnitts (`de-DE` → Stimmen mit `de`) [W03.12].
  - Mehrere lokale Stimmen → Auswahlfeld; die Wahl wird mit den übrigen Einstellungen gespeichert.
  - **Keine lokale Stimme** → Hinweis „Dein Browser bietet keine Stimme an, die auf deinem Gerät liest. …“ mit Hinweis auf Screenreader und Systemeinstellungen [W03.19].
  - **`speech_online` an** (nur Administrator, Expertenmodus): Dann bietet die Leiste Online-Stimmen an, aber erst nach einer Rückfrage: „Diese Stimme sendet den Text an [Anbieter laut Stimmenname] … Einverstanden?“ – gilt für die Sitzung.
  - **Keine API** → Hinweis, übrige Leiste bleibt nutzbar.
- **Was gelesen wird [W03.02, W03.14]:** Inhalte aus `main` in Lesereihenfolge: Überschriften, Absätze, Listen, Zitate, Tabellen (Zelle für Zelle), Bildunterschriften; informative Bilder als „Bild: Alternativtext“. Übersprungen: `nav`, `header`, `footer`, `aside`, `[aria-hidden="true"]`, `[hidden]`, Formularfelder, Skripte, dekorative Bilder (`alt=""`), Sprunglinks, die Leiste selbst.
- **Markierter Text [W03.03, P2]:** Ist beim Start Text markiert, wird nur dieser gelesen.
- **Steuerung [W03.04–W03.10]:** Start, Pause, Fortsetzen, Stopp, vorheriger/nächster Absatz, Tempo (0,75 / 1 / 1,25 / 1,5). Pro Absatz eine Äußerung; lange Absätze werden an Satzgrenzen geteilt (einige Browser brechen lange Äußerungen nach etwa 15 Sekunden ab).
- **Hervorhebung [W03.13, P2]:** Der gelesene Absatz bekommt einen Rahmen in der Fokusfarbe und wird bei Bedarf in den sichtbaren Bereich gerollt (ohne Animation, wenn Bewegung aus ist).
- **Ein Wiedergabestatus [W03.22]:** `createSpeech()` hält genau einen Status `idle | playing | paused` (eigener Merker, nicht `speechSynthesis.paused`, das manche Browser unzuverlässig melden) und meldet jeden Wechsel über `onChange`. Bedienfeld und Schnellschaltfläche der Leiste lesen denselben Status; es gibt keine zweite Vorlesefunktion. Springen während einer Pause bleibt angehalten; „Fortsetzen“ liest dann ab dem neuen Absatz. Ende, Stopp und Fehler führen immer zu `idle`.
- **Ende beim Seitenwechsel [W03.15]:** `pagehide` → `speechSynthesis.cancel()`. **Kein automatisches Vorlesen** beim Aufruf, auch nicht mit gespeicherten Einstellungen [W03.16].
- **Bekannte Unterschiede (Stand: Herstellerangaben, zu prüfen in Phase 8 mit T-MAN-TOOLBAR-BROWSERS):**

| Browser | Erwartung |
|---|---|
| Chrome (Computer) | Systemstimmen lokal; zusätzlich „Google …“-Stimmen, die online arbeiten → werden ohne `speech_online` nicht angeboten |
| Edge (Computer) | lokale Microsoft-Stimmen; „Online (Natural)“-Stimmen online → nicht ohne `speech_online` |
| Firefox | Systemstimmen (unter Linux über Speech Dispatcher, oft keine deutsche Stimme) |
| Safari (macOS, iOS) | Systemstimmen lokal |
| Chrome (Android) | Stimmen der installierten Sprachausgabe; ob als lokal gemeldet, ist zu prüfen |

### 10.1 Schnellfunktion „Vorlesen“ in der Leiste (Änderung W-1, 0.10.1)

Gilt nur für die Variante „Leiste über der Navigation“; alle anderen Varianten haben keine Schnellschaltfläche und bleiben unverändert.

| Zustand | Beschriftung | Symbol | Nächster Klick |
|---|---|---|---|
| `idle` (nichts läuft) | „Vorlesen“ | Lautsprecher | startet das Vorlesen [W03.21] |
| `playing` | „Pause“ | Pause, Schaltfläche hervorgehoben wie ein gewählter Zustand (`--vwt-on`, in allen Designs ≥ 4,5 : 1; im Systemkontrastdesign Rahmen in `Highlight`) [W03.23] | hält an, die Stelle bleibt |
| `paused` | „Fortsetzen“ | Wiedergabe | setzt an derselben Stelle fort |

- **Kein Bedienfeld, kein Fokuswechsel [W03.21]:** Der Klick öffnet „Alle Hilfen“ nicht und lässt den Fokus auf der Schaltfläche (`start( { focus: false } )`). „Alle Hilfen“ öffnet sich nur auf ausdrücklichen Klick; Öffnen, Schließen und Escape unterbrechen die Wiedergabe nicht.
- **Synchron [W03.22]:** Start, Pause, Fortsetzen und Stopp im Bedienfeld ändern die Schnellschaltfläche und umgekehrt. Tempo und Stimme aus dem Bedienfeld gelten für die nächste Äußerung, gleich wo gestartet wurde. „Alle Einstellungen zurücksetzen“ und der Seitenwechsel stoppen wie bisher.
- **Konstante Breite [W03.23]:** Alle drei Beschriftungen liegen übereinander im selben Rasterfeld; sichtbar ist nur die aktuelle (`data-on`), die anderen sind `visibility: hidden`. Die Breite richtet sich nach der längsten Beschriftung, in jeder Sprache. Der zugängliche Name ist immer nur der sichtbare Text; die Schaltfläche hat bewusst kein `aria-pressed`, weil sich ihre Beschriftung ändert.
- **Ansagen:** Bei geschlossenem Bedienfeld meldet die vorhandene Live-Region der Leiste „Wird vorgelesen …“, „Angehalten.“, „Vorlesen beendet.“ usw.; bei offenem Bedienfeld meldet es dessen Statuszeile wie bisher.
- **Hinweise ohne Bedienfeld [W03.24]:** Keine Sprachausgabe im Browser, keine passende Stimme, nichts zu lesen oder ein Abbruch durch den Browser → der Hinweis steht sichtbar in einer Zeile der Leiste (`[data-vwt-speech-hint]`) und wird angesagt; das Bedienfeld bleibt zu, die Schaltfläche zeigt wieder „Vorlesen“. Gibt es nur Online-Stimmen und hat der Administrator sie erlaubt, sagt der Hinweis: „Unter ‚Alle Hilfen‘ kannst du eine Online-Stimme erlauben.“ Die Rückfrage wartet dort; ohne ausdrückliches Ja wird nichts gesendet.
- **Kein automatisches Vorlesen**, auch nicht nach dem Neuladen; der Zustand wird nicht gespeichert.

## 11. Einfache und Leichte Sprache

- **Zuordnung im Editor [W07.03, W07.04]:** Feld „Fassungen in anderer Sprachform“ in der Seitenleiste von Seiten (wie das SEO-Feld): „Diese Seite in Einfacher Sprache“ und „… in Leichter Sprache“, je eine Seitenauswahl. Gespeichert als Seiten-Meta `wm_simple_language_page` und `wm_easy_language_page` (Seiten-ID, `register_post_meta`, `auth_callback` `edit_post`). Normale WordPress-Seiten, keine eigenen Inhaltstypen.
- **Rückverweis:** Die Fassung kennt ihre Ausgangsseite über eine Abfrage (Meta zeigt auf sie, Ergebnis zwischengespeichert). Auf der Fassung zeigt die Leiste „Zur ausführlichen Fassung“; zusätzlich gibt es den Block „Zur ausführlichen Fassung“ in den Vorlagen, damit der Weg zurück auch ohne Leiste da ist [W07.08].
- **Allgemeine Informationsseite [W07.05]:** `toolbar.simple_page` und `toolbar.easy_page`.
- **Nichts vortäuschen [W07.06]:**

| Lage | Anzeige in der Leiste |
|---|---|
| Seite hat eine veröffentlichte Fassung | „Diese Seite in Leichter Sprache“ |
| keine Fassung, aber Informationsseite festgelegt | „Informationen in Leichter Sprache“ (nicht: „diese Seite“) |
| weder noch | kein Eintrag |

- **Getrennt aktivierbar [W07.01, W07.02]:** über `f_language` und die beiden Seitenfelder.
- **Vorlagen [W07.07]:** vorhanden „Seite in Leichter Sprache“ (`patterns/seite-leichte-sprache.php`); neu „Seite in Einfacher Sprache“ (kurze Sätze, Zwischenüberschriften, Erklärkästen), beide mit dem Rückverweis-Block.
- **Mehrsprachigkeit [W07.04, A41.11]:** Mit Polylang oder WPML gilt die Zuordnung je Übersetzung (die Meta wird nicht zwischen Sprachen kopiert, in `wpml-config.xml` als `ignore`; je Sprache wird die eigene Fassung zugeordnet).
- **Keine automatische Vereinfachung [W07.09]:** Fassungen schreiben Menschen; die Leiste übersetzt nichts.

## 12. Einstellungsbereich in der Verwaltung

**Ort:** „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“ (`/gestalten/werkzeugleiste`) [W09.01], eingetragen an den fünf Stellen der App (`index-entries.js` Navigation, Suche, Setting-Routen; `hubs.js`; `app.js`) und in den Abschnittslisten (`app.js` PublishAll, `tools.js`, `import-export.js`).

**Aufbau** (wie `fine-tuning.js`: `Screen` mit Gruppen, `SettingFields`, `SectionActions`; Entwurf wird nach 2 s gespeichert):

1. **Kopf:** Titel, Satz „Hilft Besuchern, die Webseite an ihre Bedürfnisse anzupassen“, Schalter „Leiste zeigen“, `HelpBlock` (Was/Wirkung/Empfehlung/Wo/Rückgängig) mit dem Satz „Die Hilfen ersetzen keine barrierefreie Gestaltung und sind kein Nachweis der WCAG-Konformität“ [W10.08].
2. **Darstellung:** Variante als `ChoiceTiles` mit kleinen Bildern; Smartphone-Variante.
3. **Funktionen:** Schalter je Funktion mit Hilfetext.
4. **Sprachfassungen:** zwei Seitenauswahlen (neuer Baustein `PageSelect`, aus `useImprintOptions()` in `organization.js` verallgemeinert).
5. **Speichern:** „Besuchern anbieten, ihre Wahl zu merken“ mit Erklärung.
6. **Gestaltung (Expertenmodus):** Farben (`ColorField` mit `ContrastLight`), Größe, Abstände, Position, Scrollverhalten, Beschriftung, Gelb-Modus.
7. **Vorlesen (Expertenmodus):** „Online-Stimmen nach Rückfrage erlauben“ mit Warnhinweis.

**Live-Vorschau [W09.19]:** rechts neben den Einstellungen (unter 1200 px darunter) ein Rahmen mit der Webseite im Entwurfsstand (`config.draftPreviewUrl`), Umschalter Computer/Tablet/Smartphone. Dafür wird `Preview` aus `screens/designs.js` zum Baustein `DevicePreview` in `packages/admin-ui`; der Rahmen lädt nach jedem gespeicherten Entwurf neu.

**Hilfetexte [W09.16]** in einfacher Sprache zu jeder Einstellung; Suchbegriffe („Vorlesen“, „Kontrast“, „Leichte Sprache“, „Schrift größer für Besucher“).

**Hinweise an anderer Stelle:** Einrichtungsassistent (Schritt „Zusammenfassung“: „Bedienungshilfen für Besucher einschalten“), Cockpit-Hinweis „Bedienungshilfen für Besucher sind aus“ (Art „info“, ausblendbar).

## 13. Verbindung zum Barrierefreiheits-Assistenten

**Cockpit** (`inc/Admin/Cockpit.php`, Filter `wir_mittendrin_cockpit_checks`) [W10.01–W10.04, W10.08]:

| Prüfung | Bedingung | Art |
|---|---|---|
| Aktive Bedienungshilfen | Übersicht: Leiste an/aus, aktive Funktionen | info |
| Sprachfassung fehlt | `f_language` an, aber weder Informationsseite noch eine einzige zugeordnete Fassung | todo |
| Farben der Leiste | eigene Farben unter 4,5 : 1 bzw. 3 : 1 | todo |
| Vorlesen | Hinweis: hängt vom Browser des Besuchers ab; ohne lokale Stimme erscheint ein Hinweis | info |
| Kein Nachweis | „Bedienungshilfen sind kein Nachweis der WCAG-Konformität“ mit Verweis auf Prüfungen | info |

**Editor** (`src/editor/checks.js`, Pre-Publish-Panel) [W10.05–W10.07]:

| Prüfung | Erkennt |
|---|---|
| Feste Größen | Blöcke mit Höhe/Breite in px (z. B. `minHeight` in px, eigene CSS-Klassen nicht), die bei 200 % Text abschneiden können |
| Bedienelemente ohne Namen | Buttons und Links ohne Text (erweitert `linkIssues`) |
| Einbettungen ohne Titel | `core/html`/`core/embed` mit `iframe` ohne `title` |

## 14. Leistung und Laden bei Bedarf [W01.15, W12.16]

- **Leiste aus:** keine Ausgabe, kein CSS, kein JS, kein Inline-Skript.
- **Leiste an:**
  - Inline-Skript im `<head>` ≤ 1 KB;
  - Grund-CSS ≤ 4 KB (gzip);
  - Grund-JS ≤ 6 KB (gzip, Skriptmodul, `defer`).
- **Bei Nutzung nachgeladen:** Kontrast-CSS (erst wenn ein Modus gewählt ist), Vorlesen (`import()` beim ersten Öffnen der Gruppe), Leseführung (`import()` beim Einschalten).
- **Ohne Einfluss** auf LCP und CLS: Die Leiste hat eine feste Höhe von Anfang an (kein Springen), das Inline-Skript ändert nur Attribute.

## 15. Teststrategie

| Test-ID | Werkzeug | Inhalt (Kurz) |
|---|---|---|
| T-UNIT-TOOLBAR-SETTINGS | PHPUnit | Registry-Abschnitt, Standardwerte, Schema, Kontrastwarnung |
| T-UNIT-TOOLBAR-LANGVERSIONS | PHPUnit | Meta, Rückverweis, nur veröffentlichte Seiten, Filter |
| T-UNIT-TOOLBAR-ASSISTANT | PHPUnit, Vitest | Cockpit-Prüfungen, Editor-Prüfungen |
| T-UNIT-TOOLBAR-SPEECH | Vitest | Auswahl der Stimmen, Sprache, Absatzliste |
| T-E2E-TOOLBAR-VARIANTS | Playwright (3 Engines) | 4 Varianten × 4 Designs, Smartphone, Positionen |
| T-E2E-TOOLBAR-KEYBOARD | Playwright | Reihenfolge, Escape, Fokus zurück |
| T-E2E-TOOLBAR-FONTSIZE | Playwright | Stufen, Messung der Größen, kein Überlauf |
| T-E2E-TOOLBAR-CONTRAST | Playwright + `packages/contrast` | Kontraste gemessen, Medien unverändert, Emulation `forced-colors`/`prefers-contrast` |
| T-E2E-TOOLBAR-READING | Playwright | Abstände, Links, Bewegung, Leseführung, Kombinationen |
| T-E2E-TOOLBAR-SPEECH | Playwright mit nachgebildeter `speechSynthesis` | Steuerung, lokale/keine Stimme, Online nur nach Rückfrage, Seitenwechsel |
| T-E2E-TOOLBAR-PERSIST | Playwright | Sitzung, „merken“, gesperrter Speicher, Zurücksetzen |
| T-E2E-TOOLBAR-NOJS | Playwright (`javaScriptEnabled: false`) | keine Leiste, Links zu Fassungen da |
| T-E2E-TOOLBAR-LANGUAGE | Playwright | Editor-Zuordnung, Anzeige, Rückverweis |
| T-E2E-TOOLBAR-ADMIN | Playwright | Bereich, Modi, Vorschau, Kontrastwarnung |
| T-A11Y-TOOLBAR | axe | Leiste in allen Designs, Varianten, Modi, Stufen |
| T-VIS-TOOLBAR | Bildvergleich | Leiste und Beispielseiten, 5 Breiten |
| T-PERF-TOOLBAR | Lighthouse CI, Größenprüfung | Budget aus §14 |
| T-SEC-TOOLBAR-PRIVACY | Playwright (Anfragen mitschneiden) | keine fremden Hosts, kein Cookie, Speicher nur nach Wahl |
| T-MAN-TOOLBAR-CONCEPT | Review | dieses Konzept und die Entwürfe (Freigabe 16) |
| T-MAN-TOOLBAR-SCREENREADER | NVDA, VoiceOver, TalkBack | Phase 8 |
| T-MAN-TOOLBAR-ZOOM | echte Browser | Zoom 400 %, Phase 8 |
| T-MAN-TOOLBAR-BROWSERS | echte Browser und Geräte | Stimmen, Phase 8 |

In 7b-1 werden nur die Entwürfe automatisch geprüft (`tests/ux/werkzeugleiste.spec.js`: axe, Überlauf, Tastaturabläufe, ohne JavaScript).

## 16. Entscheidungen der Freigabe 16 (29.11.2026)

Wortlaut: „Freigabe 16 ok, Empfehlungen übernehmen, starte 7b-2“. Übernommen (Tabelle in `docs/projekt/ergaenzungen-freigaben.md`, Abschnitt „Freigabe 16“): Standardleiste wie im Entwurf, Demos mit Leiste; schmale Leiste mit Schrift, Kontrast, Vorlesen, Sprache, „Alle Hilfen“; Paletten wie §8, Gelb-Modus angeboten; Menü-Button ab 150 % und bei Umbruch (OE-11, §7); Logo für dunkle Flächen in dunklen Modi (§8); Smartphone-Standard Eintrag im Menü (§3); Speicher-Text wie gezeigt; Vorlage „Seite in Einfacher Sprache“; ADR-035 angenommen.

Die Fragen, wie sie zur Freigabe vorlagen:

1. **Varianten und Gestaltung:** Passt die Standardleiste in allen vier Designs? Welche Variante als Standard für die Demos?
2. **Funktionsumfang in der schmalen Leiste:** Schrift, Kontrast, Vorlesen und Sprache direkt sichtbar, der Rest unter „Mehr …“ – oder anders?
3. **Paletten der Kontrastmodi** (§8) und Gelb-Modus standardmäßig an?
4. **Text zum Speichern** („Einstellungen auf diesem Gerät merken“) und Textbaustein für die Datenschutzerklärung.
5. **Navigation bei großer Schrift:** Menü-Button ab 150 % – einverstanden? Gleicher Mechanismus auch für OE-11?
6. **Einfache Sprache:** neue Vorlage „Seite in Einfacher Sprache“ wie vorgeschlagen?
7. **Logo in den dunklen Modi:** Das Logo bleibt unverändert (W05.07), ist auf Schwarz aber schwach erkennbar. Vorschlag: In „Dunkel“ und „Gelb“ zeigt der Kopf das vorhandene „Logo für dunkle Flächen“ (Kopfbereich-Einstellung), falls hinterlegt.
8. **Smartphone-Standard:** Die Schaltfläche „Hilfen“ am Rand kann beim Lesen Inhalte überdecken (z. B. einen Button). Alternative: Eintrag im Menü als Standard.

## 17. Erkenntnisse aus den Entwürfen (7b-1)

Die klickbaren Entwürfe (`prototypes/werkzeugleiste/`) setzen §4–§10 bereits um und haben folgende Punkte geklärt:

- **Gewählter Zustand** nutzt `primary-strong` mit Schrift in `base`. `button-bg`/`button-text` reicht in Tradition (Weiß auf Orange, 3,3 : 1) für die kleine Schrift der Leiste nicht. `primary-strong` erreicht in allen vier Designs mindestens 4,9 : 1 (axe in allen Designs ohne Befund).
- **Flächen runden wie Karten** (`radius.large`, höchstens 1,25 rem), nicht wie Buttons. Sonst wird das Bedienfeld in Tradition (Pillen-Buttons) oval.
- **Blockabstand:** Die vor dem Kopf eingefügte Leiste muss den Abstand `.wp-site-blocks > * + *` von WordPress aufheben, sonst entsteht ein Streifen über dem Kopf.
- **Ab 150 %** greift der Menü-Button wie geplant; die Leiste selbst bricht in zwei Zeilen um, ohne Überlauf.
- **Kontrastmodi** über die 22 Farb-Slugs funktionieren in allen vier Designs ohne designspezifische Regeln; zusätzlich nötig waren Regeln für Abschnitte mit eigenem Hintergrund, Titelbilder (deckende Fläche), Formulare und Fokus (`--vw-focus` wird je Abschnitt gesetzt und muss überall überschrieben werden).
- **Vorlesen:** Absätze aus `main` ohne Navigation; die Rückfrage für Online-Stimmen erscheint nur bei `speech_online` (geprüft mit nachgebildeter Sprachausgabe).
- **Was der Entwurf nicht zeigt:** Server-Ausgabe, `<noscript>`-Links, Einstellungen der Verwaltung in der echten Registry, Cockpit- und Editor-Hinweise, Sprachfassungen im Editor. Diese Teile kommen erst mit 7b-2.

## 18. Umsetzung in Teilphase 7b-2 (0.10.0): Abweichungen und Ergänzungen

Mit Freigabe 17 (30.11.2026) bestätigt: Logo-Breiten in px, automatischer Rückverweis zusätzlich zum Block, Menü-Button bei Umbruch des Hauptmenüs (OE-11).

| Punkt | Konzept | Umsetzung | Grund |
|---|---|---|---|
| Markup | Leiste und Bedienfeld vom Server (§5a) | wie geplant: PHP gibt alles mit `hidden` aus, übersetzt über die Sprachdateien; das Skript verbindet nur | Übersetzung, ohne JavaScript nichts Unbedienbares |
| Logo-Breiten (§7) | in rem umstellen | **bleiben in px** | Bilder sollen nicht mit der Schrift wachsen; bei 200 % behält der Kopf so Platz für Text. Gemessen: kein Überlauf bei 1440 und 390 px (T-E2E-TOOLBAR-FONTSIZE) |
| Rückverweis (§11) | Block in den Vorlagen | Block „Link zur ausführlichen Fassung“ **und** automatischer Link am Anfang einer Fassung, wenn der Block fehlt | Der Weg zurück fehlt sonst, wenn eine Fassung nicht aus der Vorlage entsteht; Vorlagen ohne Plugin-Block bleiben ohne Plugin nutzbar |
| Hinweis „Leiste ist aus“ (§12/§13) | Cockpit-Hinweis | Gruppe „Inhalte“, Art „info“, **nicht** in der Einrichtungs-Fortschrittsanzeige | Die Leiste ist freiwillig (Standard aus); sie soll die Einrichtung nicht unvollständig erscheinen lassen |
| Einrichtungsassistent (§12) | Schritt „Zusammenfassung“ | Hinweis mit Link zum Einschalten | Kein zusätzlicher Schritt im Assistenten |
| `DevicePreview`, `PageSelect` (§12) | in `packages/admin-ui` | im Verwaltungs-Code des Themes (`components/device-preview.js`, `hooks/use-page-options.js`) | `packages/admin-ui` hat keine REST-Abhängigkeit; beide werden nur im Theme genutzt |
| Kontrast-CSS (§14) | bei Bedarf laden | Kopf-Skript setzt es mit `blocking="render"` vor dem ersten Zeichnen ein (Chromium blockiert bis zum Laden; andere Browser können beim ersten Aufruf kurz die Designfarben zeigen) | ohne Server-Zustand nicht anders lösbar; nach dem ersten Laden aus dem Cache |
| Navigation (§7, OE-11) | Menü-Button ab 150 % | zusätzlich gemessen: passt das Hauptmenü nicht in eine Zeile, erscheint der Menü-Button (`vw-nav-collapsed`, Skript direkt nach dem Menü) | Freigabe 16 |
| Budget (§14) | CSS ≤ 4 KB, JS ≤ 6 KB gzip | CSS 3,9 KB, JS 4,0 KB, Kopf-Skript 0,8 KB (`tools/check-toolbar-budget.mjs`, CI) | – |
| Vorlesen in der Leiste (Änderung W-1, 0.10.1) | „Vorlesen“ in der schmalen Leiste öffnete das Bedienfeld und startete dort | eigene Schnellfunktion Start/Pause/Fortsetzen ohne Bedienfeld, synchron mit „Alle Hilfen“ (§10.1); Budget danach: CSS 4,0 von 4,0 KB (4093 B), JS 4,4 KB | Wunsch des Auftraggebers vom 30.11.2026; für das Budget wurden zwei doppelte `[hidden]`-Regeln zusammengefasst |

---

## Anhang A: Abdeckung der Backlog-Einträge W01–W13

| ID | Anforderung (Kurz) | Prio | Abschnitt |
|---|---|---|---|
| W01.01 | Barrierefreiheits-Werkzeugleiste für Besucher als Ergänzung des Barrierefreiheits-Assistenten für Redaktion | P1 | §1, §13 |
| W01.02 | Grundanforderung: Vollständige Integration in alle vier Design-Presets | P1 | §6.3 |
| W01.03 | Grundanforderung: Einheitliche Gestaltung entsprechend dem aktiven Design | P1 | §6.3 |
| W01.04 | Grundanforderung: Keine zwingenden externen Plugins | P1 | §1 |
| W01.05 | Grundanforderung: Keine kostenpflichtigen externen Dienste | P1 | §1 |
| W01.06 | Grundanforderung: Keine Accessibility-Overlays | P1 | §1 |
| W01.07 | Grundanforderung: Keine ungefragten externen Datenübertragungen | P1 | §1, §5 |
| W01.08 | Grundanforderung: Vollständige responsive Darstellung | P1 | §6.1 |
| W01.09 | Grundanforderung: Vollständige Tastaturbedienbarkeit | P1 | §6.2 |
| W01.10 | Grundanforderung: Screenreader-Kompatibilität | P1 | §6.2 |
| W01.11 | Grundanforderung: Sichtbare Fokusmarkierungen | P1 | §6.2 |
| W01.12 | Grundanforderung: Verständliche Beschriftungen zusätzlich zu Icons | P1 | §6.2 |
| W01.13 | Grundanforderung: Orientierung an WCAG 2.2 AA | P1 | §6.2, §15 |
| W01.14 | Grundanforderung: Modularer Aufbau | P1 | §3, §14 |
| W01.15 | Grundanforderung: Bedarfsabhängiges Laden der benötigten Ressourcen | P1 | §14 |
| W01.16 | Webseite erfüllt die Barrierefreiheitsanforderungen auch ohne die Werkzeugleiste | P1 | §1 |
| W02.01 | Darstellungsvariante: Horizontale Werkzeugleiste oberhalb der Hauptnavigation | P1 | §6.1 |
| W02.02 | Darstellungsvariante: Integration in die Hauptnavigation | P1 | §6.1 |
| W02.03 | Darstellungsvariante: Seitliche aufklappbare Werkzeugleiste | P1 | §6.1 |
| W02.04 | Darstellungsvariante: Kompaktes Barrierefreiheitssymbol mit aufklappbarem Menü | P1 | §6.1 |
| W02.05 | Standard: dezente horizontale Werkzeugleiste oberhalb der Hauptnavigation | P1 | §6.1 |
| W02.06 | Auf Smartphones automatisch eine platzsparende, gut bedienbare Variante | P1 | §6.1 |
| W02.07 | Administrator konfiguriert Position, Darstellung, Hintergrundfarbe, Textfarbe, Icon-Farbe und Größe | P1 | §3, §12 |
| W02.08 | Prüfung der gewählten Farben auf ausreichenden Kontrast | P1 | §6.3, §12 |
| W03.01 | Integrierte Vorlesefunktion | P1 | §10 |
| W03.02 | Vorlesen: Hauptinhalt der aktuellen Seite | P1 | §10 |
| W03.03 | Vorlesen: Optional markierten Text | P2 | §10 |
| W03.04 | Vorlesen: Start | P1 | §10 |
| W03.05 | Vorlesen: Pause | P1 | §10 |
| W03.06 | Vorlesen: Fortsetzen | P1 | §10 |
| W03.07 | Vorlesen: Stopp | P1 | §10 |
| W03.08 | Vorlesen: Nächster Absatz | P1 | §10 |
| W03.09 | Vorlesen: Vorheriger Absatz | P1 | §10 |
| W03.10 | Vorlesen: Lesegeschwindigkeit verändern | P1 | §10 |
| W03.11 | Vorlesen: Auswahl verfügbarer lokaler Stimmen | P1 | §10 |
| W03.12 | Vorlesen: Sprache anhand der Seitensprache bestimmen | P1 | §10 |
| W03.13 | Vorlesen: Optional den vorgelesenen Absatz hervorheben | P2 | §10 |
| W03.14 | Vorlesen überspringt Navigation, dekorative Elemente und technisch irrelevante Inhalte | P1 | §10 |
| W03.15 | Vorlesen endet automatisch beim Seitenwechsel | P1 | §10 |
| W03.16 | Keine automatische Wiedergabe beim Seitenaufruf | P1 | §10 |
| W03.17 | Prüfung der nativen Web Speech API | P1 | §10 (Technik) |
| W03.18 | Nur nachweislich lokale Stimmen; Stimmen mit möglicher Übertragung an externe Dienste nicht ungefragt | P1 | §10 |
| W03.19 | Verständlicher Hinweis ohne geeignete lokale Stimme oder Browserfunktion | P1 | §10 |
| W03.20 | Hinweis: Die Vorlesefunktion ersetzt keinen Screenreader | P1 | §1, §10 |
| W03.21 | Schnellfunktion „Vorlesen“ in der Leiste: Start, Pause, Fortsetzen ohne Bedienfeld und ohne Fokuswechsel (Änderung W-1) | P1 | §10.1 |
| W03.22 | Schnellfunktion und „Alle Hilfen“ über einen Wiedergabestatus synchron, Tempo und Stimme gelten für beide (Änderung W-1) | P1 | §10, §10.1 |
| W03.23 | Schnellfunktion: konstante Breite, dezente Hervorhebung während der Wiedergabe (Änderung W-1) | P1 | §10.1 |
| W03.24 | Schnellfunktion: Hinweise ohne API oder Stimme in der Leiste, ohne das Bedienfeld zu öffnen (Änderung W-1) | P1 | §10.1 |
| W04.01 | Schriftgrößenstufen 100 %, 125 %, 150 %, 175 % und 200 % | P1 | §7 |
| W04.02 | Leicht erkennbare Schaltflächen für Vergrößern, Verkleinern und Zurücksetzen | P1 | §7 |
| W04.03 | Relative CSS-Einheiten und bestehendes Design-Token-System | P1 | §7 |
| W04.04 | Schriftgröße wirkt auf Texte, Überschriften, Navigation, Schaltflächen und Formularfelder | P1 | §7 |
| W04.05 | Keine abgeschnittenen Inhalte, überlappenden Elemente oder unbedienbaren Funktionen | P1 | §7 |
| W04.06 | Native Zoomfunktion des Browsers nicht eingeschränkt | P1 | §7 |
| W05.01 | Kontrastmodus: Standarddarstellung | P1 | §8 |
| W05.02 | Kontrastmodus: Hoher Kontrast mit hellem Hintergrund und dunkler Schrift | P1 | §8 |
| W05.03 | Kontrastmodus: Hoher Kontrast mit dunklem Hintergrund und heller Schrift | P1 | §8 |
| W05.04 | Optional: kontrastreicher Modus mit gelben Akzentfarben | P2 | §8 |
| W05.05 | Systematisches CSS-Token-Konzept für die Kontrastmodi | P1 | §8 |
| W05.06 | Keine einfache globale Farbinvertierung | P1 | §8 |
| W05.07 | Bilder, Logos und Videos nicht unnötig farblich verändert | P1 | §8 |
| W05.08 | In den Kontrastmodi verständlich und bedienbar: Navigation | P1 | §8 |
| W05.09 | In den Kontrastmodi verständlich und bedienbar: Schaltflächen | P1 | §8 |
| W05.10 | In den Kontrastmodi verständlich und bedienbar: Links | P1 | §8 |
| W05.11 | In den Kontrastmodi verständlich und bedienbar: Formulare | P1 | §8 |
| W05.12 | In den Kontrastmodi verständlich und bedienbar: Karten und Boxen | P1 | §8 |
| W05.13 | In den Kontrastmodi verständlich und bedienbar: Slideshows | P1 | §8 |
| W05.14 | In den Kontrastmodi verständlich und bedienbar: Galerien | P1 | §8 |
| W05.15 | In den Kontrastmodi verständlich und bedienbar: Statusmeldungen | P1 | §8 |
| W05.16 | In den Kontrastmodi verständlich und bedienbar: Fokusindikatoren | P1 | §8 |
| W05.17 | In den Kontrastmodi verständlich und bedienbar: Dialoge | P1 | §8 |
| W05.18 | Systemeinstellungen prefers-contrast und forced-colors, soweit technisch sinnvoll | P1 | §8 |
| W06.01 | Lesehilfe: Vergrößerte Zeilenabstände | P1 | §9 |
| W06.02 | Lesehilfe: Vergrößerte Buchstabenabstände | P1 | §9 |
| W06.03 | Lesehilfe: Vergrößerte Wortabstände | P1 | §9 |
| W06.04 | Lesehilfe: Deutliche Hervorhebung von Links | P1 | §9 |
| W06.05 | Lesehilfe: Unterstreichung von Links | P1 | §9 |
| W06.06 | Lesehilfe: Deaktivierung nicht notwendiger Animationen | P1 | §9 |
| W06.07 | Lesehilfe: Deaktivierung automatischer Slideshows | P1 | §9 |
| W06.08 | Lesehilfe: Optionale Leseführung oder Leselinie | P2 | §9 |
| W06.09 | Leseführung verdeckt keine Inhalte und beeinträchtigt die Bedienung nicht | P1 | §9 |
| W06.10 | Systemeinstellung prefers-reduced-motion berücksichtigt | P1 | §9 |
| W06.11 | Alle Lese- und Bedienungshilfen miteinander kombinierbar | P1 | §9 |
| W07.01 | Einfache Sprache getrennt aktivierbar | P1 | §11 |
| W07.02 | Leichte Sprache getrennt aktivierbar | P1 | §11 |
| W07.03 | Seiteneditor: alternative Sprachfassungen einer Seite verständlich zuordnen | P1 | §11 |
| W07.04 | Native WordPress-Seiten und Metadaten bzw. kompatible Mehrsprachigkeitsmechanismen | P1 | §11 |
| W07.05 | Allgemeine Informationsseite in Einfacher oder Leichter Sprache hinterlegbar | P1 | §11 |
| W07.06 | Keine vorgetäuschte Verfügbarkeit ohne alternative Fassung | P1 | §11 |
| W07.07 | Vorlagen für Seiten in Einfacher und Leichter Sprache | P1 | §11 |
| W07.08 | Rückkehr zur ursprünglichen Textfassung jederzeit | P1 | §11 |
| W07.09 | Keine ungeprüften automatischen Textvereinfachungen | P1 | §11 |
| W08.01 | Persönliche Einstellungen auf Wunsch lokal im Browser speichern | P1 | §5 |
| W08.02 | Gespeichert: Schriftgrößenstufe | P1 | §5 |
| W08.03 | Gespeichert: Kontrastmodus | P1 | §5 |
| W08.04 | Gespeichert: Zeilenabstand | P1 | §5 |
| W08.05 | Gespeichert: Wort- und Buchstabenabstände | P1 | §5 |
| W08.06 | Gespeichert: Linkhervorhebung | P1 | §5 |
| W08.07 | Gespeichert: Reduzierte Animationen | P1 | §5 |
| W08.08 | Gespeichert: Lesegeschwindigkeit | P1 | §5 |
| W08.09 | Datensparsam: kein Tracking, kein Besucherprofil, keine externe Datenübertragung | P1 | §5 |
| W08.10 | Datenschutzrechtliche Anforderungen der lokalen Speicherung geprüft und dokumentiert | P1 | §5 (Rechtliche Einordnung) |
| W08.11 | Grundfunktionen ohne Speicherung im Browser weiter nutzbar | P1 | §5 |
| W08.12 | Gut sichtbare Schaltfläche „Alle Einstellungen zurücksetzen“ jederzeit verfügbar | P1 | §5 |
| W09.01 | Eigener Einstellungsbereich „Webseite gestalten › Barrierefreiheits-Werkzeugleiste“ | P1 | §12 |
| W09.02 | Einstellung: Werkzeugleiste vollständig aktivieren oder deaktivieren | P1 | §12 |
| W09.03 | Einstellung: Einzelne Funktionen aktivieren oder deaktivieren | P1 | §3, §12 |
| W09.04 | Einstellung: Position auf Desktop-Geräten | P1 | §12 |
| W09.05 | Einstellung: Position auf mobilen Geräten | P1 | §12 |
| W09.06 | Einstellung: Darstellungsvariante | P1 | §12 |
| W09.07 | Einstellung: Icons und Beschriftungen | P1 | §12 |
| W09.08 | Einstellung: Hintergrundfarbe | P1 | §12 |
| W09.09 | Einstellung: Textfarbe | P1 | §12 |
| W09.10 | Einstellung: Icon-Farbe | P1 | §12 |
| W09.11 | Einstellung: Größe der Bedienelemente | P1 | §12 |
| W09.12 | Einstellung: Abstände | P1 | §12 |
| W09.13 | Einstellung: Verhalten beim Scrollen | P1 | §12 |
| W09.14 | Einstellung: Lokale Speicherung der Besuchereinstellungen | P1 | §12 |
| W09.15 | Einstellung: Auswahl der Seiten für Einfache und Leichte Sprache | P1 | §12 |
| W09.16 | Verständliche Hilfetexte zu sämtlichen Einstellungen | P1 | §12 |
| W09.17 | Einsteigermodus: sinnvolle Standardkonfiguration | P1 | §12 |
| W09.18 | Expertenmodus: zusätzliche Gestaltungseinstellungen | P1 | §12 |
| W09.19 | Live-Vorschau für Desktop, Tablet und Smartphone | P1 | §12 |
| W10.01 | Assistent erkennt, welche Bedienungshilfen aktiviert sind | P1 | §13 |
| W10.02 | Assistent-Hinweis: Fehlende alternative Sprachfassungen | P1 | §13 |
| W10.03 | Assistent-Hinweis: Problematische Kontrastkonfigurationen | P1 | §13 |
| W10.04 | Assistent-Hinweis: Nicht verfügbare Vorlesefunktionen | P1 | §13 |
| W10.05 | Assistent-Hinweis: Darstellungsprobleme bei vergrößerter Schrift | P1 | §13 |
| W10.06 | Assistent-Hinweis: Fehlende Beschriftungen | P1 | §13 |
| W10.07 | Assistent-Hinweis: Nicht zugängliche Bedienelemente | P1 | §13 |
| W10.08 | Kennzeichnung: Aktivierte Bedienungshilfen sind kein Nachweis vollständiger WCAG-Konformität | P1 | §1, §12, §13 |
| W11.01 | Integration in die bestehende modulare Architektur | P1 | §2 |
| W11.02 | Gestaltung im Theme, Funktion im Begleitplugin, soweit für Wiederverwendbarkeit und Unabhängigkeit sinnvoll | P1 | §2, ADR-035 |
| W11.03 | Nutzung vorhandener Design-Tokens | P1 | §6.3 |
| W11.04 | Nutzung der vorhandenen Einstellungs-Registry | P1 | §3 |
| W11.05 | Nutzung vorhandener Benutzeroberflächen-Komponenten | P1 | §12 |
| W11.06 | Nutzung der vorhandenen Gutenberg-Integration | P1 | §11 |
| W11.07 | Nutzung vorhandener WordPress-APIs | P1 | §2, §10, §11 |
| W11.08 | Nutzung vorhandener Berechtigungskonzepte | P1 | §3 |
| W11.09 | Nutzung vorhandener Dokumentationsstrukturen | P1 | Kopf, `docs/konzepte/` |
| W11.10 | Keine doppelten Einstellungen und parallelen Datenmodelle | P1 | §3, §7 |
| W12.01 | Automatisierte und manuelle Tests für sämtliche Funktionen der Werkzeugleiste | P1 | §15 |
| W12.02 | Prüfung: Alle vier Design-Presets | P1 | §15 |
| W12.03 | Prüfung: Sämtliche Schriftgrößenstufen | P1 | §15 |
| W12.04 | Prüfung: Sämtliche Kontrastmodi | P1 | §15 |
| W12.05 | Prüfung: Kombinationen mehrerer Bedienungshilfen | P1 | §15 |
| W12.06 | Prüfung: Desktop, Tablet und Smartphone | P1 | §15 |
| W12.07 | Prüfung: Tastaturbedienbarkeit | P1 | §15 |
| W12.08 | Prüfung: Screenreader-Kompatibilität | P1 | §15 |
| W12.09 | Prüfung: Fokussteuerung | P1 | §15 |
| W12.10 | Prüfung: Browserkompatibilität | P1 | §15 |
| W12.11 | Prüfung: Vorlesefunktion bei verfügbaren und nicht verfügbaren lokalen Stimmen | P1 | §15 |
| W12.12 | Prüfung: Persistenz persönlicher Einstellungen | P1 | §15 |
| W12.13 | Prüfung: Zurücksetzen aller Einstellungen | P1 | §15 |
| W12.14 | Prüfung: Browser-Zoom bis 400 % | P1 | §15 |
| W12.15 | Prüfung: Darstellung von Formularen, Menüs, Slideshows und Galerien | P1 | §15 |
| W12.16 | Prüfung: Performance | P1 | §15 |
| W12.17 | Prüfung: Datenschutz | P1 | §15 |
| W12.18 | Prüfung: Verhalten bei deaktiviertem JavaScript | P1 | §5a, §15 |
| W12.19 | Werkzeugleiste verursacht keine neuen Barrieren | P1 | §15 |
| W13.01 | Entwicklungsplan ergänzt | P1 | Entwicklungsplan §22 |
| W13.02 | Backlog ergänzt | P1 | Backlog §7a |
| W13.03 | Anforderungsmatrix ergänzt | P1 | Matrix §5a |
| W13.04 | Architekturentscheidungen ergänzt | P1 | ADR-035 |
| W13.05 | Anwenderhandbuch ergänzt | P1 | Phase 9 (Anwenderhandbuch) |
| W13.06 | Administratorhandbuch ergänzt | P1 | Phase 9 (Administratorhandbuch) |
| W13.07 | Entwicklerhandbuch ergänzt | P1 | Phase 9 (Entwicklerhandbuch) |
| W13.08 | Automatisierte Tests ergänzt | P1 | §15 |
| W13.09 | Manuelle Prüfszenarien ergänzt | P1 | §15 |
| W13.10 | Abnahmekriterien ergänzt | P1 | Backlog §7a |
| W13.11 | Changelog ergänzt | P1 | CHANGELOG |
| W13.12 | Zuerst technisches Konzept der Werkzeugleiste | P1 | dieses Dokument |
| W13.13 | Zuerst visuelle Entwürfe der Werkzeugleiste und der Administrationsoberfläche | P1 | Kopf (Entwürfe) |
| W13.14 | Einordnung in die bestehenden Phasen ohne Entfernen vereinbarter Funktionen und ohne unnötigen Umbau | P1 | Kopf, §16 |
| W13.15 | Ziel: hochwertige, vollständig integrierte, leicht bedienbare Werkzeugleiste mit Mehrwert für Besucher | P1 | §1, §16 |
