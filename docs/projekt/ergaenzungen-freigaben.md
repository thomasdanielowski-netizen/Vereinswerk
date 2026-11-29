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

## Freigabe 15 – Phase 7 (ausstehend)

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

