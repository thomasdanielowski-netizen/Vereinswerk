# ADR-027: Architektur der Verwaltungs-App

| Feld | Wert |
|---|---|
| Status | **entschieden** (Freigabe 8, 28.11.2026; vorgeschlagen in Phase 4b-1) |
| Datum | 28.11.2026 |
| Entscheider | Projektteam |
| Betrifft | `themes/wir-mittendrin/src/admin/`, `themes/wir-mittendrin/inc/Admin/`, `inc/Design/DesignRestController.php`, `packages/kernel-php/src/Settings/` |

## Kontext

- Plan §10/§10.1: React-App unter `admin.php?page=wir-mittendrin` mit Hash-Routen und Daten über `wir-mittendrin/v1`.
- Weitere Vorgaben:
  - Entwurf, Vorschau und Veröffentlichen getrennt
  - Autospeichern von Entwürfen nach 2 s
  - Warnung bei Ungespeichertem
  - weiche Sperre
  - Hinweise anderer Plugins im eigenen Bereich (Q4.05)
- ADR-020 (Informationsarchitektur), ADR-022 (ETag/If-Match), ADR-005 (Designwechsel), ADR-026 (Bausteine).
- Freigegebene Entwürfe aus Phase 4a (Freigabe 6) als Referenz.

## Entscheidung

1. **Eine App, fünf WordPress-Unterseiten.**
   - Die Unterseiten (`wir-mittendrin`, `-content`, `-design`, `-manage`, `-help`) laden dieselbe App; die Startroute folgt der Unterseite.
   - Navigation in der App über Hash-Routen (`#/gestalten/farben`).
   - Auf diesen Seiten ist das WordPress-Menü eingeklappt (weiter erreichbar), die Admin-Leiste bleibt (Auslegung von ADR-020 „Menüleiste bleibt erreichbar“).
2. **Rechte aus einer Quelle (`Admin\Capabilities`).**
   - Aufgabe → Capability, Filter `wir_mittendrin_capability_map` (Plan §17).
   - Menü, Seiten, REST-Routen und Startdaten fragen dort nach.
   - Die App blendet nur aus; geschützt wird serverseitig: WordPress-Seite mit 403, REST mit 401/403.
3. **Datenschicht ohne zentralen `@wordpress/data`-Store.**
   - Ein kleiner React-Kontext (`context.js`) hält nur, was die Hülle braucht: Startdaten, Modus, Meldungen, Entwurfszähler, ungespeicherte Änderungen.
   - Bildschirmdaten gehören den Bildschirmen (Hooks `useSection`, `useDesigns`).
   - Abweichung vom Umsetzungsplan („@wordpress/data-Store“): weniger Code, gleiche Wirkung; ein Store lohnt sich erst, wenn Bildschirme Daten teilen.
4. **Entwurfsmodell:**
   - **Registry-Einstellungen:** Entwurf je Bereich mit ETag (ADR-022), Autospeichern nach 2 s (`useSection`); Veröffentlichen, Verwerfen und Zurücksetzen nur per Klick.
   - **Farben und Schriften:** Gestaltungs-Entwurf des Design-Managers (Pfade in `wp_global_styles`, ADR-005).
   - **Vorschau mit Entwurf:** `vw_preview_draft` zeigt beides, auch die Einstellungen des Bereichs `layout`; nur in der geprüften Vorschau-Anfrage, ohne Schreibzugriff.
   - **„Alles veröffentlichen“** in der Kopfzeile fasst vorher zusammen, was sichtbar wird.
5. **Konflikte und gleichzeitige Bearbeitung:**
   - 409 (ETag bzw. Design-Konflikt) erscheint als Hinweis mit zwei Wegen: „Meine Änderungen übernehmen“ (Einstellungen: auf neuem Stand erneut speichern; Gestaltung: `force`) oder „Aktuellen Stand laden“.
   - **Weiche Sperre (`Admin\EditingLock`):**
     - meldet über die Heartbeat-API, wer denselben Bildschirm geöffnet hat
     - Transient je Bildschirm, 75 s
     - sperrt nichts
6. **Ungespeicherte Änderungen:**
   - Bildschirme melden „dirty“ an den Kontext.
   - Klicks auf App-Links werden vor dem Wechsel abgefangen (Eingaben bleiben erhalten); `beforeunload` deckt Seitenwechsel ab.
7. **Hinweise anderer Plugins:**
   - `AdminShell` gibt einen Container mit `hr.wp-header-end` aus; WordPress (common.js) verschiebt die Hinweise dorthin.
   - Die App hängt diesen Container unverändert in ihren Hinweisbereich ein (ausklappbar, gezählt).
8. **Übersicht (`Admin\Cockpit`):**
   - Prüfungen „Fehlt noch“ liefern `id`, `group` (setup/content/system), `status`, Text und Aktion.
   - Erweiterbar über `wir_mittendrin_cockpit_checks`.
   - Abweichung vom Plan („eine Klasse je Prüfung“): eine Methode je Prüfung in einer Klasse, weil die Prüfungen klein sind; Erweiterungen kommen über den Filter.
   - Persönliche Einstellungen im Benutzer-Meta `wir_mittendrin_cockpit`.
9. **Sicherungen und Versionen:**
   - **Design-Sicherungen** (`wir_mittendrin_design_backups`, 10) vor dem Zurücksetzen und vor jeder Wiederherstellung.
   - **Einstellungs-Sicherungen** (Store, 10) werden beim Wiederherstellen in den Entwurf geladen, nicht sofort veröffentlicht.
   - **Gestaltungsversionen** sind die nativen Revisionen der Global Styles.
10. **Übersetzung:**
    - Englische Quelltexte, deutsche Übersetzung in `tools/i18n/translations_de_admin.py`.
    - Die Texte von `packages/admin-ui` werden über `--merge` in die Theme-Vorlage aufgenommen und beiden Bundles zugeordnet.
    - Texte der Design-Manifeste über die generierte `inc/Design/manifest-strings.php` (CI-geprüft).

## Betrachtete Alternativen

| Alternative | Bewertung |
|---|---|
| Je Aufgabenbereich eine eigene App | verworfen: doppelte Hülle, Suche und Entwurfszähler müssten seitenübergreifend synchronisiert werden |
| `@wordpress/data`-Store für alle Daten | vorerst nicht gewählt (siehe Nr. 3); jederzeit nachrüstbar |
| Harte Sperre (wie Beitragssperre) für Einstellungsseiten | verworfen: blockiert Vereine mit wenigen Personen unnötig; ETag verhindert Datenverlust |
| Fremde Hinweise ausblenden | verworfen: Sicherheits- und Update-Hinweise anderer Plugins müssen sichtbar bleiben (Q4.05) |
| Einstellungs-Sicherung sofort veröffentlichen | verworfen: widerspricht „nichts wird ungefragt veröffentlicht“ (A35.10) |

## Konsequenzen

**Positiv**
- Alle Bildschirme folgen derselben Aktionslogik (ADR-026); Entwürfe sind überall gleich bedienbar.
- Rechte sind an einer Stelle anpassbar und serverseitig getestet (PHPUnit `AdminRestTest`, E2E `admin.spec.js`).

**Negativ / Risiken**
- Die Heartbeat-Meldung erscheint mit Verzögerung (bis zu 15–60 s, je nach Heartbeat-Intervall; beim Öffnen wird sofort gesendet).
- „Alles veröffentlichen“ in der Kopfzeile übernimmt keine Eingaben, die noch nicht automatisch gespeichert wurden (weniger als 2 s alt); die Seiten-Schaltfläche speichert diese vorher.
- Der Menü-Editor bearbeitet nur Menüs aus Seiten-Links mit einer Untermenü-Ebene; andere Menüs werden unverändert gelassen und an den Website-Editor verwiesen.

## Offene Punkte und Validierung

- Tests:
  - PHPUnit: `AdminRestTest` (19)
  - Vitest: `admin-ui`, `navigation-model`
  - E2E: `admin.spec.js`, `admin-design.spec.js`, `admin-settings.spec.js`, `design-roundtrip.spec.js`
  - axe-Prüfung aller Bildschirme (`a11y.spec.js`)
- Nutzertest der Bedienung: Runde 1 in Phase 4b-2 vorbereitet; Ergebnis erst mit Protokollen.

## Verweise

- Plan §10, §10.1, §17, §8.2
- ADR-005, ADR-013, ADR-019, ADR-020, ADR-022, ADR-026
- Freigaben 6 und 7 (`docs/projekt/ergaenzungen-freigaben.md`)
