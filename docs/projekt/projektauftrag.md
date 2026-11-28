# Projektauftrag Vereinswerk (Original)

> Wörtliche Ablage des ursprünglichen Projektauftrags vom 27.11.2026. Nicht inhaltlich verändern; Änderungen am Umfang werden ausschließlich im Backlog (`backlog.md`) mit Datum, Begründung und Zustimmung dokumentiert.

---

Projektauftrag: Vereinswerk – Premium WordPress Theme
1. Projektbeschreibung und Zielsetzung
Entwickle ein hochwertiges, modernes, zukunftsorientiertes und modular aufgebautes Premium-WordPress-Theme für Vereine, Fördervereine, gemeinnützige Organisationen, soziale Einrichtungen, Stiftungen und Initiativen.
Der vorläufige Projektname lautet Vereinswerk.

> **Nachtrag 28.11.2026 (nicht Teil des Originals):** Der Name „Vereinswerk“ war nicht frei (es gibt bereits ein gleichnamiges WordPress-Plugin). Das Produkt heißt seitdem **Wir-mittendrin** (Theme `wir-mittendrin`, Plugin `wir-mittendrin-core`); wo dieser Auftrag „Vereinswerk“ sagt, ist „Wir-mittendrin“ gemeint. Siehe ADR-030.
Als erster konkreter Anwendungsfall dient die Webseite des Vereins „Wir mittendrin e. V.“:
https://www.wir-mittendrin.de
Das Theme soll jedoch ausdrücklich nicht ausschließlich für diesen Verein entwickelt werden, sondern universell einsetzbar sein.
Ziel ist ein Theme, das hinsichtlich Gestaltungsmöglichkeiten, Bedienkomfort, Funktionsumfang und Qualität mit kommerziellen Premium-WordPress-Themes konkurrieren kann, dabei aber wesentlich einfacher zu bedienen ist.
Die Anwender sind überwiegend Personen mit geringen oder keinen technischen Vorkenntnissen. Sie sollen ohne Programmierkenntnisse, ohne HTML, CSS oder JavaScript und möglichst ohne umfangreiche WordPress-Kenntnisse eine professionelle Webseite erstellen, gestalten und dauerhaft pflegen können.
Die Benutzerfreundlichkeit hat neben der technischen Qualität und der gestalterischen Qualität höchste Priorität.
Leitgedanke: So viele Gestaltungsmöglichkeiten wie sinnvoll, so wenig Komplexität für den Anwender wie möglich.
2. Vorgehensweise
Beginne ausdrücklich nicht sofort mit der Implementierung.
Erstelle zunächst einen ausführlichen Entwicklungsplan mit:

* Technischer Architektur
* Analyse der bestehenden Referenzwebseite
* Funktionsübersicht
* Verzeichnisstruktur
* Theme- und Plugin-Architektur
* Datenmodell
* Konzept der vier Design-Presets
* Konzept der Administrationsoberfläche
* Benutzerführung
* Gutenberg-Integration
* Übersicht der eigenen Blöcke und Block-Patterns
* Sicherheitskonzept
* Datenschutzkonzept
* Barrierefreiheitskonzept
* Performancekonzept
* Teststrategie
* Dokumentationskonzept
* Entwicklungsphasen
* Abnahmekriterien
* Übersicht notwendiger technischer Entscheidungen

Analysiere zunächst das vorhandene Repository und die Entwicklungsumgebung.
Prüfe, welche Funktionen durch WordPress bereits nativ bereitgestellt werden und welche individuell entwickelt werden müssen.
Vermeide unnötige Parallelentwicklungen bestehender WordPress-Funktionen.
Dokumentiere wichtige Architekturentscheidungen und begründe sie.
Warte nach Vorlage des Entwicklungsplans auf die Freigabe zur Implementierung.
3. Technische Grundarchitektur
Entwickle ein natives WordPress-Block-Theme auf Grundlage der aktuellen stabilen WordPress-Technologien.
Nutze insbesondere:

* Gutenberg Block Editor
* WordPress Site Editor
* theme.json
* Globale Styles
* Style Variations
* Block-Patterns
* Template Parts
* Native WordPress-Blöcke
* WordPress REST API, sofern erforderlich
* WordPress Media Library
* WordPress Rollen- und Berechtigungssystem
* Offizielle WordPress APIs

Ermittle die zum Entwicklungszeitpunkt aktuellen stabilen WordPress- und PHP-Versionen und definiere eine nachvollziehbare Kompatibilitätsmatrix.
Das Theme darf keine Abhängigkeit von Elementor, Divi, WPBakery oder anderen proprietären Pagebuildern besitzen.
Es dürfen keine kostenpflichtigen Plugins zwingend erforderlich sein.
Trenne konsequent zwischen Darstellung und Funktionalität.
Theme
Das Theme enthält:

* Gestaltung und Design-Presets
* Templates
* Template Parts
* Layouts
* Globale Gestaltungseinstellungen
* Darstellungsvarianten
* Block-Styles
* Design-Patterns
* Responsive Darstellung

Optionales Begleitplugin – Vereinswerk Core
Entwickle bei Bedarf ein eigenständiges Begleitplugin für Funktionen, die unabhängig vom Theme bestehen bleiben müssen.
Beispielsweise:

* Individuelle Gutenberg-Blöcke mit eigener Funktionalität
* Förderprojekte
* Veranstaltungen
* Team- und Vorstandsdaten
* Partner und Sponsoren
* Formulare
* Erweiterte Medienfunktionen
* Weitere strukturierte Inhalte

Bei einem späteren Theme-Wechsel dürfen keine Inhalte verloren gehen.
Das Theme muss auch ohne aktiviertes Begleitplugin als vollwertiges WordPress-Theme verwendbar sein. Erweiterte Funktionen dürfen abhängig vom Plugin verfügbar sein, müssen aber entsprechend gekennzeichnet werden.
Alle Bestandteile sollen modular, wartbar, dokumentiert und erweiterbar aufgebaut sein.
4. Vier vollständig ausgearbeitete Design-Presets
Das Theme muss mit vier vollständig ausgearbeiteten und direkt auswählbaren Design-Presets ausgeliefert werden.
Es darf sich nicht lediglich um unterschiedliche Farbschemata handeln.
Jedes Design soll ein eigenständiges gestalterisches Gesamtkonzept besitzen, einschließlich:

* Farbpalette
* Typografie
* Header
* Navigation
* Hero-Bereich
* Seitenbreiten
* Abstände
* Hintergrundflächen
* Schaltflächen
* Karten und Boxen
* Rahmen
* Bilddarstellung
* Projektübersichten
* Beitragsübersichten
* Footer
* Mobiler Darstellung

Alle Designs müssen sämtliche vorgesehenen Templates und Komponenten unterstützen.
Design 1: Gemeinschaft – Warm, menschlich und modern
Ein freundliches, hochwertiges und emotional ansprechendes Design für soziale Vereine und gemeinnützige Organisationen.
Gestalterische Merkmale:

* Warme Creme- und Beigetöne
* Dunkelblaue Überschriften
* Orangefarbene Akzente
* Großzügige Weißräume
* Dezent abgerundete Elemente
* Natürliche Bildsprache
* Moderne, gut lesbare Typografie
* Zweispaltige Hero-Bereiche
* Attraktive Projektkarten
* Persönliche und einladende Gestaltung

Beispielhafte Farbpalette:

* Dunkelblau: #254B6D
* Orange: #E99438
* Creme: #F7F3ED
* Hellblau: #E5EDF2
* Weiß: #FFFFFF

Die Farben sind hinsichtlich ausreichender Kontraste zu prüfen und gegebenenfalls anzupassen.
Dieses Design soll als empfohlenes Standarddesign dienen.
Design 2: Lebensfreude – Emotional und bildorientiert
Ein modernes, visuell ausdrucksstarkes Design mit besonderem Fokus auf hochwertige Fotografie und persönliche Geschichten.
Gestalterische Merkmale:

* Großformatige Hero-Bilder
* Vollflächige Bildbereiche
* Großzügige Bildgalerien
* Emotionale Überschriften
* Optionale Textüberlagerungen auf Bildern
* Wechselnde Bild-Text-Bereiche
* Großformatige Projektvorschauen
* Moderne, kontrastreiche Farbgestaltung
* Flexible visuelle Startseite
* Dezente, optionale Animationen
* Bildorientierte Beitragsübersichten

Dieses Design soll sich besonders für Organisationen eignen, die über hochwertiges Bildmaterial verfügen.
Design 3: Klarheit – Minimalistisch und informationsorientiert
Ein besonders übersichtliches, ruhiges und professionelles Design.
Gestalterische Merkmale:

* Helle Hintergrundflächen
* Klare Typografie
* Hohe Kontraste
* Reduzierte Gestaltung
* Eindeutige visuelle Hierarchien
* Wenige dekorative Elemente
* Übersichtlich strukturierte Informationsbereiche
* Dezente Rahmen
* Gut erkennbare Navigation
* Hervorragende Lesbarkeit
* Geringere Abhängigkeit von hochwertigem Bildmaterial

Dieses Design soll besonders für informationsorientierte Vereine, Beratungsstellen, soziale Einrichtungen und Organisationen geeignet sein, die großen Wert auf Zugänglichkeit legen.
Design 4: Tradition – Wir mittendrin
Dieses Design soll das aktuelle Erscheinungsbild der bestehenden Webseite möglichst originalgetreu nachbilden:
https://www.wir-mittendrin.de
Analysiere die Referenzwebseite ausführlich, bevor dieses Design umgesetzt wird.
Untersuche nach Möglichkeit sämtliche relevanten Seitentypen sowie Desktop-, Tablet- und Smartphone-Darstellungen.
Erfasse insbesondere:

* Farbgebung
* Schriftarten und Schriftgrößen
* Logo-Positionierung
* Header
* Hauptnavigation
* Untermenüs
* Hintergrundflächen
* Seitenbreiten
* Positionierung der Inhaltsbereiche
* Abstände
* Bildgrößen
* Bildpositionierung
* Überschriften
* Textgestaltung
* Schaltflächen
* Linkgestaltung
* Rahmen
* Informationsboxen
* Footer
* Darstellung auf mobilen Endgeräten

Erstelle eine möglichst originalgetreue visuelle Nachbildung mit modernen WordPress-Technologien.
Das Ziel ist, dass Besucher der bestehenden Webseite nach einem Wechsel von TYPO3 zu WordPress ein weitgehend vertrautes Erscheinungsbild vorfinden.
Dabei gelten folgende Anforderungen:

* Keine Übernahme des bestehenden TYPO3-Quellcodes.
* Keine dauerhafte Abhängigkeit von der Referenzwebseite.
* Keine extern geladenen Originalressourcen.
* Keine ungeprüfte Übernahme urheberrechtlich geschützter Bilder oder Schriftarten.
* Logo und Originalbilder müssen durch den Administrator rechtmäßig bereitgestellt werden können.
* Falls bestimmte Ressourcen nicht verfügbar sind, verwende geeignete Platzhalter und dokumentiere die Abweichungen.
* Verbesserungen hinsichtlich Barrierefreiheit, mobiler Bedienbarkeit, Ladezeiten und Sicherheit sind ausdrücklich erwünscht.
* Notwendige Abweichungen vom Originaldesign müssen dokumentiert und begründet werden.

Das vierte Design darf nicht technisch getrennt von den anderen Designs implementiert werden. Es muss dieselbe Komponentenbibliothek und dieselben funktionalen Möglichkeiten nutzen.
Zusätzliche moderne Komponenten sollen optisch passend zum traditionellen Design gestaltet werden.
Designwechsel
Der Administrator muss jederzeit zwischen den vier Designs wechseln können.
Dabei dürfen keine Inhalte, Medien, Menüs, Projekte, Beiträge oder sonstigen Daten verloren gehen.
Individuelle Einstellungen sollen nach Möglichkeit pro Design gespeichert werden.
Beim Wechsel eines Designs muss nachvollziehbar sein, welche Einstellungen übernommen und welche designspezifisch angewendet werden.
Ermögliche eine Vorschau vor der Aktivierung.
Biete eine Funktion an, mit der ausschließlich die Gestaltungseinstellungen eines Designs auf die Werkseinstellungen zurückgesetzt werden können, ohne Inhalte zu löschen.
5. Eigene Administrationsoberfläche
Die Bedienung darf sich nicht ausschließlich auf den normalen WordPress Site Editor stützen.
Erstelle einen zentralen, übersichtlichen Administrationsbereich mit dem Namen „Vereinswerk“.
Dieser Bereich soll als zentrale Anlaufstelle für die Gestaltung und Einrichtung der Webseite dienen.
Vorgeschlagene Menüstruktur:
Vereinswerk

* Übersicht
* Schnellstart
* Designs
* Farben und Schriften
* Kopfbereich und Navigation
* Startseite
* Seiten und Layouts
* Boxen und Inhaltsblöcke
* Bilder und Galerien
* Projekte
* Aktuelles
* Veranstaltungen
* Team und Vorstand
* Partner und Sponsoren
* Spenden und Mitgliedschaft
* Kontakt und Formulare
* Fußbereich
* Mobile Darstellung
* Barrierefreiheit
* Datenschutz
* Suchmaschinen
* Einstellungen
* Werkzeuge
* Hilfe und Dokumentation

Funktionale Menübereiche des Begleitplugins sollen bei dessen Aktivierung sinnvoll in die Gesamtstruktur integriert werden.
Vermeide doppelte Menüeinträge und widersprüchliche Einstellungsmöglichkeiten.
Anforderungen an die Bedienoberfläche

* Einheitliches, hochwertiges Design
* Verständliche deutsche Bezeichnungen
* Klare visuelle Hierarchien
* Kurze Erklärungen zu jeder Einstellung
* Kontextbezogene Hilfetexte
* Visuelle Beispiele
* Vorschaufunktionen
* Farbwähler
* Schieberegler mit zusätzlichen numerischen Eingabefeldern
* Einfache Auswahlfelder
* Verständliche Ein- und Ausschalter
* Konsistente Schaltflächen
* Eindeutige Speichermöglichkeiten
* Rückmeldung nach erfolgreichem Speichern
* Warnung bei ungespeicherten Änderungen
* Sicherheitsabfragen bei destruktiven Aktionen
* Suche innerhalb der Einstellungen
* Zurücksetzen einzelner Einstellungen
* Verständliche Fehlermeldungen

Verwende möglichst wenige technische Fachbegriffe.
Wenn Fachbegriffe erforderlich sind, erkläre sie direkt an der jeweiligen Einstellung.
Nutze progressive Offenlegung: Zeige zunächst nur die wichtigsten Einstellungen an und stelle erweiterte Funktionen in einem optionalen Bereich bereit.
6. Einsteiger- und Expertenmodus
Entwickle zwei Bedienmodi.
Einsteigermodus
Standardmäßig aktiviert.
Dieser Modus bietet:

* Einfache Gestaltungsmöglichkeiten
* Wenige, verständliche Auswahloptionen
* Sinnvolle Standardwerte
* Erklärungen mit Beispielen
* Visuelle Layoutauswahl
* Vordefinierte Farbpaletten
* Vorgefertigte Inhaltsblöcke
* Schutz vor versehentlichen Layoutänderungen

Ein unerfahrener Anwender soll praktisch nichts falsch machen können.
Expertenmodus
Optional aktivierbar.
Dieser Modus bietet zusätzliche Möglichkeiten:

* Individuelle Abstände
* Detaillierte Typografie
* Erweiterte responsive Einstellungen
* Individuelle Layoutparameter
* Erweiterte Block-Einstellungen
* Benutzerdefinierte CSS-Klassen
* Optionales individuelles CSS für berechtigte Administratoren
* Erweiterte Einstellungen für Header und Footer
* Erweiterte Animationseinstellungen

Ein Wechsel zwischen den Modi darf keine Einstellungen oder Inhalte löschen.
7. Schnellstart und Einrichtungsassistent
Entwickle einen geführten Einrichtungsassistenten, der nach der erstmaligen Aktivierung angeboten wird.
Der Assistent soll jederzeit erneut aufgerufen werden können.
Einrichtungsschritte

1. Name des Vereins oder der Organisation
2. Kurze Beschreibung
3. Logo hochladen
4. Design auswählen
5. Farbgebung auswählen
6. Schriftart auswählen
7. Kontaktdaten hinterlegen
8. Benötigte Seiten auswählen
9. Navigation erstellen
10. Startseitenlayout auswählen
11. Optional Demoinhalte importieren
12. Vorschau anzeigen
13. Einrichtung abschließen

Der Assistent muss verständliche Erklärungen, eine Fortschrittsanzeige und die Möglichkeit zum Überspringen einzelner Schritte bieten.
Bereits vorhandene Inhalte dürfen niemals ungefragt überschrieben werden.
Zusätzliche Schnellstart-Assistenten

* Meine erste Startseite
* Meine erste Unterseite
* Mein erstes Förderprojekt
* Mein erster Beitrag
* Meine erste Bildergalerie
* Meine erste Veranstaltung
* Mein erstes Vorstandsmitglied
* Meine Spendenseite
* Meine Kontaktseite
* Meine Navigation bearbeiten

Jeder Assistent soll unmittelbar zu einem verwendbaren Ergebnis führen.
8. Administrations-Cockpit
Erstelle eine übersichtliche Einstiegsseite für die Verwaltung der Webseite.
Das Cockpit soll beispielsweise anzeigen:

* Aktuell verwendetes Design
* Vorschau der Webseite
* Anzahl veröffentlichter Seiten
* Letzte Beiträge
* Aktuelle Förderprojekte
* Kommende Veranstaltungen
* Entwürfe
* Status der Ersteinrichtung
* Fehlende wichtige Einstellungen
* Hinweise zu fehlenden Rechtstexten
* Hinweise zu fehlenden Bild-Alternativtexten
* Relevante Systemhinweise

Integriere Schnellaktionen:

* Seite erstellen
* Beitrag schreiben
* Projekt hinzufügen
* Veranstaltung anlegen
* Bilder hochladen
* Startseite bearbeiten
* Design ändern
* Webseite ansehen

Das Cockpit muss optional deaktivierbar sein.
Es darf keine permanenten Werbehinweise oder aufdringlichen Benachrichtigungen enthalten.
9. Design- und Layoutbibliothek
Entwickle eine visuelle Bibliothek mit vorgefertigten Seitenlayouts und Inhaltsabschnitten.
Der Benutzer soll anhand einer Vorschaugrafik erkennen können, wie ein Layout aussieht.
Vollständige Seitenvorlagen

* Startseite
* Über uns
* Vereinsgeschichte
* Unsere Ziele
* Vorstand
* Team
* Förderprojekte
* Projekt-Detailseite
* Aktuelles
* Blog
* Veranstaltungskalender
* Veranstaltungsdetailseite
* Mitglied werden
* Spenden
* Freunde und Förderer
* Partner und Sponsoren
* Kontakt
* Bildergalerie
* FAQ
* Downloads
* Tätigkeitsberichte
* Impressum
* Datenschutz
* Seite für Leichte Sprache
* Individuelle Landingpage
* Suchergebnisse
* 404-Fehlerseite

Rechtstextvorlagen dürfen ausschließlich als gekennzeichnete Platzhalter bereitgestellt werden und keine automatische Rechtssicherheit versprechen.
Startseitenlayouts
Stelle mindestens sechs unterschiedliche Startseitenstrukturen bereit:

1. Klassische Vereinsstartseite
2. Emotionale Startseite mit großem Hero-Bild
3. Projektorientierte Startseite
4. Spendenorientierte Startseite
5. Informationsorientierte Startseite
6. Veranstaltungs- und Community-orientierte Startseite

Alle Startseitenlayouts sollen grundsätzlich mit allen vier Design-Presets funktionieren.
10. Modularer Seitenbaukasten
Der Anwender soll Seiten durch das Einfügen, Verschieben, Duplizieren und Anpassen vorgefertigter Inhaltsabschnitte gestalten können.
Nutze dafür möglichst den nativen Gutenberg-Editor mit ergänzender, besonders verständlicher Benutzerführung.
Entwickle keinen vollständigen proprietären Pagebuilder, wenn die Anforderungen durch native WordPress-Technologien sinnvoll erfüllt werden können.
Verfügbare Inhaltsabschnitte

* Hero-Bereich
* Hero mit Slideshow
* Überschrift mit Einleitung
* Vollflächiges Bild
* Bild mit Text
* Text mit Bild
* Zweispaltiger Text
* Mehrspaltiger Text
* Informationsboxen
* Kartenübersichten
* Icon-Boxen
* Bildergalerien
* Bilderkarussells
* Projektübersichten
* Beitragsübersichten
* Veranstaltungsübersichten
* Teamübersichten
* Vorstandsübersichten
* Sponsorenübersichten
* Logo-Karussells
* Zitate
* Erfahrungsberichte
* Kennzahlen
* Zeitleisten
* Fortschrittsanzeigen
* Spendenaufrufe
* Mitgliedschaftsaufrufe
* Downloadbereiche
* Akkordeons
* Registerkarten
* FAQ-Bereiche
* Kontaktinformationen
* Kontaktformulare
* Videoabschnitte
* Kartenlinks
* Trennbereiche
* Individuelle Schaltflächen
* Call-to-Action-Bereiche

Funktionen für jeden geeigneten Inhaltsabschnitt

* Verschieben
* Duplizieren
* Löschen
* Als wiederverwendbare Vorlage speichern
* Darstellung auf Desktop, Tablet und Smartphone konfigurieren
* Hintergrundfarbe auswählen
* Hintergrundbild auswählen
* Innen- und Außenabstände konfigurieren
* Inhaltsbreite auswählen
* Ausrichtung konfigurieren
* Rahmen und Ecken konfigurieren
* Sichtbarkeit pro Gerätetyp festlegen
* Optionale Animation konfigurieren

Im Einsteigermodus werden nur die wichtigsten Optionen angezeigt.
Erstelle sinnvolle Standardwerte, die unmittelbar zu einem professionellen Erscheinungsbild führen.
11. Hero- und Kopfbereiche
Entwickle eine umfangreiche Auswahl an Hero-Layouts.
Mindestens:

* Großes vollflächiges Kopfbild
* Bild mit darüberliegendem Text
* Bild links, Text rechts
* Text links, Bild rechts
* Hero ohne Bild
* Hero mit Slideshow
* Hero mit mehreren Informationskarten
* Hero mit Spendenaufruf
* Hero mit Veranstaltungshinweis
* Hero mit Video, datenschutzfreundlich und optional

Konfigurierbare Eigenschaften:

* Höhe
* Mindesthöhe
* Bildposition
* Bildausschnitt
* Individueller Bildfokus
* Textposition
* Textbreite
* Horizontale und vertikale Ausrichtung
* Farbüberlagerung
* Transparenz
* Überschrift
* Unterüberschrift
* Einleitungstext
* Bis zu drei Schaltflächen
* Individuelle Darstellung für Smartphone und Tablet

Ermögliche unterschiedliche Hero-Bereiche für unterschiedliche Seiten.
12. Professionelles Slideshow- und Karussellsystem
Entwickle ein wiederverwendbares, performantes und barrierearmes Slideshow-System.
Es soll nicht ausschließlich Bilder anzeigen können, sondern unterschiedliche Inhaltstypen unterstützen.
Slideshow-Typen

* Einfache Bild-Slideshow
* Hero-Slideshow
* Bild-Text-Slideshow
* Kartenkarussell
* Informationsboxen-Karussell
* Projektkarussell
* Beitragskarussell
* Veranstaltungskarussell
* Teamkarussell
* Sponsoren- und Logo-Karussell
* Zitatkarussell
* Erfahrungsberichte

Einstellungen

* Bilder per WordPress-Mediathek auswählen
* Mehrfachauswahl
* Reihenfolge per Drag-and-drop
* Individuelle Überschriften
* Individuelle Texte
* Individuelle Schaltflächen
* Individuelle Links
* Automatische Wiedergabe
* Wiedergabegeschwindigkeit
* Übergangsdauer
* Einblend- oder Schiebeeffekt
* Endlosschleife
* Vor- und Zurück-Schaltflächen
* Positionsindikatoren
* Pause-Funktion
* Wischgesten
* Tastatursteuerung
* Anzahl sichtbarer Elemente
* Abstände zwischen Elementen
* Bildseitenverhältnis
* Höhe
* Darstellung auf verschiedenen Endgeräten

Automatische Wiedergabe muss standardmäßig deaktiviert sein.
Berücksichtige WCAG-Anforderungen, sichtbare Fokusmarkierungen, reduzierte Bewegung und eine klar erkennbare Pause-Funktion.
Slideshow-Inhalte sollen auch ohne JavaScript sinnvoll zugänglich bleiben.
Vermeide unnötig große Bibliotheken und lade erforderliche Ressourcen nur auf Seiten, auf denen die Funktion verwendet wird.
13. Boxen- und Kartensystem
Entwickle ein besonders flexibles System für visuell ansprechende Boxen und Karten.
Boxentypen

* Einfache Textbox
* Infobox
* Hinweisbox
* Warnhinweis
* Erfolgs- oder Bestätigungsbox
* Bildbox
* Icon-Box
* Bild-Text-Box
* Projektbox
* Veranstaltungsbox
* Personenbox
* Kontaktbox
* Spendenbox
* Downloadbox
* Zitatbox
* Statistikbox
* Partnerbox
* Individuelle Call-to-Action-Box

Darstellungsvarianten

* Ohne Rahmen
* Mit Rahmen
* Mit Hintergrundfarbe
* Mit dezentem Schatten
* Mit abgerundeten Ecken
* Mit kantigem Design
* Bild oberhalb des Textes
* Bild neben dem Text
* Text auf dem Bild
* Icon oberhalb des Textes
* Icon neben dem Text

Konfiguration

* Anzahl der Spalten
* Responsive Spaltenanzahl
* Gleiche oder individuelle Boxenhöhe
* Innenabstände
* Außenabstände
* Ausrichtung
* Hintergrund
* Rahmenfarbe
* Rahmenstärke
* Eckenradius
* Schatten
* Bildseitenverhältnis
* Schaltflächen
* Verlinkung
* Optionale Hover-Effekte

Sorge dafür, dass unterschiedlich lange Inhalte nicht zu unprofessionell wirkenden Kartenübersichten führen.
14. Bilder, Galerien und Medien
Die Darstellung von Bildern muss einem Premium-Theme entsprechen.
Galerievarianten

* Klassische Rastergalerie
* Masonry-Galerie
* Einheitliches Kachelraster
* Collage
* Horizontale Bildergalerie
* Slideshow
* Karussell
* Einzelbild mit Beschreibung
* Vorher-Nachher-Vergleich
* Galerie mit Kategorien
* Galerie mit Filterfunktion
* Vollbild-Lightbox

Medienfunktionen

* Drag-and-drop-Sortierung
* Mehrfachauswahl
* Bildtitel
* Bildunterschriften
* Alternativtexte
* Fotografen- und Urheberangaben
* Individuelle Bildfokuspunkte
* Konfigurierbare Bildseitenverhältnisse
* Automatische responsive Bildgrößen
* Lazy Loading für geeignete Bilder
* Unterstützung von WebP und AVIF entsprechend der Serverumgebung
* Vermeidung unnötig großer Bilddateien
* Tastaturbedienbare Lightbox
* Wischgesten auf Smartphones
* Escape-Taste zum Schließen
* Korrekte Fokussteuerung

Nutze die vorhandene WordPress-Mediathek und vermeide ein proprietäres paralleles Mediendatenbanksystem.
Biete verständliche Hinweise zur optimalen Bildgröße, Dateigröße und zum Bildformat.
Zeige fehlende Alternativtexte als redaktionellen Hinweis an.
15. Kopfbereich und Navigation
Entwickle einen flexibel konfigurierbaren Header.
Header-Layouts

* Logo links, Navigation rechts
* Zentriertes Logo mit Navigation darunter
* Logo mittig mit geteilter Navigation
* Zweizeiliger Header
* Kompakter Header
* Transparenter Header über dem Hero-Bereich
* Klassischer Header entsprechend dem vierten Design

Funktionen

* Logo hochladen
* Alternatives Logo für dunkle Hintergründe
* Separate Logo-Größe für mobile Geräte
* Seitentitel optional anzeigen
* Untertitel optional anzeigen
* Sticky Header
* Optionale obere Informationsleiste
* Telefonnummer
* E-Mail-Adresse
* Social-Media-Verlinkungen
* Suchfunktion
* Hervorgehobene Schaltfläche, beispielsweise „Spenden“
* Mehrstufige Navigation
* Optionale Brotkrumennavigation

Mobile Navigation

* Modernes Hamburger-Menü
* Gut erkennbare Schaltflächen
* Aufklappbare Untermenüs
* Optionale seitlich einfahrende Navigation
* Optionale vollflächige Navigation
* Tastaturbedienbarkeit
* Korrekte Fokussteuerung
* Schließen durch Escape
* Keine horizontalen Überläufe

Die mobile Navigation muss unabhängig vom Desktop-Layout sinnvoll gestaltet werden können.
16. Fußbereich
Entwickle einen flexibel konfigurierbaren Footer.
Layouts

* Einspaltig
* Zweispaltig
* Dreispaltig
* Vierspaltig
* Kompakt
* Umfangreich
* Klassisch entsprechend dem Referenzdesign

Inhaltselemente

* Logo
* Kurzbeschreibung
* Kontaktdaten
* Adresse
* Öffnungszeiten
* Navigation
* Rechtliche Links
* Social-Media-Links
* Spendeninformationen
* Bankverbindung
* Partnerlogos
* Newsletter-Verlinkung
* Copyright-Hinweis
* Optionale Spenden-Schaltfläche

Die Reihenfolge der Elemente muss einfach veränderbar sein.
Eine optionale Scroll-to-top-Schaltfläche soll insbesondere auf mobilen Geräten verfügbar sein.
17. Farben, Typografie und globale Gestaltung
Entwickle ein verständliches globales Gestaltungssystem.
Farbeinstellungen

* Primärfarbe
* Sekundärfarbe
* Akzentfarbe
* Hintergrundfarbe
* Alternative Hintergrundfarbe
* Textfarbe
* Überschriftenfarbe
* Linkfarbe
* Buttonfarbe
* Rahmenfarbe
* Headerfarbe
* Footerfarbe

Nutze semantische Farbwerte und globale Design-Tokens.
Veränderungen einer globalen Farbe sollen sich konsistent auf alle zugehörigen Komponenten auswirken.
Ergänze eine Kontrastprüfung mit verständlichen Warnhinweisen.
Typografie

* Auswahl hochwertiger Schriftkombinationen
* Separate Schrift für Überschriften
* Separate Schrift für Fließtexte
* Schriftgrößen
* Schriftgewicht
* Zeilenhöhe
* Buchstabenabstände
* Responsive Schriftgrößen

Alle mitgelieferten Schriften müssen lokal eingebunden werden und über passende, dokumentierte Lizenzen verfügen.
Es dürfen keine ungefragten Verbindungen zu Google Fonts oder anderen externen Schriftanbietern entstehen.
Globale Layout-Einstellungen

* Inhaltsbreite
* Maximale Seitenbreite
* Schmale, normale und breite Inhaltsbereiche
* Globale Abschnittsabstände
* Innenabstände
* Eckenradius
* Schattenstärke
* Button-Stil
* Bildstil
* Kartenstil
* Optionale reduzierte Animationen

18. Förderprojekte
Entwickle ein optionales Modul zur Verwaltung von Förderprojekten.
Projekte sollen strukturierte WordPress-Inhalte sein und nicht lediglich manuell erstellte Textboxen.
Projektdaten

* Titel
* Kurzbeschreibung
* Ausführliche Beschreibung
* Titelbild
* Bildergalerie
* Kategorie
* Projektstatus
* Startdatum
* Abschlussdatum
* Finanzierungsziel, optional
* Bereits finanzierter Betrag, optional
* Beteiligte Partner
* Ansprechpartner
* Externe Links
* Individuelle Spendenverlinkung
* Hervorgehobenes Projekt

Projektstatus

* Geplant
* In Vorbereitung
* Laufend
* Abgeschlossen

Darstellung

* Kartenraster
* Listenansicht
* Karussell
* Hervorgehobenes Projekt
* Automatische Projektübersicht
* Filter nach Kategorie und Status
* Projekt-Detailseiten
* Optionale Fortschrittsanzeige

Fortschrittsanzeigen dürfen ausschließlich auf tatsächlich hinterlegten Daten basieren.
Neue Projekte müssen automatisch in den entsprechend konfigurierten Übersichtsbereichen erscheinen können.
19. Aktuelles, Blog und Neuigkeiten
Nutze primär das native WordPress-Beitragssystem.
Erweitere die Darstellungsmöglichkeiten sinnvoll.
Funktionen

* Beitragskategorien
* Schlagwörter
* Titelbilder
* Kurzbeschreibungen
* Veröffentlichungsdatum
* Optionale Autorenanzeige
* Hervorgehobene Beiträge
* Ähnliche Beiträge
* Neueste Beiträge
* Archiv
* Suchfunktion
* Filtermöglichkeiten
* Kartenlayouts
* Listenlayouts
* Magazinlayout
* Beitragskarussell

Der Anwender soll einen Beitrag schreiben können, ohne sich um dessen individuelle Gestaltung kümmern zu müssen.
20. Veranstaltungen
Entwickle ein optionales Veranstaltungsmodul für typische Vereinsanforderungen.
Veranstaltungsdaten

* Titel
* Beschreibung
* Datum
* Beginn
* Ende
* Ganztägige Veranstaltung
* Veranstaltungsort
* Adresse
* Veranstaltungsbild
* Veranstalter
* Ansprechpartner
* Kosten
* Anmeldeinformationen
* Externer Anmeldelink
* Begrenzte Teilnehmerzahl als Information
* Veranstaltungsstatus
* Wiederkehrende Veranstaltung

Darstellung

* Kalenderansicht
* Listenansicht
* Kartenansicht
* Kommende Veranstaltungen
* Vergangene Veranstaltungen
* Hervorgehobene Veranstaltung
* Veranstaltungskarussell
* Veranstaltungsdetailseite

Unterstütze den Download einzelner Termine als ICS-Datei.
Berücksichtige Zeitzonen und Sommerzeit korrekt.
Wiederkehrende Veranstaltungen müssen nachvollziehbar bearbeitbar sein.
Für komplexe Ticket-, Zahlungs- oder Teilnehmerverwaltung soll eine kompatible Erweiterungsmöglichkeit vorgesehen werden, anstatt unnötig ein vollständiges Eventmanagement-System nachzubauen.
21. Team, Vorstand und Ansprechpartner
Entwickle eine komfortable Verwaltung von Personen.
Personendaten

* Name
* Funktion
* Foto
* Kurzbeschreibung
* Ausführliche Beschreibung
* E-Mail-Adresse, optional
* Telefonnummer, optional
* Reihenfolge
* Zugehörigkeit zu einer Gruppe

Gruppen

* Vorstand
* Team
* Ehrenamtliche
* Ansprechpartner
* Weitere individuelle Gruppen

Darstellung

* Personenraster
* Listenansicht
* Kompakte Kontaktkarten
* Karussell
* Individuelle Personendetailseite, optional

Personenbezogene Kontaktdaten dürfen nur ausgegeben werden, wenn sie ausdrücklich zur Veröffentlichung freigegeben wurden.
22. Partner, Sponsoren und Unterstützer
Entwickle ein optionales Modul zur Verwaltung von Partnern und Sponsoren.
Daten

* Name
* Logo
* Beschreibung
* Webseite
* Kategorie
* Reihenfolge
* Hervorgehobener Partner

Darstellung

* Logoraster
* Logo-Karussell
* Partnerkarten
* Separate Partnerseite
* Optionale Verlinkung

Unterschiedliche Logogrößen sollen optisch harmonisch dargestellt werden.
23. Spenden und Unterstützung
Stelle hochwertige Vorlagen für Spendenseiten und Spendenaufrufe bereit.
Funktionen

* Allgemeine Spendenaufrufe
* Projektbezogene Spendenaufrufe
* Frei definierbare Beispielbeträge
* Darstellung von Bankverbindungen
* Kopierfunktion für IBAN
* Optionaler Verwendungszweck
* PayPal-Verlinkung
* Externe Spendenplattformen
* Spenden-QR-Code
* Hinweise zu Spendenbescheinigungen
* Informationen zur Gemeinnützigkeit
* Fördermitgliedschaften

Beispielbeträge dürfen nicht automatisch als tatsächlich geleistete Spenden dargestellt werden.
Zahlungsinformationen müssen eindeutig überprüfbar sein.
Es dürfen keine Kreditkartendaten oder anderen sensiblen Zahlungsdaten direkt durch das Theme verarbeitet werden.
Unterstütze etablierte externe Spendenlösungen über sichere Schnittstellen oder Verlinkungen.
24. Mitgliedschaft
Entwickle Vorlagen für eine attraktive Mitgliedergewinnung.
Funktionen

* Informationen zur Mitgliedschaft
* Vorteile der Mitgliedschaft
* Mitgliedsbeiträge
* Unterschiedliche Mitgliedschaftsarten
* Fördermitgliedschaft
* Download des Mitgliedsantrags
* Download der Satzung
* Kontaktmöglichkeiten
* Optionales digitales Mitgliedschaftsanfrageformular

Das System soll zwischen einer unverbindlichen Mitgliedschaftsanfrage und einem verbindlichen Beitrittsantrag unterscheiden.
Komplexe Mitgliederverwaltung, Beitragsbuchhaltung oder SEPA-Lastschriftverwaltung sind nicht Bestandteil des Themes. Plane jedoch geeignete Erweiterungspunkte für spezialisierte Plugins.
25. Kontakt und Formulare
Entwickle oder integriere über das Begleitplugin eine einfache, datenschutzorientierte Formularlösung.
Formulararten

* Kontaktformular
* Mitgliedschaftsanfrage
* Veranstaltungsanfrage
* Anfrage zur ehrenamtlichen Mitarbeit
* Allgemeines individuelles Formular

Formularfelder

* Textfeld
* Mehrzeiliges Textfeld
* E-Mail
* Telefonnummer
* Auswahlfeld
* Mehrfachauswahl
* Checkbox
* Datum
* Überschrift
* Informationstext

Der Formularaufbau soll ohne Programmierkenntnisse möglich sein.
Anforderungen

* Drag-and-drop-Reihenfolge
* Pflichtfelder
* Verständliche Feldbeschriftungen
* Platzhalter
* Hilfetexte
* Serverseitige Validierung
* Schutz gegen Spam
* Schutz gegen CSRF
* Rate Limiting
* Datenschutzinformationen
* Individuelle Bestätigungsnachricht
* Optionale Bestätigungs-E-Mail
* Konfigurierbare Empfänger
* Verständliche Fehlermeldungen
* Testversand
* Optionale Speicherung mit konfigurierbaren Löschfristen

Verwende nach Möglichkeit datenschutzfreundliche Spamschutzmechanismen ohne externe Trackingdienste.
SMTP-Versand soll über vorhandene geeignete WordPress-Lösungen unterstützt werden.
26. FAQ, Downloads und Informationsbereiche
Stelle leicht verwendbare Inhaltskomponenten bereit für:

* Häufig gestellte Fragen
* Akkordeons
* Registerkarten
* Downloadlisten
* Satzungen
* Mitgliedsanträge
* Jahresberichte
* Informationsbroschüren
* Presseinformationen

Downloadkarten sollen optional anzeigen:

* Dokumenttitel
* Beschreibung
* Dateiformat
* Dateigröße
* Aktualisierungsdatum
* Download-Schaltfläche

Alle interaktiven Komponenten müssen tastaturbedienbar und zugänglich sein.
27. Animationen und visuelle Effekte
Animationen sollen zur gestalterischen Qualität beitragen, aber nicht vom Inhalt ablenken.
Optionale Effekte:

* Dezentes Einblenden
* Sanftes Einschieben
* Leichte Hover-Effekte
* Dezenter Bildzoom
* Animierte Kennzahlen
* Sanfte Übergänge
* Optionaler Parallax-Effekt

Animationen müssen global und pro Element deaktivierbar sein.
Berücksichtige die Systemeinstellung „prefers-reduced-motion“.
Auf mobilen Geräten sind ressourcenintensive Effekte standardmäßig zu reduzieren oder zu deaktivieren.
Keine automatisch ablaufenden, störenden oder für die Bedienung notwendigen Animationen.
28. Responsive Design
Die gesamte Webseite muss auf Desktop, Laptop, Tablet und Smartphone hochwertig funktionieren.
Anforderungen

* Mobile-first-Grundprinzipien
* Flexible Raster
* Responsive Typografie
* Responsive Bilder
* Sinnvolle Umbrüche
* Gut erreichbare Bedienelemente
* Keine abgeschnittenen Inhalte
* Keine horizontalen Überläufe
* Optimierte mobile Navigation
* Individuelle mobile Bildausschnitte
* Responsive Galerien
* Responsive Tabellen
* Mobile Formulare
* Optimierte Touch-Bedienung

Biete dem Administrator Vorschauen für Desktop, Tablet und Smartphone.
Wo sinnvoll, sollen Layoutparameter pro Gerätetyp angepasst werden können.
Die Standardkonfiguration muss bereits ohne zusätzliche Anpassungen auf allen Geräten funktionieren.
29. Barrierefreiheit
Barrierefreiheit ist ein zentrales Qualitätsmerkmal des gesamten Projekts.
Orientiere die Entwicklung an WCAG 2.2 auf Konformitätsstufe AA.
Anforderungen

* Semantisches HTML
* Vollständige Tastaturbedienbarkeit
* Sichtbare Fokusindikatoren
* Skip-to-content-Link
* Korrekte Überschriftenhierarchie
* Sinnvolle Landmark-Elemente
* Verständliche Linktexte
* Ausreichende Farbkontraste
* Screenreader-Kompatibilität
* Beschriftete Formularfelder
* Verständliche Fehlermeldungen
* Unterstützung von Alternativtexten
* Zugängliche Navigation
* Zugängliche Dialoge
* Zugängliche Slideshows
* Zugängliche Akkordeons
* Zugängliche Lightboxen
* Unterstützung reduzierter Bewegung
* Bedienbarkeit bei starker Vergrößerung
* Vermeidung unnötiger ARIA-Attribute bei vorhandenem semantischem HTML

Administrationshilfen

* Hinweise auf fehlende Alternativtexte
* Hinweise auf problematische Farbkontraste
* Hinweise auf fehlerhafte Überschriftenhierarchien
* Erläuterungen zur verständlichen Textgestaltung
* Hinweise zur Zugänglichkeit von PDF-Dokumenten
* Vorlage für eine Seite in Leichter Sprache

Verwende keine Accessibility-Overlays als Ersatz für technisch saubere Barrierefreiheit.
Behaupte keine vollständige WCAG-Konformität ohne entsprechende Prüfungen.
30. Datenschutz und externe Dienste
Verfolge das Prinzip Privacy by Design.
Anforderungen

* Keine ungefragten externen Datenübertragungen
* Keine versteckte Telemetrie
* Keine Trackingdienste als Standard
* Lokale Schriftarten
* Lokale Icons
* Lokale Skripte und Styles
* Datenschutzfreundliche Formulare
* Datenminimierung
* Konfigurierbare Löschfristen für gespeicherte Formulardaten
* WordPress-Datenschutz-APIs berücksichtigen
* Keine ungefragte Einbettung externer Medien

Externe Inhalte
YouTube, Vimeo, Kartenanbieter und andere externe Dienste sollen standardmäßig nur über datenschutzfreundliche Platzhalter oder Links eingebunden werden.
Externe Einbettungen müssen ausdrücklich aktiviert und, sofern erforderlich, durch eine geeignete Einwilligung abgesichert werden.
Eine Kompatibilität mit etablierten Consent-Management-Plugins ist vorzusehen.
Vermeide die Entwicklung eines eigenen komplexen Cookie-Consent-Systems, wenn bestehende geeignete Lösungen eingesetzt werden können.
Stelle verständliche Hinweise zur notwendigen Datenschutzkonfiguration bereit, ohne eine rechtliche Garantie zu versprechen.
31. Suchmaschinenoptimierung und Social Media
Implementiere eine technisch saubere Grundlage für Suchmaschinenoptimierung.
Anforderungen

* Semantische Seitenstruktur
* Saubere Überschriften
* Aussagekräftige Seitentitel
* Unterstützung kanonischer URLs
* Unterstützung von Meta-Beschreibungen
* Unterstützung von Open Graph
* Unterstützung von Social-Media-Vorschaubildern
* Kompatibilität mit XML-Sitemaps
* Strukturierte Daten, wo sinnvoll
* Breadcrumbs
* Saubere Permalinks
* Optimierte interne Verlinkung

Strukturierte Daten können beispielsweise für Organisationen, Beiträge, Veranstaltungen und Brotkrumennavigation verwendet werden.
Stelle Kompatibilität mit verbreiteten SEO-Plugins sicher.
Vermeide doppelte Meta-Tags oder konkurrierende strukturierte Daten.
Implementiere keine unnötige vollständige Kopie eines etablierten SEO-Plugins.
32. Performance
Das Theme muss trotz des umfangreichen Funktionsangebots schnell und ressourcenschonend sein.
Anforderungen

* Modulare CSS- und JavaScript-Dateien
* Bedarfsabhängiges Laden von Ressourcen
* Keine unnötigen JavaScript-Bibliotheken
* Möglichst native Browserfunktionen
* Responsive Bildgrößen
* Sinnvolles Lazy Loading
* Optimierung des Hero-Bildes
* Vermeidung von Layoutverschiebungen
* Effiziente Datenbankabfragen
* Nutzung geeigneter WordPress-Caching-Mechanismen
* Kompatibilität mit verbreiteten Caching-Lösungen
* Keine unnötigen externen Anfragen
* Optimierte Schriftdateien
* Minimale Abhängigkeiten

Orientiere die Performance an den Core Web Vitals.
Definiere ein reproduzierbares Performance-Testverfahren mit repräsentativen Demoseiten und dokumentierter Testumgebung.
Ein umfangreicher Funktionsumfang darf nicht dazu führen, dass auf jeder Seite sämtliche Funktionen und Ressourcen geladen werden.
33. Sicherheit
Setze aktuelle WordPress-Sicherheitsstandards konsequent um.
Anforderungen

* Eingabevalidierung
* Sanitizing
* Kontextbezogenes Escaping
* Nonces und CSRF-Schutz
* Berechtigungsprüfungen
* Absicherung von REST-API-Endpunkten
* Sichere Datei-Uploads
* Kontrolle zulässiger Dateitypen
* Schutz vor XSS
* Schutz vor SQL-Injection
* Schutz vor unberechtigten Datenänderungen
* Keine sensiblen Daten in öffentlich zugänglichen Schnittstellen
* Keine hartcodierten Zugangsdaten
* Keine ungeprüfte Ausführung importierter Inhalte
* Sichere Standardkonfiguration

Führe vor einer stabilen Veröffentlichung einen umfassenden Security-Audit durch.
Dokumentiere gefundene Schwachstellen und deren Behebung.
34. Benutzerrollen und redaktionelle Pflege
Die Webseite wird voraussichtlich von mehreren Vereinsmitgliedern gepflegt.
Unterscheide daher klar zwischen technischer Administration und redaktioneller Bearbeitung.
Nutze möglichst die vorhandenen WordPress-Benutzerrollen und ergänze nur notwendige Berechtigungen.
Administrator

* Design ändern
* Globale Einstellungen
* Benutzerverwaltung
* Technische Einstellungen
* Import und Export
* Plugins und Updates

Redaktion

* Seiteninhalte bearbeiten
* Beiträge veröffentlichen
* Projekte verwalten
* Veranstaltungen verwalten
* Bilder hochladen
* Team und Partner bearbeiten

Eingeschränkte Redaktion

* Zugewiesene Inhalte bearbeiten
* Entwürfe erstellen
* Bilder hochladen, sofern erlaubt
* Keine Änderungen am globalen Design

Ermögliche den Schutz wichtiger Layoutstrukturen durch geeignete Block-Locking- und Content-only-Editing-Mechanismen.
Redakteure sollen Texte und Bilder bearbeiten können, ohne versehentlich das gesamte Seitenlayout zu zerstören.
35. Vorschau und Schutz vor Fehlbedienung
Implementiere eine möglichst sichere Bearbeitungsumgebung.
Anforderungen

* Designvorschau vor Aktivierung
* Vorschau unveröffentlichter Inhalte
* Verständliche Warnungen
* Bestätigungsdialoge bei Löschaktionen
* Nutzung der nativen WordPress-Revisionsfunktionen
* Wiederherstellung vorheriger Inhaltsversionen
* Sicherung globaler Gestaltungseinstellungen
* Rücksetzen einzelner Einstellungsbereiche
* Warnung vor Verlust ungespeicherter Änderungen
* Keine ungefragte Veröffentlichung
* Keine ungefragte Löschung bestehender Inhalte

Besonders kritische Aktionen müssen eindeutig gekennzeichnet sein.
36. Import, Export und Übertragbarkeit
Entwickle sichere Werkzeuge zur Übertragung von Gestaltungseinstellungen.
Funktionen

* Export der Theme-Einstellungen
* Import der Theme-Einstellungen
* Export einzelner Designkonfigurationen
* Import einzelner Designkonfigurationen
* Export wiederverwendbarer Block-Patterns
* Import wiederverwendbarer Block-Patterns
* Optionaler Import von Demoinhalten
* Sicherung vor umfangreichen Einstellungsänderungen

Nutze versionierte und validierte Importformate.
Ein Import darf vorhandene Inhalte oder Einstellungen nicht ungefragt überschreiben.
Importdateien dürfen keinen ausführbaren Programmcode einschleusen können.
Nutze für vollständige Website-Migrationen etablierte WordPress-Migrationslösungen.
Implementiere kein konkurrierendes vollständiges Server-Backup-System.
37. Demoinhalte
Stelle für jedes Design eine vollständig gestaltete Demo zur Verfügung.
Die Demos sollen die Möglichkeiten des Themes überzeugend präsentieren.
Demoinhalte

* Beispielverein
* Vollständig gestaltete Startseite
* Über-uns-Seite
* Förderprojekte
* Aktuelle Beiträge
* Veranstaltungen
* Vorstand
* Partner
* Spendenseite
* Mitgliedschaftsseite
* Kontaktseite
* Beispielgalerien
* FAQ
* Downloadbereich

Für Design 4 soll eine separate Demo bereitgestellt werden, die hinsichtlich Layout und Erscheinungsbild der bestehenden Webseite von „Wir mittendrin“ möglichst nahekommt.
Verwende ausschließlich rechtmäßig nutzbare Demomedien.
Kennzeichne alle Platzhalter und Beispieldaten eindeutig.
Der Demoimport muss optional sein.
Demoinhalte sollen getrennt von später selbst erstellten Inhalten identifizierbar sein, damit sie gezielt entfernt werden können.
38. Migration der bestehenden Webseite
Bereite die spätere Migration der Referenzwebseite von TYPO3 nach WordPress vor.
Erstelle eine Bestandsaufnahme der öffentlich zugänglichen Seiten, Inhalte und vorhandenen URLs.
Dokumentiere:

* Alte Seitenstruktur
* Vorgeschlagene neue Seitenstruktur
* Zuordnung alter und neuer Seiten
* Vorhandene Bilder
* Vorhandene Dokumente
* Benötigte Originalressourcen
* Möglicherweise veraltete Inhalte
* Fehlende Informationen
* Erforderliche Weiterleitungen
* Technische Abhängigkeiten

Erstelle eine Mapping-Tabelle für alte und neue URLs.
Die Migration soll ohne Änderung der bisherigen Live-Webseite vorbereitet werden.
Verwende eine separate Entwicklungs- oder Staging-Installation.
Eine automatische Übernahme nicht öffentlich zugänglicher Inhalte darf nur erfolgen, wenn die notwendigen Zugänge und Berechtigungen bereitgestellt werden.
Das Theme selbst darf keine dauerhafte Abhängigkeit von der ursprünglichen TYPO3-Installation besitzen.
39. Integrierte Hilfe
Die Hilfe ist ein wesentlicher Bestandteil des Produkts und darf nicht erst am Ende oberflächlich ergänzt werden.
Anforderungen
Jede Einstellungsseite benötigt eine verständliche Einführung:

* Was kann ich hier einstellen?
* Welche Auswirkungen hat eine Änderung?
* Welche Einstellung wird empfohlen?
* Wo wird die Änderung auf der Webseite sichtbar?
* Wie kann ich die Änderung rückgängig machen?

Ergänze:

* Kontextbezogene Hilfe
* Kurze Schritt-für-Schritt-Anleitungen
* Visuelle Beispiele
* Verlinkungen zu passenden Handbuchkapiteln
* Suchfunktion innerhalb der Hilfe
* Hinweise auf häufige Fehler
* Verständliche Begriffe
* Optional einblendbare Einführungshinweise

Beispiel
Nicht nur:
„Hero min-height konfigurieren“
Sondern:
„Höhe des Kopfbereichs: Hier legst du fest, wie viel Platz das große Bild am Anfang deiner Seite einnimmt. Eine größere Höhe wirkt emotionaler, eine kleinere Höhe lässt Besucher schneller zu den eigentlichen Inhalten gelangen.“
Technische Bezeichnungen sollen nur ergänzend angezeigt werden.
40. Dokumentation
Erstelle eine vollständige deutschsprachige Dokumentation.
Anwenderhandbuch
Für Personen ohne technische Vorkenntnisse.
Inhalte:

* Installation
* Ersteinrichtung
* Design auswählen
* Farben ändern
* Logo hochladen
* Startseite gestalten
* Seiten erstellen
* Navigation bearbeiten
* Bilder hochladen
* Galerien erstellen
* Slideshows erstellen
* Boxen hinzufügen
* Projekte veröffentlichen
* Veranstaltungen veröffentlichen
* Beiträge schreiben
* Vorstand bearbeiten
* Spendenseite erstellen
* Formulare konfigurieren
* Mobile Darstellung kontrollieren
* Häufige Probleme lösen

Administratorhandbuch

* Systemvoraussetzungen
* Installation und Updates
* Sicherheitskonfiguration
* Benutzerrollen
* Datenschutzkonfiguration
* Import und Export
* Backup-Empfehlungen
* Fehlerdiagnose
* Kompatibilität
* Migration
* Wiederherstellung

Entwicklerhandbuch

* Architektur
* Verzeichnisstruktur
* Datenmodell
* Design-Tokens
* Style Variations
* Eigene Blöcke
* Hooks und Filter
* REST-Schnittstellen
* Erweiterungspunkte
* Testverfahren
* Build-Prozess
* Release-Prozess
* Coding-Standards

Halte die Dokumentation während der Entwicklung aktuell.
41. Erweiterbarkeit und Zukunftssicherheit
Das Theme soll langfristig weiterentwickelt werden können.
Plane von Anfang an:

* Modulare Architektur
* Versionierte Einstellungen
* Abwärtskompatibilität
* Datenmigrationen bei Updates
* Dokumentierte Hooks und Filter
* Austauschbare Komponenten
* Erweiterbare Design-Presets
* Erweiterbare Block-Patterns
* Übersetzbarkeit
* Kompatibilität mit mehrsprachigen WordPress-Lösungen
* Unterstützung von RTL-Sprachen
* Erweiterbare Inhaltstypen
* Child-Theme-Kompatibilität
* Nachvollziehbare öffentliche Schnittstellen

Es muss möglich sein, später ein fünftes oder sechstes Design hinzuzufügen, ohne wesentliche Teile des Systems umzubauen.
Vermeide Hardcoding des ersten Vereins.
Alle Vereinsdaten, Farben, Texte, Logos und Kontaktinformationen müssen konfigurierbar sein.
42. Kompatibilität mit anderen Plugins
Berücksichtige insbesondere die Zusammenarbeit mit etablierten WordPress-Plugins für:

* Suchmaschinenoptimierung
* Caching
* Sicherheit
* Backups
* SMTP-E-Mail-Versand
* Mehrsprachigkeit
* Cookie-Einwilligung
* Spenden
* Mitgliederverwaltung
* Veranstaltungen
* WooCommerce, sofern technisch sinnvoll

Definiere klar, welche Integrationen ausdrücklich getestet und unterstützt werden und welche lediglich grundsätzlich möglich sind.
Vermeide unnötige Funktionsüberschneidungen.
Eine umfassende Shop-Funktionalität ist nicht Bestandteil der ersten Produktversion. Das Theme soll jedoch so entwickelt werden, dass eine spätere Erweiterung möglich ist.
43. Teststrategie und Qualitätssicherung
Erstelle eine umfassende Teststrategie.
Automatisierte Tests

* Unit-Tests für geeignete Funktionen
* Integrationstests
* End-to-End-Tests
* PHP Coding Standards
* JavaScript-Linting
* CSS-Linting
* Theme-Check
* Sicherheitsprüfungen
* Automatisierte Barrierefreiheitsprüfungen
* Visuelle Regressionstests

Manuelle Tests

* Aktuelle Versionen von Chrome, Firefox, Edge und Safari
* Android und iOS
* Desktop
* Tablet
* Smartphone
* Tastaturbedienung
* Screenreader-Stichproben
* Unterschiedliche Textlängen
* Unterschiedliche Bildformate
* Fehlende Bilder
* Fehlende Inhalte
* Lange Menüs
* Viele Projekte
* Viele Beiträge
* Designwechsel
* Import und Export
* Updates
* Deaktivierung des Begleitplugins
* Wechsel zu einem anderen WordPress-Theme

Tests mit unerfahrenen Anwendern
Erstelle konkrete Testszenarien:

1. Ein Vereinsmitglied richtet eine Webseite erstmals ein.
2. Ein Vereinsmitglied ändert das Logo.
3. Ein Vereinsmitglied verändert die Farben.
4. Ein Vereinsmitglied erstellt ein Förderprojekt.
5. Ein Vereinsmitglied erstellt eine Slideshow.
6. Ein Vereinsmitglied veröffentlicht einen Beitrag.
7. Ein Vereinsmitglied fügt eine neue Box hinzu.
8. Ein Vereinsmitglied verändert die Navigation.
9. Ein Vereinsmitglied erstellt eine Veranstaltung.
10. Ein Vereinsmitglied wechselt zwischen den vier Designs.
11. Ein Vereinsmitglied stellt versehentlich geänderte Inhalte wieder her.
12. Ein Vereinsmitglied bearbeitet die Webseite über ein Tablet.

Bewerte die Anzahl der notwendigen Schritte, Verständlichkeit, mögliche Fehlbedienungen und Qualität des Ergebnisses.
Automatisierte Tests ersetzen keine tatsächlichen Benutzertests.
44. Entwicklungsphasen
Unterteile die Umsetzung in nachvollziehbare Entwicklungsphasen.
Phase 1 – Planung und Analyse

* Referenzwebseite analysieren
* Architektur entwickeln
* Anforderungen konsolidieren
* Entwicklungsplan erstellen
* Prioritäten definieren
* Freigabe einholen

Phase 2 – Technisches Fundament

* Theme-Grundstruktur
* Begleitplugin-Grundstruktur
* Design-Tokens
* Build-System
* Coding-Standards
* Testumgebung
* Grundlegende Templates

Phase 3 – Design-System

* Komponentenbibliothek
* Vier Design-Presets
* Header
* Footer
* Typografie
* Farben
* Responsive Layouts

Phase 4 – Bedienoberfläche

* Administrationsbereich
* Cockpit
* Schnellstart
* Einrichtungsassistent
* Einsteiger- und Expertenmodus
* Integrierte Hilfe

Phase 5 – Seitenbaukasten

* Block-Patterns
* Seitenvorlagen
* Hero-Bereiche
* Boxensystem
* Slideshows
* Karussells
* Bildergalerien

Phase 6 – Funktionale Module

* Förderprojekte
* Veranstaltungen
* Team
* Partner
* Spenden
* Mitgliedschaft
* Kontakt und Formulare

Phase 7 – Demoinhalte und Migration

* Vier vollständige Design-Demos
* Referenzdesign verfeinern
* Migrationskonzept
* Import und Export

Phase 8 – Qualitätssicherung

* Funktionstests
* Security-Audit
* Barrierefreiheit
* Performance
* Responsive Darstellung
* Kompatibilität
* Fehlerbehebung

Phase 9 – Dokumentation und Veröffentlichung

* Anwenderhandbuch
* Administratorhandbuch
* Entwicklerhandbuch
* Installationspakete
* Versionsinformationen
* Release-Dokumentation

Jede Phase muss nachvollziehbare Abnahmekriterien enthalten.
Führe nach jeder Phase relevante Tests durch.
45. Versionsverwaltung und Veröffentlichung
Verwende Git für die gesamte Entwicklung.
Anforderungen

* Nachvollziehbare Commits
* Sinnvolle Commit-Nachrichten
* Semantische Versionierung
* Changelog
* Dokumentierte Releases
* Reproduzierbarer Build-Prozess
* Installierbare ZIP-Datei des Themes
* Separate installierbare ZIP-Datei des Begleitplugins
* Ausschluss unnötiger Entwicklungsdateien aus den Installationspaketen
* Keine Zugangsdaten oder Geheimnisse im Repository
* Dokumentation der Abhängigkeiten und Lizenzen

Das Lizenzmodell muss vor der Veröffentlichung festgelegt und auf WordPress- sowie Drittanbieter-Kompatibilität geprüft werden.
Bevorzuge eine GPL-kompatible Lizenzierung, sofern keine abweichenden rechtlichen oder geschäftlichen Anforderungen festgelegt werden.
Entwickle einen nachvollziehbaren Update-Prozess.
46. Verbindliche Qualitäts- und Abnahmekriterien
Das Projekt gilt nicht bereits dann als abgeschlossen, wenn sämtliche Funktionen grundsätzlich vorhanden sind.
Entscheidend ist die Qualität der vollständigen Umsetzung.
Funktionale Qualität

* Alle vier Designs funktionieren vollständig.
* Ein Designwechsel führt nicht zu Datenverlust.
* Alle vorgesehenen Templates funktionieren.
* Alle Komponenten sind mit allen vier Designs verwendbar.
* Alle wesentlichen Einstellungen besitzen eine verständliche Beschreibung.
* Inhalte bleiben bei einem Theme-Wechsel erhalten.
* Fehler werden verständlich kommuniziert.

Gestalterische Qualität

* Professioneller Gesamteindruck
* Konsistente Typografie
* Harmonische Farbgebung
* Sinnvolle Abstände
* Einheitliche Schaltflächen
* Hochwertige Bilddarstellung
* Konsistente Karten und Boxen
* Hervorragende mobile Darstellung
* Keine ungewollten Layoutbrüche

Benutzerfreundlichkeit
Ein unerfahrener Anwender soll ohne externe Anleitung:

* Eine Webseite einrichten können.
* Ein Design auswählen können.
* Eine Seite bearbeiten können.
* Eine Slideshow erstellen können.
* Eine Galerie erstellen können.
* Ein Förderprojekt veröffentlichen können.
* Einen Beitrag veröffentlichen können.
* Eine Veranstaltung erstellen können.
* Eine Informationsbox hinzufügen können.
* Das Erscheinungsbild verändern können.
* Eine versehentliche Änderung nachvollziehen und korrigieren können.

Technische Qualität

* Keine bekannten kritischen Sicherheitslücken
* Keine unnötigen PHP- oder JavaScript-Fehler
* Keine unkontrollierten externen Datenübertragungen
* Saubere und dokumentierte Architektur
* Keine unnötigen Abhängigkeiten
* Nachvollziehbare Updates
* Gute Performance
* Erfolgreiche automatisierte Tests
* Dokumentierte manuelle Tests

Qualität des Referenzdesigns
Das vierte Design muss anhand visueller Vergleiche mit der bestehenden Webseite geprüft werden.
Dokumentiere Unterschiede und deren Gründe.
47. Übergeordnete Entwicklungsgrundsätze
Beachte während der gesamten Entwicklung folgende Prioritäten:

1. Benutzerfreundlichkeit
2. Professionelle gestalterische Qualität
3. Sicherheit
4. Barrierefreiheit
5. Datenschutz
6. Stabilität
7. Performance
8. Wartbarkeit
9. Zukunftssicherheit
10. Funktionsumfang

Erstelle keine Funktionen ausschließlich deshalb, weil sie technisch möglich sind.
Jede Funktion muss einen nachvollziehbaren Nutzen für die Zielgruppe besitzen.
Komplexe Funktionen sollen modular und bei Bedarf deaktivierbar sein.
Die Benutzeroberfläche muss trotz des umfangreichen Funktionsangebots übersichtlich bleiben.
Wenn unterschiedliche technische Lösungswege möglich sind, bevorzuge diejenige Lösung, die langfristig wartbar ist, offene WordPress-Standards verwendet und die einfachste Bedienung ermöglicht.
Treffe keine schwerwiegenden Architekturentscheidungen ohne nachvollziehbare Dokumentation.
Verwende keine provisorischen Implementierungen als dauerhafte Lösungen.
Kennzeichne offene Punkte und Einschränkungen transparent.
Abschließende Anweisung
Entwickle kein gewöhnliches WordPress-Theme mit einigen zusätzlichen Gestaltungsmöglichkeiten.
Entwickle ein ausgereiftes Premium-Produkt, mit dem auch technisch unerfahrene Personen selbstständig eine professionelle, moderne, individuelle und langfristig pflegbare Vereinswebseite erstellen können.
Die vier Design-Presets müssen sowohl gestalterisch als auch technisch vollständig ausgearbeitet sein.
Insbesondere das vierte Design muss eine möglichst originalgetreue Nachbildung der bestehenden Webseite von „Wir mittendrin e. V.“ ermöglichen, ohne auf moderne Funktionen, Sicherheit, Barrierefreiheit oder Zukunftssicherheit verzichten zu müssen.
Beginne jetzt mit der Analyse und der Erstellung eines ausführlichen Entwicklungsplans.
Implementiere noch keinen Programmcode, bevor der Entwicklungsplan zur Prüfung vorgelegt und freigegeben wurde.