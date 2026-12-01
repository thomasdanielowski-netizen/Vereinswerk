# Ergänzungen und Freigaben zum Entwicklungsplan

> Wörtliche Ablage der Rückmeldungen des Auftraggebers vom 27.11.2026.

## Freigabe 1 – Ergänzungen E1–E12

Der vorgelegte Entwicklungsplan gefällt mir sehr gut und entspricht weitgehend meinen Vorstellungen. Die vorgeschlagene modulare Architektur, die Trennung von Theme und Begleitplugin, die gemeinsame Komponentenbibliothek für alle vier Designs sowie die Nutzung nativer WordPress-Technologien werden grundsätzlich bestätigt.

Vor Beginn der Implementierung möchte ich den Entwicklungsplan jedoch um folgende Anforderungen ergänzen beziehungsweise präzisieren.

## 1. Vereinfachte visuelle Seitenverwaltung

Die Zielgruppe besteht überwiegend aus technisch unerfahrenen Vereinsmitgliedern. Die Bedienung des normalen WordPress Site Editors darf deshalb nicht die einzige Möglichkeit sein, Seiten zu gestalten.

Entwickle ergänzend eine vereinfachte, visuelle Seitenabschnittsverwaltung, die auf den bestehenden Gutenberg-Blöcken aufbaut.

Insbesondere für die Startseite, aber möglichst auch für andere Seiten, sollen sämtliche Inhaltsabschnitte übersichtlich untereinander angezeigt werden.

Jeder Abschnitt soll folgende Funktionen besitzen:

- Verständliche Bezeichnung
- Kleine visuelle Vorschau
- Kurze Inhaltszusammenfassung
- Bearbeiten
- Verschieben per Drag-and-drop
- Alternativ Verschieben über tastaturbedienbare Schaltflächen
- Duplizieren
- Ein- und Ausblenden
- Löschen nach Sicherheitsabfrage
- Optional als wiederverwendbare Vorlage speichern

Über eine deutlich erkennbare Schaltfläche „Abschnitt hinzufügen“ soll die visuelle Vorlagenbibliothek geöffnet werden.

Die Bearbeitung muss auf den tatsächlichen Gutenberg-Blöcken basieren. Es darf kein zweites proprietäres Datenmodell für Seiteninhalte entstehen.

Prüfe im Rahmen eines technischen Prototyps, wie diese Funktion am sinnvollsten in den nativen Block-Editor integriert werden kann.

## 2. Administrationsoberfläche stärker nach Benutzeraufgaben strukturieren

Unterteile die Administration zusätzlich in drei verständliche Aufgabenbereiche:

**Inhalte pflegen**

- Seiten
- Beiträge
- Projekte
- Veranstaltungen
- Bilder und Galerien
- Team und Vorstand
- Partner und Sponsoren

**Webseite gestalten**

- Designs
- Farben und Schriften
- Startseite
- Seitenlayouts
- Kopfbereich
- Navigation
- Fußbereich
- Boxen und Inhaltsabschnitte
- Mobile Darstellung

**Webseite verwalten**

- Module
- Datenschutz
- Formulare
- Suchmaschinen
- Einstellungen
- Import und Export
- Updates
- Werkzeuge
- Hilfe

Das Cockpit soll diese Bereiche durch große, verständliche Einstiegsmöglichkeiten präsentieren.

Die bereits geplante Menüstruktur kann im Hintergrund bestehen bleiben, sofern dadurch keine unnötigen Doppelungen entstehen.

Redaktionelle Benutzer sollen standardmäßig nur die für sie relevanten Funktionen sehen.

## 3. Hochwertige visuelle Vorlagenbibliothek

Die Vorlagenbibliothek soll nicht lediglich eine Liste von Block-Patterns sein.

Entwickle eine hochwertige visuelle Auswahloberfläche mit:

- Vorschaugrafiken
- Kategorien
- Suchfunktion
- Verständlichen Namen
- Kurzen Beschreibungen
- Anwendungsbeispielen
- Favoriten
- Zuletzt verwendeten Vorlagen
- Optional eigenen gespeicherten Vorlagen

Die Vorschauen sollen nach Möglichkeit die Farben, Schriften und gestalterischen Eigenschaften des aktuell gewählten Designs verwenden.

Eine Vorlage soll vor dem Einfügen betrachtet werden können.

Ermögliche das Einfügen mit möglichst wenigen Klicks.

Falls eine Vorlage ein nicht aktiviertes Modul benötigt, erkläre verständlich, welche Funktion fehlt und wie sie aktiviert werden kann.

## 4. Globale und individuelle Einstellungen

Ergänze ein nachvollziehbares Vererbungssystem für Gestaltungseinstellungen.

Jede geeignete Komponente soll standardmäßig die globalen Gestaltungseinstellungen verwenden.

Der Anwender soll bei Bedarf einzelne Eigenschaften individuell überschreiben können.

Beispiele:

- Hintergrundfarbe
- Schriftgröße
- Abstände
- Eckenradius
- Rahmen
- Schatten
- Button-Stil
- Bildseitenverhältnis
- Slideshow-Einstellungen

Kennzeichne eindeutig, ob eine Einstellung global übernommen oder individuell überschrieben wird.

Biete bei jeder individuell überschriebenen Einstellung die Möglichkeit „Globale Einstellung verwenden“.

Bei Änderungen globaler Eigenschaften soll klar erkennbar sein, welche Elemente davon betroffen sind.

## 5. Bedienkomfort und Fehlbedienungsschutz

Ergänze folgende Anforderungen:

- Einheitliche Schaltflächen und konsistente Farblogik für Aktionen.
- Eindeutige visuelle Unterscheidung zwischen Speichern, Veröffentlichen, Vorschau, Abbrechen und Löschen.
- Verständliche Erklärungen direkt an der jeweiligen Einstellung.
- Hinweise, an welcher Stelle der Webseite sich eine Änderung auswirkt.
- Automatische Speicherung von Entwürfen, soweit sinnvoll und durch WordPress unterstützt.
- Verständliche Wiederherstellung vorheriger Versionen.
- Leere Zustände mit einer Erklärung und einer passenden nächsten Aktion.
- Geführte Ersteinrichtung ohne unnötige technische Entscheidungen.
- Keine mehrfachen Einstellungsorte für dieselbe Eigenschaft.
- Klare Unterscheidung zwischen Entwurf und veröffentlichter Änderung.
- Eine sichere Vorschau umfangreicher Designänderungen vor deren Veröffentlichung.

Die Oberfläche soll nicht nur funktional, sondern auch optisch einem Premium-Produkt entsprechen.

Erstelle vor der endgültigen Implementierung der Administrationsoberfläche visuelle Entwürfe der wichtigsten Bereiche und dokumentiere die Benutzerführung.

## 6. Slideshow, Galerien und Boxen

Bestätige sämtliche im ursprünglichen Projektauftrag vorgesehenen Slideshow-, Galerie- und Boxenvarianten als verbindlichen Bestandteil des Gesamtprojekts.

Einzelne Funktionen dürfen in spätere Entwicklungsphasen verschoben werden, müssen aber im Backlog erhalten bleiben.

Ergänze insbesondere:

- Einfache Auswahl bestehender Bilder und Karten für Slideshows.
- Visuelle Sortierung.
- Vorschau einzelner Slides.
- Unterschiedliche Bildfokuspunkte für Desktop und Smartphone.
- Möglichkeit zur individuellen Beschriftung.
- Automatische Übernahme globaler Design-Einstellungen.
- Zugängliche Bedienung ohne zwingende Drag-and-drop-Nutzung.
- Einheitliche Gestaltung von Karten auch bei unterschiedlich langen Texten, ohne wichtige Inhalte unzugänglich abzuschneiden.

Masonry, Collagen, filterbare Galerien, Vorher-Nachher-Vergleiche und Kalender-Monatsansicht sollen nicht dauerhaft aus dem Projektumfang entfernt werden.

## 7. Sicherheit und Formulardaten

Überprüfe die geplante Ableitung des Verschlüsselungsschlüssels für Formulareinsendungen aus `wp_salt`.

Eine Änderung der WordPress-Sicherheitsschlüssel darf nicht unkontrolliert zum Verlust der Entschlüsselbarkeit vorhandener Daten führen.

Entwickle eine nachvollziehbare, sichere Schlüsselverwaltung einschließlich:

- Schlüsselrotation
- Wiederherstellung
- Migration bestehender Daten
- Backup- und Restore-Verhalten
- Dokumentation für Administratoren

Gespeicherte Formulardaten dürfen niemals versehentlich öffentlich erreichbar sein.

Prüfe alle REST-Endpunkte, eingebetteten Daten, Exporte und Berechtigungen.

Teste öffentliche Formulare bei aktiviertem Seiten-Cache sowohl mit als auch ohne JavaScript.

Berechtigungen müssen serverseitig durchgesetzt werden und dürfen nicht lediglich durch das Ausblenden von Bedienelementen umgesetzt werden.

## 8. Updates und Wiederherstellung

Ergänze das Update-Konzept um:

- Signierte Release-Manifeste zusätzlich zu SHA-256-Prüfsummen.
- Sichere Prüfung der Herkunft von Updates.
- Gegenseitige Kompatibilitätsprüfung von Theme und Begleitplugin.
- Verständliche Update-Hinweise.
- Anzeige der wichtigsten Änderungen.
- Getrennt konfigurierbare automatische Updates.
- Wiederherstellungsmöglichkeiten bei fehlgeschlagenen Updates oder Datenmigrationen.
- Tests für Updates von älteren Produktversionen.
- Schutz vor inkompatiblen Versionskombinationen.

Verwende möglichst die nativen WordPress-Update-Mechanismen.

Implementiere kein vollständiges eigenes Backup-System. Dokumentiere stattdessen die Zusammenarbeit mit geeigneten Backup-Lösungen und sichere gezielt die durch eigene Migrationen betroffenen Daten.

## 9. Designwechsel und Vorlagen

Prüfe besonders sorgfältig, dass ein Designwechsel nicht lediglich Farben und Schriften austauscht, sondern tatsächlich die vorgesehene Designwelt umsetzt.

Gleichzeitig dürfen vorhandene individuelle Anpassungen, Seiteninhalte und Navigationsstrukturen nicht verloren gehen.

Entwickle Tests für:

- Wechsel zwischen sämtlichen vier Designs.
- Mehrfachen Wechsel in beide Richtungen.
- Individuell bearbeitete Header und Footer.
- Individuelle Seitenabschnitte.
- Globale und lokale Gestaltungseinstellungen.
- Wiederherstellung designspezifischer Einstellungen.
- Plugin-Deaktivierung und Reaktivierung.
- Theme-Wechsel zu einem Fremd-Theme und zurück.

Die Designvorschau darf keine Änderungen an der veröffentlichten Webseite verursachen und keine vertraulichen Vorschaudaten öffentlich zugänglich machen.

Das vierte Design „Tradition – Wir mittendrin“ soll nach Freigabe des Netzwerkzugriffs auf Basis der bestehenden Webseite detailliert spezifiziert werden.

## 10. Kompatibilität und technische Entscheidungen

Verifiziere die geplanten WordPress- und PHP-Mindestversionen sowie die Verfügbarkeit sämtlicher benötigter WordPress-Funktionen anhand offizieller Primärquellen.

Falls Funktionen erst in einer neueren WordPress-Version verfügbar sind, entscheide nachvollziehbar zwischen einem kompatiblen Fallback und einer Anpassung der Mindestversion.

Die tatsächlichen Voraussetzungen müssen in der Dokumentation und den Installationspaketen konsistent angegeben werden.

Die englische Sprache der Quellstrings mit vollständiger deutscher Übersetzung in Du-Form wird bestätigt.

GPL-2.0-or-later als vorläufige Lizenzierung des Codes wird bestätigt. Dokumentiere die Lizenzen aller Abhängigkeiten, Schriften, Icons und Demomedien.

Der Verzicht auf Datei-Uploads in der ersten Version des öffentlichen Formularsystems wird ebenfalls bestätigt.

## 11. Nutzertests und Abnahmekriterien

Die Benutzerfreundlichkeit ist eines der wichtigsten Qualitätsmerkmale des Produkts.

Ergänze die Testszenarien um:

- Startseitenabschnitt hinzufügen.
- Reihenfolge von Abschnitten verändern.
- Abschnitt vorübergehend ausblenden.
- Eine Box individuell gestalten.
- Globale Einstellungen einer Box wiederherstellen.
- Vorlage anhand einer Vorschau auswählen.
- Eine versehentliche Layoutänderung korrigieren.
- Eine Slideshow ohne technische Vorkenntnisse erstellen.
- Eine Änderung zunächst nur in der Vorschau ansehen.

Dokumentiere, welche Tests tatsächlich automatisiert oder manuell durchgeführt wurden.

Kennzeichne geplante, aber noch nicht durchgeführte Tests eindeutig. Insbesondere dürfen reale Nutzertests, Screenreader-Tests und Tests auf tatsächlichen mobilen Endgeräten nicht als bestanden gekennzeichnet werden, wenn diese nicht stattgefunden haben.

## 12. Projektsteuerung

Ergänze ein dauerhaft gepflegtes Projekt-Backlog mit:

- Sämtlichen Anforderungen aus dem ursprünglichen Projektauftrag
- Status jeder Anforderung
- Zuordnung zur Entwicklungsphase
- Abhängigkeiten
- Abnahmekriterien
- Testergebnissen
- Bekannten Einschränkungen
- Offenen Entscheidungen

Keine ursprünglich vereinbarte Anforderung darf ohne Dokumentation und ausdrückliche Abstimmung aus dem Projektumfang entfernt werden.

Erstelle zusätzlich eine Anforderungs-Matrix, welche die Anforderungen des ursprünglichen Projektauftrags den geplanten Komponenten, Entwicklungsphasen und Abnahmetests zuordnet.

Nach jeder Entwicklungsphase erwarte ich einen strukturierten Bericht über:

- Umgesetzte Funktionen
- Technische Entscheidungen
- Durchgeführte Tests
- Testergebnisse
- Gefundene und behobene Fehler
- Verbleibende Einschränkungen
- Offene Anforderungen
- Nächste Entwicklungsschritte
- Git-Commits

## Freigabe

Der grundsätzliche Entwicklungsplan wird einschließlich der genannten Ergänzungen freigegeben.

Aktualisiere zunächst den Entwicklungsplan, die Architekturentscheidungen und das Backlog.

Beantrage anschließend die erforderlichen Netzwerkfreigaben und führe Phase 1b durch.

Analysiere die bestehende Referenzwebseite ausführlich und erstelle insbesondere für das vierte Design eine belastbare gestalterische Spezifikation.

Verifiziere die WordPress- und PHP-Kompatibilität.

Lege anschließend die Ergebnisse von Phase 1b vor, bevor du mit Phase 2 beginnst.

Oberstes Ziel bleibt ein technisch hochwertiges, ausgereiftes Premium-Produkt mit außergewöhnlich einfacher Bedienbarkeit für technisch unerfahrene Anwender.

---

## Freigabe 2 – Endgültige Freigabe und Qualitätspunkte Q1–Q6

Der überarbeitete Entwicklungsplan entspricht meinen Vorstellungen und wird in dieser Fassung freigegeben.

Die Integration der zwölf Ergänzungen ist sehr gut gelungen. Insbesondere die vereinfachte Seitenabschnittsverwaltung, die visuelle Vorlagenbibliothek, die Trennung zwischen Entwurf und Veröffentlichung, die globale und individuelle Vererbung von Gestaltungseinstellungen sowie die strukturierte Projektsteuerung entsprechen meinen Anforderungen.

Bitte beginne jetzt mit den vorgesehenen nächsten Schritten gemäß Abschnitt 26.

1. Lege die vollständige Projektdokumentation im Repository an.
2. Erstelle das Backlog, die Anforderungsmatrix und die Architekturentscheidungen.
3. Beantrage die notwendigen Netzwerkfreigaben.
4. Führe Phase 1b vollständig durch.
5. Analysiere die bestehende Webseite www.wir-mittendrin.de einschließlich ihrer unterschiedlichen Seitentypen und mobilen Darstellung.
6. Erstelle eine detaillierte Gestaltungsspezifikation für Design 4 „Tradition – Wir mittendrin“.
7. Verifiziere die WordPress- und PHP-Versionen sowie die benötigten WordPress-Funktionen anhand offizieller Primärquellen.
8. Dokumentiere sämtliche Erkenntnisse, technischen Entscheidungen, offenen Punkte und Einschränkungen.
9. Committe die Ergebnisse und übertrage sie in das GitHub-Repository.

Berücksichtige für die spätere Implementierung zusätzlich folgende Qualitätspunkte:

- Die Entwurfsebene der Gestaltungseinstellungen darf nicht mit Änderungen im nativen WordPress Site Editor kollidieren.
- Beim Entfernen von Demoinhalten dürfen keine Medien oder Inhalte gelöscht werden, die inzwischen Bestandteil der produktiven Webseite geworden sind.
- Bei gleichzeitiger Bearbeitung durch mehrere Benutzer müssen Konflikte und unbeabsichtigtes Überschreiben von Änderungen möglichst verhindert werden.
- Die Administrationsoberfläche soll optisch und funktional den Charakter einer eigenständigen Premium-Anwendung erhalten.
- Der Einsteigermodus soll konsequent auf die tatsächlichen Bedürfnisse technisch unerfahrener Anwender ausgerichtet sein.
- Sämtliche vier Designs sollen nach ihrer Fertigstellung anhand vollständiger gerenderter Webseiten und nicht lediglich anhand einzelner Komponenten bewertet werden.

Verändere die bestehende Live-Webseite nicht.

Lege mir nach Abschluss der Phase 1b den vorgesehenen Phasenbericht einschließlich der Analyseergebnisse und der Gestaltungsspezifikation vor.

Warte anschließend auf meine Freigabe für Phase 2.

Der bisher vereinbarte Funktionsumfang bleibt vollständig erhalten. Unser Ziel ist weiterhin ein ausgereiftes, zukunftsorientiertes Premium-Produkt mit außergewöhnlich einfacher Bedienbarkeit.

## Freigabe 3 – Phase 2 (28.11.2026)

Wortlaut: „Freigabe für Phase 2, Entscheidungen 1–3 wie empfohlen“ (Phasenbericht 1b). Nachgetragen in Phase 4a.

## Freigabe 4 – Phase 3 (28.11.2026)

Wortlaut: „Freigabe für Phase 3“ (Phasenbericht 2). Nachgetragen in Phase 4a.

## Freigabe 5 – Designs und Phase 4a (28.11.2026)

Auswahl des Auftraggebers auf die Fragen zum Phasenbericht 3:

| Punkt | Entscheidung |
|---|---|
| Designabnahme | Die vier Designs werden anhand der Bildschirmfotos freigegeben; eine Ansicht in der laufenden Umgebung ist nicht nötig („Erst Phase-4a-Plan“). Ein ausgefüllter Bewertungsbogen (T-MAN-DESIGN-REVIEW) liegt nicht vor. |
| Tradition A16 | angenommen: `#A34709` für orange Texte, Links und das Markenwort im Fließtext |
| Designwechsel | nur über Wir-mittendrin → Webseite gestalten; keine Auswahl unter „Stile durchsuchen“ im Website-Editor (ADR-025) |
| Phase 4a | Plan freigegeben. UX-Entwürfe mit `@wordpress/components` und Beispieldaten; Ablage als privates Artifact auf claude.ai und im Repository; Testleitfaden für 2–3 Personen wird mitgeliefert |

## Freigabe 6 – UX-Entwürfe und Beginn Phase 4b (28.11.2026)

Wortlaut: „Entwürfe freigegeben, Nutzertest erst am Produkt in 4b“ (Phasenbericht 4a).

| Punkt | Entscheidung |
|---|---|
| UX-Entwürfe (Q4, Q5, E05.13) | freigegeben (Artifact und `docs/ux/entwurf/`, Stand Commit `60415db`). Sie sind die Referenz für die Umsetzung und für T-VIS-ADMIN in 4b. Ein ausgefüllter Bewertungsbogen (T-MAN-UX-REVIEW) liegt nicht vor. |
| Informeller Nutzertest | nicht am Entwurf; der erste Test mit 2–3 Personen findet am Produkt in Phase 4b statt (Testleitfaden `docs/ux/testleitfaden.md`, auf das Produkt angepasst) |
| Kopfbereich nur bis 6 Einstellungen, weitere nur im Expertenmodus | nicht gesondert beantwortet; gilt mit der Freigabe der Entwürfe, wie dort gezeigt |
| Eigener Meldungsbaustein `Notices` statt Snackbar (ADR-026) | nicht gesondert beantwortet; gilt mit der Freigabe der Entwürfe, wie dort gezeigt |
| Phase 4b | beginnt; der Umsetzungsplan wird zur Freigabe vorgelegt |

## Freigabe 7 – Plan Phase 4b-1 (28.11.2026)

Auswahl des Auftraggebers auf die Planungsfragen zu Phase 4b; Plan 4b-1 freigegeben.

| Punkt | Entscheidung |
|---|---|
| Schnitt | Phase 4b wird in zwei Teilphasen mit eigenem Bericht und eigener Freigabe umgesetzt: **4b-1** Verwaltung in wp-admin (App-Hülle, Übersicht, Designs, Farben und Schriften, Kopf-/Fußbereich, Navigation, Boxen, Verwalten, Modi, Hilfe, Übersetzung); **4b-2** Einrichtungsassistent, Schnellstart, Seitenaufbau, Vorlagenbibliothek, Vererbungsanzeige im Editor, Editor-Hilfen, Vorbereitung Nutzertest-Runde 1 |
| Nutzertest-Runde 1 | Claude bereitet Leitfaden, Startzustand, Soll-Schrittzahlen (OE-08) und Protokolle vor. Die Runde bleibt „nicht durchgeführt“, bis ausgefüllte Protokolle vorliegen; Phase 5 kann parallel beginnen |
| Prüfumgebung | eigene Testinstallation des Auftraggebers (nicht die Live-Seite); geliefert werden ZIP-Pakete, Installationsanleitung und Beispielinhalte |

## Freigabe 8 – Teilphase 4b-1 und Plan 4b-2 (28.11.2026)

Wortlaut: „4b-1 freigegeben, ADR-027 einverstanden, plane 4b-2“ (Phasenbericht 4b-1); dazu die Auswahl auf die Planungsfragen zu 4b-2. Plan 4b-2 freigegeben.

| Punkt | Entscheidung |
|---|---|
| Teilphase 4b-1 | freigegeben; die in 4b-1 umgesetzten Backlog-Einträge sind damit abgenommen. Eine eigene Prüfung auf der Testinstallation ist nicht protokolliert; die Nutzertest-Runde 1 steht weiter aus |
| ADR-027 | entschieden (React-Kontext statt zentralem Store, weiche statt harter Sperre) |
| Offene Experteneinstellungen aus dem Bericht 4b-1 | **nach Phase 5 verschoben** (mit dem Seitenbaukasten, wo jede Gestaltung in allen vier Designs visuell abgenommen wird): A17.20–24, A17.27–30, A17.34, A17.35, A17.37 (Typografie, Layoutwerte, Button-/Bildstil, reduzierte Animation), A15.12, A15.13, A15.15–19, A15.22 (weitere Kopfbereich-Optionen), A16.23 (Reihenfolge Fußbereich), A06.13–21 (Expertenmodus im Editor), A05.21, A05.22, E02.17 (Bereiche „Mobile Darstellung“ und „Barrierefreiheit“). Keine Abschwächung, nur andere Phase |
| Einrichtungsassistent | **9 Bildschirme** wie im freigegebenen Entwurf 4a; alle 13 Punkte aus A07.03–15 werden darin abgedeckt (Name und Beschreibung, Farben und Schrift jeweils gemeinsam; Beispielinhalte als Option im Schritt „Seiten“; Vorschau in der Zusammenfassung). T-E2E-WIZARD prüft die 13 Punkte |
| Phase 4b-2 | beginnt nach Plan: Einrichtungsassistent, Schnellstart (Startseite, Unterseite, Beitrag, Navigation), Vorlagenbibliothek und Seitenaufbau, Vererbung im Editor, Editor-Hilfen, Vorbereitung der Nutzertest-Runde 1 |

## Freigabe 9 – Teilphase 4b-2 und Produktname (28.11.2026)

Vorlauf: Der Auftraggeber stellte fest, dass „Vereinswerk“ nicht frei ist, und gab vor: „Neuer Name: ersetze Vereinswerk durch Wir-mittendrin“. Umgesetzt als eigener Schritt (Version 0.4.1, ADR-030, Bericht `docs/berichte/umbenennung-wir-mittendrin.md`).

Wortlaut der Freigabe: „Schreibweise passt, 4b-2 freigegeben“.

| Punkt | Entscheidung |
|---|---|
| Produktname | **„Wir-mittendrin“** (mit Bindestrich, „m“ klein), Plugin **„Wir-mittendrin Core“**; Kurznamen `wir-mittendrin`, `wir-mittendrin-core` (ADR-030). Der Verein heißt in der Dokumentation weiter „Wir mittendrin e. V.“ |
| Teilphase 4b-2 | freigegeben; die in 4b-2 umgesetzten Backlog-Einträge (78) sind damit abgenommen. Eine eigene Prüfung auf der Testinstallation ist nicht protokolliert; die Nutzertest-Runde 1 steht weiter aus (Status „nicht durchgeführt“) |
| ADR-028, ADR-029 | entschieden (bisher vorgeschlagen; Bestätigung mit der Freigabe von 4b-2 vorgesehen) |
| Offen, nicht entschieden | Umbenennung des GitHub-Repositorys (*entschieden mit Freigabe 14: Name bleibt „Vereinswerk“*); Schutz vor fremden Updates und Verteilungsweg (ADR-030 Nr. 4, mit Phase 9); Termin und Teilnehmende der Nutzertest-Runde 1; Planung von Phase 5 |

## Freigabe 10 – Plan Phase 5 (28.11.2026)

Wortlaut: „plane Phase 5“; dazu die Auswahl auf die Planungsfragen. Plan Phase 5 (Teilphase 5a im Detail, 5b als Skizze) freigegeben.

| Punkt | Entscheidung |
|---|---|
| Schnitt | Phase 5 in **zwei Teilphasen** mit eigenem Bericht, eigenen ZIPs und eigener Freigabe: **5a Bausteine** (Abschnittsoptionen, 18 Boxentypen mit Varianten, 10 Hero-Layouts, Abschnittsmuster, Slider/Karussell, Galerien inkl. P2-Varianten, Kennzahl, Animationen, Bildfokus Desktop/Smartphone, Experteneinstellungen aus Freigabe 8); **5b Ganze Seiten und Abnahme** (27 Seitenvorlagen, 6 Startseiten, Templates, Blog, FAQ/Downloads, Mitgliedschaft/Spende als statische Seiten, statische Vorschaubilder, Abnahme in 4 Designs × 4 Breiten) |
| Darstellungen von Modulinhalten | **mit den Modulen in Phase 6.** Phase 5 liefert die allgemeinen Bausteine (Karte, Raster, Karussell), Phase 6 bindet sie an echte Daten. Auf Phase 6 umgestellt (46 Einträge, jeweils mit Begründung): A18.23–30, A20.19–26, A21.16–20, A22.09–13, A12.08, A12.10–12, A24.10, A10.17, A10.19–23, A10.28, A10.36, A09.07–10, A09.13, A09.14, A09.18. Keine Abschwächung, nur andere Phase. Projekt-, Veranstaltungs-, Personen- und Partnerbox (A13) entstehen in 5a mit manuellem Inhalt |
| `Update URI` | **jetzt setzen** nach ADR-004 (eigener Vertrieb über GitHub Releases). Die Paketprüfung lässt genau die eine Meldung zu diesem Header bei Theme Check und Plugin Check zu; alle anderen Pflichtfehler und echter Updater-Code bleiben gesperrt. Abnahmekriterien von A03.01 und A03.28 entsprechend ergänzt. ADR-030 Nr. 4 korrigiert: Der Vertriebsweg war mit ADR-004 bereits entschieden |
| Phase 5a | beginnt nach Plan auf Branch `claude/phase-5a-bausteine`; Version am Ende 0.5.0 |

## Freigabe 11 – Teilphase 5a und Plan 5b (28.11.2026)

Wortlaut: „5a freigegeben, plane Phase 5b“; dazu die Auswahl auf die Planungsfragen. Plan 5b freigegeben.

| Punkt | Entscheidung |
|---|---|
| Teilphase 5a | freigegeben; die in 5a umgesetzten Backlog-Einträge (254) sind damit abgenommen. Eine eigene Prüfung auf der Testinstallation ist nicht protokolliert; Screenreader-Tests, echte Geräte und Designbewertung stehen weiter aus |
| ADR-031, ADR-032 | **entschieden** (vier eigene Blöcke, statisch gespeichert; Bildfokus und Animation als Erweiterung der Core-Blöcke) |
| Abweichung Experteneinstellungen | bestätigt: über die Wir-mittendrin-Einstellungen (Entwurf, Vorschau, pro Design) statt über die Global Styles des Website-Editors |
| Vorschaubilder der Vorlagen | **ein statisches Bild je Vorlage** (WebP, im Design Gemeinschaft, Budget ≤ 2 MB im Theme); die große Vorschau bleibt live im aktiven Design |
| Restpunkte | **alle in Teilphase 5b**: mobile Navigation A15.23–32, zweites Logo A15.10, Fußbereich-Elemente A16.09–22, Schieberegler mit Zahlenfeld A05.38, Vererbung E04.10/12 (bisher Phase „3, 4b“ bzw. „4b“, jetzt „5“) sowie die offenen Punkte aus 5a |
| Downloads | eigener Block `wir-mittendrin/downloads` im Begleitplugin; gespeichert als einfache Linkliste, Angaben aus der Mediathek ergänzt der Server (ADR-031) |
| Phase 5b | beginnt nach Plan auf Branch `claude/phase-5b-seiten`; Version am Ende 0.6.0 |

## Freigabe 12 – Teilphase 5b und Plan 6a (28.11.2026)

Wortlaut: „5b freigegeben, plane Phase 6“; dazu die Auswahl auf die Planungsfragen. Plan 6a freigegeben.

| Punkt | Entscheidung |
|---|---|
| Teilphase 5b | freigegeben; die in 5b umgesetzten Backlog-Einträge (134) sind damit abgenommen. Phase 5 ist abgeschlossen. Eine eigene Prüfung auf der Testinstallation ist nicht protokolliert; Screenreader-Tests, echte Geräte und Designbewertung stehen weiter aus |
| ADR-033 | **entschieden** (ganze Seiten aus Abschnitten, Beitragsdarstellung über Klassen, statische Vorschaubilder); Kategorien-Filter als Links für Beiträge (A19.14) bestätigt |
| A06.15 | erweiterte responsive Einstellungen im Expertenmodus: Abschluss in **Phase 7** (Feinschliff); Phase „5, 7“ |
| A27.08 | Parallax (P2): **verschoben → 1.1** (Zustimmung nach Plan §22, P2) |
| Aufteilung Phase 6 | **6a Inhaltsmodule** (Projekte, Veranstaltungen, Personen, Partner, Filter, Modul-Seitenvorlagen) und **6b** (Formulare, Spenden, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen, Vorbereitung Nutzertest-Runde 2), je mit eigenem Bericht und eigener Freigabe |
| Kalender A20.19 | serverseitig gerenderte **Monatsansicht ohne JavaScript** mit Vor/Zurück-Links (cachebar); unter 600 px automatisch als Liste |
| Beispieldaten der Module | **ja**, im Einrichtungsassistenten und Schnellstart: 3 Projekte, 4 Termine (einer wiederkehrend), 6 Personen, 6 Partner; Bilder CC0 oder selbst erstellt; gekennzeichnet (`_wir_mittendrin_demo`), unveränderte Einträge mit einem Klick entfernbar (ADR-021) |
| Phase 6a | beginnt nach Plan auf Branch `claude/phase-6a-module`; Version am Ende 0.7.0 |

## Freigabe 13 – Teilphase 6a und Plan 6b (29.11.2026)

Wortlaut: „6a freigegeben, plane 6b“; dazu die Auswahl auf die Planungsfragen. Plan 6b freigegeben.

| Punkt | Entscheidung |
|---|---|
| Teilphase 6a | freigegeben; die in 6a umgesetzten Backlog-Einträge (135) sind damit abgenommen. A03.37 und Q3.06 bleiben „in Arbeit“. Eine eigene Prüfung auf der Testinstallation ist nicht protokolliert; Screenreader-Tests, echte Geräte und Designbewertung stehen weiter aus. Die 24 Referenzbilder aus 6a entstehen mit dem nächsten CI-Lauf (GitHub Actions war wegen der Abrechnung gesperrt) |
| ADR-034, ADR-007 | **entschieden**; die im Bericht 6a genannten Abweichungen (Abfrage-Loop statt `event-list`, Kalenderdatei als Angabe, Reihenfolge per Schaltflächen) gelten mit der Freigabe als angenommen |
| Umfang 6b | **eine** Teilphase: Formulare mit Verschlüsselung, Spenden, Mitgliedschaft, Datenschutz-Einbettungen, SEO-Basis, Integrationen, Schnellstart Spenden- und Kontaktseite, Vorbereitung Nutzertest-Runde 2 |
| A25.35 Proof-of-Work | in 6b, optional und **standardmäßig aus**; ohne JavaScript greifen die übrigen Prüfungen |
| OE-04 | Sicherheit: **Wordfence** (Prüfung in Phase 8); Mitgliederverwaltung: **kein bestimmtes Plugin**, dokumentierte Schnittstelle |
| Plugins in den E2E-Tests 6b | WP Super Cache, Yoast SEO, Complianz, WP Mail SMTP; die übrigen getesteten Integrationen (ADR-015) in Phase 8 |
| Phase 6b | beginnt nach Plan auf Branch `claude/phase-6b-formulare`; Version am Ende 0.8.0 |

## Freigabe 14 – Teilphase 6b, offene Entscheidungen und Plan Phase 7 (29.11.2026)

Wortlaut: „habe getestet alles funktioniert jetzt. können wir die offenen entscheidungen durchgehen“; dazu die Auswahl auf die Entscheidungsfragen und die Planungsfragen zu Phase 7. Plan Phase 7 freigegeben.

| Punkt | Entscheidung |
|---|---|
| Teilphase 6b | **freigegeben** mit Korrektur 0.8.1 (Impressum-Link, Logo-Alternativtext, Vorschaubild des Themes); die in 6b umgesetzten Backlog-Einträge (102) sind damit abgenommen. **Phase 6 ist abgeschlossen.** Der Auftraggeber hat 0.8.1 und das Importpaket auf seiner Testinstallation geprüft („alles funktioniert jetzt“). Screenreader-Tests, echte Geräte und Designbewertung stehen weiter aus |
| ADR-006, ADR-017 | **entschieden**: Absenden per POST an die Seite selbst; Wiederherstellung per Schlüsselpaar |
| ADR-014 | **entschieden** (Bestandteil von 6b) |
| ADR-003, ADR-008 | **entschieden** (seit Phase 2 bzw. 5a so umgesetzt) |
| ADR-012 | GPL-2.0-or-later **endgültig**; `LICENSE` im Repository angelegt |
| Nutzertest-Runde 1 und 2 | **gemeinsam nach Phase 7**, mit den Demo-Webseiten; Runde 3 bleibt in Phase 8 |
| GitHub-Repository | Name **bleibt „Vereinswerk“**; Produktname bleibt „Wir-mittendrin“ |
| Importpaket wir-mittendrin.de | **Teil von Phase 7**; Phase 7 baut auf dem Branch `claude/migration-wir-mittendrin` auf. Das Paket bleibt ein eigenes Werkzeug für den Verein und wird nicht mit dem Theme verteilt |
| OE-06, OE-08 | geschlossen (wp-env/SQLite nach ADR-024; Soll-Schrittzahlen für alle 22 Szenarien) |
| Schnitt Phase 7 | **eine Phase** mit einem Bericht, Version **0.9.0**, Branch `claude/phase-7-demos` |
| Demobilder (ADR-011) | **CC0/Public-Domain-Fotos** (z. B. Wikimedia Commons, Openverse), bevorzugt ohne erkennbare Personen, je Bild Quelle und Lizenz; sonst gestaltete Platzhalter. ADR-011 damit entschieden |
| Demo für Design 4 „Tradition“ | **fiktiver Verein** mit der Struktur der Referenzseite, wird ausgeliefert; das echte Importpaket dient dem Vergleich mit der Referenz |
| ADR-021, ADR-023 | **entschieden**: Demo-Entfernung nur für Unverändertes und nirgends Verwendetes (Vorschau, Papierkorb, Medien nach zweiter Bestätigung, Übernehmen als eigener Inhalt; gilt auch für Beispieldaten der Module und das Importpaket); Abnahme jedes Designs an einer vollständigen Demo-Webseite (17 Seitentypen, 4 Breiten), Bewertungsbogen von Claude vorausgefüllt („emuliert“), Bewertung durch den Auftraggeber |
| Phase 7 | beginnt nach Plan auf Branch `claude/phase-7-demos`; Version am Ende 0.9.0 |

## Freigabe 15 – Phase 7 (erteilt am 30.11.2026, siehe „Freigabe 15 und 18“)

Vorgelegt mit dem [Bericht Phase 7](../berichte/phase-7.md) (Version 0.9.0, 29.11.2026). Zur Entscheidung stehen:

| Punkt | Vorschlag |
|---|---|
| Phase 7 | Freigabe der umgesetzten Einträge (Backlog-Änderungsprotokoll 29.11.2026) |
| Tradition A17–A19 (OE-10) | A17 Schleier 60 % auf dem Startseiten-Banner, A18 Seitentitel in `accent-strong`, A19 Spenden-Button zwischen 600 und 1199 px sichtbar – jeweils beibehalten |
| Hauptmenü zweizeilig (OE-11) | Vorschlag: Menü-Button ab einer größeren Breite, abhängig von der Zahl der Menüpunkte; Tradition-Demo wie die Referenz mit 5 Punkten |
| Bewertung der vier Designs | Bögen `docs/designs/abnahme/` (von Claude vorausgefüllt); die Bewertung trifft der Auftraggeber |
| Offene Fragen aus den Bögen | Beitragstabelle der Klarheit-Demo auf Smartphones, Silbentrennung im H1 der Tradition-Demo, WordPress-Beispielbeitrag „Hello world!“ |
| Nutzertest-Runde 1 und 2 | Termin und Testpersonen (Unterlagen auf 0.9.0) |
| Branch | Zusammenführen nach `main` |
| Phase 8 | Plan Qualitätssicherung |
| Barrierefreiheits-Werkzeugleiste (Ergänzung W) | Einordnung als **Teilphase 7b** vor Phase 8: zuerst technisches Konzept und visuelle Entwürfe (eigene Freigabe), dann Umsetzung als Version 0.10.0; Phase 8 prüft sie mit (siehe unten) |

### Teil-Freigabe 15 (29.11.2026): Teilphase 7b

Wortlaut: „Teilphase 7b ok, starte mit dem Konzept“; dazu die Antworten auf zwei Fragen zum Konzept.

| Punkt | Entscheidung |
|---|---|
| Barrierefreiheits-Werkzeugleiste | **Teilphase 7b** vor Phase 8: 7b-1 technisches Konzept, ADR und klickbare Entwürfe, dann Freigabe 16; 7b-2 Umsetzung als 0.10.0 |
| Standardzustand der Leiste | **Aus**, mit einem Klick unter „Webseite gestalten“ einschaltbar; Einrichtungsassistent und Cockpit weisen darauf hin; die Demo-Webseiten zeigen sie eingeschaltet. Bestehende Seiten ändern sich nach einem Update nicht |
| Vorlesen ohne lokale Stimme | **Nur lokale Stimmen.** Im Expertenmodus kann der Administrator „Online-Stimmen nach Rückfrage“ erlauben (Standard aus); dann fragt die Leiste den Besucher einmal ausdrücklich, bevor eine solche Stimme liest |
| Übrige Punkte von Freigabe 15 | **weiter ausstehend** (Phase 7, A17–A19, OE-11, Bewertung der Designs, Fragen aus den Bögen, Nutzertests, Merge, Phase 8) |

### Freigabe 16 (29.11.2026): Konzept und Entwürfe der Werkzeugleiste

Wortlaut: „Freigabe 16 ok, Empfehlungen übernehmen, starte 7b-2“. Grundlage: Bericht `docs/berichte/phase-7b-konzept.md` §8, Konzept §16, Artifact „Werkzeugleiste Entwurf 7b“.

| Frage | Übernommene Empfehlung |
|---|---|
| Varianten und Gestaltung | Standardleiste in allen vier Designs wie im Entwurf; die Demo-Webseiten zeigen die Leiste eingeschaltet als „Leiste über der Navigation“ |
| Schmale Leiste | direkt sichtbar: Schrift, Hoher Kontrast, Vorlesen, Sprache (nur wenn vorhanden), „Alle Hilfen“ |
| Kontrastmodi | Paletten wie Konzept §8; „Gelb auf Schwarz“ wird standardmäßig angeboten (`contrast_yellow` = an, abschaltbar) |
| Navigation bei großer Schrift | Menü-Button ab 150 %; **derselbe Mechanismus für OE-11:** passt die Navigation nicht in eine Zeile, erscheint der Menü-Button (gemessen). Die zweite Hälfte der OE-11-Empfehlung (Tradition-Demo mit 5 Menüpunkten) ist nicht Teil von Freigabe 16 und bleibt bei Freigabe 15 |
| Logo in dunklen Modi | In „Dunkel“ und „Gelb“ zeigt der Kopf das „Logo für dunkle Flächen“, falls hinterlegt |
| Smartphone | **Eintrag im Menü** ist der Standard (`mobile_variant` = `menue`); die Schaltfläche am Rand bleibt wählbar und hält Abstand zum Inhalt; ohne mobiles Menü wird die Schaltfläche genutzt |
| Texte | Speicher-Text wie gezeigt; neue Vorlage „Seite in Einfacher Sprache“ |
| ADR-035 | **angenommen** |
| Weiteres Vorgehen | Teilphase 7b-2: Umsetzung als Version 0.10.0, danach Freigabe 17 |
| Übrige Punkte von Freigabe 15 | **weiter ausstehend** (Phase 7, A17–A19, Tradition-Menü, Bewertung der Designs, Fragen aus den Bögen, Nutzertests, Merge, Phase 8) |

### Freigabe 17 (30.11.2026): Umsetzung der Werkzeugleiste, Version 0.10.0

Wortlaut: „Freigabe 17 ok, Empfehlungen übernehmen“. Grundlage: Bericht `docs/berichte/phase-7b.md` §8, CI-Lauf 46331957216 (17/17).

| Punkt | Entscheidung |
|---|---|
| Teilphase 7b-2, Version 0.10.0 | **freigegeben**; die in 7b-2 umgesetzten W-Einträge sind abgenommen |
| Hauptmenü (OE-11) | Menü-Button, wenn das Hauptmenü nicht in eine Zeile passt, **bleibt**; OE-11 damit erledigt (Tradition-Demo mit 5 Menüpunkten bleibt Punkt von Freigabe 15) |
| Logo-Breiten | bleiben in px (Konzept §18) |
| Rückverweis auf Fassungen | automatisch am Anfang einer Fassung **und** per Block |
| Übrige Punkte von Freigabe 15 | **weiter ausstehend** (Phase 7, A17–A19, Tradition-Menü, Bewertung der Designs, Fragen aus den Bögen, Nutzertests, Merge, Phase 8) |

### Änderung W-1 (30.11.2026): Vorlesen in der Leiste als Schnellfunktion, Version 0.10.1

> Wörtliche Ablage des Änderungswunsches des Auftraggebers vom 30.11.2026 (nach Freigabe 17). Backlog: W03.21–W03.24 (neu, P1); keine bestehende Anforderung entfällt. Umsetzung: Konzept `docs/konzepte/werkzeugleiste.md` §10.1, Bericht `docs/berichte/phase-7b.md` (Nachtrag Änderung W-1).

> ich habe da noch eine änderung: Bitte ändere das Verhalten der bereits implementierten Barrierefreiheits-Werkzeugleiste für Webseitenbesucher.
> Die bestehende Implementierung gefällt mir grundsätzlich sehr gut. Es soll ausdrücklich keine grundlegende Neugestaltung oder Neuentwicklung der Werkzeugleiste erfolgen, sondern lediglich eine gezielte Verbesserung der Bedienung der Vorlesefunktion.
> Aktuelles Verhalten
> Bei der Darstellungsvariante „Leiste über der Navigation“ öffnet sich beim Klick auf die Schaltfläche „Vorlesen“ automatisch das gesamte Bedienungsfeld „Alle Hilfen“.
> Dort befinden sich die erweiterten Einstellungen der Vorlesefunktion, beispielsweise Pause, Stopp, vorheriger und nächster Absatz, Geschwindigkeit und Stimme.
> Dieses Verhalten möchte ich ändern.
> Gewünschtes Verhalten
> Die Schaltfläche „Vorlesen“ in der horizontalen Barrierefreiheits-Werkzeugleiste soll als eigenständige Schnellfunktion arbeiten.
> Beim Klick auf „Vorlesen“ soll:
>
> * Die Vorlesefunktion unmittelbar gestartet werden.
> * Das erweiterte Bedienungsfeld „Alle Hilfen“ geschlossen bleiben.
> * Die Webseite vollständig sichtbar bleiben.
> * Die Schaltfläche „Vorlesen“ ihre Beschriftung in „Pause“ ändern.
> * Das Lautsprecher-Icon durch ein Pause-Icon ersetzt werden.
>
> Beim anschließenden Klick auf „Pause“ soll:
>
> * Die aktuelle Wiedergabe pausiert werden.
> * Die aktuelle Leseposition erhalten bleiben.
> * Die Beschriftung der Schaltfläche in „Fortsetzen“ geändert werden.
> * Das Pause-Icon durch ein Wiedergabe-Icon ersetzt werden.
>
> Beim Klick auf „Fortsetzen“ soll:
>
> * Die Wiedergabe an der bisherigen Position fortgesetzt werden.
> * Die Beschriftung wieder in „Pause“ geändert werden.
>
> Sobald die Wiedergabe vollständig beendet oder über die erweiterten Einstellungen gestoppt wurde, soll die Schaltfläche automatisch wieder das ursprüngliche Lautsprecher-Icon und die Beschriftung „Vorlesen“ anzeigen.
> Erweiterte Einstellungen
> Das Bedienungsfeld „Alle Hilfen“ soll weiterhin vollständig erhalten bleiben.
> Sämtliche bisherigen Funktionen und Einstellmöglichkeiten sollen unverändert zur Verfügung stehen:
>
> * Start, Pause und Fortsetzen
> * Stopp
> * Vorheriger Absatz
> * Nächster Absatz
> * Lesegeschwindigkeit
> * Stimmauswahl
> * Hervorhebung des vorgelesenen Absatzes, sofern aktiviert
> * Alle weiteren bestehenden Bedienungshilfen
>
> Das erweiterte Bedienungsfeld soll sich ausschließlich dann öffnen, wenn der Besucher es ausdrücklich über „Alle Hilfen“ aufruft.
> Das Öffnen oder Schließen des Bedienungsfeldes darf eine laufende oder pausierte Vorlesefunktion nicht unterbrechen.
> Synchronisierung der Bedienelemente
> Die Schnellfunktion in der horizontalen Werkzeugleiste und die Vorlesesteuerung innerhalb von „Alle Hilfen“ müssen jederzeit vollständig synchronisiert sein.
> Beispiele:
>
> * Wird die Wiedergabe über die Werkzeugleiste gestartet, muss das erweiterte Bedienungsfeld beim späteren Öffnen den korrekten Wiedergabestatus anzeigen.
> * Wird die Wiedergabe innerhalb von „Alle Hilfen“ pausiert, muss die Schaltfläche in der horizontalen Werkzeugleiste „Fortsetzen“ anzeigen.
> * Wird die Wiedergabe innerhalb von „Alle Hilfen“ gestoppt, muss die Schaltfläche wieder „Vorlesen“ anzeigen.
> * Änderungen an Stimme und Geschwindigkeit müssen weiterhin von beiden Bedienmöglichkeiten berücksichtigt werden.
>
> Verwende dafür den bereits vorhandenen zentralen Wiedergabestatus. Entwickle keine zweite unabhängige Vorlesefunktion.
> Gestaltung
> Die Schaltfläche soll sich weiterhin harmonisch in das bestehende Design der Werkzeugleiste einfügen.
> Während der aktiven Wiedergabe darf sie dezent hervorgehoben werden, sofern dies zum gewählten Design passt und ausreichende Farbkontraste gewährleistet bleiben.
> Die Breite der Schaltfläche sollte möglichst konstant bleiben, damit sich die übrigen Elemente der Werkzeugleiste beim Wechsel zwischen „Vorlesen“, „Pause“ und „Fortsetzen“ nicht verschieben.
> Barrierefreiheit
> Berücksichtige weiterhin WCAG 2.2 AA als Entwicklungsziel.
> Insbesondere:
>
> * Vollständige Tastaturbedienbarkeit.
> * Verständliche und dynamisch aktualisierte zugängliche Beschriftungen.
> * Screenreader-Kompatibilität.
> * Sichtbare Fokusmarkierungen.
> * Keine unbeabsichtigten Fokuswechsel.
> * Keine automatische Öffnung von Dialogen.
> * Keine automatische Wiedergabe beim Seitenaufruf.
> * Korrekte Rückkehr zum Ausgangszustand bei Wiedergabeende oder Fehlern.
>
> Bei fehlender Browserunterstützung oder nicht verfügbaren geeigneten Stimmen soll ein verständlicher Hinweis ausgegeben werden, ohne automatisch das gesamte Bedienungsfeld zu öffnen.
> Geltungsbereich
> Diese Änderung betrifft ausdrücklich die Darstellungsvariante „Leiste über der Navigation“ und dort die direkt sichtbare Schaltfläche „Vorlesen“.
> Die Änderung muss mit allen vier Design-Presets funktionieren.
> Alle anderen Darstellungsvarianten, Funktionen, Einstellungen und Gestaltungsmöglichkeiten der Barrierefreiheits-Werkzeugleiste sollen unverändert erhalten bleiben.
> Prüfe zunächst die bestehende Implementierung und setze die Änderung möglichst gezielt und ohne unnötige strukturelle Umbauten um.
> Führe anschließend die entsprechenden Funktionstests durch, aktualisiere die betroffenen automatisierten Tests, die Dokumentation und den Changelog.
> Ziel ist eine möglichst intuitive Bedienung: Ein Klick startet das Vorlesen, ein weiterer Klick pausiert es und der nächste Klick setzt es fort. Erweiterte Einstellungen werden nur bei Bedarf geöffnet.

| Punkt | Umsetzung (zur Freigabe 18) |
|---|---|
| Schnellfunktion | Start → „Pause“ → „Fortsetzen“ mit Lautsprecher-, Pause- und Wiedergabesymbol; Bedienfeld bleibt zu, Fokus bleibt auf der Schaltfläche |
| Synchronisierung | ein Wiedergabestatus in `speech.js` (`idle`, `playing`, `paused`); Leiste und „Alle Hilfen“ zeigen ihn beide; keine zweite Vorlesefunktion |
| Hinweise | ohne Sprachausgabe oder Stimme, bei Abbruch: Zeile in der Leiste und Ansage, Bedienfeld bleibt zu; Online-Stimmen weiter nur nach Rückfrage in „Alle Hilfen“ |
| Gestaltung | Breite konstant (drei Beschriftungen im selben Feld), während der Wiedergabe hervorgehoben wie ein gewählter Zustand |
| Andere Varianten | unverändert (keine Schnellschaltfläche) |

### Änderung K-1 (30.11.2026): Kompakter Kopfbereich beim Scrollen, Version 0.10.2

> Wörtliche Ablage des Änderungswunsches des Auftraggebers vom 30.11.2026 (nach Änderung W-1, vor Freigabe 18). Backlog: A15.33–A15.36 (neu, P1); keine bestehende Anforderung entfällt. Analyse und Umsetzung: `docs/konzepte/kopfbereich-beim-scrollen.md`, Bericht `docs/berichte/phase-7b.md` (Nachtrag Änderung K-1).

> ich habe noch eine änderung: Bitte optimiere die Darstellung des bereits vorhandenen Sticky Headers.
> Aktuelles Problem
> Beim Scrollen werden das Logo und die Navigation bereits verkleinert. Der Sticky Header selbst bleibt jedoch deutlich zu groß.
> Unterhalb des Logos und der Navigation entsteht eine unnötig große freie Hintergrundfläche. Dadurch verdeckt der Sticky Header einen erheblichen Teil des eigentlichen Seiteninhalts.
> Gewünschtes Ergebnis
> Der Sticky Header soll beim Scrollen eine kompakte, hochwertige und optisch harmonische Darstellung erhalten.
> Er soll nur so hoch sein, wie es für die enthaltenen Elemente und angemessene gestalterische Abstände erforderlich ist.
> Dabei soll er nicht unmittelbar unterhalb der Menüpunkte enden oder gedrängt wirken. Es soll ein ausgewogener Innenabstand oberhalb und unterhalb der Navigation vorhanden sein.
> Anforderungen an die Gestaltung
>
> * Logo und Navigation vertikal mittig ausrichten.
> * Unnötige freie Flächen entfernen.
> * Harmonische Innenabstände oberhalb und unterhalb der Inhalte.
> * Kompakte und hochwertige Darstellung.
> * Bestehende horizontale Ausrichtung beibehalten.
> * Bestehende Farben und Schriftarten beibehalten.
> * Optional einen sehr dezenten Schatten zur Abgrenzung vom Seiteninhalt verwenden.
> * Sanfter Übergang zwischen normalem Header und Sticky Header.
> * Keine störenden Layoutsprünge beim Scrollen.
>
> Als gestalterische Orientierung für die Desktop-Standarddarstellung dienen:
>
> * Logohöhe etwa 45–55 Pixel.
> * Vertikale Innenabstände etwa 10–15 Pixel.
> * Daraus resultierende Gesamthöhe etwa 65–85 Pixel.
>
> Diese Werte sind Richtwerte und keine zwingenden festen Abmessungen.
> Die tatsächliche Höhe soll sich dynamisch aus den enthaltenen Elementen und den konfigurierten Innenabständen ergeben.
> Technische Überprüfung
> Analysiere zunächst die bestehende Implementierung des Sticky Headers.
> Prüfe insbesondere:
>
> * Feste Höhen und Mindesthöhen.
> * Innen- und Außenabstände.
> * Vererbte Abstände des normalen Headers.
> * Abstände verschachtelter Gutenberg-Blöcke.
> * Block-Gaps.
> * Leere Container.
> * Platzhalter für die ursprüngliche Headerhöhe.
> * CSS-Variablen und Design-Tokens.
> * Verhalten beim Wechsel zwischen normalem und Sticky Header.
>
> Behebe die eigentliche Ursache der übermäßigen Headerhöhe, anstatt sie lediglich durch eine feste Höhe oder das Abschneiden überstehender Inhalte zu kaschieren.
> Konfigurationsmöglichkeiten
> Prüfe, ob die bestehende Einstellungsseite für den Kopfbereich bereits geeignete Einstellungen für den Sticky Header besitzt.
> Falls nicht, ergänze im erweiterten Einstellungsbereich folgende Optionen:
>
> * Logogröße im Sticky Header.
> * Vertikaler Innenabstand.
> * Optionaler Schatten.
> * Optionaler Rahmen unterhalb des Headers.
>
> Verwende sinnvolle, designspezifische Standardwerte, sodass unerfahrene Anwender normalerweise keine Anpassungen vornehmen müssen.
> Die Änderungen sollen in der bestehenden Live-Vorschau nachvollziehbar sein.
> Barrierefreiheit und responsive Darstellung
> Berücksichtige weiterhin WCAG 2.2 AA als Entwicklungsziel.
> Insbesondere:
>
> * Keine abgeschnittenen Inhalte bei vergrößerter Schrift.
> * Kompatibilität mit der Barrierefreiheits-Werkzeugleiste.
> * Unterstützung aller angebotenen Schriftgrößenstufen.
> * Kompatibilität mit sämtlichen Kontrastmodi.
> * Ausreichend große und gut erreichbare Navigationselemente.
> * Sichtbare Fokusmarkierungen.
> * Keine Verdeckung fokussierter Elemente durch den Sticky Header.
> * Korrekte Positionierung beim Aufruf von Sprungmarken.
> * Berücksichtigung von prefers-reduced-motion.
> * Korrekte Darstellung mit und ohne WordPress-Adminleiste.
>
> Teste die Darstellung auf Desktop, Tablet und Smartphone.
> Geltungsbereich
> Die Änderung betrifft ausschließlich die Darstellung des Sticky Headers im gescrollten Zustand.
> Der normale Header beim erstmaligen Aufruf einer Seite soll optisch unverändert bleiben.
> Die bestehende Navigation, die Barrierefreiheits-Werkzeugleiste und sämtliche weiteren Funktionen dürfen nicht beeinträchtigt werden.
> Die Anpassung muss mit allen vier Design-Presets funktionieren und die jeweiligen Header-Layouts berücksichtigen.
> Verwende die vorhandene Architektur und das bestehende Design-Token-System.
> Führe anschließend die erforderlichen Funktionstests und visuellen Regressionstests durch. Aktualisiere die betroffene Dokumentation und den Changelog.
> Das Ziel ist ein kompakter, eleganter und professionell wirkender Sticky Header, der möglichst wenig Platz beansprucht, ohne gedrängt zu wirken.

| Punkt | Umsetzung (zur Freigabe 18) |
|---|---|
| Hauptursachen | Mindesthöhe des normalen Kopfes galt auch beim Scrollen (Tradition 198 px); kein eigener Zustand für Abstand und Logo (Lebensfreude, Gemeinschaft); Infoleiste und Block-Gap im zweizeiligen Kopf (Klarheit); Polster des Suchfelds |
| Ergebnis 1440 px | Gemeinschaft 72, Lebensfreude 72, Klarheit 65, Tradition 80 px; Logo 44–56 px; mittig; kein Sprung |
| Einstellungen | Logogröße, Innenabstand, Schatten, Linie (Expertenmodus, leer = Design) mit echter Vorschau „beim Scrollen“ |
| Barrierefreiheit | Sprungmarken und Fokus nicht verdeckt (Adminleiste und Werkzeugleiste eingerechnet), Schriftstufen bis 200 % ohne Abschneiden, Kontrastmodi, reduzierte Bewegung |
| Normaler Kopfbereich | unverändert |

### Freigabe 15 und Freigabe 18 (30.11.2026)

Wortlaut: „können wir die offenen fragen durchgehen?“; die Entscheidungen sind die Antworten des Auftraggebers auf die Auswahlfragen im Chat (jeweils die empfohlene Option, außer bei der Bewertung der Designs). Grundlage: Berichte `docs/berichte/phase-7.md` §8 und `docs/berichte/phase-7b.md` §10–§11, CI-Läufe 46374354417 und 46385603937 (je 17/17).

| Punkt | Entscheidung |
|---|---|
| Phase 7 (Freigabe 15) | **freigegeben**; die in Phase 7 umgesetzten Einträge sind abgenommen |
| Änderungen W-1 und K-1, Version 0.10.2 (Freigabe 18) | **freigegeben** |
| Tradition A17–A19 (OE-10) | alle drei **beibehalten** (Schleier 60 %, Seitentitel in Dunkelorange, Spenden-Button zwischen 600 und 1199 px) |
| Klarheit, Kopfbereich beim Scrollen | nur die Hauptzeile; die Infoleiste bleibt oben auf der Seite |
| Tradition, Logo beim Scrollen | 56 px, Kopf 80 px |
| Schatten und Linie beim Scrollen | Schatten bei Gemeinschaft, Lebensfreude und Tradition, Linie bei Klarheit |
| Vorlesen in der Leiste (W-1) | Hervorhebung nur während der Wiedergabe; Hinweiszeile wie umgesetzt |
| Vorlesen auf Smartphones | **keine** Schnellfunktion; Vorlesen bleibt im Bedienfeld |
| Silbentrennung in Überschriften | **nur lange Wörter** trennen (Anlass „au-ßen“ in der H1 der Tradition-Demo) → Nachbesserung 0.10.3 |
| Tradition-Demo, Hauptmenü | **5 Menüpunkte** wie die Referenz → Nachbesserung 0.10.3 |
| Beitragstabelle der Klarheit-Demo (Mitgliedsbeiträge) | auf Smartphones **als Karten** (je Zeile eine Karte) → Nachbesserung 0.10.3. Hinweis: In der Frage stand „je Beitrag ein Block“; gemeint war die Tabelle der Mitgliedsbeiträge |
| „Hello world!“ beim Demo-Import | unveränderten Beispielbeitrag **auf Entwurf setzen**, beim Entfernen der Demo wiederherstellen → Nachbesserung 0.10.3 |
| Nutzertests Runde 1 und 2 | in **Phase 8** zusammen mit Runde 3; Unterlagen auf den aktuellen Stand bringen |
| Bewertung der vier Designs | trägt der Auftraggeber **selbst** in die Bögen `docs/designs/abnahme/` ein; bleibt offen |
| Branch | **Pull Request** nach `main` anlegen; zusammenführen tut der Auftraggeber |
| Phase 8 | **Plan vorlegen** (ohne Umsetzung) |

### Freigabe 19 – Plan Phase 8 (30.11.2026)

Die Entscheidungen sind die Antworten des Auftraggebers auf die Auswahlfragen im Chat. Gewählt hat er jeweils die empfohlene Option, bei der letzten Frage „Ich organisiere es“.

| Frage | Entscheidung |
|---|---|
| Plan Phase 8 (`docs/projekt/plan-phase-8.md`) | **freigegeben** |
| Sicherheitsaudit | **nur durch Claude**: Durchsicht und automatische Prüfungen. Ein externer Audit bleibt später möglich |
| Lighthouse CI | **in GitHub Actions einrichten**; läuft in der eigenen CI, ohne fremde Dienste |
| Nutzertests und manuelle Prüfungen (Screenreader, echte Geräte) | **der Auftraggeber organisiert** Testpersonen, Termine und Geräte; Claude bereitet Protokolle, Testinstallation und Prüfseiten vor |

**Umsetzung:** auf dem Branch `claude/phase-8-qualitaet`, abgezweigt vom Stand des PR thomasdanielowski-netizen/Vereinswerk#1, der noch nicht zusammengeführt ist.

- **Erst** die Pakete 8-0 bis 8-3, die ohne Menschen laufen.
- **Dann** ein Zwischenbericht mit Halt.

### Freigabe 20 – Zwischenbericht Phase 8 (01.12.2026)

Die Entscheidungen sind die Antworten des Auftraggebers auf die Auswahlfragen im Chat zu `docs/berichte/phase-8-zwischenbericht.md` §6. Gewählt hat er jeweils die empfohlene Option.

| Frage | Entscheidung |
|---|---|
| P-5, Ladezeit mobil bei großen Fotos | **nur die Demo-Fotos stärker komprimieren**. Bilder, die ein Verein hochlädt, bleiben unverändert |
| P-6, hohe Ladepriorität für Bilder | **auf Bilder im ersten Abschnitt beschränken**. Das ist ein gezielter Eingriff in eine WordPress-Standardregel, nur im Theme und mit Test |
| CI-Job „Performance“ (Lighthouse) | **berichtend, bis alle Seiten die Budgets erreichen, dann blockierend**, mit Toleranz für Messschwankungen (±2 Punkte) |
| Weiteres Vorgehen | **als Nächstes Paket 8-1 abschließen**, zusammen mit P-5, P-6 und dem Performance-Job. Der Auftraggeber plant parallel die Termine für 8-4 bis 8-6 |
| Pull Request für Phase 8 | **Entwurfs-PR auf den Branch von PR thomasdanielowski-netizen/Vereinswerk#1** (`claude/phase-7b-werkzeugleiste`). Nach dessen Zusammenführen wird das Ziel auf `main` umgestellt |

**Ebenfalls am 01.12.2026 entschieden** (vor dem Zwischenbericht):

- Befund A-1 im selben Referenzbild-Lauf mitbeheben.
- Werkzeugleiste: beide Sprach-Schnelllinks, Core unverändert (Befund W-2).

### Freigabe 21 (Teil) – Fragen aus Paket 8-1 (01.12.2026)

Antworten des Auftraggebers auf die Auswahlfragen im Chat zu `docs/berichte/phase-8-zwischenbericht.md` §7.5. Gewählt hat er jeweils die empfohlene Option. Die Freigabe 21 zum Abschluss von Phase 8 (Paket 8-7) bleibt offen.

| Frage | Entscheidung |
|---|---|
| LCP mobil auf 6 Seiten | **beides umsetzen:** Auf Listen lädt nur das erste Kartenbild sofort, die übrigen bei Bedarf. Die Schriften werden in Latin und Latin-Ext geteilt (`unicode-range`). Danach neu messen; halten alle 32 Messungen das Budget, wird der Performance-Job blockierend |
| `help_anchor` (T-UNIT-HELP-INDEX) | **Feld streichen.** Der Test prüft Beschriftung und Hilfetext je Einstellung |
| Migrationsprüfung (T-UNIT-MIGRATION-SCHEMA) | **zurückstellen** bis zur ersten Änderung des Datenformats. Bis dahin ist der Update-Test der Nachweis für den Datenerhalt |
| Design-Entwurf ohne If-Match (T-UNIT-OPTIMISTIC-LOCK) | **reicht so:** Der Entwurf ist privat, die Prüfung findet beim Veröffentlichen statt (409 mit Rückfrage) |
| Sieben teilweise belegte Tests | **jetzt schließen**, vor 8-4 bis 8-6 |
| Demo-Hänger T-1 | **so lassen:** Die Umgehung im Test bleibt; der Prüfpunkt an echten Geräten (T-MAN-VIEWPORTS) entscheidet. Friert die Seite dort ein, wird es ein Produktfehler mit Priorität in 8-7 |

**Nachtrag 01.12.2026 (Fragen aus Zwischenbericht §8.4):**

| Frage | Entscheidung |
|---|---|
| LCP mobil auf drei Seiten (Projekte Gemeinschaft 2,71 s, Startseite Lebensfreude 2,63 s, Projekte Klarheit 2,63 s) | **so lassen.** Keine weiteren Maßnahmen; bekannte Einschränkung BE-15. Der Performance-Job bleibt dauerhaft berichtend |
| Tradition-Vergleich mit den Vereinsinhalten (Importpaket) | **nur auf Anfrage** des Auftraggebers; in der CI läuft der Vergleich mit der Demo |

**Nachtrag 01.12.2026 (Handbücher vorgezogen):** Auf Wunsch des Auftraggebers entstehen eine **Bedienungsanleitung** (Schritt für Schritt) und ein **Funktionshandbuch** (Nachschlagewerk) für Menschen ohne WordPress-Erfahrung, jetzt statt erst in Phase 9. Gewählt: zwei getrennte Handbücher, mit Bildschirmfotos (automatisch aus einer Testinstallation mit Demo-Inhalten, ohne Vereinsdaten), Quelle als Markdown in `docs/anwender/` und daraus erzeugte PDFs, Installation als erstes Kapitel. Einordnung: Teil von A40.01/A40.02–A40.22 (Status „in Arbeit“, Phase „8, 9“). In Phase 9 bleiben die Einbindung unter „Hilfe“ (im Admin durchsuchbar) und das Review durch Menschen (T-MAN-DOC-REVIEW). Keine Umfangsänderung.

## Ergänzung W – Barrierefreiheits-Werkzeugleiste für Webseitenbesucher (29.11.2026)

> Wörtliche Ablage der Erweiterung des Auftraggebers vom 29.11.2026 (übergeben während des Abschlusslaufs von Phase 7). Backlog-Bereiche `W01`–`W13` (je Abschnitt ein Bereich, je Aufzählungspunkt ein Eintrag). Einordnung in die Phasen: Vorschlag Teilphase 7b, Entscheidung mit Freigabe 15.

Erweiterung des Premium-Themes: Barrierefreiheits-Werkzeugleiste für Webseitenbesucher
Ergänze das bestehende WordPress-Theme und gegebenenfalls das Begleitplugin um eine vollständig integrierte, hochwertige und konfigurierbare Barrierefreiheits-Werkzeugleiste für Besucher der Webseite.
Die Funktion ergänzt den bereits vorgesehenen Barrierefreiheits-Assistenten für Administratoren und Redakteure.
Während der Barrierefreiheits-Assistent der Prüfung und Verbesserung der Webseite dient, soll die Werkzeugleiste Besuchern ermöglichen, die Darstellung und Nutzung der Webseite individuell an ihre Bedürfnisse anzupassen.

### 1. Grundanforderungen

* Vollständige Integration in alle vier Design-Presets.
* Einheitliche Gestaltung entsprechend dem aktiven Design.
* Keine zwingenden externen Plugins.
* Keine kostenpflichtigen externen Dienste.
* Keine Accessibility-Overlays.
* Keine ungefragten externen Datenübertragungen.
* Vollständige responsive Darstellung.
* Vollständige Tastaturbedienbarkeit.
* Screenreader-Kompatibilität.
* Sichtbare Fokusmarkierungen.
* Verständliche Beschriftungen zusätzlich zu Icons.
* Orientierung an WCAG 2.2 AA.
* Modularer Aufbau.
* Bedarfsabhängiges Laden der benötigten Ressourcen.

Die Webseite muss unabhängig von dieser Werkzeugleiste die vorgesehenen Anforderungen an Barrierefreiheit erfüllen.

### 2. Darstellungsvarianten

Stelle folgende konfigurierbare Darstellungsvarianten bereit:

* Horizontale Werkzeugleiste oberhalb der Hauptnavigation.
* Integration in die Hauptnavigation.
* Seitliche aufklappbare Werkzeugleiste.
* Kompaktes Barrierefreiheitssymbol mit aufklappbarem Menü.

Die bevorzugte Standardvariante ist eine dezente horizontale Werkzeugleiste oberhalb der Hauptnavigation.
Auf Smartphones soll automatisch eine platzsparende, gut bedienbare Variante verwendet werden.
Der Administrator soll die Position, Darstellung, Hintergrundfarbe, Textfarbe, Icon-Farbe und Größe konfigurieren können.
Die Einstellungen müssen auf ausreichende Farbkontraste geprüft werden.

### 3. Vorlesefunktion

Entwickle eine integrierte Vorlesefunktion.
Anforderungen:

* Hauptinhalt der aktuellen Seite vorlesen.
* Optional markierten Text vorlesen.
* Start.
* Pause.
* Fortsetzen.
* Stopp.
* Nächster Absatz.
* Vorheriger Absatz.
* Lesegeschwindigkeit verändern.
* Optional verfügbare lokale Stimmen auswählen.
* Sprache anhand der Seitensprache bestimmen.
* Optional den aktuell vorgelesenen Absatz hervorheben.
* Navigation, dekorative Elemente und technisch irrelevante Inhalte überspringen.
* Automatisches Beenden beim Seitenwechsel.
* Keine automatische Wiedergabe beim Seitenaufruf.

Prüfe die Verwendung der nativen Web Speech API.
Bevorzuge ausschließlich nachweislich lokale Sprachdienste. Stimmen, die Inhalte an externe Dienste übertragen können, dürfen nicht ungefragt verwendet werden.
Falls keine geeignete lokale Stimme oder keine unterstützte Browserfunktion verfügbar ist, zeige einen verständlichen Hinweis.
Die Vorlesefunktion ist kein Ersatz für die Unterstützung nativer Screenreader.

### 4. Schriftgrößenanpassung

Ermögliche folgende Schriftgrößenstufen:

* 100 %
* 125 %
* 150 %
* 175 %
* 200 %

Biete leicht erkennbare Schaltflächen für Vergrößern, Verkleinern und Zurücksetzen an.
Nutze relative CSS-Einheiten und das bestehende Design-Token-System.
Berücksichtige sämtliche relevanten Texte, Überschriften, Navigationselemente, Schaltflächen und Formularfelder.
Die Veränderung der Schriftgröße darf keine abgeschnittenen Inhalte, überlappenden Elemente oder unbedienbaren Funktionen verursachen.
Die native Zoomfunktion des Browsers darf nicht eingeschränkt werden.

### 5. Kontrastmodi

Stelle folgende Darstellungsoptionen bereit:

* Standarddarstellung.
* Hoher Kontrast mit hellem Hintergrund und dunkler Schrift.
* Hoher Kontrast mit dunklem Hintergrund und heller Schrift.

Optional kann zusätzlich ein kontrastreicher Modus mit gelben Akzentfarben angeboten werden.
Verwende dafür ein systematisches CSS-Token-Konzept.
Vermeide eine einfache globale Farbinvertierung.
Bilder, Logos und Videos dürfen nicht unnötig farblich verändert werden.
Sämtliche Elemente müssen in den Kontrastmodi weiterhin verständlich und bedienbar bleiben.
Berücksichtige insbesondere:

* Navigation.
* Schaltflächen.
* Links.
* Formulare.
* Karten und Boxen.
* Slideshows.
* Galerien.
* Statusmeldungen.
* Fokusindikatoren.
* Dialoge.

Berücksichtige außerdem die Systemeinstellungen `prefers-contrast` und `forced-colors`, soweit technisch sinnvoll.

### 6. Weitere Lese- und Bedienungshilfen

Implementiere optional aktivierbare Funktionen für:

* Vergrößerte Zeilenabstände.
* Vergrößerte Buchstabenabstände.
* Vergrößerte Wortabstände.
* Deutliche Hervorhebung von Links.
* Unterstreichung von Links.
* Deaktivierung nicht notwendiger Animationen.
* Deaktivierung automatischer Slideshows.
* Optionale Leseführung oder Leselinie.

Die Leseführung darf keine Inhalte verdecken oder die Bedienung der Webseite beeinträchtigen.
Berücksichtige die Systemeinstellung `prefers-reduced-motion`.
Alle Funktionen müssen miteinander kombinierbar sein.

### 7. Einfache Sprache und Leichte Sprache

Ermögliche eine getrennte Aktivierung von:

* Einfacher Sprache.
* Leichter Sprache.

Erweitere den WordPress-Seiteneditor um eine verständliche Möglichkeit, einer Seite alternative Sprachfassungen zuzuordnen.
Verwende native WordPress-Seiten und geeignete Metadaten beziehungsweise kompatible Mehrsprachigkeitsmechanismen.
Es muss möglich sein, eine allgemeine Informationsseite in Einfacher oder Leichter Sprache zu hinterlegen.
Wenn für eine Seite keine alternative Version vorhanden ist, darf keine entsprechende Verfügbarkeit vorgetäuscht werden.
Erstelle Vorlagen für Seiten in Einfacher und Leichter Sprache.
Ermögliche jederzeit die Rückkehr zur ursprünglichen Textfassung.
Vermeide ungeprüfte automatische Textvereinfachungen.

### 8. Einstellungen für Besucher

Die persönlichen Einstellungen müssen auf Wunsch lokal im Browser gespeichert werden können.
Berücksichtige dabei insbesondere:

* Schriftgrößenstufe.
* Kontrastmodus.
* Zeilenabstand.
* Wort- und Buchstabenabstände.
* Linkhervorhebung.
* Reduzierte Animationen.
* Lesegeschwindigkeit.

Verwende eine datensparsame Lösung ohne Tracking, Besucherprofil oder externe Datenübertragung.
Prüfe und dokumentiere die datenschutzrechtlichen Anforderungen an die lokale Speicherung.
Falls die Speicherung im Browser deaktiviert oder nicht möglich ist, müssen die grundlegenden Funktionen weiterhin verwendbar bleiben.
Eine gut sichtbare Schaltfläche „Alle Einstellungen zurücksetzen“ muss jederzeit verfügbar sein.

### 9. Administrationsoberfläche

Integriere einen eigenen Einstellungsbereich:
Webseite gestalten → Barrierefreiheits-Werkzeugleiste
Folgende Einstellungen müssen verfügbar sein:

* Werkzeugleiste vollständig aktivieren oder deaktivieren.
* Einzelne Funktionen aktivieren oder deaktivieren.
* Position auf Desktop-Geräten.
* Position auf mobilen Geräten.
* Darstellungsvariante.
* Icons und Beschriftungen.
* Hintergrundfarbe.
* Textfarbe.
* Icon-Farbe.
* Größe der Bedienelemente.
* Abstände.
* Verhalten beim Scrollen.
* Lokale Speicherung der Besuchereinstellungen.
* Auswahl der Seiten für Einfache und Leichte Sprache.

Biete verständliche Hilfetexte zu sämtlichen Einstellungen an.
Im Einsteigermodus sollen sinnvolle Standardkonfigurationen verwendet werden.
Im Expertenmodus können zusätzliche Gestaltungseinstellungen angeboten werden.
Ermögliche eine Live-Vorschau für Desktop, Tablet und Smartphone.

### 10. Verbindung zum Barrierefreiheits-Assistenten

Der bestehende Barrierefreiheits-Assistent soll erkennen, welche Bedienungshilfen aktiviert sind.
Ergänze Hinweise zu:

* Fehlenden alternativen Sprachfassungen.
* Problematischen Kontrastkonfigurationen.
* Nicht verfügbaren Vorlesefunktionen.
* Darstellungsproblemen bei vergrößerter Schrift.
* Fehlenden Beschriftungen.
* Nicht zugänglichen Bedienelementen.

Kennzeichne eindeutig, dass aktivierte Bedienungshilfen allein keinen Nachweis einer vollständigen WCAG-Konformität darstellen.

### 11. Technische Architektur

Integriere die Funktionen in die bestehende modulare Architektur.
Die optische Gestaltung liegt im Theme. Funktionale Bestandteile werden entsprechend der vorhandenen Architektur dem Begleitplugin zugeordnet, sofern dies für Wiederverwendbarkeit und Unabhängigkeit sinnvoll ist.
Nutze die vorhandenen:

* Design-Tokens.
* Einstellungs-Registry.
* Benutzeroberflächen-Komponenten.
* Gutenberg-Integration.
* WordPress-APIs.
* Berechtigungskonzepte.
* Dokumentationsstrukturen.

Vermeide doppelte Einstellungen und parallele Datenmodelle.

### 12. Tests und Qualitätssicherung

Erweitere die automatisierten und manuellen Tests um sämtliche Funktionen der Werkzeugleiste.
Prüfe insbesondere:

* Alle vier Design-Presets.
* Sämtliche Schriftgrößenstufen.
* Sämtliche Kontrastmodi.
* Kombinationen mehrerer Bedienungshilfen.
* Desktop, Tablet und Smartphone.
* Tastaturbedienbarkeit.
* Screenreader-Kompatibilität.
* Fokussteuerung.
* Browserkompatibilität.
* Vorlesefunktion bei verfügbaren und nicht verfügbaren lokalen Stimmen.
* Persistenz persönlicher Einstellungen.
* Zurücksetzen aller Einstellungen.
* Browser-Zoom bis 400 %.
* Darstellung von Formularen, Menüs, Slideshows und Galerien.
* Performance.
* Datenschutz.
* Verhalten bei deaktiviertem JavaScript.

Die Werkzeugleiste darf keine neuen Barrieren verursachen.

### 13. Dokumentation und Projektsteuerung

Ergänze:

* Entwicklungsplan.
* Backlog.
* Anforderungsmatrix.
* Architekturentscheidungen.
* Anwenderhandbuch.
* Administratorhandbuch.
* Entwicklerhandbuch.
* Automatisierte Tests.
* Manuelle Prüfszenarien.
* Abnahmekriterien.
* Changelog.

Erstelle zunächst ein technisches Konzept und visuelle Entwürfe der Werkzeugleiste sowie der Administrationsoberfläche.
Ordne die Implementierung sinnvoll in die bestehenden Entwicklungsphasen ein, ohne bereits vereinbarte Funktionen zu entfernen oder die vorhandene Architektur unnötig umzubauen.
Ziel ist eine hochwertige, vollständig integrierte und leicht bedienbare Barrierefreiheits-Werkzeugleiste, die den Premium-Charakter des Themes unterstreicht und Besuchern einen tatsächlichen Mehrwert bietet.

### Erste Einordnung durch Claude (29.11.2026, Entscheidung bei Freigabe 15)

| Punkt | Befund und Vorschlag |
|---|---|
| Verhältnis zu bestehenden Anforderungen | Ergänzt A29 (Barrierefreiheit) und die Administrationshilfen A29.23–A29.28 („Barrierefreiheits-Assistent“). Vereinbar mit A29.29 („Keine Accessibility-Overlays“), solange die Leiste nur Darstellung auf Wunsch des Besuchers ändert und keine Inhalte automatisch „repariert“. Keine vereinbarte Anforderung wird entfernt oder abgeschwächt. |
| Doppelte Einstellungen vermeiden | Die vorhandene Seite „Webseite gestalten › Barrierefreiheit“ regelt die ganze Webseite (z. B. reduzierte Bewegung als Standard). Die Werkzeugleiste regelt, was ein Besucher für sich wählt. Beide nutzen dieselbe Einstellungs-Registry; die Leiste bekommt einen eigenen Bereich ohne Wiederholung der Website-Werte. |
| Vorlesen | Web Speech API des Browsers; nur Stimmen mit `localService = true`. Manche Browser bieten nur Online-Stimmen an (z. B. „Google“-Stimmen in Chrome): Dann erscheint ein Hinweis statt der Wiedergabe. Ob eine Stimme wirklich lokal arbeitet, meldet der Browser selbst; das wird im Konzept je Browser geprüft und dokumentiert. |
| Lokale Speicherung | Nur auf ausdrücklichen Wunsch des Besuchers (`localStorage`, kein Cookie, keine Übertragung an den Server). Rechtliche Einordnung (§ 25 TDDDG, DSGVO) im Konzept und in der Datenschutz-Checkliste – ohne Rechtsberatung. |
| Phasen | Vorschlag **Teilphase 7b**: (1) technisches Konzept, ADR und klickbare Entwürfe der Leiste und des Einstellungsbereichs in allen vier Designs, Freigabe; (2) Umsetzung als 0.10.0 mit automatisierten Tests. Phase 8 prüft die Leiste mit (Screenreader, echte Geräte, Zoom 400 %, Nutzertests). Handbücher in Phase 9. |
| Prioritäten | P1, außer den im Text als „optional“ bezeichneten Punkten (markierten Text vorlesen, Absatz hervorheben, gelber Kontrastmodus, Leseführung): P2, also verbindlich, Verschiebung nur mit Abstimmung. |
