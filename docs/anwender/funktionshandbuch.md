# Funktionshandbuch

**Wir-mittendrin – alle Bereiche und Einstellungen zum Nachschlagen**

| | |
|---|---|
| Für wen | alle, die wissen möchten, was eine Einstellung bewirkt – auch ohne WordPress-Erfahrung |
| Stand | Version 0.10.3, Dezember 2026 |
| Dazu gibt es | die **Bedienungsanleitung** mit Schritt-für-Schritt-Anleitungen |

**So liest du dieses Handbuch:** Die Kapitel folgen dem Aufbau der Verwaltung. Zu jedem Bildschirm gibt es eine Tabelle mit allen Einstellungen.

- **E** in der letzten Spalte heißt: Die Einstellung erscheint nur im **Expertenmodus** (Kapitel 6).
- **„Wie im Design“** oder **„Standard des Designs“** heißt: Das gewählte Design entscheidet. Die Vorgaben unterscheiden sich je Design.
- Was du anklickst, steht **fett** – genau so, wie es auf dem Bildschirm steht.

> Die Bildschirmfotos zeigen eine Testinstallation mit dem erfundenen Beispielverein „Miteinander im Haus Beispielhof e. V.“ im Design „Tradition“.

## Inhalt

1. [Aufbau der Verwaltung](#1-aufbau-der-verwaltung)
2. [Übersicht](#2-übersicht)
3. [Inhalte pflegen](#3-inhalte-pflegen)
4. [Webseite gestalten](#4-webseite-gestalten)
5. [Webseite verwalten](#5-webseite-verwalten)
6. [Hilfe, Suche, Einsteiger- und Expertenmodus](#6-hilfe-suche-einsteiger--und-expertenmodus)
7. [Einrichtungsassistent und Schnellstart](#7-einrichtungsassistent-und-schnellstart)
8. [Hilfen im Editor](#8-hilfen-im-editor)
9. [Blöcke und Vorlagen](#9-blöcke-und-vorlagen)
10. [Projekte, Veranstaltungen, Team, Partner und Formulare](#10-projekte-veranstaltungen-team-partner-und-formulare)
11. [Funktionen für Besucher](#11-funktionen-für-besucher)
12. [Rollen und Rechte](#12-rollen-und-rechte)
13. [Sicherungen, Versionen und Demo-Webseiten](#13-sicherungen-versionen-und-demo-webseiten)
14. [Stichwortverzeichnis](#14-stichwortverzeichnis)

---

## 1. Aufbau der Verwaltung

### 1.1 Das WordPress-Menü

Nach der Anmeldung siehst du links das Menü von WordPress. Wir-mittendrin fügt diese Einträge hinzu:

| Menüpunkt | Inhalt |
|---|---|
| **Wir-mittendrin** | die Verwaltung von Wir-mittendrin mit **Übersicht**, **Inhalte pflegen**, **Webseite gestalten**, **Webseite verwalten** und **Hilfe** |
| **Projekte** | Förderprojekte (Kapitel 10.1) |
| **Veranstaltungen** | Termine (Kapitel 10.2) |
| **Team** | Vorstand, Team und Ansprechpersonen (Kapitel 10.3) |
| **Partner** | Partner und Sponsoren (Kapitel 10.4) |
| **Formulare** | Kontakt- und Anfrageformulare (Kapitel 10.5) |

Die übrigen Einträge gehören zu WordPress selbst: **Beiträge**, **Medien** (die Mediathek), **Seiten**, **Kommentare**, **Design**, **Plugins**, **Benutzer**, **Werkzeuge** und **Einstellungen**.

Menüpunkte von ausgeschalteten Modulen sind ausgeblendet (Kapitel 5.2).

![Das WordPress-Menü mit dem Eintrag „Wir-mittendrin“](bilder/a05-dashboard-menue.png)

### 1.2 Die Kopfleiste von Wir-mittendrin

![Bildschirmfoto: Die Kopfleiste in der Verwaltung](bilder/b02-kopfleiste.png)

| Element | Funktion |
|---|---|
| Logo und Vereinsname | führt zur Übersicht |
| **Design … veröffentlicht / Entwurf** | zeigt das aktive Design und ob es unveröffentlichte Änderungen gibt |
| Suchfeld **Einstellungen durchsuchen** | findet Einstellungen, Bildschirme und Hilfetexte, z. B. „Logo größer“ |
| **Einsteiger / Experte** | schaltet den Bedienmodus um (Kapitel 6). Ist der Modus für die Rolle fest vorgegeben, steht hier ein Hinweis. |
| **Zur Webseite** | öffnet die Webseite in einem neuen Tab |

### 1.3 Linke Leiste von Wir-mittendrin

Links neben dem Inhalt stehen **Übersicht**, **Inhalte pflegen**, **Webseite gestalten** (mit allen Unterseiten), **Webseite verwalten** (mit allen Unterseiten) und **Hilfe**. Bereiche, für die eine Person keine Rechte hat, erscheinen nicht (Kapitel 12).

### 1.4 Schutz vor Datenverlust

- **Ungespeicherte Änderungen:** Verlässt du einen Bildschirm mit ungespeicherten Änderungen, fragt Wir-mittendrin nach.
- **Gleichzeitiges Arbeiten:** Haben zwei Personen gleichzeitig denselben Bereich geändert, speichert Wir-mittendrin deine Änderung zunächst nicht. So wird nichts überschrieben. Du siehst beide Fassungen und entscheidest, welche gilt.
- **Rückfragen:** Vor dem Zurücksetzen, Wiederherstellen, Importieren und Löschen fragt Wir-mittendrin nach, ebenso vor **Veröffentlichen** in der Kopfleiste (alle Änderungen). Erst die Bestätigung ändert etwas. **Veröffentlichen** unten auf einer Einstellungsseite wirkt sofort für diese Seite.
- **Sicherungen:** Vor jedem Zurücksetzen, Wiederherstellen und Import wird der bisherige Stand automatisch gesichert (Kapitel 13).

### 1.5 Entwurf, Vorschau, Veröffentlichen

Wir-mittendrin speichert alle Einstellungen unter **Webseite gestalten** und **Webseite verwalten** zuerst als **Entwurf**. Auf den Einstellungsseiten stehen unten:

| Schaltfläche | Funktion |
|---|---|
| Hinweis „Du siehst einen unveröffentlichten Entwurf (… Änderung)“ | erscheint, solange es einen Entwurf gibt, mit **Vorschau anzeigen**, **Veröffentlichen** und **Verwerfen** |
| **Vorschau** | zeigt die echte Webseite mit dem Entwurf – nur dir |
| **Veröffentlichen** (unten auf der Seite) | macht die Änderungen dieser Seite für alle sichtbar; danach erscheint „Veröffentlicht. Die Änderungen sind jetzt auf deiner Webseite sichtbar.“ |
| **Veröffentlichen** (oben in der Kopfleiste) | macht **alle** offenen Änderungen aus allen Bereichen sichtbar, auch die anderer Personen – nach der Rückfrage „Alle Änderungen veröffentlichen?“ mit Liste |
| **Änderungen verwerfen** | verwirft den Entwurf; der veröffentlichte Stand bleibt |
| **Zurück zu … / … zurücksetzen** | verwirft den Entwurf bzw. stellt die Vorgaben des Designs wieder her |

Ausnahmen ohne diesen Entwurf: das **Menü** (sofort sichtbar nach **Menü speichern**, danach **Rückgängig** möglich) sowie Seiten, Beiträge und andere Inhalte. Sie haben in WordPress ihren eigenen Ablauf: Solange sie Entwurf sind, gibt es **Entwurf speichern** und **Veröffentlichen**. Sind sie veröffentlicht, heißt der Knopf **Speichern** – und jede Speicherung ist sofort sichtbar. Frühere Fassungen gibt es unter **Revisionen**.

Der Bereich **Sichtbar auf:** mit **Zeigen** zeigt, wo eine Einstellung auf der Webseite wirkt.

---

## 2. Übersicht

**Ort:** **Wir-mittendrin › Übersicht** – die Startseite der Verwaltung.

![Bildschirmfoto: Die Übersicht in der Verwaltung](bilder/b01-uebersicht.png)

| Bereich | Inhalt |
|---|---|
| Begrüßung | „Hallo, …! Was möchtest du heute tun?“ |
| Kacheln | **Inhalte pflegen**, **Webseite gestalten**, **Webseite verwalten** |
| **Schnell erledigt** | **Schnellstart**, **Neuer Beitrag**, **Neue Seite**, **Bilder hochladen**, **Startseite bearbeiten**, **Design ändern** |
| **Einrichtung** | Fortschritt der Ersteinrichtung („0 von 4 Schritten erledigt“) mit **Einrichtung starten**; verschwindet nach der Einrichtung |
| **Fehlt noch** | Hinweise, was der Webseite fehlt, mit Link zur Lösung. Beispiele: Impressum, Datenschutzerklärung, Logo, Kontaktangaben, PHP-Version, E-Mail-Versand (SMTP), Bedienungshilfen für Besucher. Erledigte Punkte stehen unter **Erledigt**. Ein ! markiert Wichtiges, ein i einen Hinweis. |
| **Aktives Design** | Vorschaubild des aktiven Designs, **Design ändern** |
| **Zuletzt bearbeitet** | zuletzt geänderte Seiten, Beiträge und Bilder mit Status |
| **Aktuelle Projekte** | laufende Projekte; **Projekt hinzufügen**, **Alle Projekte** |
| **Nächste Termine** | kommende Veranstaltungen; **Veranstaltung anlegen**, **Alle Veranstaltungen** |
| **Gespeicherte Nachrichten** | Anzahl neuer und gespeicherter Formularnachrichten; **Nachrichten öffnen** |
| **Entwürfe** | unveröffentlichte Seiten und Beiträge |

Jeder Bereich lässt sich mit **×** ausblenden („Bereich … ausblenden“). Ganz unten holt **Ausgeblendete Hinweise und Bereiche wieder zeigen** sie zurück. Bereiche zu ausgeschalteten Modulen erscheinen nicht.

---

## 3. Inhalte pflegen

**Ort:** **Wir-mittendrin › Inhalte pflegen**

| Kachel | Führt zu |
|---|---|
| **Seiten** (mit Anzahl) | der Liste aller Seiten (WordPress **Seiten**) |
| **Beiträge** (mit Anzahl) | der Liste aller Beiträge (WordPress **Beiträge**) |
| **Bilder und Dokumente** (mit Anzahl) | der Mediathek (WordPress **Medien**) |

![Bildschirmfoto: Inhalte pflegen in der Verwaltung](bilder/d01-inhalte-pflegen.png)

---

## 4. Webseite gestalten

**Ort:** **Wir-mittendrin › Webseite gestalten**. Alle Einstellungen hier werden zuerst als Entwurf gespeichert (1.5). Jedes Design merkt sich seine eigenen Einstellungen.

![Bildschirmfoto: Webseite gestalten in der Verwaltung](bilder/g08-gestalten.png)

### 4.1 Designs

![Bildschirmfoto: Designs in der Verwaltung](bilder/c01-designs.png)

| Element | Funktion |
|---|---|
| Designkarte | Name, Beschreibung, „Geeignet für“, Kennzeichnung **Aktiv** oder **Empfohlen** |
| **Vorschau** | zeigt die eigene Webseite im Design, wahlweise als Computer, Tablet oder Smartphone (**Gerät**). Die Vorschau verändert nichts. |
| **Verwenden** / **Dieses Design verwenden** | öffnet die Rückfrage „Zu … wechseln?“ mit **Bleibt gleich** und **Ändert sich**; **Design wechseln** führt den Wechsel aus |
| **Rückgängig** | direkt nach einem Wechsel: zurück zum vorigen Design |
| **Einstellungen von „…“** | zusätzliche Optionen des aktiven Designs (je nach Design, teils nur im Expertenmodus) |
| **Farben und Schriften anpassen** | führt zu 4.2 |
| **Design zurücksetzen** | setzt Farb-, Schrift- und Kopfbereich-Anpassungen dieses Designs auf den Standard. Inhalte, Menüs und Bilder bleiben. Vorher entsteht automatisch eine Sicherung. |

**Die vier Designs:**

| Design | Charakter | Geeignet für |
|---|---|---|
| **Gemeinschaft** | warm, menschlich, einladend: Cremeflächen, dunkelblaue Überschriften, orange Akzente | Vereine mit vielen Ehrenamtlichen, soziale Initiativen, Nachbarschaftsprojekte, Sportvereine |
| **Klarheit** | ruhig, sehr gut lesbar: Weißraum, klare Linien, kräftiges Blau, gelber Fokus | Vereine mit viel Information, Selbsthilfe und Beratung, ältere oder sehbeeinträchtigte Menschen |
| **Lebensfreude** | emotional, bildstark: große Fotos, ausdrucksstarke Überschriften, Korallakzente | Kultur- und Karnevalsvereine, Jugendarbeit, Vereine mit vielen Fotos |
| **Tradition – Wir mittendrin** | das vertraute Bild der bisherigen Webseite: Orange, Pfirsich-Wellen, weiche Formen | Wir mittendrin e. V. und Vereine, die dieses Erscheinungsbild behalten möchten |

**Beim Wechsel bleibt gleich:** Texte, Bilder, Seiten, Menüs. **Es ändern sich:** Farben, Schriften, Formen, Kopf- und Fußbereich. Anpassungen werden pro Design gespeichert und kommen bei einem späteren Wechsel zurück.

### 4.2 Farben und Schriften

![Farben und Schriften](bilder/c03-farben.png)

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Farbset** | eine aufeinander abgestimmte Farbgruppe: **Originalfarben** (Standard), **Kühler** (Hellblau statt Creme), **Natur** (Salbei und Waldgrün), **Kontrastreich** (Weiß, Schwarzblau, Orange). Das Design **Tradition** behält im Einsteigermodus seine Originalfarben. | |
| **Markenfarbe**, **Zweitfarbe**, **Akzentfarbe** | die Hauptfarben des Designs | E |
| **Hintergrund**, **Hintergrund hervorgehobener Flächen** | Grundfläche und farbige Abschnitte | E |
| **Text**, **Überschriften**, **Links** | Schrift- und Linkfarben | E |
| **Buttons**, **Text auf Buttons** | Farben der Schaltflächen | E |
| **Fußbereich Hintergrund**, **Fußbereich Text** | Farben des Fußbereichs | E |
| **Schriftpaar** | Schriften für Überschriften und Text, z. B. **Freundlich**, **Besonders klar** (Atkinson Hyperlegible Next), **Ausdrucksstark**, **Klassisch** | |
| **Vorschau mit deinen Inhalten** | Vorschau mit echten Inhalten | |
| **Zurück zu den Farben und Schriften des Designs** | verwirft Farb- und Schriftanpassungen | |
| **Gestaltungsversionen** | Liste früherer veröffentlichter Stände mit **Wiederherstellen** (Kapitel 13) | |

Bei jeder Farbe prüft Wir-mittendrin den **Kontrast** zur Hintergrundfarbe und zeigt z. B. „Gut lesbar auf Hintergrund · Kontrast 9,10 : 1“.

### 4.3 Kopfbereich

![Bildschirmfoto: Kopfbereich in der Verwaltung](bilder/c04-kopfbereich-logo.png)

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Logo**: **Bild wählen** / **Bild ersetzen**, **Entfernen** | Logo für alle Designs; erscheint oben, im Fußbereich und als Symbol im Browser-Tab | |
| **Logo-Größe** | **Standard** (Design), **Klein**, **Mittel**, **Groß** | |
| **Weitere Logos: kompakt und für dunkle Hintergründe** | kompaktes Logo (z. B. nur Bildzeichen) und eine helle Fassung für dunkle Flächen | E |
| **Aufbau des Kopfbereichs** | **Logo links, Menü rechts**; **Logo mittig, Menü darunter**; **Menü links, Logo mittig, Button rechts**; **Zweizeilig mit Infoleiste**; im Expertenmodus zusätzlich **Kompakt**, **Transparent über dem Banner**, **Klassisch (transparent, beim Scrollen weiß)** | teils E |
| **Hervorgehobener Button** › **Beschriftung**, **Führt zu** | auffällige Schaltfläche oben rechts, z. B. „Jetzt spenden“ → `/spenden/`. Ohne Ziel kein Button. Auf dem Smartphone steht er im Menü. | |
| **Beim Scrollen oben bleiben** | **Wie im Aufbau**, **An**, **Aus** | |
| **Logogröße im mitlaufenden Kopfbereich** | **Wie im Design**, **Klein (40 px)**, **Mittel (48 px)**, **Groß (56 px)** | E |
| **Abstand oben und unten im mitlaufenden Kopfbereich** | **Wie im Design**, **Eng (8 px)**, **Normal (12 px)**, **Weit (16 px)** | E |
| **Schatten unter dem mitlaufenden Kopfbereich** | **Wie im Design**, **An**, **Aus** | E |
| **Linie unter dem mitlaufenden Kopfbereich** | **Wie im Design**, **An**, **Aus** | E |
| **Vereinsnamen neben dem Logo zeigen** | sinnvoll, wenn der Name nicht im Logo steht | |
| **Untertitel unter dem Namen zeigen** | Untertitel aus WordPress **Einstellungen › Allgemein** | E |
| **Infoleiste über dem Kopfbereich** | schmale Leiste mit Telefon, E-Mail und Social Media aus den Vereinsdaten | |
| **Suche im Kopfbereich** | Suchfeld neben dem Menü | |
| **Brotkrumen-Navigation unter dem Kopfbereich** | zeigt, wo eine Seite liegt, z. B. „Startseite › Projekte › Schulgarten“ | E |
| **Menü auf Smartphones** | **Vollflächig (Standard)** oder **Fährt seitlich herein** | |
| **Untermenüs auf Smartphones zuklappen** | Untermenüs öffnen sich mit einer Pfeil-Schaltfläche; aus: alle Einträge untereinander | E |
| **Vorschau auf** | **Computer**, **Tablet**, **Smartphone** | |
| **Kopf- und Fußbereich auf den Standard des Designs zurücksetzen** | verwirft Anpassungen von Kopf- und Fußbereich | |

**Kompakter Kopfbereich beim Scrollen:** Bleibt der Kopfbereich oben, wird er beim Scrollen niedriger – nur so hoch, wie Logo und Menü es brauchen.

### 4.4 Fußbereich

![Bildschirmfoto: Fußbereich in der Verwaltung](bilder/c06-fussbereich.png)

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Aufbau des Fußbereichs** | **Vier Spalten** (empfohlen), **Eine Spalte**, **Zwei Spalten**, **Drei Spalten**, **Kompakt**, **Umfangreich**, **Klassisch mit Welle** | |
| **Link „Nach oben“** | Link zurück zum Seitenanfang | |
| **Reihenfolge der Spalten im Fußbereich** | Spalten mit **Nach oben** / **Nach unten** umsortieren; gilt auch für die Reihenfolge auf Smartphones | E |
| **Logo im Fußbereich** | **Wie im Aufbau**, **Zeigen**, **Ausblenden** | E |
| **Kurzbeschreibung**, **Adresse**, **Telefon und E-Mail** | Angaben aus den Vereinsdaten | E |
| **Öffnungszeiten** | aus den Vereinsdaten | |
| **Navigation** | das Menü im Fußbereich | E |
| **Social-Media-Links** | aus den Vereinsdaten | |
| **Bankverbindung** | aus den Vereinsdaten | E |
| **Spendeninformationen mit Schaltfläche** | Text und Schaltfläche, optional mit Bankverbindung | |
| **Newsletter-Link** | Link zur Anmeldeseite eines Newsletters | E |
| **Partnerlogos** | Logos der angelegten Partner | E |
| **Rechtliche Links** | Impressum und Datenschutzerklärung. Nur ausblenden, wenn beide im Fußbereich-Menü stehen. | E |
| **Copyright-Hinweis** | Zeile mit © und dem Vereinsnamen | E |

### 4.5 Navigation

![Bildschirmfoto: Navigation in der Verwaltung](bilder/c07-navigation.png)

| Element | Funktion | E |
|---|---|---|
| **Hauptmenü** | Liste der Menüpunkte. Am Anfang zeigt das Menü automatisch alle veröffentlichten Seiten. | |
| **Menüpunkte selbst festlegen** | wechselt vom automatischen zu einem eigenen Menü | |
| Pfeile | **… nach oben verschieben** / **… nach unten verschieben** | |
| **Ins Untermenü** / **Hauptpunkt** | macht einen Punkt zum Unterpunkt des Punkts darüber bzw. wieder zum Hauptpunkt | |
| **… entfernen** | nimmt den Punkt aus dem Menü; die Seite selbst bleibt | |
| **Seite hinzufügen** › **Seite wählen …** › **Hinzufügen** | fügt eine Seite hinzu | |
| **Linktext**, **Adresse (URL)**, **Link hinzufügen** | fügt einen Link zu einer beliebigen Adresse hinzu | E |
| **Menü speichern** | speichert; das Menü ist **sofort** sichtbar. Danach **Rückgängig** möglich. | |
| **Vollständigen Menü-Editor öffnen** / **Im Website-Editor öffnen** | öffnet den Menü-Editor von WordPress, z. B. für Menüs mit besonderen Elementen | |

Empfehlung: höchstens sechs Hauptpunkte; Unterseiten als Untermenü. Impressum und Datenschutzerklärung stehen im Fußbereich.

### 4.6 Boxen und Abschnitte

![Boxen und Abschnitte](bilder/c09-boxen.png)

| Einstellung | Was sie bewirkt |
|---|---|
| **Darstellung** | Aussehen aller Karten und Kästen: **Standard** (Design), **Farbige Fläche**, **Mit Rahmen**, **Mit Schatten**, **Schlicht** |
| **Ecken** | **Standard**, **Eckig**, **Leicht abgerundet**, **Rund** |
| **Innenabstand** | **Standard**, **Kompakt**, **Normal**, **Großzügig** |
| **In der Vorschau zeigen** | Vorschau der Einstellungen |
| **Abschnitte mit eigener Gestaltung** | Liste der Karten, die im Editor individuell gestaltet wurden („Alles einheitlich“, wenn keine) |

Die Einstellung ist **global**: Sie gilt für alle Boxen. Einzelne Boxen können im Editor abweichen (Kapitel 8.5).

### 4.7 Schrift und Layout

| Einstellung | Auswahl | E |
|---|---|---|
| **Schriftgröße insgesamt** | **Wie im Design**, **Etwas kleiner**, **Größer**, **Deutlich größer** | |
| **Stärke der Überschriften** | **Normal**, **Halbfett**, **Fett**, **Extrafett**, **Wie im Design** | E |
| **Zeilenabstand der Texte** | **Wie im Design**, **Eng**, **Normal**, **Luftig** | E |
| **Buchstabenabstand der Überschriften** | **Wie im Design**, **Eng**, **Normal**, **Weit** | E |
| **Mitwachsende Schriftgrößen** | Überschriften passen sich stufenlos der Bildschirmbreite an | E |
| **Breite der Textbereiche** | **Wie im Design**, **Schmal (gut lesbar)**, **Normal**, **Weit** | E |
| **Größte Seitenbreite** | **Wie im Design**, **Normal**, **Weit**, **Sehr breit** | E |
| **Abstand zwischen Abschnitten** | **Wie im Design**, **Kompakt**, **Normal**, **Großzügig** | E |
| **Stil der Buttons** | **Wie im Design**, **Abgerundet (Pille)**, **Eckig**, **Nur Umriss** | E |
| **Stil der Bilder** | **Wie im Design**, **Abgerundete Ecken**, **Eckig**, **Mit Schatten**; gilt für Bilder im Inhalt | E |

### 4.8 Beiträge

| Einstellung | Was sie bewirkt |
|---|---|
| **Darstellung der Beitragsübersicht** | **Karten (Standard)**, **Liste mit Bild neben dem Text**, **Magazin: neuester Beitrag groß**; gilt für Neuigkeiten-Seite, Kategorien, Schlagwörter, Archiv und Suchergebnisse |
| **Kategorien als Filter über den Beiträgen zeigen** | Reihe von Links zu den Kategorien |
| **Autorin oder Autor eines Beitrags zeigen** | Name neben dem Datum |
| **Ähnliche Beiträge unter einem Beitrag zeigen** | bis zu drei Beiträge aus derselben Kategorie |
| **Neueste Beiträge unter einem Beitrag zeigen** | die drei neuesten Beiträge |
| **Beitragsübersicht öffnen** | öffnet die Übersicht auf der Webseite |

### 4.9 Bewegung und Slider

| Einstellung | Was sie bewirkt |
|---|---|
| **Animationen erlauben** | aus: alle Inhalte ohne jede Bewegung |
| **Animationen auch auf Smartphones** | standardmäßig aus (schont den Akku, wirkt ruhiger) |
| **Sichtbare Slides auf großen Bildschirmen / auf Tablets / auf Smartphones** | wie viele Folien nebeneinander zu sehen sind |
| **Abstand zwischen den Slides** | **Keiner**, **Klein**, **Mittel**, **Groß** |
| **Seitenverhältnis der Bilder** | **Eckig**, **Original**, **16:9**, **3:2**, **4:3**, **Hochformat 3:4** |
| **Höhe** | **Automatisch**, **Niedrig**, **Mittel**, **Hoch** (Anteil der Bildschirmhöhe) |
| **Automatisch abspielen** | standardmäßig aus; wenn an, können Besucher jederzeit anhalten |
| **Millisekunden pro Slide** | Anzeigedauer einer Folie (1000 ms = 1 Sekunde) |
| **Übergang** | **Seitlich schieben** oder **Überblenden** |
| **Dauer des Übergangs (ms)** | Dauer des Wechsels; bei reduzierter Bewegung keine Animation |
| **Nach der letzten Slide von vorn beginnen** | Endlosschleife |
| **Schaltflächen „Zurück“ und „Weiter“** | empfohlen, damit alle den Slider bedienen können |
| **Positionspunkte** | Punkte unter dem Slider zeigen die Position |

Jeder Slider kann im Editor einzeln abweichen.

### 4.10 Mobile Darstellung

Fasst die Einstellungen zusammen, die Smartphones und Tablets betreffen: **Suche im Kopfbereich**, **Infoleiste über dem Kopfbereich**, **Schriftgröße insgesamt**, **Animationen auch auf Smartphones**, **Sichtbare Slides auf Smartphones**, **Sichtbare Slides auf Tablets**. Es sind dieselben Einstellungen wie auf den anderen Bildschirmen – eine Änderung hier wirkt auch dort. **Vorschau öffnen** zeigt die Webseite.

![Bildschirmfoto: Mobile Darstellung in der Verwaltung](bilder/c11-mobil.png)

### 4.11 Barrierefreiheit

Einstellungen für alle Besucher (im Unterschied zur Werkzeugleiste, mit der Besucher die Seite für sich anpassen):

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Schriftgröße insgesamt** | wie 4.7 | |
| **Zeilenabstand der Texte** | wie 4.7 | E |
| **Links in Texten immer unterstreichen** | empfohlen: Links sind auch ohne Farbe erkennbar | |
| **Animationen erlauben** | wie 4.9 | |

### 4.12 Barrierefreiheits-Werkzeugleiste

![Bildschirmfoto: Barrierefreiheits-Werkzeugleiste in der Verwaltung](bilder/c12-werkzeugleiste.png)

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Leiste auf der Webseite zeigen** | schaltet die Leiste ein. Standard: **aus** | |
| **Darstellung auf Computer und Tablet** | **Leiste über der Navigation** (empfohlen), **In der Navigation** (Schaltfläche „Bedienungshilfen“ neben dem Menü), **Seitlich aufklappbar** (Lasche am Rand), **Symbol mit Menü** (Schaltfläche unten in der Ecke) | |
| **Darstellung auf Smartphones** | **Eintrag im mobilen Menü (empfohlen)** oder **Schaltfläche „Hilfen“ am Bildschirmrand** | |
| **Seite für Lasche und Schaltfläche** | **Rechts**, **Links** | E |
| **Ort der Schaltfläche auf Smartphones** | **Unten rechts**, **Unten links** | E |
| **Beim Scrollen** | **Scrollt mit der Seite weg** oder **Bleibt oben sichtbar** | E |
| **Beschriftung** | **Symbol und Text** oder **Nur Text** | E |
| **Schriftgröße** | Besucher vergrößern Texte in Stufen bis 200 % | |
| **Hoher Kontrast** | hell, dunkel; Fotos und Logos bleiben unverändert | |
| **„Gelb auf Schwarz“ anbieten** | zusätzlicher Kontrastmodus | E |
| **Mehr Abstand** | mehr Zeilen-, Buchstaben- und Wortabstand | |
| **Links hervorheben** | Links hervorheben oder unterstreichen | |
| **Bewegung aus** | schaltet Animationen und automatische Slideshows aus | |
| **Leselinie** | waagerechtes Band folgt Maus und Tastaturfokus | |
| **Vorlesen** | liest den Hauptinhalt mit den Stimmen des Geräts vor | |
| **Online-Stimmen nach Rückfrage erlauben** | erlaubt Stimmen, die Text an einen Anbieter senden – nur nach ausdrücklicher Rückfrage bei den Besuchern. Standard: aus | E |
| **Einfache und Leichte Sprache** | zeigt Links zu Fassungen einer Seite, wenn es sie gibt | |
| **Allgemeine Informationen in Einfacher Sprache / in Leichter Sprache** | allgemeine Seite für Seiten ohne eigene Fassung | |
| **Besuchern anbieten, ihre Wahl zu merken** | „Einstellungen auf diesem Gerät merken“ – nur im Browser der Besucher, ohne Cookies | |
| **Hintergrundfarbe der Leiste**, **Textfarbe der Leiste**, **Farbe der Symbole** | Farben der Leiste mit Kontrastprüfung; leer: Farbe des Designs | E |
| **Größe der Bedienelemente** | **Klein (36 px)**, **Mittel (44 px, Standard)**, **Groß (52 px)** | E |
| **Abstände in der Leiste** | **Kompakt**, **Normal**, **Weit** | E |
| **Vorschau auf** | **Computer**, **Tablet**, **Smartphone** – die Leiste ist dort auch sichtbar, solange sie noch aus ist | |

> Die Bedienungshilfen ersetzen keine barrierefreie Gestaltung und sind kein Nachweis, dass die Webseite die WCAG erfüllt.

### 4.13 Startseite

**Startseite im Seitenaufbau bearbeiten** öffnet die Startseite im Editor mit dem **Seitenaufbau** (Kapitel 8.2). **Neue Startseite als Entwurf anlegen** beginnt eine neue Startseite; sie ersetzt die bisherige erst, wenn du sie veröffentlichst. Gibt es noch keine eigene Startseite (die Webseite zeigt dann die neuesten Beiträge), heißt die Schaltfläche **Startseite anlegen**.

![Bildschirmfoto: Startseite in der Verwaltung](bilder/c08-startseite.png)

### 4.14 Seitenlayouts

Zeigt alle fertigen Abschnitte und Startseiten nach Kategorien, mit Beschreibung „wofür“. **Seite damit anlegen** legt eine neue Seite mit dieser Vorlage an. Dieselben Vorlagen findest du im Editor unter **Abschnitt hinzufügen** (Kapitel 8.1 und 9.2).

![Bildschirmfoto: Seitenlayouts in der Verwaltung](bilder/c10-seitenlayouts.png)

---

## 5. Webseite verwalten

**Ort:** **Wir-mittendrin › Webseite verwalten**. Nur für Administratoren.

![Bildschirmfoto: Webseite verwalten in der Verwaltung](bilder/g07-verwalten.png)

### 5.1 Vereinsdaten

![Bildschirmfoto: Vereinsdaten in der Verwaltung](bilder/g01-vereinsdaten.png)

| Einstellung | Wo es erscheint |
|---|---|
| **Name des Vereins** | Kopfbereich (ohne Logo), Fußbereich, Suchergebnisse |
| **Kurzbeschreibung** | Fußbereich, Suchmaschinen |
| **Straße und Hausnummer**, **Postleitzahl**, **Ort** | Fußbereich, Kontaktseite, Kontakt-Abschnitte |
| **E-Mail-Adresse** | öffentliche Kontaktadresse; besser eine allgemeine als eine persönliche |
| **Telefonnummer** | Infoleiste, Fußbereich, Kontakt-Abschnitte |
| **Öffnungszeiten** | eine Zeile pro Eintrag, z. B. „Di und Do 15 bis 18 Uhr“ |
| **Facebook-Seite**, **Instagram-Profil**, **YouTube-Kanal**, **Mastodon-Profil** | vollständige Adresse (https://…); Links in Infoleiste und Fußbereich |
| **Kontoinhaber**, **Bank**, **IBAN**, **BIC** | Spendenbox, Bankverbindungs-Abschnitte, Fußbereich. Die IBAN wird auf Tippfehler geprüft; die BIC ist im Euro-Raum nicht nötig. |
| **Seite für das Impressum** | wird im Fußbereich verlinkt; automatisch: die veröffentlichte Seite `/impressum/` |

Abschnitte und Blöcke, die Vereinsdaten zeigen (Kontaktbox, Bankverbindung, Spendenbox), aktualisieren sich automatisch.

### 5.2 Module

![Bildschirmfoto: Module in der Verwaltung](bilder/g02-module.png)

| Modul | Funktion |
|---|---|
| **Förderprojekte** | Projekte mit Status, Bildern und optionalem Finanzierungsstand |
| **Veranstaltungen** | Termine mit Kalender, Liste und Kalender-Download (ICS) |
| **Team und Vorstand** | Vorstand, Team, Ansprechpersonen; Kontaktdaten nur mit Freigabe |
| **Partner und Sponsoren** | Logos und Beschreibungen |
| **Spenden** | Spendenbox mit Bankverbindung, Kopierknopf für die IBAN und Überweisungs-QR-Code |
| **Mitgliedschaft** | Mitgliedschaftsanfrage und Beitrittsantrag als Formulare (braucht **Formulare**) |
| **Formulare** | Kontakt- und Anfrageformulare mit Spamschutz ohne externe Dienste |
| **Downloads** | Downloadlisten mit Dateityp, Größe und Datum |

Ein ausgeschaltetes Modul wird ausgeblendet; **seine Inhalte werden nie gelöscht**. Alle Module sind am Anfang eingeschaltet.

**Beispielinhalte:** **Beispielinhalte anlegen** legt 3 Projekte, 4 Veranstaltungen (eine wöchentlich), 6 Personen, 6 Partner und ein Kontaktformular an. Sie sind gekennzeichnet und lassen sich wieder entfernen; geänderte Einträge bleiben erhalten.

### 5.3 Formulare

![Bildschirmfoto: Formulare in der Verwaltung](bilder/e08-formulare-verwalten.png)

| Einstellung | Was sie bewirkt | E |
|---|---|---|
| **Standard-Empfänger** | Adresse für Formulare ohne eigenen Empfänger; leer: E-Mail des Vereins, sonst der Webseite | |
| **Gespeicherte Einsendungen aufbewahren (Tage)** | ältere Einsendungen werden täglich automatisch gelöscht; gilt nur für Formulare mit eingeschalteter Speicherung | |
| **Nachrichten je Besucher und Formular innerhalb von 10 Minuten** | Schutz vor Nachrichtenfluten | E |
| **Zusätzliche Spamprüfung im Browser** | **Aus**, **Niedrig**, **Mittel**, **Hoch** – eine kleine Rechenaufgabe im Browser, ohne externen Dienst | E |
| **Verschlüsselung gespeicherter Nachrichten** | Hinweise und Werkzeuge zum Schlüssel (Wiederherstellungsschlüssel, Schlüssel wechseln, wiederherstellen) | |
| **Gespeicherte Nachrichten** | Liste der gespeicherten Nachrichten zum Lesen und Löschen | |

### 5.4 Spenden

![Bildschirmfoto: Spenden in der Verwaltung](bilder/e09-spenden.png)

| Einstellung | Was sie bewirkt |
|---|---|
| **Verwendungszweck** | Vorschlag für die Überweisung; auf Projektseiten kommt der Projektname dazu |
| **PayPal-Link** | Adresse der PayPal-Spendenseite; leer: kein PayPal-Knopf |
| **Spendenplattformen** | eine Plattform je Zeile: „Name \| https://…“ |
| **Hinweis zu Spendenbescheinigungen** | z. B. ab welchem Betrag ihr eine Bescheinigung schickt |
| **Hinweis zur Gemeinnützigkeit** | z. B. wer euren Verein als gemeinnützig anerkannt hat – Wortlaut selbst prüfen, keine Rechtsberatung |
| **Seite zur Fördermitgliedschaft** | Link auf eine Seite zur Fördermitgliedschaft |

Die Bankverbindung kommt aus den Vereinsdaten. Auf der Webseite werden keine Zahlungsdaten verarbeitet.

### 5.5 Datenschutz

![Bildschirmfoto: Datenschutz in der Verwaltung](bilder/g05-datenschutz.png)

| Element | Funktion |
|---|---|
| **Eingebettete Videos, Karten und Beiträge** (zum Beispiel ein YouTube-Video auf einer Seite) | **Zwei Klicks (empfohlen)**: Besucher sehen zuerst einen Platzhalter und entscheiden selbst. **Cookie-Plugin entscheidet (falls installiert)**: ein Zusatzprogramm für Einwilligungen (Complianz, Real Cookie Banner, Borlabs) übernimmt. **Direkt laden (nicht empfohlen)**: Daten gehen ungefragt an den Dienst. |
| **Datenschutz-Checkliste** | was die Webseite lädt, versendet und speichert – mit **In Ordnung**, **Hinweis** oder **Bitte prüfen**; als Orientierung für die Datenschutzerklärung, keine Rechtsberatung |

### 5.6 Suchmaschinen

| Einstellung | Was sie bewirkt |
|---|---|
| **Grundangaben für Suchmaschinen** | ergänzt eine Beschreibung, ein Vorschaubild für soziale Medien und maschinenlesbare Angaben über den Verein (Name, Adresse, Logo). Schaltet sich automatisch ab, solange ein SEO-Plugin aktiv ist (ein Zusatzprogramm für Suchmaschinen, z. B. Yoast SEO, Rank Math). |

Die Beschreibung einer einzelnen Seite stellst du im Editor im Bereich **Suchmaschinen** ein (Kapitel 8.7).

### 5.7 Einstellungen (Bedienmodus je Rolle)

![Bildschirmfoto: Einstellungen in der Verwaltung](bilder/g06-einstellungen.png)

| Einstellung | Auswahl |
|---|---|
| **Bedienmodus für die Redaktion** | **Jede Person wählt selbst**, **Immer Einsteigermodus**, **Immer Expertenmodus** |
| **Bedienmodus für Autorinnen und Autoren** | wie oben |
| **Bedienmodus für Mitarbeitende** | wie oben |

Bei einem festen Modus ersetzt ein Hinweis den Schalter in der Kopfleiste. Ein Wechsel löscht nie Werte.

### 5.8 Werkzeuge

![Bildschirmfoto: Werkzeuge in der Verwaltung](bilder/g03-werkzeuge.png)

| Bereich | Funktion |
|---|---|
| **Design-Sicherungen** | automatische Sicherungen vor jedem Zurücksetzen oder Import eines Designs, mit **Wiederherstellen** |
| **Demo-Webseiten** | je Design ein Beispielverein mit **Importieren …** und **Entfernen …** (Kapitel 13.3) |
| Sicherungen je Bereich | **Kopfbereich, Fußbereich und Boxen**, **Vereinsdaten**, **Einstellungen**, **Animationen und Effekte**, **Barrierefreiheits-Werkzeugleiste**, **Slider**, **Module**, **Formulare**, **Spenden**, **Datenschutz**, **Suchmaschinen** – jeweils mit **Als Entwurf laden** |

### 5.9 Import und Export

![Import und Export](bilder/g04-import-export.png)

| Element | Funktion |
|---|---|
| **Exportieren** › Haken je Bereich › **Einstellungen exportieren** | speichert die gewählten Einstellungen als `.json`-Datei. Keine Seiten, Beiträge, Bilder oder Nachrichten. |
| **Design** › Auswahl › **Design exportieren** | Farben, Schriften, Kopf- und Fußbereich eines Designs mit Anpassungen |
| **Eigene Muster** › **Muster exportieren** | selbst gespeicherte Vorlagen |
| **Importieren** › **Export-Datei (.json)** | zeigt zuerst alle Änderungen. Je Bereich: **Übernehmen**, **Zusammenführen** (nur Werte, die hier noch nicht geändert wurden) oder **Überspringen**. Vor der Bestätigung ändert sich nichts; der bisherige Stand wird gesichert. |
| **Früheren Stand wiederherstellen** | macht den letzten Import rückgängig |

### 5.10 Datenschutz (WordPress)

Führt zur WordPress-Seite **Einstellungen › Datenschutz**, auf der du die Seite mit der Datenschutzerklärung festlegst. WordPress schlägt dort Textbausteine vor, auch für die Wir-mittendrin-Formulare.

---

## 6. Hilfe, Suche, Einsteiger- und Expertenmodus

### 6.1 Hilfe

**Ort:** **Wir-mittendrin › Hilfe**

![Bildschirmfoto: Hilfe in der Verwaltung](bilder/b04-hilfe.png)

- **Hilfe durchsuchen** – Suchfeld über alle Hilfeartikel
- Hilfeartikel: **Logo ändern**, **Design wechseln, ohne Inhalte zu verlieren**, **Farben sicher ändern**, **Menü ändern**, **Eine frühere Version wiederherstellen**, **Entwurf, Vorschau und Veröffentlichen** – jeweils mit **Direkt dorthin**
- **Einrichtungsassistent erneut starten**, **Schnellstart**
- Erklärung von Einsteiger- und Expertenmodus

### 6.2 Hilfe zu dieser Seite

Auf jedem Einstellungsbildschirm oben (**Hilfe zu dieser Seite**, wieder schließen mit **Hilfe ausblenden**). Beantwortet fünf Fragen: **Was kann ich hier einstellen?**, **Was bewirkt eine Änderung?**, **Was wird empfohlen?**, **Wo sehe ich die Änderung?**, **Wie mache ich sie rückgängig?**

![Hilfe zu dieser Seite](bilder/b05-hilfe-zu-dieser-seite.png)

### 6.3 Suche

Das Suchfeld in der Kopfleiste durchsucht alle Einstellungen mit Namen, Hilfetext und Stichworten. Ein Treffer führt direkt zur Einstellung.

![Bildschirmfoto: Suche in der Verwaltung](bilder/b03-suche.png)

### 6.4 Einsteiger- und Expertenmodus

| | Einsteigermodus | Expertenmodus |
|---|---|---|
| Verwaltung | die wichtigsten Einstellungen mit empfohlenem Standard; Hinweis „… weitere Einstellungen im Expertenmodus“ | alle Einstellungen, z. B. einzelne Farben, zusätzliche Aufbauten, Links im Menü |
| Editor | vereinfachte Blockauswahl, individuelle Gestaltung einzelner Elemente nur ansehen | alle Blöcke und Gestaltungsmöglichkeiten, z. B. Werte je Gerät |
| Daten | Werte aus dem Expertenmodus bleiben erhalten und wirken weiter | – |

Umschalten: in der Kopfleiste (**Einsteiger / Experte**) oder im Editor über das Menü **⋮** (**Zum Expertenmodus wechseln** / **Zum Einsteigermodus wechseln**). Ein Wechsel löscht nie etwas. Administratoren können den Modus je Rolle festlegen (5.7).

---

## 7. Einrichtungsassistent und Schnellstart

### 7.1 Einrichtungsassistent

**Start:** Übersicht › **Einrichtung starten**, später **Hilfe › Einrichtungsassistent erneut starten**. Vollbild mit Schrittliste links; **Später fortsetzen** speichert den Stand.

| Schritt | Inhalt |
|---|---|
| 1 **Euer Verein** | **Name eures Vereins**, **Was macht euer Verein?**, **Den Namen auch als Titel der Webseite verwenden** |
| 2 **Logo** | **Bild wählen** |
| 3 **Design** | Auswahl eines der vier Designs mit Vorschau |
| 4 **Farben und Schrift** | Farbset und Schriftpaar |
| 5 **Kontakt** | **Straße und Hausnummer**, **PLZ**, **Ort**, **E-Mail-Adresse für Anfragen**, **Telefon (freiwillig)** |
| 6 **Seiten** | **Über uns**, **Aktuelles**, **Spenden**, **Kontakt**, **Impressum (Pflicht)**, **Datenschutzerklärung (Pflicht)**; **Neue Seiten mit Beispieltexten füllen**. Neue Seiten entstehen als Entwurf, vorhandene werden nie verändert. |
| 7 **Navigation** | **Die neuen Seiten ins Menü aufnehmen (empfohlen)** oder **Das Menü unverändert lassen** |
| 8 **Startseite** | **Startseite als Entwurf anlegen (empfohlen)** mit Auswahl des Aufbaus, oder **Jetzt nicht** |
| 9 **Zusammenfassung** | Übersicht; **Auch die Demo-Inhalte dieses Designs ergänzen**; **Einrichtung abschließen** |

Jeder Schritt ab 2 hat **Zurück**, **Überspringen** und **Weiter**.

### 7.2 Schnellstart

**Start:** Übersicht › **Schnellstart**, oder **Hilfe › Schnellstart**. Jeder Ablauf hat zwei bis drei Schritte und endet mit **Entwurf anlegen und öffnen** – der Inhalt öffnet sich im Editor.

![Bildschirmfoto: Schnellstart in der Verwaltung](bilder/d02-schnellstart.png)

| Ablauf | Abfragen | Ergebnis |
|---|---|---|
| **Startseite anlegen** | Aufbau (8 Startseiten) | neue Startseite als Entwurf; wird beim Veröffentlichen zur Startseite |
| **Seite anlegen** | **Titel der Seite**, **Seitenvorlage** (Leere Seite oder eine von 26 Seitenvorlagen), **Die Seite ins Menü aufnehmen** | neue Seite |
| **Beitrag schreiben** | **Titel des Beitrags**, Bild, **Kategorie** | neuer Beitrag |
| **Meine erste Bildergalerie** | **Titel der Seite**, **Fotos aus der Mediathek wählen**, Darstellung | Seite mit Galerie |
| **Mein erstes Förderprojekt** | **Name des Projekts**, **Kurzbeschreibung**, **Status** (Geplant, In Vorbereitung, Laufend, Abgeschlossen) | neues Projekt |
| **Meine erste Veranstaltung** | **Titel der Veranstaltung**, **Datum**, **Beginn** (leer: ganztägig) | neue Veranstaltung |
| **Mein erstes Vorstandsmitglied** | **Name**, **Funktion** | neue Person in der Gruppe Vorstand |
| **Meine Spendenseite** | **Titel der Seite**, **Verwendungszweck**, **Beispielbeträge**, Menü | Seite mit Spendenbox und QR-Code |
| **Meine Kontaktseite** | **Titel der Seite**, **E-Mail-Adresse für Nachrichten**, Menü | Seite mit Kontaktformular und Kontaktdaten |
| **Seiten ins Menü aufnehmen** | Seiten auswählen und ordnen | geändertes Menü |

---

## 8. Hilfen im Editor

Der Editor ist der Block-Editor von WordPress. Wir-mittendrin ergänzt ihn um die folgenden Hilfen.

![Der Editor mit dem Seitenaufbau](bilder/d04-editor.png)

### 8.1 Vorlagenbibliothek

**Öffnen:** **Seitenaufbau › Abschnitt hinzufügen**.

| Element | Funktion |
|---|---|
| **Kategorien** | z. B. Hero und Banner, Text und Bild, Karten, Boxen, Zahlen, Zitate und Hinweise, Aufrufe, Informationen, FAQ & Downloads, Medien, Beiträge, Kleine Elemente, Startseiten, Seiten, Projekte/Termine/Team |
| **Alle**, **Favoriten**, **Zuletzt verwendet**, **Meine Vorlagen** | Filter |
| **Vorlagen durchsuchen** | Suche |
| Vorschau | große Vorschau mit **Vorschau auf** **Computer**, **Tablet**, **Smartphone** und „Gut für:“ |
| **Diese Vorlage einfügen** / **Einfügen** | fügt die Vorlage mit Beispieltexten ein; bestehende Abschnitte bleiben unverändert |
| **Zu den Favoriten** | Stern |
| Hinweis **Benötigt ein Modul, das ausgeschaltet ist** | mit **Modul einschalten** |

![Bildschirmfoto: Die Vorlagenbibliothek in der Verwaltung](bilder/d07-bibliothek.png)

### 8.2 Seitenaufbau

**Öffnen:** Symbol **Seitenaufbau** oben rechts im Editor.

![Bildschirmfoto: Der Seitenaufbau in der Verwaltung](bilder/d06-seitenaufbau.png)

| Knopf je Abschnitt | Funktion |
|---|---|
| **Nach oben** / **Nach unten** | verschieben |
| **Duplizieren** | Kopie darunter |
| **Auf der Webseite ausblenden** / **Auf der Webseite zeigen** | vorübergehend verstecken; der Abschnitt bleibt erhalten |
| **Als Vorlage speichern** | unter **Meine Vorlagen** wiederverwenden; spätere Änderungen an der Vorlage wirken nicht auf Seiten, die sie schon verwenden |
| **Löschen** | mit Rückfrage; danach mit **Rückgängig** (Strg + Z) zurückholbar |

Weitere Elemente: **Abschnitt hinzufügen** (neue Abschnitte unter dem ausgewählten oder am Ende), **Aufbau der Abschnitte schützen** (Texte und Bilder bleiben bearbeitbar, Spalten und Anordnung nicht versehentlich änderbar), **Eine frühere Version wiederherstellen**.

### 8.3 Vor dem Veröffentlichen

Beim Klick auf **Veröffentlichen** erscheinen unter **Vor dem Veröffentlichen** Hinweise. Sie blockieren nie; mit **Zeigen** springst du zur Stelle.

![Vor dem Veröffentlichen](bilder/d09-vor-dem-veroeffentlichen.png)

| Hinweis | Bedeutung |
|---|---|
| Bild ohne Beschreibung | Alternativtext fehlt |
| Platzhalterbild / Textplatzhalter | Beispielinhalte aus einer Vorlage noch nicht ersetzt (Text in eckigen Klammern) |
| Downloadliste mit Beispieleinträgen | eigene Dateien fehlen |
| Leere Überschrift; mehr als eine Hauptüberschrift (H1); übersprungene Überschriftenebene | Gliederung für Screenreader |
| Link oder Button ohne Ziel; Link ohne sichtbaren Text; Schaltfläche ohne Text | Bedienbarkeit |
| Link zu einer PDF-Datei | PDFs sind auf Smartphones und mit Screenreadern oft schwer lesbar |
| Zu wenig Kontrast | Text- und Hintergrundfarbe |
| Sehr langer Absatz; Text deutlich länger als in den anderen Karten | Lesbarkeit |
| Feste Höhe in Pixeln | Text passt bei größerer Schrift vielleicht nicht |
| Eingebetteter Rahmen ohne Titel | Beschreibung für Screenreader |

**Alles in Ordnung** erscheint, wenn es nichts zu verbessern gibt.

### 8.4 Hinweise zum Bild

Bei einem ausgewählten Bild zeigt der rechte Bereich des Editors **Hinweise zum Bild**: große Datei (empfohlen: JPG oder WebP unter 500 KB), zu kleines Bild (mindestens 1600 Pixel für volle Breite, 1200 Pixel für breit), Foto als PNG.

### 8.5 Gestaltung dieses Elements (global und individuell)

Bei Boxen, Karten und anderen gestaltbaren Elementen zeigt die Seitenleiste **Gestaltung dieses Elements**:

- **Global** – das Element übernimmt die globalen Einstellungen (4.6).
- **Individuell** – einzelne Eigenschaften wurden für dieses Element geändert, zum Beispiel Hintergrundfarbe, Ecken oder Schatten.
- **Globale Einstellung verwenden** – zurück zur globalen Gestaltung.
- **Global ändern** – führt zur globalen Einstellung.

Individuelle Werte lassen sich nur im Expertenmodus ändern; im Einsteigermodus bleiben sie erhalten.

**Box-Darstellung** (bei Boxen): **Ecken** (Wie im Design, Abgerundet, Eckig), **Bild** (Über dem Text, Neben dem Text, Text auf dem Bild, Rundes Foto für Personen), **Icon**, **Boxen in diesem Raster** › **Alle Boxen gleich hoch**.

### 8.6 Bewegung und Bildfokus

| Einstellung | Funktion |
|---|---|
| **Bewegung › Animation** | **Keine Animation**, **Sanft einblenden**, **Sanft einschieben**, **Bei Mausberührung leicht anheben (Karten)**, **Bild bei Mausberührung leicht vergrößern** – wer Bewegung reduziert hat, sieht keine Animation |
| **Bild auf Smartphones** › **Bildfokus auf Smartphones** | welcher Teil des Bildes auf kleinen Bildschirmen sichtbar bleibt |
| **Auf Smartphones ein anderes Bild zeigen** / **Smartphone-Bild ersetzen** / **Smartphone-Bild entfernen** | eigenes Bild für Smartphones |

### 8.7 Weitere Bereiche in der Seitenleiste

| Bereich | Bei | Inhalt |
|---|---|---|
| **Suchmaschinen** | Seiten, Beiträgen | **Beschreibung für Suchmaschinen** mit Zeichenzähler; leer: der Anfang des Textes |
| **Fassungen in anderer Sprachform** | Seiten | **Diese Seite in Einfacher Sprache**, **Diese Seite in Leichter Sprache** (Kapitel 11.2) |
| **Einführung in den Editor** | neue Entwürfe | kurze Tour; erneut über **Einführung anzeigen** |

---

## 9. Blöcke und Vorlagen

### 9.1 Blöcke von Wir-mittendrin

Zusätzlich zu den Blöcken von WordPress (Absatz, Überschrift, Bild, Galerie, Schaltfläche, Spalten …):

| Block | Funktion und wichtigste Optionen |
|---|---|
| **Slider** / **Slide** | Slideshow oder Karussell für Bilder, Karten, Zitate oder Beiträge; per Tastatur, ohne Ziehen und ohne JavaScript bedienbar; automatisches Abspielen standardmäßig aus. Optionen wie in 4.9; Slides lassen sich sortieren, duplizieren und ausblenden. |
| **Galerie mit Filter** | Galerie, deren Bilder sich nach Bildkategorie filtern lassen; Kategorien vergibst du in der Mediathek |
| **Vorher-Nachher** | zwei Bilder vergleichen, mit Maus, Finger und Tastatur bedienbar |
| **Kennzahl** | Zahl mit Beschriftung, optional mit Präfix/Suffix; zählt sanft hoch, wenn Besucher Bewegung zulassen |
| **Downloads** | Dateien aus der Mediathek; Format, Größe, Datum, Beschreibung und Button einzeln abschaltbar |
| **Spendenbox** | Bankverbindung aus den Vereinsdaten, **IBAN kopieren**, QR-Code für Banking-Apps, Beispielbeträge, Links zu PayPal und Spendenplattformen |
| **Finanzierungsstand** | Fortschritt eines Projekts zum Finanzierungsziel; nur echte Zahlen, ohne Ziel erscheint nichts |
| **Veranstaltungskalender** | Monatsansicht; Kategorie und Überschriftenebene wählbar; ohne JavaScript nutzbar |
| **Details** | Angaben eines Projekts, einer Veranstaltung, einer Person oder eines Partners (Datum, Ort, Status, Kontakt); leere Angaben entfallen |
| **Filter** | lässt Besucher Einträge einer Liste filtern, z. B. nach Kategorie oder Status |
| **Formular** / **Formularfeld** | Kontakt- oder Anfrageformular; Felder mit Typ, Beschriftung, Pflicht, Hilfetext und Auswahlmöglichkeiten |
| **Link zur ausführlichen Fassung** | auf einer Seite in Einfacher oder Leichter Sprache: Link zurück zur Ausgangsseite |

### 9.2 Vorlagen

Wir-mittendrin bringt rund 180 Vorlagen in 15 Kategorien mit, darunter **26 Seitenvorlagen** (z. B. Vorstand, Team, Förderprojekte, Veranstaltungskalender, Kontakt mit Formular, Spenden mit Spendenbox, Mitglied werden, Über uns, Impressum, Datenschutz, Seite in Leichter/Einfacher Sprache, Landingpage) und **8 Startseiten** (emotional, Projekte, Spenden, Information, Gemeinschaft, klassisch, kompakt, ausführlich). Die vollständige Liste mit Beschreibung zeigt **Webseite gestalten › Seitenlayouts**.

**Rechtstexte:** Die Vorlagen **Impressum** und **Datenschutzerklärung** enthalten markierte Platzhalter. Sie sind ein Textvorschlag, **keine Rechtsberatung** – bitte prüfen und anpassen lassen.

---

## 10. Projekte, Veranstaltungen, Team, Partner und Formulare

### 10.1 Projekte (Förderprojekte)

**Ort:** WordPress-Menü **Projekte**. Im Editor rechts der Bereich **Projektangaben**.

![Bildschirmfoto: Projektangaben in der Verwaltung](bilder/e02-projekt.png)

| Feld | Bedeutung |
|---|---|
| **Status** | Geplant, In Vorbereitung, Laufend, Abgeschlossen |
| **Beginn**, **Ende** | optional |
| **Finanzierungsziel in Euro (optional)** | nur mit Ziel erscheint ein Fortschrittsbalken |
| **Bereits gesammelt in Euro (optional)** | über dem Ziel: Balken 100 %, Text mit echtem Betrag |
| **Spendenlink für dieses Projekt** | Spendenseite oder externe Plattform |
| **Dieses Projekt hervorheben** | erscheint in den großen Bereichen „Hervorgehobenes Projekt“ |
| **Ansprechperson** | aus „Team“; Kontaktdaten nur, wenn dort freigegeben |
| **Beteiligte Partner** | aus „Partner“ |
| **Externe Links** | **Linktext**, **Adresse (URL)**, **Link hinzufügen** / **Link entfernen** |
| **Bildergalerie** | **Bilder auswählen**, **Galerie bearbeiten** |
| Beitragsbild | Bild auf Projektkarten |
| Kategorien | Themen für Filter und Listen |

### 10.2 Veranstaltungen

**Ort:** WordPress-Menü **Veranstaltungen**. Im Editor rechts **Termin und Ort** und **Wiederholung**.

![Termin und Ort](bilder/e03-termin.png)

| Feld (Termin und Ort) | Bedeutung |
|---|---|
| **Ganztägige Veranstaltung** | ohne Uhrzeit |
| **Beginn**, **Ende** (**Datum**, **Uhrzeit**) | Zeitraum |
| **Zeitzone** | leer: Zeitzone der Webseite; Sommer- und Winterzeit automatisch |
| **Status** | **Geplant**, **Abgesagt**, **Verschoben**, **Ausgebucht** – wird Besuchern angezeigt |
| **Ort**, **Adresse** | Veranstaltungsort |
| **Veranstalter**, **Ansprechperson** | |
| **Kosten** | z. B. „kostenlos“ oder „5 €, Mitglieder frei“ |
| **Hinweise zur Anmeldung**, **Externer Anmeldelink** | Anmeldelink mit https:// |
| **Begrenzte Plätze (nur als Hinweis)** | z. B. „max. 20 Personen“; Anmeldungen werden nicht gezählt |
| **Diese Veranstaltung hervorheben** | für „Hervorgehobene Veranstaltung“ |

![Bildschirmfoto: Wiederholung in der Verwaltung](bilder/e04-wiederholung.png)

| Feld (Wiederholung) | Bedeutung |
|---|---|
| **Wiederholen** | **Keine Wiederholung**, **Täglich**, **Wöchentlich**, **Monatlich**, **Jährlich** |
| **Alle … (Abstand)** | 1 = jedes Mal, 2 = jedes zweite Mal … |
| **An diesen Tagen** | Wochentage bei wöchentlicher Wiederholung |
| **An welchem Tag** | monatlich: **Am selben Tag des Monats**, **Am selben Wochentag (z. B. 2. Dienstag)**, **Am letzten solchen Wochentag des Monats** |
| **Endet** | **Nie**, **An einem Datum** (**Letztmöglicher Termin**), **Nach einer Anzahl von Terminen** (**Anzahl der Termine**) |
| **In Worten** | Kontrolle, z. B. „Jede Woche am Dienstag“ |
| **Nächste Termine** | Liste mit **Ausfallen lassen** und **Einzeln bearbeiten** je Termin |
| **Ausfallende Termine** | mit **Doch stattfinden lassen** |
| **Einzeln bearbeitete Termine** | Termine, die aus der Serie gelöst wurden; Änderungen gelten nur für diesen Termin |

Wir-mittendrin warnt, wenn kein Beginn eingetragen ist, das Ende vor dem Beginn liegt oder die Wiederholung vor dem ersten Termin endet.

### 10.3 Team und Vorstand

**Ort:** WordPress-Menü **Team**. Im Editor rechts **Person** und **Gruppen**.

![Bildschirmfoto: Person in der Verwaltung](bilder/e05-person.png)

| Feld | Bedeutung |
|---|---|
| **Funktion** | z. B. „Vorsitz“ oder „Kasse“ |
| **E-Mail-Adresse**, **Telefonnummer** | werden geprüft |
| **E-Mail-Adresse auf der Webseite zeigen**, **Telefonnummer auf der Webseite zeigen** | nur einschalten, wenn die Person einverstanden ist |
| **Eigene Seite für diese Person** | aus: Die Person erscheint nur in Teamübersichten |
| **Foto** | **Foto festlegen** in der Seitenleiste |
| **Gruppen** | z. B. „Vorstand“; die Vorlage „Vorstand“ zeigt alle Personen dieser Gruppe |
| Reihenfolge | **Reihenfolge** unter den Seiten-Attributen oder per Ziehen in der Liste |

### 10.4 Partner

**Ort:** WordPress-Menü **Partner**. Im Editor rechts **Partner**.

![Bildschirmfoto: Partner in der Verwaltung](bilder/e06-partner.png)

| Feld | Bedeutung |
|---|---|
| **Webseite** | Adresse des Partners |
| **Logo mit der Webseite verlinken** | Logo wird zum Link |
| **Diesen Partner hervorheben** | z. B. Hauptsponsoren: größer und zuerst |
| **Logo** | **Logo festlegen** in der Seitenleiste; unterschiedliche Größen erscheinen gleichmäßig |

### 10.5 Formulare

**Ort:** WordPress-Menü **Formulare** (nur Administratoren und Redaktion). Arten: Kontaktformular, Mitgliedschaftsanfrage, Mitgliedsantrag, Veranstaltungsanfrage, Anfrage Ehrenamt und ein individuelles Formular. Mitgliedschaftsanfrage und Mitgliedsantrag gibt es nur mit dem Modul **Mitgliedschaft**. Im Editor rechts **Versand und Speicherung**.

![Versand und Speicherung](bilder/e07-formular.png)

| Feld | Bedeutung |
|---|---|
| **Empfänger** | Adressen durch Kommas getrennt; leer: Standard-Empfänger (5.3) |
| **Meldung nach dem Senden** | leer: „Danke! Deine Nachricht wurde gesendet.“ |
| **Text auf dem Knopf** | Standard „Senden“ |
| **Bestätigungs-E-Mail an die Absenderin oder den Absender** / **Text der Bestätigungs-E-Mail** | verschickt wird nur dieser Text, nie die Eingaben |
| **Nachrichten auch auf der Webseite speichern** | standardmäßig aus; wenn an: verschlüsselt gespeichert und nach der Frist gelöscht |
| **Gespeicherte Nachrichten löschen nach (Tagen)** | 0: Vorgabe (90 Tage) |
| **Testnachricht senden** | prüft den E-Mail-Versand an die gespeicherten Empfänger |

**Spamschutz** ohne externe Dienste (kein reCAPTCHA): ein für Menschen unsichtbares Feld, eine Prüfung, ob zu schnell gesendet wurde, ein Sicherheitszeichen je Formularaufruf, eine Begrenzung je Besucher und optional eine Rechenaufgabe im Browser (5.3). Alle Felder werden beim Senden auf dem Server erneut geprüft.

---

## 11. Funktionen für Besucher

### 11.1 Barrierefreiheits-Werkzeugleiste

Wenn eingeschaltet (4.12), finden Besucher **Bedienungshilfen** – je nach Darstellung oben über dem Menü, im Menü, als Lasche am Rand oder als Schaltfläche. Auf Smartphones heißt der Eintrag **Hilfen**.

![Die Werkzeugleiste auf der Webseite](bilder/f02-werkzeugleiste.jpg)

| Funktion | Wirkung |
|---|---|
| **Schrift kleiner** / **Schrift größer** | in Stufen bis 200 % |
| **Kontrast** | **Standard (Design)**, **Hoher Kontrast hell**, **Hoher Kontrast dunkel**, **Gelb auf Schwarz** |
| **Mehr Zeilenabstand**, **Mehr Buchstabenabstand**, **Mehr Wortabstand** | Lesbarkeit |
| **Links unterstreichen** | Links deutlich erkennbar |
| **Leselinie** | Band, das der Maus und dem Tastaturfokus folgt |
| **Animationen und automatische Slideshows aus** | keine Bewegung |
| **Seite vorlesen** | mit **Pause**, **Fortsetzen**, **Stopp**, **Voriger Absatz**, **Nächster Absatz**, **Tempo**, **Stimme** |
| **Leichte Sprache** / **Einfache Sprache** | Links zu den Fassungen der Seite |
| **Einstellungen auf diesem Gerät merken** | nur im Browser der Besucher gespeichert |
| **Alle Einstellungen zurücksetzen** | zurück zum Ausgangszustand |

Ohne JavaScript erscheint keine Leiste; ein Link zur Informationsseite in Leichter Sprache bleibt erreichbar.

### 11.2 Einfache und Leichte Sprache

- Zuordnung im Editor der Ausgangsseite: **Fassungen in anderer Sprachform** (8.7).
- Die Leiste zeigt nur **veröffentlichte** Fassungen.
- Auf der Fassung steht oben **Zur ausführlichen Fassung** (Block „Link zur ausführlichen Fassung“).
- Für Seiten ohne eigene Fassung: **Informationen in Einfacher Sprache** / **in Leichter Sprache** (4.12).

### 11.3 Menü auf dem Smartphone

Die Schaltfläche **Menü öffnen** öffnet das Menü vollflächig oder seitlich (4.3). Untermenüs öffnen sich mit Pfeil-Schaltflächen. Das Menü ist vollständig mit der Tastatur bedienbar.

![Das Menü auf dem Smartphone](bilder/f06-smartphone-menue.png)

### 11.4 Kompakter Kopfbereich

Bleibt der Kopfbereich beim Scrollen oben, wird er kompakt (4.3).

### 11.5 Kalenderdatei

Auf jeder Veranstaltung: **In den Kalender übernehmen (ICS)** – eine Datei für Kalender-Programme auf Computer und Smartphone. Ist eine Veranstaltung abgesagt, steht das auch in der Datei.

### 11.6 Spendenbox mit QR-Code

![Bildschirmfoto: Die Spendenbox auf der Webseite](bilder/f03-spendenbox.png)

Bankverbindung mit **IBAN kopieren**, Überweisungs-QR-Code (EPC/GiroCode) für Banking-Apps mit Empfänger, IBAN und Verwendungszweck, Beispielbeträge als Vorschlag, Links zu PayPal und Spendenplattformen. Es werden keine Zahlungsdaten auf der Webseite verarbeitet.

### 11.7 Videos, Karten und Beiträge anderer Dienste (Zwei-Klick)

Mit **Zwei Klicks** (5.5) sehen Besucher zuerst einen Platzhalter mit Hinweis auf den Dienst. Erst nach einem Klick werden Inhalte vom Dienst geladen.

### 11.8 Schriften

Alle Schriften werden von der eigenen Webseite geladen, nicht von Google oder anderen Diensten.

---

## 12. Rollen und Rechte

WordPress kennt Rollen. Wir-mittendrin richtet sich danach:

| Bereich | Administrator | Redaktion (in WordPress: Redakteur) | Autor/in (Autor) | Mitarbeitende (Mitarbeiter) |
|---|---|---|---|---|
| **Übersicht**, **Inhalte pflegen**, **Hilfe**, **Schnellstart** | ja | ja | ja | ja |
| Eigene Beiträge, Projekte, Veranstaltungen, Personen und Partner anlegen | ja | ja | ja | ja, nur zur Prüfung einreichen |
| … diese selbst veröffentlichen | ja | ja | ja | – |
| Inhalte anderer bearbeiten, Seiten bearbeiten, Kategorien verwalten | ja | ja | – | – |
| Formulare (Empfänger, Speicherung) bearbeiten | ja | ja | – | – |
| **Webseite gestalten** | ja | – | – | – |
| **Webseite verwalten**, Einrichtungsassistent | ja | – | – | – |
| Gespeicherte Formularnachrichten lesen | ja | – | – | – |

Bereiche ohne Recht werden ausgeblendet. Den Bedienmodus je Rolle legen Administratoren fest (5.7). Benutzer legst du in WordPress unter **Benutzer › Benutzer hinzufügen** an.

> **Empfehlung:** Gib nur wenigen Personen die Rolle Administrator. Für das Schreiben von Neuigkeiten reicht die Rolle Autor.

---

## 13. Sicherungen, Versionen und Demo-Webseiten

### 13.1 Was wird automatisch gesichert?

| Was | Wann | Zurückholen |
|---|---|---|
| Gestaltungsversion (Farben, Schriften, Kopfbereich) | bei jedem Veröffentlichen | **Farben und Schriften › Gestaltungsversionen › Wiederherstellen** |
| Design-Sicherung | vor Zurücksetzen, Import eines Designs, Import von Demo-Inhalten, Wiederherstellen (nicht bei einem einfachen Designwechsel – dort bleiben die Anpassungen pro Design gespeichert) | **Werkzeuge › Design-Sicherungen** |
| Sicherung eines Einstellungsbereichs | vor Zurücksetzen, Wiederherstellen und Import | **Werkzeuge** › Bereich › **Als Entwurf laden**, danach veröffentlichen |
| Revisionen von Seiten und Beiträgen | bei jedem Speichern (WordPress) | Editor › **Revisionen** |

Vor jedem Wiederherstellen wird auch der aktuelle Stand gesichert. Inhalte wie Seiten und Bilder sind von Einstellungssicherungen nie betroffen.

**Nicht automatisch gesichert** ist die ganze Webseite mit Datenbank und Dateien. Dafür brauchst du eine Sicherung beim Webhoster oder ein Sicherungs-Plugin.

### 13.2 Schlüsselverwaltung (gespeicherte Formularnachrichten)

Gespeicherte Nachrichten sind verschlüsselt. Unter **Webseite verwalten › Formulare › Verschlüsselung gespeicherter Nachrichten**:

- **Wiederherstellungsschlüssel** erzeugen und sicher aufbewahren (getrennt von der Webseite)
- Schlüssel wechseln
- mit dem Wiederherstellungsschlüssel wiederherstellen, z. B. nach einem Serverumzug

Sicherer ist es, den Schlüssel in der Datei `wp-config.php` abzulegen (`WIR_MITTENDRIN_ENCRYPTION_KEY`). Das erledigt, wer euer Hosting betreut.

### 13.3 Demo-Webseiten

| Demo | Design | Beispielverein |
|---|---|---|
| Gemeinschaft | Gemeinschaft | Nachbarschaftsverein Beispielstadt-Süd e. V. |
| Klarheit | Klarheit | Förderverein Bürgerstiftung Beispielstadt e. V. |
| Lebensfreude | Lebensfreude | Kinderkultur Beispielstadt e. V. |
| Tradition | Tradition | Miteinander im Haus Beispielhof e. V. |

Jede Demo hat 15 bis 16 Seiten, Beiträge, Termine, Projekte, Team, Partner, Formulare und Fotos (CC0 bzw. gemeinfrei). **Importieren …** fragt, ob zum passenden Design gewechselt werden soll; das bisherige Design wird gesichert. Seiten mit schon vergebener Adresse werden übersprungen, Vereinsdaten nur ergänzt. **Entfernen …** nimmt die Demo wieder weg; was du geändert hast, bleibt erhalten.

---

## 14. Stichwortverzeichnis

| Stichwort | Kapitel |
|---|---|
| Abschnitt ausblenden, verschieben, duplizieren | 8.2 |
| Ausgeblendete Bereiche der Übersicht | 2 |
| Alternativtext (Bildbeschreibung) | 8.3, Bedienungsanleitung 7.4 |
| Animationen | 4.9, 8.6 |
| Bankverbindung | 5.1, 11.6 |
| Bedienmodus (Einsteiger/Experte) | 6.4, 5.7 |
| Beispielinhalte | 5.2 |
| Beiträge (Darstellung) | 4.8 |
| Boxen | 4.6, 8.5 |
| Brotkrumen-Navigation | 4.3 |
| Datenschutz, Datenschutz-Checkliste | 5.5 |
| Demo-Webseiten | 13.3 |
| Design wechseln, zurücksetzen | 4.1 |
| Downloads | 9.1 |
| Einbettungen (Videos, Karten) | 5.5, 11.7 |
| Einsteigermodus, Expertenmodus | 6.4 |
| Entwurf, Vorschau, Veröffentlichen | 1.5 |
| Einfache und Leichte Sprache | 11.2, 8.7, 4.12 |
| Einrichtungsassistent | 7.1 |
| Export, Import | 5.9 |
| Farben | 4.2 |
| Formulare | 5.3, 10.5 |
| Fußbereich | 4.4 |
| Galerie | 9.1 |
| Hervorgehobener Button | 4.3 |
| Hilfe | 6.1, 6.2 |
| Impressum | 5.1, 9.2 |
| ICS-Datei | 11.5 |
| Kalender, Kalenderdatei | 9.1, 11.5 |
| Kopfbereich | 4.3, 11.4 |
| Logo | 4.3 |
| Menü (Navigation) | 4.5, 11.3 |
| Mobile Darstellung | 4.10 |
| Module | 5.2 |
| Partner | 10.4 |
| Projekte | 10.1 |
| QR-Code | 11.6 |
| Papierkorb, Löschen | 13.1, Bedienungsanleitung 1 |
| Rechte, Rollen | 12 |
| Revisionen | 13.1 |
| Rückgängig | 1.4, 4.1, 4.5 |
| Schriften | 4.2, 4.7, 11.8 |
| Schnellstart | 7.2 |
| Seitenaufbau | 8.2 |
| Sicherungen | 13.1, 5.8 |
| Slider | 4.9, 9.1 |
| Spamschutz | 5.3, 10.5 |
| Spenden | 5.4, 9.1, 11.6 |
| Startseite | 4.13 |
| Suche (Verwaltung) | 6.3 |
| Suchmaschinen | 5.6, 8.7 |
| Team, Vorstand | 10.3 |
| Veranstaltungen, Wiederholung | 10.2 |
| Vereinsdaten | 5.1 |
| Verschlüsselung, Wiederherstellungsschlüssel | 13.2 |
| Vor dem Veröffentlichen | 8.3 |
| Vorlagen, Vorlagenbibliothek | 8.1, 9.2 |
| Werkzeuge (Sicherungen) | 5.8 |
| Werkzeugleiste (Barrierefreiheit) | 4.12, 11.1 |
