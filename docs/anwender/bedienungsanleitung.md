# Bedienungsanleitung

**Wir-mittendrin – die Webseite für euren Verein, Schritt für Schritt erklärt**

| | |
|---|---|
| Für wen | alle, die die Vereinswebseite pflegen – auch ohne WordPress-Erfahrung |
| Stand | Version 0.10.3, Dezember 2026 |
| Dazu gibt es | das **Funktionshandbuch** zum Nachschlagen: Was bewirkt jede Einstellung? |

> **Hinweis zu den Bildern:** Alle Bildschirmfotos stammen aus einer Testinstallation mit dem erfundenen Beispielverein „Miteinander im Haus Beispielhof e. V.“. Eure Seite sieht mit euren Inhalten anders aus. Rote Rahmen zeigen, wohin du klicken sollst.

## Inhalt

1. [So benutzt du diese Anleitung](#1-so-benutzt-du-diese-anleitung)
2. [Installation](#2-installation)
3. [Erste Schritte](#3-erste-schritte)
4. [Der Einrichtungsassistent](#4-der-einrichtungsassistent)
5. [Das Grundprinzip: Entwurf, Vorschau, Veröffentlichen](#5-das-grundprinzip-entwurf-vorschau-veröffentlichen)
6. [Das Aussehen der Webseite gestalten](#6-das-aussehen-der-webseite-gestalten)
7. [Seiten, Beiträge und Bilder](#7-seiten-beiträge-und-bilder)
8. [Projekte, Termine, Team, Spenden und Formulare](#8-projekte-termine-team-spenden-und-formulare)
9. [Einfache und Leichte Sprache](#9-einfache-und-leichte-sprache)
10. [Die Barrierefreiheits-Werkzeugleiste](#10-die-barrierefreiheits-werkzeugleiste)
11. [Die Webseite auf dem Smartphone kontrollieren](#11-die-webseite-auf-dem-smartphone-kontrollieren)
12. [Vereinsdaten pflegen](#12-vereinsdaten-pflegen)
13. [Sichern und Wiederherstellen](#13-sichern-und-wiederherstellen)
14. [Häufige Probleme lösen](#14-häufige-probleme-lösen)

---

## 1. So benutzt du diese Anleitung

Du musst diese Anleitung nicht von vorne bis hinten lesen. Lies Kapitel 3 und 5 einmal ganz – dort steht, wie alles zusammenhängt. Danach suchst du dir das Kapitel zu deiner Aufgabe.

**So sind die Anleitungen aufgebaut:**

- **Wozu?** – was du damit erreichst
- **Das brauchst du** – was vorher da sein muss
- **Schritte** – nummeriert, in der richtigen Reihenfolge
- **So siehst du, dass es geklappt hat**
- **Wenn etwas schiefgeht**

**Schreibweise:** Was du auf dem Bildschirm anklickst, steht **fett** – genau so, wie es dort steht. Ein Pfeil **›** bedeutet „und dann“. **Webseite gestalten › Farben und Schriften** heißt also: Klicke auf „Webseite gestalten“ und dann auf „Farben und Schriften“.

**Keine Angst vor Fehlern:** Vieles lässt sich rückgängig machen. Änderungen am Aussehen landen zuerst in einem Entwurf, Seiten und Beiträge haben frühere Fassungen (Kapitel 5 und 13).

> **Vorsicht – das lässt sich nicht zurückholen:**
> - Ein Bild oder eine Datei in der Mediathek **löschen**. Das Bild fehlt dann auch auf allen Seiten, auf denen es steht.
> - Im Papierkorb auf **Endgültig löschen** klicken.
> - Bei einer schon veröffentlichten Seite auf **Speichern** klicken: Die Änderung ist sofort für alle sichtbar (frühere Fassungen gibt es aber unter **Revisionen**, Kapitel 13.3).

### Wörter, die du kennen solltest

| Wort | Bedeutung |
|---|---|
| **WordPress** | das Programm, mit dem eure Webseite läuft. Du bedienst es im Browser. |
| **Verwaltung** (auch „Dashboard“ oder „Backend“) | der Bereich, in dem du die Webseite bearbeitest. Besucher sehen ihn nicht. |
| **Wir-mittendrin** | das Design („Theme“) und das Zusatzprogramm („Plugin“) für eure Vereinswebseite. In der Verwaltung findest du alles links im Menü unter **Wir-mittendrin**. |
| **Seite** | ein Inhalt, der lange gleich bleibt, zum Beispiel „Über uns“ oder „Kontakt“. Seiten stehen meist im Menü. |
| **Beitrag** | eine Neuigkeit mit Datum, zum Beispiel ein Bericht vom Sommerfest. Beiträge erscheinen unter „Aktuelles“. |
| **Block** | ein Baustein im Editor: ein Absatz, eine Überschrift, ein Bild, eine Schaltfläche. |
| **Abschnitt** | eine Gruppe von Blöcken, die zusammengehören, zum Beispiel „drei Karten mit Bild“. |
| **Vorlage** | ein fertiger Abschnitt oder eine ganze Seite mit Beispieltexten, die du nur noch ersetzt. |
| **Editor** | der Bildschirm, in dem du eine Seite oder einen Beitrag schreibst. |
| **Mediathek** | der Ort, an dem alle hochgeladenen Bilder und Dateien liegen. |
| **Entwurf** | eine Änderung, die gespeichert, aber noch nicht für Besucher sichtbar ist. |
| **Vorschau** | zeigt dir, wie es aussehen wird – nur dir, nicht den Besuchern. |
| **Veröffentlichen** | macht eine Änderung für alle sichtbar. |
| **Design** | das Aussehen der ganzen Webseite: Farben, Schriften, Formen. Es gibt vier Designs. |
| **Menü** (auch „Navigation“) | die Links oben auf jeder Seite. |
| **Alternativtext** (auch „Bildbeschreibung“) | ein kurzer Text, der beschreibt, was auf einem Bild zu sehen ist. Blinde Menschen lassen ihn sich vorlesen. |
| **Plugin** | ein Zusatzprogramm für WordPress. Wir-mittendrin Core ist ein Plugin. |
| **Modul** | ein Teil von Wir-mittendrin, den du ein- und ausschalten kannst, zum Beispiel Veranstaltungen |
| **Einsteiger- / Expertenmodus** | zwei Ansichten der Verwaltung: wenige oder alle Einstellungen (Kapitel 3.3) |
| **Seitenleiste** (im Editor) | der Bereich rechts im Editor mit den Einstellungen der Seite oder des ausgewählten Blocks |
| **Kategorie** | ein Thema, dem du Beiträge oder Projekte zuordnest, zum Beispiel „Feste“. In der Vorlagenbibliothek heißen die Gruppen von Vorlagen ebenfalls Kategorien. |
| **Revision** | eine ältere, automatisch gespeicherte Fassung einer Seite oder eines Beitrags |
| **Papierkorb** | gelöschte Seiten und Beiträge liegen hier 30 Tage, bevor sie endgültig verschwinden |
| **Slider** (auch Slideshow, Karussell) | mehrere Bilder oder Karten, die nacheinander an derselben Stelle erscheinen. Eine einzelne Folie heißt **Slide**. |
| **Demo-Inhalte** / **Beispielinhalte** | erfundene Inhalte zum Ausprobieren: Demo-Inhalte sind ein ganzer Beispielverein, Beispielinhalte nur einige Projekte, Termine und Personen. Beides gehört nicht auf die echte Webseite. |
| **Test-Webseite** | eine Kopie eurer Webseite zum Ausprobieren, die Besucher nicht sehen. Euer Webhoster kann sie einrichten. |
| **Webhoster** | die Firma, bei der eure Webseite gespeichert ist |
| **Cache** | ein Zwischenspeicher, der die Webseite schneller macht, aber manchmal noch eine alte Fassung zeigt |
| **SMTP-Plugin** | ein Zusatzprogramm, damit E-Mails der Webseite zuverlässig ankommen |
| **ICS-Datei** | eine Datei mit einem Termin, die Kalender-Apps öffnen können |

---

## 2. Installation

**Wozu?** Damit eure WordPress-Webseite das Wir-mittendrin-Design und seine Funktionen bekommt. Das macht eine Person einmal – meist die, die sich um die Technik kümmert.

**Das brauchst du:**

- eine WordPress-Webseite (Version 7.1 oder neuer) und einen Zugang als **Administrator**
- die zwei Dateien von Wir-mittendrin:
  - `wir-mittendrin-0.10.3.zip` – das Theme (Aussehen)
  - `wir-mittendrin-core-0.10.3.zip` – das Plugin (Funktionen wie Projekte, Termine, Formulare)
- **Wichtig:** Probiere neue Versionen zuerst auf einer **Test-Webseite** aus, nicht auf eurer echten Vereinswebseite.
- Eine **Sicherung** der ganzen Webseite (Kapitel 13.1), bevor du etwas installierst oder aktualisierst.

> **Tipp:** Lade die ZIP-Dateien so hoch, wie du sie bekommen hast. Entpacke sie **nicht**.

### 2.1 Anmelden

1. Öffne im Browser die Adresse eurer Webseite und hänge `/wp-admin` an, zum Beispiel `https://www.euer-verein.de/wp-admin`.
2. Gib deinen **Benutzernamen** und dein **Passwort** ein.
3. Klicke auf **Anmelden**.

![Anmeldeseite von WordPress mit den Feldern Benutzername und Passwort, die Schaltfläche „Anmelden“ ist rot umrahmt](bilder/a01-anmelden.png)

### 2.2 Das Theme hochladen und aktivieren

1. Klicke links im Menü auf **Design › Themes**.
2. Klicke oben auf **Theme hinzufügen** und dann auf **Theme hochladen**.
3. Klicke auf **Datei auswählen** (je nach Browser auch „Durchsuchen“) und wähle die Datei `wir-mittendrin-0.10.3.zip`.
4. Klicke auf **Jetzt installieren**.
5. Wenn die Installation fertig ist, klicke auf **Aktivieren**. **Achtung:** Das ändert sofort das Aussehen eurer echten Webseite.

![Seite „Themes hinzufügen“ mit dem Feld zum Hochladen einer ZIP-Datei und der Schaltfläche „Jetzt installieren“](bilder/a02-theme-hochladen.png)

### 2.3 Das Plugin hochladen und aktivieren

1. Klicke links auf **Plugins › Plugin hinzufügen**.
2. Klicke oben auf **Plugin hochladen**.
3. Wähle die Datei `wir-mittendrin-core-0.10.3.zip` und klicke auf **Jetzt installieren**.
4. Klicke danach auf **Plugin aktivieren**.

![Seite „Plugins hinzufügen“ mit dem Feld zum Hochladen](bilder/a03-plugin-hochladen.png)

**So siehst du, dass es geklappt hat:** Unter **Plugins** steht „Wir-mittendrin Core“ mit einem blauen Rand (aktiv). Links im Menü gibt es jetzt **Wir-mittendrin** sowie **Projekte**, **Veranstaltungen**, **Team**, **Partner** und **Formulare**.

![Liste der Plugins, „Wir-mittendrin Core“ ist aktiv und rot umrahmt](bilder/a04-plugins-liste.png)

![Das WordPress-Menü links mit dem neuen Eintrag „Wir-mittendrin“, rot umrahmt](bilder/a05-dashboard-menue.png)

**Wenn etwas schiefgeht:**

- *„Der Link, dem du gefolgt bist, ist abgelaufen“* oder *„Die hochgeladene Datei überschreitet …“*: Die Datei ist für die Einstellungen eures Webhosters zu groß. Bitte euren Hoster, die Grenze für Uploads zu erhöhen (mindestens 16 MB).
- *„Das Paket konnte nicht installiert werden“*: Prüfe, ob du die richtige Datei gewählt hast (Theme bei Themes, Plugin bei Plugins).
- Für ein **Update** auf eine neuere Version lädst du die neue ZIP-Datei genauso hoch. WordPress fragt dann, ob die vorhandene Version ersetzt werden soll. Klicke dann auf **Installiertes durch Hochgeladenes ersetzen**. Eure Inhalte und Einstellungen bleiben erhalten.

---

## 3. Erste Schritte

### 3.1 Die Übersicht

**Wozu?** Die Übersicht ist deine Startseite in der Verwaltung. Hier siehst du, was noch fehlt, und kommst schnell zu den wichtigsten Aufgaben.

**Schritte:**

1. Melde dich an (Kapitel 2.1).
2. Klicke links im Menü auf **Wir-mittendrin**.

![Die Übersicht mit den Kacheln „Inhalte pflegen“, „Webseite gestalten“ und „Webseite verwalten“ sowie den Bereichen „Schnell erledigt“, „Fehlt noch“ und „Aktuelle Projekte“](bilder/b01-uebersicht.png)

**Was du hier siehst:**

- **Drei große Kacheln** führen in die drei Bereiche:
  - **Inhalte pflegen** – Seiten, Beiträge und Bilder
  - **Webseite gestalten** – Design, Farben, Schriften, Kopf- und Fußbereich
  - **Webseite verwalten** – Vereinsdaten, Module, Sicherungen
- **Schnell erledigt** – Knöpfe für häufige Aufgaben, zum Beispiel **Neuer Beitrag** oder **Bilder hochladen**.
- **Fehlt noch** – eine Liste mit Dingen, die eure Webseite noch braucht, zum Beispiel ein Impressum oder ein Logo. Jeder Punkt hat einen Link, der direkt an die richtige Stelle führt.
- **Aktuelle Projekte**, **Nächste Termine**, **Zuletzt bearbeitet**, **Entwürfe** – was gerade los ist.

Bereiche, die du nicht brauchst, blendest du mit dem **×** oben rechts im Bereich aus. Zurückholen kannst du sie mit **Ausgeblendete Hinweise und Bereiche wieder zeigen** ganz unten in der Übersicht.

### 3.2 Die Kopfleiste

Ganz oben in Wir-mittendrin steht immer die gleiche Leiste:

![Die Kopfleiste mit Vereinsname, Design-Status, Suchfeld, Umschalter „Einsteiger/Experte“ und „Zur Webseite“](bilder/b02-kopfleiste.png)

- **Design … veröffentlicht** oder **Entwurf** – zeigt, ob es Änderungen gibt, die noch nicht sichtbar sind.
- **Suchfeld** – tippe ein Wort, zum Beispiel „Logo“, und du kommst direkt zur passenden Einstellung.
- **Einsteiger / Experte** – siehe 3.3.
- **Zur Webseite** – öffnet eure Webseite in einem neuen Tab, so wie Besucher sie sehen. Zur Verwaltung kommst du über den vorherigen Tab oben im Browser zurück.

![Die Suche: Nach Eingabe von „Logo“ erscheinen passende Einstellungen zur Auswahl](bilder/b03-suche.png)

### 3.3 Einsteiger- und Expertenmodus

- Im **Einsteigermodus** siehst du nur die wichtigsten Einstellungen. **Das ist für die meisten Aufgaben genau richtig.**
- Der **Expertenmodus** zeigt alle Möglichkeiten, zum Beispiel einzelne Farben.
- Zum Umschalten klickst du oben rechts in der Kopfleiste auf **Experte** bzw. **Einsteiger**.
- Der Wechsel blendet Einstellungen nur ein oder aus. **Es geht nie etwas verloren.**

Unter einer Einstellung steht oft „4 weitere Einstellungen im Expertenmodus“. Dann weißt du, dass es dort mehr gibt.

### 3.4 Hilfe

- Links im Menü von Wir-mittendrin gibt es **Hilfe** mit kurzen Anleitungen zu den häufigsten Aufgaben.
- Auf jeder Einstellungsseite gibt es oben **Hilfe zu dieser Seite**. Sie beantwortet: Was kann ich hier tun? Wo wirkt es? Was ist empfohlen?

![Die Hilfe mit Suchfeld und Anleitungen wie „Logo ändern“ und „Entwurf, Vorschau und Veröffentlichen“](bilder/b04-hilfe.png)

![Aufgeklappte „Hilfe zu dieser Seite“ auf der Seite Kopfbereich](bilder/b05-hilfe-zu-dieser-seite.png)

### 3.5 Abmelden

Fahre oben rechts mit der Maus über **Willkommen, …** und klicke auf **Abmelden**. Melde dich immer ab, wenn du an einem fremden oder gemeinsam genutzten Computer arbeitest.

---

## 4. Der Einrichtungsassistent

**Wozu?** Der Assistent richtet eine neue Webseite in neun kurzen Schritten ein: Name, Logo, Design, Farben, Kontakt, erste Seiten, Menü und Startseite. Danach hat eure Webseite ein Grundgerüst.

**Das brauchst du:** Administrator-Rechte. Das Logo als Bilddatei (PNG, JPG oder SVG) – wenn ihr noch keins habt, überspringst du den Schritt.

**So startest du ihn:** Klicke in der **Übersicht** im Bereich **Einrichtung** auf **Einrichtung starten**. Später rufst du ihn unter **Hilfe › Einrichtungsassistent erneut starten** noch einmal auf.

Die Anzeige „0 von 4 Schritten erledigt“ in der Übersicht zählt etwas anderes als der Assistent: Impressum, Datenschutzerklärung, Logo und Kontaktangaben.

![Die Übersicht einer neuen Webseite, die Schaltfläche „Einrichtung starten“ ist rot umrahmt](bilder/a06-uebersicht-neu.png)

**Gut zu wissen:**

- Links siehst du alle neun Schritte. Ein Haken zeigt, was erledigt ist.
- Jeden Schritt außer dem ersten kannst du **überspringen**.
- Mit **Später fortsetzen** (oben rechts) hörst du auf. Deine Angaben bleiben gespeichert.
- Der Assistent ändert **keine vorhandenen Seiten**. Neue Seiten legt er als Entwurf an.

### Schritt 1: Euer Verein

1. Trage bei **Name eures Vereins** den vollständigen Namen ein.
2. Schreibe bei **Was macht euer Verein?** ein bis zwei Sätze.
3. Setze den Haken bei **Den Namen auch als Titel der Webseite verwenden**, wenn der Name im Browser-Tab erscheinen soll.
4. Klicke auf **Weiter**.

![Schritt 1 „Euer Verein“ mit Name und Beschreibung](bilder/a10-assistent-verein.png)

### Schritt 2: Logo

1. Klicke auf **Bild wählen**.
2. Lade dein Logo hoch oder wähle es aus der Mediathek (siehe 7.4).
3. Klicke auf **Weiter**. Ohne Logo klickst du auf **Überspringen** – dann steht der Vereinsname in Schrift oben auf der Seite.

![Schritt 2 „Logo“ mit den Schaltflächen „Bild wählen“ und „Überspringen“](bilder/a11-assistent-logo.png)

### Schritt 3: Design

1. Klicke das Design an, das euch gefällt. Rechts oder darunter siehst du eine Vorschau.
2. Klicke auf **Weiter**.

Die vier Designs: **Gemeinschaft** (warm, einladend), **Klarheit** (ruhig, sehr gut lesbar), **Lebensfreude** (bildstark), **Tradition – Wir mittendrin** (das vertraute Bild der bisherigen Webseite). Du kannst das Design später jederzeit wechseln, ohne Inhalte zu verlieren.

![Schritt 3 „Design“, das Design „Tradition – Wir mittendrin“ ist ausgewählt](bilder/a12-assistent-design.png)

### Schritt 4: Farben und Schrift

Wähle ein **Farbset** und eine **Schrift**. Wenn du unsicher bist: Lass die Vorauswahl („Originalfarben“) und klicke auf **Weiter**.

![Schritt 4 „Farben und Schrift“ mit Farbsets und Schriftpaaren](bilder/a13-assistent-farben.png)

### Schritt 5: Kontakt

1. Trage **Straße und Hausnummer**, **PLZ**, **Ort** und eine **E-Mail-Adresse für Anfragen** ein. Nimm am besten eine allgemeine Adresse des Vereins, keine private.
2. Die **Telefonnummer** ist freiwillig.
3. Klicke auf **Weiter**.

![Schritt 5 „Kontakt“ mit Adresse und E-Mail-Adresse](bilder/a14-assistent-kontakt.png)

### Schritt 6: Seiten

Wähle, welche Seiten angelegt werden sollen: **Über uns**, **Aktuelles**, **Spenden**, **Kontakt**. **Impressum** und **Datenschutzerklärung** sind Pflicht und immer dabei.

Mit **Neue Seiten mit Beispieltexten füllen** bekommen die Seiten Beispieltexte und Platzhalterbilder. Die ersetzt du später durch eure eigenen.

![Schritt 6 „Seiten“ mit Auswahl der Seiten](bilder/a15-assistent-seiten.png)

### Schritt 7: Navigation

Wähle **Die neuen Seiten ins Menü aufnehmen (empfohlen)**. Seiten erscheinen im Menü, sobald sie veröffentlicht sind.

![Schritt 7 „Navigation“](bilder/a16-assistent-navigation.png)

### Schritt 8: Startseite

1. Wähle **Startseite als Entwurf anlegen (empfohlen)**.
2. Wähle einen **Aufbau**, zum Beispiel **Startseite: klassisch**.

Die neue Startseite wird erst zur Startseite, wenn du sie veröffentlichst.

![Schritt 8 „Startseite“ mit acht Aufbauten zur Auswahl](bilder/a17-assistent-startseite.png)

### Schritt 9: Zusammenfassung

1. Prüfe die Zusammenfassung.
2. Nur auf einer **Test-Webseite**: Setze den Haken bei **Auch die Demo-Inhalte dieses Designs ergänzen**. Dann bekommst du einen vollständigen Beispielverein zum Ausprobieren. Er lässt sich wieder entfernen (Kapitel 13.4). Auf eurer echten Webseite setzt du den Haken **nicht** – sonst erscheinen dort erfundene Personen, Termine und Projekte.
3. Klicke auf **Einrichtung abschließen**.

![Schritt 9 „Zusammenfassung“, die Schaltfläche „Einrichtung abschließen“ ist rot umrahmt](bilder/a18-assistent-zusammenfassung.png)

**So siehst du, dass es geklappt hat:** Du landest in der Übersicht. Im Bereich **Fehlt noch** stehen nur noch Punkte, die du selbst erledigen musst – zum Beispiel das Impressum ausfüllen.

**Wenn etwas schiefgeht:** Starte den Assistenten unter **Hilfe › Einrichtungsassistent erneut starten** noch einmal. Vorhandene Seiten überschreibt er nie.

### Jetzt noch: die Seiten fertig machen

Der Assistent legt alle neuen Seiten als **Entwurf** an – auch **Impressum**, **Datenschutzerklärung** und die Startseite. Besucher sehen sie erst, wenn du sie veröffentlichst.

1. Klicke links auf **Seiten**.
2. Öffne **Impressum**. Ersetze alle Texte in eckigen Klammern [so] durch eure Angaben.
3. Lass Impressum und Datenschutzerklärung von einer fachkundigen Person prüfen. Die Vorlagen sind ein Vorschlag, **keine Rechtsberatung**.
4. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen** (Kapitel 7.2).
5. Mach dasselbe mit der **Datenschutzerklärung**, den anderen Seiten und der Startseite.

---

## 5. Das Grundprinzip: Entwurf, Vorschau, Veröffentlichen

Das ist das Wichtigste in dieser Anleitung. **Alles, was du am Aussehen änderst, ist zuerst nur ein Entwurf.** Besucher sehen nichts davon, bis du auf **Veröffentlichen** klickst.

![Seite „Farben und Schriften“ mit einem anderen Schriftpaar; rot umrahmt sind der Hinweis auf den Entwurf und die Schaltflächen „Vorschau“ und „Veröffentlichen“](bilder/h01-entwurf.png)

**So gehst du immer vor:**

1. **Ändern:** Wähle eine Einstellung. Sie wird sofort als Entwurf gespeichert. In der Kopfleiste steht dann **Entwurf**.
2. **Vorschau:** Klicke auf **Vorschau**. Du siehst eure echte Webseite mit der Änderung – nur du.
3. **Veröffentlichen:** Wenn alles passt, klicke auf **Veröffentlichen**. Unten erscheint kurz die Bestätigung „Veröffentlicht. Die Änderungen sind jetzt auf deiner Webseite sichtbar.“

Vor Schritten, die mehr verändern, fragt Wir-mittendrin vorher nach. Das gilt zum Beispiel, wenn du ein Design zurücksetzt oder eine Sicherung wiederherstellst.

**Welcher Veröffentlichen-Knopf?**

- **Veröffentlichen unten auf einer Einstellungsseite** macht nur die Änderungen dieser Seite sichtbar.
- **Veröffentlichen oben in der Kopfleiste** macht **alle** offenen Änderungen aus allen Bereichen sichtbar – auch die anderer Personen. Vorher fragt Wir-mittendrin „Alle Änderungen veröffentlichen?“ und zeigt dir die Liste.

Solange es einen Entwurf gibt, steht auf der Seite ein Hinweis wie „Du siehst einen unveröffentlichten Entwurf (1 Änderung)“ mit **Vorschau anzeigen**, **Veröffentlichen** und **Verwerfen**.

![Nach dem Veröffentlichen erscheint unten die Bestätigung, dass die Änderung jetzt auf der Webseite sichtbar ist](bilder/h02-veroeffentlichen-rueckfrage.png)

**Etwas gefällt dir nicht mehr?**

- **Vor dem Veröffentlichen:** Klicke auf **Verwerfen** bzw. **Änderungen verwerfen**. Dann gilt wieder der veröffentlichte Stand. Mit **Zurück zu den Farben und Schriften des Designs** kehrst du ganz zu den Vorgaben des Designs zurück.
- **Nach dem Veröffentlichen:** Bei jedem Veröffentlichen speichert Wir-mittendrin eine Version. Unter **Gestaltungsversionen** klickst du bei einer früheren Version auf **Wiederherstellen**.

![Bereich „Gestaltungsversionen“ mit einer früheren Version und der Schaltfläche „Wiederherstellen“](bilder/h03-fruehere-version.png)

**Seiten und Beiträge** haben zwei Fälle:

- **Die Seite ist noch ein Entwurf:** Du siehst oben **Entwurf speichern** und **Veröffentlichen**. Speichern ist hier noch nicht öffentlich.
- **Die Seite ist schon veröffentlicht:** Du siehst oben nur **Speichern**. **Jeder Klick auf Speichern ist sofort auf der Webseite sichtbar.** Willst du erst prüfen, wie es aussieht, nutze vorher die Vorschau (Symbol **Anzeigen** oben rechts).

Frühere Fassungen findest du unter **Revisionen** (Kapitel 13.3).

> **Merke:** Bei Einstellungen macht erst **Veröffentlichen** eine Änderung sichtbar. Bei schon veröffentlichten Seiten und Beiträgen tut das bereits **Speichern**.

---

## 6. Das Aussehen der Webseite gestalten

Alle Einstellungen für das Aussehen findest du unter **Wir-mittendrin › Webseite gestalten**. Diesen Bereich sehen nur Administratoren. Denk an das Grundprinzip aus Kapitel 5: ändern, Vorschau, veröffentlichen.

![Die Seite „Webseite gestalten“ mit allen Bereichen von „Designs“ bis „Seitenlayouts“](bilder/g08-gestalten.png)

### 6.1 Ein Design auswählen

**Wozu?** Das Design bestimmt Farben, Schriften, Formen und den Kopf- und Fußbereich. **Eure Inhalte bleiben beim Wechsel unverändert.**

**Schritte:**

1. Öffne **Webseite gestalten › Designs**.
2. Klicke bei einem Design auf **Vorschau**, um es mit euren Inhalten anzusehen.
3. Gefällt es dir, klicke auf **Verwenden** (in der Vorschau: **Dieses Design verwenden**).
4. Wir-mittendrin zeigt dir, was **bleibt gleich** und was **ändert sich**. Klicke auf **Design wechseln**.

![Die Seite „Designs“ mit den vier Designs; „Verwenden“ ist rot umrahmt](bilder/c01-designs.png)

![Vorschau eines Designs mit den Inhalten des Beispielvereins](bilder/c02-design-vorschau.jpg)

**So siehst du, dass es geklappt hat:** Beim Design steht **Aktiv**. Öffne **Zur Webseite** oben rechts.

**Gut zu wissen:** Deine Anpassungen bleiben **pro Design** gespeichert. Wechselst du später zurück, sind sie wieder da.

**Wenn etwas schiefgeht:** Direkt nach dem Wechsel gibt es **Rückgängig**. Oder du wählst das vorherige Design einfach wieder.

### 6.2 Farben und Schriften ändern

**Wozu?** Damit die Webseite zu eurem Verein passt, zum Beispiel zu den Farben eures Logos.

**Schritte:**

1. Öffne **Webseite gestalten › Farben und Schriften**.
2. Wähle bei **Farbset** eine Farbgruppe, zum Beispiel **Natur**. (Das Design **Tradition** behält seine Originalfarben; einzelne Farben änderst du dort im Expertenmodus.)
3. Wähle bei **Schriftpaar** eine Schrift. **Besonders klar** ist besonders gut lesbar.
4. Klicke auf **Vorschau** (unten neben **Veröffentlichen**). Du siehst eure Webseite mit der Änderung.
5. Klicke auf **Veröffentlichen**.

![Die Seite „Farben und Schriften“ mit Farbsets, Schriftpaaren und Vorschau](bilder/c03-farben.png)

**Gut zu wissen:** Im **Expertenmodus** kannst du jede einzelne Farbe ändern. Wir-mittendrin prüft dabei, ob Text auf dem Hintergrund gut lesbar ist („Gut lesbar auf Hintergrund · Kontrast 9,10 : 1“). Wähle nur Farben mit dem Hinweis „Gut lesbar“.

### 6.3 Das Logo hochladen

**Wozu?** Das Logo erscheint oben auf jeder Seite, im Fußbereich und als kleines Symbol im Browser-Tab.

**Das brauchst du:** Das Logo als Bilddatei. Gut sind PNG oder SVG mit durchsichtigem Hintergrund, mindestens 400 Pixel breit.

**Schritte:**

1. Öffne **Webseite gestalten › Kopfbereich**.
2. Klicke unter **Logo** auf **Bild wählen** (oder **Bild ersetzen**, wenn schon eins da ist).
3. Lade das Logo hoch oder wähle es aus der Mediathek (siehe 7.4) und bestätige.
4. Wähle bei **Logo-Größe** zum Beispiel **Mittel**.
5. Klicke auf **Vorschau**, dann auf **Veröffentlichen**.

![Die Seite „Kopfbereich“, die Schaltfläche „Bild wählen“ unter „Logo“ ist rot umrahmt](bilder/c04-kopfbereich-logo.png)

### 6.4 Kopf- und Fußbereich einstellen

**Kopfbereich** (**Webseite gestalten › Kopfbereich**):

- **Aufbau des Kopfbereichs** – zum Beispiel Logo links und Menü rechts, oder Logo mittig.
- **Hervorgehobener Button** – eine auffällige Schaltfläche oben rechts, zum Beispiel „Jetzt spenden“. Trage eine **Beschriftung** ein und bei **Führt zu** die Adresse der Seite, zum Beispiel `/spenden/`. Die Adresse einer Seite findest du im Editor rechts unter **Titelform** (zum Beispiel `spenden`); schreibe sie mit Schrägstrichen davor und dahinter.
- **Beim Scrollen oben bleiben** – der Kopfbereich bleibt sichtbar, wenn Besucher nach unten scrollen.
- **Menü auf Smartphones** – wie sich das Menü auf dem Handy öffnet.

![Kopfbereich: Auswahl des Aufbaus](bilder/c05-kopfbereich-aufbau.png)

**Fußbereich** (**Webseite gestalten › Fußbereich**):

- **Aufbau des Fußbereichs** – zum Beispiel **Vier Spalten**.
- **Elemente im Fußbereich** – schalte ein, was unten auf jeder Seite stehen soll: Öffnungszeiten, Social-Media-Links, Spendeninformationen. Die Inhalte kommen aus den **Vereinsdaten** (Kapitel 12).

![Die Seite „Fußbereich“](bilder/c06-fussbereich.png)

### 6.5 Das Menü bearbeiten

**Wozu?** Das Menü sind die Links oben auf jeder Seite. Am Anfang zeigt es automatisch alle veröffentlichten Seiten.

**Schritte:**

1. Öffne **Webseite gestalten › Navigation**.
2. Falls du noch das automatische Menü hast: Klicke auf **Menüpunkte selbst festlegen**.
3. Wähle bei **Seite hinzufügen** eine Seite aus der Liste und klicke auf **Hinzufügen**.
4. Mit den Pfeilen verschiebst du Menüpunkte nach oben oder unten. Mit **Ins Untermenü** wird ein Punkt zum Unterpunkt des Punkts darüber; **Hauptpunkt** macht das rückgängig.
5. Klicke auf **Menü speichern**.

![Die Seite „Navigation“ mit den Menüpunkten des Beispielvereins](bilder/c07-navigation.png)

**Gut zu wissen:**

- Impressum und Datenschutzerklärung stehen automatisch im Fußbereich. Die beiden Seiten müssen nicht ins Hauptmenü.
- **Achtung:** Anders als beim Aussehen gibt es beim Menü keinen Entwurf. Nach **Menü speichern** ist das neue Menü sofort sichtbar. Direkt danach kannst du es mit **Rückgängig** zurücknehmen.
- Eine Seite erscheint erst im Menü, wenn sie **veröffentlicht** ist.
- Das Menü sollte höchstens sechs Hauptpunkte haben. Unterseiten gehören ins Untermenü.
- Schnell geht es auch mit dem Schnellstart **Seiten ins Menü aufnehmen** (Kapitel 7.1).

### 6.6 Die Startseite gestalten

**Wozu?** Die Startseite sehen Besucher zuerst. Sie besteht aus Abschnitten, zum Beispiel einem großen Bild, drei Karten und einem Spendenaufruf.

**Schritte:**

1. Öffne **Webseite gestalten › Startseite**.
2. Wähle, was passt:
   - **Es gibt schon eine Startseite:** Klicke auf **Startseite im Seitenaufbau bearbeiten**.
   - **Du willst neu anfangen:** Klicke auf **Neue Startseite als Entwurf anlegen** und wähle einen Aufbau. Die bisherige Startseite bleibt, bis du die neue veröffentlichst.
   - **Es gibt noch keine Startseite:** Klicke auf **Startseite anlegen** und wähle einen Aufbau.
3. Im Editor ersetzt du Texte und Bilder und ordnest die Abschnitte im **Seitenaufbau** (Kapitel 7.3).
4. Klicke auf **Veröffentlichen** (neue Startseite) oder **Speichern** (schon veröffentlichte Startseite – sofort sichtbar, siehe Kapitel 5).

![Die Seite „Startseite“](bilder/c08-startseite.png)

### 6.7 Weitere Gestaltungsbereiche

Diese Bereiche brauchst du seltener. Was jede Einstellung bewirkt, steht im **Funktionshandbuch**.

| Bereich | Was du dort einstellst |
|---|---|
| **Boxen und Abschnitte** | das Aussehen aller Karten und Kästen: Fläche, Rahmen oder Schatten, Ecken, Innenabstand |
| **Schrift und Layout** | Schriftgröße insgesamt, Zeilenabstand, Breite der Texte, Form der Buttons |
| **Beiträge** | wie Neuigkeiten erscheinen: als Karten, Liste oder Magazin |
| **Bewegung und Slider** | Animationen und die Grundeinstellungen aller Slideshows |
| **Mobile Darstellung** | Feinheiten für Smartphones und Tablets |
| **Barrierefreiheit** | Lesbarkeit, unterstrichene Links, Bewegung |
| **Barrierefreiheits-Werkzeugleiste** | Bedienungshilfen für Besucher (Kapitel 10) |
| **Seitenlayouts** | alle fertigen Abschnitte und Startseiten zum Ansehen |

---

## 7. Seiten, Beiträge und Bilder

Unter **Wir-mittendrin › Inhalte pflegen** findest du **Seiten**, **Beiträge** sowie **Bilder und Dokumente**. Dieselben Inhalte erreichst du auch links im WordPress-Menü.

![Die Seite „Inhalte pflegen“ mit Seiten, Beiträgen sowie Bildern und Dokumenten](bilder/d01-inhalte-pflegen.png)

### 7.1 Eine neue Seite mit dem Schnellstart anlegen

**Wozu?** Der Schnellstart legt eine Seite mit einer passenden Vorlage an. Du musst nur noch die Beispieltexte ersetzen.

**Schritte:**

1. Klicke in der **Übersicht** auf **Schnellstart** (Bereich „Schnell erledigt“).
2. Wähle **Seite anlegen**.
3. Gib den **Titel der Seite** ein, zum Beispiel „Unser Garten“, und klicke auf **Weiter**.
4. Wähle eine **Seitenvorlage**, zum Beispiel **Seite: Über uns** – oder **Leere Seite**, wenn du alles selbst aufbauen möchtest. Klicke auf **Weiter**.
5. Entscheide, ob die Seite **ins Menü** soll.
6. Klicke auf **Entwurf anlegen und öffnen**. Der Editor öffnet sich.

![Der Schnellstart mit allen Abläufen](bilder/d02-schnellstart.png)

![Schnellstart „Seite anlegen“, Schritt 2: Auswahl der Seitenvorlage](bilder/d03-schnellstart-seite.png)

**Der Schnellstart kann noch mehr:** Startseite anlegen, Beitrag schreiben, erste Bildergalerie, erstes Förderprojekt, erste Veranstaltung, erstes Vorstandsmitglied, Spendenseite, Kontaktseite und Seiten ins Menü aufnehmen.

### 7.2 Im Editor arbeiten

**Wozu?** Im Editor schreibst du Texte und fügst Bilder ein. Du siehst die Seite dabei fast so, wie Besucher sie sehen.

![Der Editor mit der Seite „Über uns“; rechts der Seitenaufbau, oben die Schaltflächen „Seitenaufbau“ und „Speichern“ rot umrahmt](bilder/d04-editor.png)

**Die wichtigsten Knöpfe oben:**

| Knopf | Was er tut |
|---|---|
| **‹** (Pfeil ganz links) | zurück zur Liste |
| **+** (blaues Quadrat) | einen Block einfügen, zum Beispiel ein Bild oder eine Überschrift |
| **↶ ↷** (gebogene Pfeile) | rückgängig machen / wiederherstellen |
| drei waagerechte Striche | Übersicht aller Blöcke der Seite |
| Kästchen mit Pfeil nach rechts oben | die Seite auf der Webseite ansehen |
| Bildschirm-Symbol (**Anzeigen**) | Vorschau, auch als **Mobil** (Smartphone) |
| Symbol mit Raster (**Seitenaufbau**) | rechts die Liste aller Abschnitte zeigen (7.3) |
| Rechteck mit Streifen rechts (**Einstellungen**) | rechts die Einstellungen der Seite oder des Blocks zeigen |
| **Entwurf speichern** | nur bei Entwürfen: speichern, ohne zu veröffentlichen |
| **Veröffentlichen** / **Speichern** | sichtbar machen; bei schon veröffentlichten Seiten heißt der Knopf **Speichern** und wirkt sofort (Kapitel 5) |
| **⋮** | weitere Optionen, zum Beispiel Einsteiger- und Expertenmodus |

Fährst du mit der Maus über ein Symbol, erscheint sein Name.

**Veröffentlichen geht in zwei Klicks:** Nach dem ersten Klick auf **Veröffentlichen** öffnet sich rechts das Fenster **Bereit zur Veröffentlichung?**. Klicke dort oben noch einmal auf **Veröffentlichen**. Mit **Abbrechen** kehrst du zurück (Kapitel 7.6).

**Text ändern:**

1. Klicke in den Text, den du ändern möchtest.
2. Tippe wie in einem Schreibprogramm. Über dem Text erscheint eine kleine Leiste für **fett**, *kursiv* und Links.
3. Mit der Eingabetaste beginnst du einen neuen Absatz.

![Ein Absatz im Editor ist ausgewählt, darüber die Werkzeugleiste des Blocks](bilder/d05-editor-text.png)

**Einen Block einfügen:**

1. Klicke auf das blaue **+** oben links.
2. Tippe in die Suche, was du brauchst, zum Beispiel „Bild“, „Überschrift“ oder „Slider“.
3. Klicke auf den Block. Er erscheint an der Stelle, an der du zuletzt warst.

![Der Block-Inserter mit dem Suchwort „Slider“](bilder/d14-block-einfuegen.png)

**Ein Bild austauschen:** Klicke auf das Bild, dann in der kleinen Leiste darüber auf **Ersetzen** und wähle ein Bild aus der Mediathek oder lade ein neues hoch.

> **Tipp:** Schreibfehler oder falsch gelöscht? **Strg + Z** (Mac: **Cmd + Z**) macht den letzten Schritt rückgängig.

### 7.3 Abschnitte verschieben, ausblenden und hinzufügen (Seitenaufbau)

**Wozu?** Im **Seitenaufbau** siehst du alle Abschnitte einer Seite von oben nach unten – mit kleiner Vorschau. Dort ordnest du die Seite, ohne etwas kaputt zu machen.

**Schritte:**

1. Öffne die Seite im Editor.
2. Klicke oben rechts auf das Symbol **Seitenaufbau**. Rechts erscheint die Liste.
3. Bei jedem Abschnitt gibt es Symbole (der Name erscheint, wenn du mit der Maus darüberfährst):
   - **↑** / **↓** (**Nach oben** / **Nach unten**) – verschieben
   - zwei Kästchen (**Duplizieren**) – eine Kopie darunter anlegen
   - durchgestrichenes Auge (**Auf der Webseite ausblenden**) – vorübergehend verstecken. Der Abschnitt bleibt erhalten; mit demselben Symbol (**Auf der Webseite zeigen**) holst du ihn zurück.
   - Raute (**Als Vorlage speichern**) – für andere Seiten wiederverwenden
   - rote Mülltonne (**Löschen**) – mit Rückfrage; danach mit **Rückgängig** zurückholbar
4. Klicke auf **Speichern** bzw. **Veröffentlichen** (Kapitel 5: bei schon veröffentlichten Seiten ist **Speichern** sofort sichtbar).

![Der Seitenaufbau mit den Abschnitten „Seiteneinstieg“, „Icon-Boxen“ und „Vier Kennzahlen“ und ihren Knöpfen](bilder/d06-seitenaufbau.png)

**Einen neuen Abschnitt aus der Vorlagenbibliothek hinzufügen:**

1. Klicke im Seitenaufbau unten auf **Abschnitt hinzufügen**. Die **Vorlagenbibliothek** öffnet sich.
2. Wähle links eine Kategorie, zum Beispiel **Boxen**, oder tippe ein Suchwort.
3. Klicke auf eine Vorlage, um die große Vorschau zu sehen. Oben kannst du auf **Smartphone** umschalten.
4. Klicke auf **Diese Vorlage einfügen**. Der Abschnitt erscheint mit Beispieltexten unter dem ausgewählten Abschnitt.
5. Ersetze die Beispieltexte und -bilder.

![Die Vorlagenbibliothek mit Kategorien links und Vorschaubildern](bilder/d07-bibliothek.png)

![Die große Vorschau einer Vorlage mit der Schaltfläche „Diese Vorlage einfügen“](bilder/d08-bibliothek-vorschau.png)

> **Tipp:** Mit dem Stern markierst du Vorlagen als **Favoriten**. Unter **Meine Vorlagen** findest du Abschnitte, die du selbst gespeichert hast.

### 7.4 Bilder hochladen und beschreiben

**Wozu?** Bilder machen eure Webseite lebendig. Jedes Bild braucht eine **Bildbeschreibung (Alternativtext)** – für blinde Menschen und für Suchmaschinen.

**Das brauchst du:** Fotos als JPG, am besten zwischen 1600 und 2400 Pixel breit und kleiner als 500 KB.

> **Bevor du ein Foto hochlädst:** Frag alle Personen, die gut zu erkennen sind, ob sie einverstanden sind – am besten schriftlich. Bei Kindern fragst du die Eltern. Nimm nur Fotos, die ihr selbst gemacht habt oder benutzen dürft.

**Bilder hochladen:**

1. Klicke in der Übersicht auf **Bilder hochladen** – oder links auf **Medien › Mediendatei hinzufügen**.
2. Ziehe die Dateien in den umrahmten Bereich oder klicke auf **Dateien auswählen**.
3. Warte, bis alle Bilder hochgeladen sind.

![Die Seite zum Hochladen von Dateien; der Bereich zum Hineinziehen ist rot umrahmt](bilder/d10-mediathek-hochladen.png)

**Bild beschreiben:**

1. Klicke links auf **Medien** und dann auf ein Bild.
2. Trage bei **Alternativtext** in wenigen Worten ein, was zu sehen ist, zum Beispiel „Drei Kinder pflanzen Tomaten im Gemeinschaftsgarten“.
3. Unter **Urheber** trägst du ein, wer das Foto gemacht hat.
4. Die Änderung wird automatisch gespeichert.

![Die Bilddetails mit dem Feld „Alternativtext“, rot umrahmt](bilder/d11-bild-beschreibung.jpg)

**Gute Bildbeschreibungen:** Kurz (ein Satz), sagen, was wichtig ist. Nicht „Bild von …“ schreiben. Reine Schmuckbilder ohne Aussage dürfen leer bleiben.

### 7.5 Einen Beitrag schreiben

**Wozu?** Beiträge sind Neuigkeiten: Berichte, Einladungen, Ankündigungen. Sie erscheinen unter „Aktuelles“ und auf der Startseite.

**Schritte:**

1. Klicke in der Übersicht auf **Neuer Beitrag** – oder nimm den Schnellstart **Beitrag schreiben**.
2. Schreibe oben den **Titel**, zum Beispiel „Unser Sommerfest“.
3. Klicke darunter in die Zeile und schreibe den Text. Neue Absätze mit der Eingabetaste.
4. Rechts unter **Beitrag**: Klicke auf **Beitragsbild festlegen** und wähle ein Bild. Es erscheint in der Übersicht der Neuigkeiten.
5. Wähle unter **Kategorien** ein Thema, zum Beispiel „Feste“.
6. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Der Editor für einen neuen Beitrag mit Titel; „Veröffentlichen“ ist rot umrahmt, rechts die Kategorien](bilder/d12-beitrag.png)

### 7.6 Vor dem Veröffentlichen: die Hinweise

Wenn du auf **Veröffentlichen** klickst, prüft Wir-mittendrin die Seite und zeigt unter **Vor dem Veröffentlichen** Hinweise, zum Beispiel:

- ein Bild ohne Bildbeschreibung
- ein Platzhalter aus einer Vorlage, der noch nicht ersetzt ist
- eine Überschrift, die eine Ebene überspringt
- ein Link, der noch nirgendwohin führt

Die Hinweise stehen im Fenster **Bereit zur Veröffentlichung?** im Bereich **Vor dem Veröffentlichen**. Mit **Zeigen** springst du zur Stelle. **Du kannst trotzdem veröffentlichen** – die Hinweise helfen nur. Erst ein zweiter Klick auf **Veröffentlichen** oben in diesem Fenster veröffentlicht die Seite; **Abbrechen** führt zurück zum Editor.

![Die Hinweise „Vor dem Veröffentlichen“ mit einem Bild ohne Beschreibung und einer übersprungenen Überschriftenebene](bilder/d09-vor-dem-veroeffentlichen.png)

### 7.7 Eine Bildergalerie anlegen

**Schritte:**

1. Öffne den **Schnellstart** und wähle **Meine erste Bildergalerie**.
2. Gib den Titel der Seite ein, zum Beispiel „Sommerfest 2026“, und klicke auf **Weiter**.
3. Klicke auf **Fotos aus der Mediathek wählen**. Wähle mehrere Bilder (mit gedrückter **Strg**-Taste oder einfach nacheinander anklicken) und bestätige.
4. Wähle die Darstellung und klicke auf **Entwurf anlegen und öffnen**.
5. Prüfe die Seite im Editor. Klicke dann auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Schnellstart „Meine erste Bildergalerie“ mit der Schaltfläche „Fotos aus der Mediathek wählen“](bilder/d13-schnellstart-galerie.png)

> **Tipp:** Gib jedem Foto vorher in der Mediathek einen Alternativtext und den Namen der Fotografin oder des Fotografen (7.4).

### 7.8 Eine Slideshow (Slider) einfügen

**Wozu?** Ein Slider zeigt mehrere Bilder oder Karten nacheinander an derselben Stelle.

**Schritte:**

1. Öffne die Seite im Editor.
2. Am einfachsten: **Seitenaufbau › Abschnitt hinzufügen**, Kategorie **Medien**, Vorlage **Bild-Slideshow** oder **Kartenkarussell**.
3. Oder: Klicke auf **+**, suche „Slider“ und füge den Block **Slider** ein.
4. Ersetze die Bilder: Klicke auf ein Bild und dann auf **Ersetzen**.
5. Für eine weitere Folie klickst du auf eine Folie (Slide), dann in der kleinen Leiste darüber auf **⋮** und auf **Duplizieren**. Ersetze danach Bild und Text der Kopie.
6. Klicke auf **Speichern** bzw. **Veröffentlichen** (siehe Kapitel 5).

**Gut zu wissen:** Automatisches Abspielen ist am Anfang aus – das ist für viele Menschen angenehmer. Die Grundeinstellungen aller Slider findest du unter **Webseite gestalten › Bewegung und Slider**.

### 7.9 Boxen hinzufügen

**Wozu?** Boxen (auch Karten) zeigen kurze Informationen nebeneinander, zum Beispiel „Was wir anbieten“, Öffnungszeiten oder Ansprechpersonen.

**Schritte:**

1. Im Editor: **Seitenaufbau › Abschnitt hinzufügen**.
2. Wähle die Kategorie **Boxen**, zum Beispiel **Infoboxen mit Icon** oder **Drei Karten mit Bild**.
3. Klicke auf **Diese Vorlage einfügen** und ersetze die Texte.

**Aussehen aller Boxen ändern:** unter **Webseite gestalten › Boxen und Abschnitte**. Dort gilt die Einstellung für alle Boxen der Webseite. Eine einzelne Box kannst du im Editor rechts unter **Gestaltung dieses Elements** anders gestalten (nur im Expertenmodus, siehe 3.3); mit **Globale Einstellung verwenden** kehrt sie zur gemeinsamen Gestaltung zurück.

### 7.10 Dateien zum Herunterladen anbieten

1. Lade die Datei (zum Beispiel eure Satzung als PDF) in die Mediathek hoch (7.4).
2. Füge im Editor über **Seitenaufbau › Abschnitt hinzufügen** aus der Kategorie **FAQ & Downloads** eine Vorlage wie **Satzung** ein – oder den Block **Downloads**.
3. Klicke in den Block mit den Beispieleinträgen. Entferne die Beispieleinträge mit **Entfernen**.
4. Klicke auf **Dateien hinzufügen** und wähle eure Dateien aus der Mediathek. Die Reihenfolge änderst du mit **Nach oben** / **Nach unten**.

Dafür muss das Modul **Downloads** eingeschaltet sein (Kapitel 12).

Format, Größe und Datum ergänzt Wir-mittendrin automatisch.

---

## 8. Projekte, Termine, Team, Spenden und Formulare

Diese Inhalte haben eigene Menüpunkte links in WordPress: **Projekte**, **Veranstaltungen**, **Team**, **Partner** und **Formulare**. Was du dort einträgst, erscheint automatisch an allen passenden Stellen der Webseite – zum Beispiel in der Projektübersicht oder im Kalender.

> **Fehlt ein Menüpunkt?** Dann ist das Modul ausgeschaltet. Schalte es unter **Webseite verwalten › Module** ein (Kapitel 12).

### 8.1 Ein Förderprojekt veröffentlichen

**Wozu?** Ein Projekt zeigt, was euer Verein unterstützt – mit Status, Bildern und auf Wunsch mit Finanzierungsstand.

**Schritte:**

1. Öffne den **Schnellstart › Mein erstes Förderprojekt** – oder links **Projekte › Projekt hinzufügen**.
2. Gib den **Namen des Projekts** und eine **Kurzbeschreibung** ein.
3. Wähle den **Status**: Geplant, In Vorbereitung, Laufend oder Abgeschlossen.
4. Klicke auf **Entwurf anlegen und öffnen**.
5. Im Editor: Schreibe die ausführliche Beschreibung und lege rechts ein **Beitragsbild** fest.
6. Öffne rechts den Bereich **Projektangaben** und ergänze, was ihr zeigen möchtet:
   - **Beginn** und **Ende**
   - **Finanzierungsziel in Euro** und **Bereits gesammelt in Euro** – nur dann erscheint ein Fortschrittsbalken. Trag nur echte Zahlen ein.
   - **Spendenlink für dieses Projekt**
   - **Ansprechperson** aus dem Team, **Beteiligte Partner**, **Bildergalerie**
   - **Dieses Projekt hervorheben** – erscheint dann groß auf der Startseite
7. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Liste der Projekte mit der Schaltfläche zum Hinzufügen](bilder/e01-projekte-liste.png)

![Der Editor eines Projekts mit dem Bereich „Projektangaben“ rechts](bilder/e02-projekt.png)

### 8.2 Eine Veranstaltung veröffentlichen

**Wozu?** Termine erscheinen im Kalender, in Terminlisten und auf der Startseite. Vergangene Termine verschwinden von selbst aus den Listen.

**Schritte:**

1. Öffne den **Schnellstart › Meine erste Veranstaltung** – oder links **Veranstaltungen › Veranstaltung anlegen**.
2. Gib den **Titel** ein, wähle **Datum** und **Beginn**. Lässt du im Schnellstart die Uhrzeit leer, wird die Veranstaltung ganztägig. (Im Editor setzt du dafür den Haken bei **Ganztägige Veranstaltung**.)
3. Klicke auf **Entwurf anlegen und öffnen**.
4. Öffne rechts **Termin und Ort** und ergänze **Ende**, **Ort**, **Adresse**, **Kosten** und **Hinweise zur Anmeldung**.
5. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Der Editor einer Veranstaltung mit dem Bereich „Termin und Ort“](bilder/e03-termin.png)

**Regelmäßige Termine** (zum Beispiel jeden Dienstag):

1. Öffne rechts den Bereich **Wiederholung**.
2. Wähle bei **Wiederholen** zum Beispiel **Wöchentlich** und kreuze den Tag an.
3. Wähle, wann die Serie **endet**: **Nie**, **An einem Datum** oder **Nach einer Anzahl von Terminen**.
4. Darunter steht „In Worten“, zum Beispiel „Jede Woche am Dienstag“. So kannst du prüfen, ob alles stimmt.
5. Fällt ein einzelner Termin aus, klicke bei **Nächste Termine** auf **Ausfallen lassen**.

![Der Bereich „Wiederholung“ einer wöchentlichen Veranstaltung](bilder/e04-wiederholung.png)

**Eine Veranstaltung absagen oder verschieben:** Stelle unter **Termin und Ort** den **Status** auf **Abgesagt**, **Verschoben** oder **Ausgebucht** und klicke auf **Speichern**. Das ist sofort sichtbar. Löschen ist nicht nötig – Besucher sehen dann den Hinweis.

**Für Besucher:** Auf jeder Veranstaltungsseite gibt es **In den Kalender übernehmen**. Damit laden sie den Termin in ihren eigenen Kalender.

![Eine Veranstaltung auf der Webseite, wie Besucher sie sehen](bilder/f04-termin.jpg)

### 8.3 Vorstand und Team bearbeiten

**Schritte:**

1. Öffne den **Schnellstart › Mein erstes Vorstandsmitglied** – oder links **Team › Person hinzufügen**.
2. Gib **Name** und **Funktion** ein, zum Beispiel „Vorsitz“ oder „Kasse“.
3. Klicke auf **Entwurf anlegen und öffnen**.
4. Lege rechts ein **Foto** fest (**Foto festlegen**).
5. Öffne rechts den Bereich **Person**:
   - **E-Mail-Adresse** und **Telefonnummer** eintragen
   - **E-Mail-Adresse auf der Webseite zeigen** und **Telefonnummer auf der Webseite zeigen** – **nur einschalten, wenn die Person einverstanden ist**
6. Prüfe rechts im Bereich **Gruppen**, ob **Vorstand** angehakt ist (beim Schnellstart ist das schon so).
7. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Der Editor einer Person mit dem Bereich „Person“](bilder/e05-person.png)

**Gut zu wissen:** Die Seite „Vorstand“ zeigt automatisch alle Personen der Gruppe „Vorstand“. Scheidet jemand aus, nimm den Haken bei **Vorstand** heraus. Lösche außerdem Foto, E-Mail-Adresse und Telefonnummer – oder lösche die Person ganz (Mülltonne bzw. **In den Papierkorb verschieben**).

> **Datenschutz:** Auch für das Foto braucht ihr das Einverständnis der Person, nicht nur für E-Mail und Telefon.

### 8.4 Partner und Sponsoren

1. Links **Partner › Partner hinzufügen**.
2. Gib den Namen ein und lege rechts das **Logo** fest (**Logo festlegen**).
3. Im Bereich **Partner**: **Webseite** eintragen, **Logo mit der Webseite verlinken**, auf Wunsch **Diesen Partner hervorheben** (für Hauptsponsoren). Fragt den Partner, ob ihr sein Logo zeigen dürft.
4. Klicke auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Der Editor eines Partners mit dem Bereich „Partner“](bilder/e06-partner.png)

### 8.5 Eine Spendenseite erstellen

**Das brauchst du:** Die Bankverbindung in den **Vereinsdaten** (Kapitel 12). Daraus entstehen die Spendenbox und der QR-Code für Banking-Apps.

**Schritte:**

1. Öffne den **Schnellstart › Meine Spendenseite**.
2. Gib den **Titel der Seite** ein, zum Beispiel „Spenden“.
3. Trage einen **Verwendungszweck** und **Beispielbeträge** ein (nur Vorschläge).
4. Entscheide, ob die Seite ins Menü soll, und klicke auf **Entwurf anlegen und öffnen**.
5. Prüfe die Seite. Klicke dann auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

![Die Spendenbox auf der Webseite mit Bankverbindung, „IBAN kopieren“ und QR-Code](bilder/f03-spendenbox.png)

**Weitere Angaben** wie einen PayPal-Link, Spendenplattformen oder einen Hinweis zu Spendenbescheinigungen trägst du unter **Webseite verwalten › Spenden** ein.

![Die Seite „Spenden“ in Webseite verwalten](bilder/e09-spenden.png)

> **Wichtig:** Scanne den QR-Code einmal selbst mit einer Banking-App und prüfe Empfänger und IBAN. Überweise dabei nichts. Die Texte zu Spendenbescheinigungen und Gemeinnützigkeit prüft ihr bitte selbst – das ist keine Rechtsberatung.

### 8.6 Formulare einrichten und Nachrichten lesen

**Wozu?** Über Formulare schreiben euch Besucher, zum Beispiel über das Kontaktformular oder eine Mitgliedschaftsanfrage.

**Eine Kontaktseite anlegen:**

1. Öffne den **Schnellstart › Meine Kontaktseite**.
2. Trage bei **E-Mail-Adresse für Nachrichten** eine allgemeine Adresse eures Vereins ein.
3. Klicke auf **Weiter**, entscheide über das Menü und klicke auf **Entwurf anlegen und öffnen**.
4. Prüfe die Seite. Klicke dann auf **Veröffentlichen** und im Fenster rechts noch einmal auf **Veröffentlichen**.

**Ein Formular einstellen:**

1. Klicke links auf **Formulare** und öffne das Formular, zum Beispiel „Kontakt“.
2. Klicke rechts auf den Reiter **Formular** und scrolle nach unten zum Bereich **Versand und Speicherung**:
   - **Empfänger** – wer die Nachrichten bekommt (mehrere Adressen mit Komma trennen)
   - **Meldung nach dem Senden** – was Besucher nach dem Absenden lesen
   - **Nachrichten auch auf der Webseite speichern** – ist der Schalter aus (so ist es am Anfang), kommen Nachrichten nur per E-Mail. Ist er an, liegen sie zusätzlich verschlüsselt auf der Webseite. Sie enthalten persönliche Daten: Nennt das in eurer Datenschutzerklärung. Lesen können sie nur Administratoren.
3. Klicke auf **Speichern**.
4. Klicke auf **Testnachricht senden** und prüfe, ob die E-Mail ankommt.

![Der Editor eines Formulars mit dem Bereich „Versand und Speicherung“](bilder/e07-formular.png)

**Nachrichten lesen:** Normalerweise kommen sie per E-Mail. Wenn du das Speichern eingeschaltet hast, findest du sie unter **Webseite verwalten › Formulare › Gespeicherte Nachrichten**. Sie werden verschlüsselt gespeichert und nach der eingestellten Frist automatisch gelöscht.

![Die Seite „Formulare“ in Webseite verwalten mit Standard-Empfänger, Spamschutz und gespeicherten Nachrichten](bilder/e08-formulare-verwalten.png)

**Wenn keine E-Mails ankommen:** Siehe Kapitel 14.

---

## 9. Einfache und Leichte Sprache

**Wozu?** Manche Menschen lesen schwere Texte nicht gut. Für sie kannst du eine Seite noch einmal in leichterer Sprache schreiben – eine **Fassung**.

- **Einfache Sprache:** kurze Sätze, wenige Fachwörter.
- **Leichte Sprache:** noch leichter. Eine Aussage pro Satz, keine Fremdwörter, Zahlen als Ziffern. Für Menschen mit Lernschwierigkeiten oder mit wenig Deutsch.

Die Fassung schreibt ein Mensch – die Webseite vereinfacht nichts selbst. Texte in Leichter Sprache sollten Menschen prüfen, die Leichte Sprache brauchen.

**Schritte:**

1. **Neue Seite anlegen:** zum Beispiel mit dem Schnellstart **Seite anlegen** und der Vorlage **Seite: Seite in Leichter Sprache** (oder **… in Einfacher Sprache**). Titel zum Beispiel „Über uns – Leichte Sprache“.
2. **Text schreiben** und die Beispieltexte ersetzen.
3. **Veröffentlichen.** Die Werkzeugleiste zeigt nur veröffentlichte Seiten.
4. **Zuordnen:** Öffne die Ausgangsseite (zum Beispiel „Über uns“) im Editor. Öffne rechts den Bereich **Fassungen in anderer Sprachform** und wähle bei **Diese Seite in Leichter Sprache** (bzw. Einfacher Sprache) die neue Seite. Klicke auf **Speichern**.
5. **Werkzeugleiste einschalten** (Kapitel 10), mit der Funktion **Einfache und Leichte Sprache**.

![Der Bereich „Fassungen in anderer Sprachform“ im Editor der Seite „Über uns“](bilder/d15-sprachfassungen.png)

**So siehst du, dass es geklappt hat:** Öffne die Ausgangsseite auf der Webseite. In der Werkzeugleiste steht **Leichte Sprache** bzw. **Einfache Sprache**. Oben auf der Fassung führt **Zur ausführlichen Fassung** zurück.

**Tipps zum Schreiben:**

- Einfache Sprache: kurze Sätze, ein Gedanke pro Satz, Fachwörter erklären, Zwischenüberschriften.
- Leichte Sprache: eine Aussage pro Satz, keine Fremdwörter, lange Wörter mit Bindestrich trennen („Mitglieder-Versammlung“), Zahlen als Ziffern, Leser direkt ansprechen.
- Lass Texte in Leichter Sprache von Menschen prüfen, die Leichte Sprache brauchen.

---

## 10. Die Barrierefreiheits-Werkzeugleiste

**Wozu?** Mit der Werkzeugleiste können Besucher die Webseite für sich anpassen: größere Schrift, mehr Kontrast, mehr Abstand, Vorlesen und Links zu Einfacher und Leichter Sprache. Am Anfang ist sie **ausgeschaltet**.

**Schritte:**

1. Öffne **Webseite gestalten › Barrierefreiheits-Werkzeugleiste**.
2. Schalte **Leiste auf der Webseite zeigen** ein.
3. Wähle die **Darstellung**. Empfohlen: **Leiste über der Navigation**.
4. Unter **Funktionen** schaltest du einzelne Hilfen ein oder aus. Lass am besten alle an.
5. Rechts siehst du eine Vorschau. Probier die Leiste dort aus.
6. Klicke auf **Veröffentlichen**.

![Die Seite „Barrierefreiheits-Werkzeugleiste“; „Leiste auf der Webseite zeigen“ und „Veröffentlichen“ sind rot umrahmt](bilder/c12-werkzeugleiste.png)

**So sieht es auf der Webseite aus:**

![Die Webseite mit geöffneter Werkzeugleiste: Schriftgröße, Kontrast, Abstand, Vorlesen und Sprache](bilder/f02-werkzeugleiste.jpg)

**Gut zu wissen:**

- Die Leiste ersetzt keine barrierefreie Gestaltung und ist kein Nachweis, dass die Webseite die Regeln für Barrierefreiheit (WCAG) erfüllt.
- **Vorlesen** nutzt die Stimmen des Geräts der Besucher. Stimmen, die Text ins Internet senden, werden nur nach ausdrücklicher Rückfrage genutzt – und nur, wenn du das unter **Online-Stimmen nach Rückfrage erlauben** einschaltest.
- Besucher können ihre Wahl **auf ihrem Gerät merken**. Das wird nur in ihrem Browser gespeichert, nicht auf eurer Webseite.

---

## 11. Die Webseite auf dem Smartphone kontrollieren

**Wozu?** Viele Besucher kommen mit dem Handy. Prüfe nach größeren Änderungen, ob alles gut aussieht.

**Drei Möglichkeiten:**

1. **Mit deinem Smartphone:** Öffne die Adresse eurer Webseite im Browser des Handys. Das ist die sicherste Prüfung.
2. **In der Vorschau:** Viele Einstellungsseiten haben **Vorschau auf** mit **Computer**, **Tablet** und **Smartphone**.
3. **Im Editor:** Oben gibt es das Geräte-Symbol (**Anzeigen**). Dort wählst du **Mobil**.

![Die Startseite des Beispielvereins am Computer mit Menü und großem Bild](bilder/f01-webseite.jpg)

![Die Startseite des Beispielvereins auf einem Smartphone](bilder/f05-smartphone.jpg)

![Das geöffnete Menü auf dem Smartphone](bilder/f06-smartphone-menue.png)

**Darauf achtest du:**

- Ist der Text gut lesbar, ohne zu zoomen?
- Öffnet sich das Menü mit der Menü-Schaltfläche (drei Striche, **Menü öffnen**) und schließt es wieder?
- Muss man seitlich wischen? Das sollte nur bei Tabellen nötig sein.
- Sind Bilder gut zugeschnitten? Im Editor kannst du bei einem Bild unter **Bild auf Smartphones** wählen, welcher Teil sichtbar bleibt.

Feinheiten stellst du unter **Webseite gestalten › Mobile Darstellung** ein.

![Die Seite „Mobile Darstellung“](bilder/c11-mobil.png)

---

## 12. Vereinsdaten pflegen

**Wozu?** Name, Adresse, Kontakt, Öffnungszeiten, Social Media und Bankverbindung trägst du **einmal** ein. Sie erscheinen dann automatisch im Kopf- und Fußbereich, auf der Kontaktseite und in der Spendenbox. Ändert sich etwas, änderst du es nur hier.

**Schritte:**

1. Öffne **Webseite verwalten › Vereinsdaten**.
2. Fülle die Felder aus oder ändere sie.
3. Klicke auf **Vorschau** und dann auf **Veröffentlichen**.

![Die Seite „Vereinsdaten“ mit Name, Adresse, Kontakt, Öffnungszeiten, Social Media und Bankverbindung](bilder/g01-vereinsdaten.png)

**Gut zu wissen:**

- Nimm bei der **E-Mail-Adresse** eine allgemeine Vereinsadresse, keine private.
- Die **IBAN** wird beim Speichern auf Tippfehler geprüft.
- Unter **Rechtliches** wählst du die Seite mit dem Impressum. Sie wird im Fußbereich verlinkt.

**Funktionen ein- und ausschalten:** Unter **Webseite verwalten › Module** schaltest du Projekte, Veranstaltungen, Team, Partner, Spenden, Mitgliedschaft, Formulare und Downloads ein oder aus. Ein ausgeschaltetes Modul wird nur ausgeblendet – seine Inhalte werden nie gelöscht.

![Die Seite „Module“](bilder/g02-module.png)

---

## 13. Sichern und Wiederherstellen

### 13.1 Eine Gesamtsicherung beim Hoster

Die wichtigste Sicherung umfasst **die ganze Webseite**: Datenbank und Dateien. Das machst du bei eurem Webhoster oder mit einem Sicherungs-Plugin (zum Beispiel UpdraftPlus).

- Sichere **regelmäßig** (zum Beispiel wöchentlich) und **vor jedem Update**.
- Bewahre mindestens eine Sicherung **außerhalb** des Servers auf.
- Probiere einmal aus, ob du eine Sicherung zurückspielen kannst – am besten auf einer Test-Webseite.

### 13.2 Einstellungen exportieren

**Wozu?** Damit ihr eure Einstellungen als Datei habt, zum Beispiel vor großen Änderungen oder um sie auf eine Testseite zu übertragen.

**Schritte:**

1. Öffne **Webseite verwalten › Import und Export**.
2. Lass unter **Exportieren** alle Haken gesetzt.
3. Klicke auf **Einstellungen exportieren**. Eine Datei (`.json`) wird auf deinem Computer gespeichert.

Die Datei enthält **keine** Seiten, Beiträge, Bilder oder Nachrichten – nur die Einstellungen.

![Die Seite „Import und Export“](bilder/g04-import-export.png)

**Importieren:** Unter **Importieren** wählst du eine Export-Datei. Du siehst zuerst, was sich ändern würde. Vor deiner Bestätigung ändert sich nichts.

### 13.3 Frühere Stände zurückholen

| Was | Wo |
|---|---|
| Gestaltung (Farben, Schriften) | **Webseite gestalten › Farben und Schriften › Gestaltungsversionen › Wiederherstellen** |
| Design nach einem Wechsel | direkt danach **Rückgängig** oder das alte Design wieder wählen – die Anpassungen sind pro Design gespeichert |
| Design nach einem Zurücksetzen oder Import | **Webseite verwalten › Werkzeuge › Design-Sicherungen** |
| Einzelne Einstellungsbereiche (Kopfbereich, Vereinsdaten, Module …) | **Webseite verwalten › Werkzeuge**, Bereich mit dem passenden Namen › **Als Entwurf laden**, dann prüfen und **Veröffentlichen** |
| Seiten und Beiträge | Im Editor oben rechts auf **Einstellungen** (Rechteck mit Streifen rechts) klicken, Reiter **Seite** bzw. **Beitrag**: Dort steht **Revisionen**, sobald die Seite mindestens zweimal gespeichert wurde. Frühere Fassung wählen und **Wiederherstellen** klicken. |
| Ein gelöschter Abschnitt | sofort danach **Rückgängig** (Strg + Z), sonst über die Revisionen |

![Die Seite „Werkzeuge“ mit Design-Sicherungen, Demo-Webseiten und den Sicherungen der Einstellungsbereiche](bilder/g03-werkzeuge.png)

### 13.4 Demo-Webseiten

Unter **Webseite verwalten › Werkzeuge › Demo-Webseiten** gibt es für jedes Design einen vollständigen Beispielverein – zum Ausprobieren und für Schulungen. Mit **Importieren …** holst du ihn auf die Webseite, mit **Entfernen …** wieder weg. Eigene Inhalte überschreibt der Import nicht. **Nutze Demo-Webseiten nur auf einer Test-Webseite.**

### 13.5 Der Wiederherstellungsschlüssel für Formulare

Wenn ihr Formularnachrichten auf der Webseite speichert, sind sie verschlüsselt. Unter **Webseite verwalten › Formulare** kannst du einen **Wiederherstellungsschlüssel** erzeugen. Bewahre ihn sicher auf, getrennt von der Webseite, zum Beispiel ausgedruckt beim Vorstand. Ohne ihn lassen sich gespeicherte Nachrichten nach einem Serverumzug eventuell nicht mehr lesen.

---

## 14. Häufige Probleme lösen

**Ich habe etwas geändert, aber auf der Webseite sehe ich nichts.**

- Hast du auf **Veröffentlichen** geklickt? Speichern allein reicht nicht (Kapitel 5).
- Lade die Webseite neu: **Strg + F5** (Mac: **Cmd + Umschalt + R**). Manchmal zeigt der Browser noch die alte Fassung.
- Nutzt ihr ein Cache-Plugin oder einen Cache beim Hoster? Leere den Cache.

**Eine Seite fehlt im Menü.**

- Ist die Seite veröffentlicht? Entwürfe erscheinen nicht im Menü.
- Hast du die Menüpunkte selbst festgelegt? Dann füge die Seite unter **Webseite gestalten › Navigation** hinzu und klicke auf **Menü speichern**.

**Ein Menüpunkt wie „Projekte“ oder „Team“ fehlt links in WordPress.**

- Das Modul ist ausgeschaltet. Schalte es unter **Webseite verwalten › Module** ein.
- Oder du hast nicht die nötigen Rechte. Frag die Person mit Administrator-Zugang.

**Ich sehe eine Einstellung aus dieser Anleitung nicht.**

- Schalte oben auf **Experte** um. Manche Einstellungen gibt es nur im Expertenmodus.
- Manche Bereiche (zum Beispiel **Webseite verwalten**) sehen nur Administratoren.

**Nachrichten aus dem Kontaktformular kommen nicht an.**

- Schau im Spam-Ordner nach.
- Prüfe beim Formular unter **Versand und Speicherung** den **Empfänger** und nutze **Testnachricht senden**.
- Viele Webserver verschicken E-Mails unzuverlässig. Installiere ein **SMTP-Plugin** (zum Beispiel WP Mail SMTP) und trage dort die Daten eures E-Mail-Postfachs ein – oder bitte die Person darum, die eure Technik betreut. Die Übersicht weist unter **Fehlt noch** darauf hin.

**Ein Bild ist unscharf oder lädt langsam.**

- Unscharf: Das Bild ist zu klein. Nimm für volle Breite mindestens 1600 Pixel.
- Langsam: Die Datei ist zu groß. Speichere Fotos als JPG unter 500 KB. Der Editor zeigt dazu **Hinweise zum Bild**.

**Ich habe aus Versehen etwas gelöscht oder verändert.**

- Direkt danach: **Strg + Z** oder **Rückgängig**.
- Seiten und Beiträge: unter **Revisionen** eine frühere Fassung wiederherstellen (wo genau, steht in Kapitel 13.3).
- Gelöschte Seiten liegen 30 Tage im **Papierkorb** (links unter **Seiten** bzw. **Beiträge**, oben der Link „Papierkorb“). Dort klickst du auf **Wiederherstellen**. Bilder aus der Mediathek kommen **nicht** in den Papierkorb – gelöscht ist gelöscht.
- Gestaltung und Einstellungen: Kapitel 13.3.

**Das Design sieht nach einem Wechsel seltsam aus.**

- Klicke direkt nach dem Wechsel auf **Rückgängig**, oder wähle das vorige Design wieder – deine Anpassungen sind pro Design gespeichert.
- Mit **Design zurücksetzen** (unter **Designs**) stellst du die Grundeinstellungen des Designs wieder her. Vorher wird automatisch gesichert.

**Die Webseite zeigt eine Fehlermeldung oder eine weiße Seite.**

- Melde dich trotzdem unter `/wp-admin` an. Oft zeigt WordPress dort, welches Plugin das Problem macht.
- Wende dich an die Person, die eure Webseite technisch betreut, oder an euren Webhoster. Nenne die genaue Meldung und was du zuletzt geändert hast.

**Ich komme nicht mehr in die Verwaltung (Passwort vergessen).**

- Klicke auf der Anmeldeseite auf **Passwort vergessen?**. Du bekommst eine E-Mail mit einem Link.

**Wer hilft weiter?**

- In Wir-mittendrin: **Hilfe** und **Hilfe zu dieser Seite**.
- Das **Funktionshandbuch** erklärt jede Einstellung.
