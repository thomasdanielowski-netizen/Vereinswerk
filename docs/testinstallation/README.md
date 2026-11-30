# Testinstallation (Stand Teilphase 7b)

Mit dieser Anleitung probierst du Wir-mittendrin auf einer **eigenen Test-WordPress-Seite** aus. Die Live-Webseite deines Vereins bleibt dabei unberührt.

> **Wichtig:** Bitte nicht auf der echten Vereinswebseite installieren. Wir-mittendrin ist noch in Entwicklung (Version 0.10.0). Verwaltung, Einrichtungsassistent, Schnellstart, Vorlagenbibliothek mit 139 Vorlagen (darunter 22 ganze Seiten und 8 Startseiten), Beitragsübersicht, Downloads, Slider, Galerien, Boxen, mobile Navigation, Editor-Hilfen und die Module Förderprojekte, Veranstaltungen, Team, Partner, Formulare, Spenden und Mitgliedschaft sowie Zwei-Klick-Einbettungen, Suchmaschinen-Grundangaben, Import und Export der Einstellungen, vier Demo-Webseiten und die Barrierefreiheits-Werkzeugleiste für Besucher sind bereit für den Test.

## 1. Voraussetzungen

| Was | Mindestens |
|---|---|
| WordPress | 7.1 |
| PHP | 8.3 (empfohlen 8.4) |
| Zugang | Administrator der Testseite |

Eine Testseite bekommst du zum Beispiel so:
- als zweite WordPress-Installation in einem Unterordner oder einer Subdomain bei deinem Webhoster (viele bieten „Staging“ oder „Testumgebung“ per Klick an)
- oder lokal auf dem eigenen Rechner (z. B. mit „Local“ oder „Studio“)

## 2. Pakete

| Datei | Inhalt |
|---|---|
| `wir-mittendrin-0.10.0.zip` | Theme „Wir-mittendrin“ (Designs, Verwaltung, Assistent, Vorlagen, Editor-Hilfen) |
| `wir-mittendrin-core-0.10.0.zip` | Begleitplugin „Wir-mittendrin Core“ (Projekte, Veranstaltungen mit Kalender, Team, Partner, Formulare mit Spamschutz und Verschlüsselung, Spendenbox mit QR-Code, Datenschutz-Einbettungen, vier Demo-Webseiten, Slider, Vorher-Nachher, Galerie mit Filter, Kennzahl, Downloads, Bildkategorien und Urheberangabe) |
| `wir-mittendrin-beispielinhalte-0.10.0.zip` | optional: Hilfs-Plugin mit Beispielinhalten und Startzustand für Nutzertests (siehe Schritt 4) |

So kommst du an die Dateien:
- Ich schicke sie dir mit dem Phasenbericht.
- Alternativ: GitHub › Actions › letzter grüner Lauf des Branches › Artefakt **„pakete“** (Theme und Plugin); das Hilfs-Plugin erzeugt `python3 tools/testinstallation/build-demo-plugin.py`.

## 3. Installieren

1. **Theme:** In der Testseite: Design › Themes › Theme hinzufügen › Theme hochladen › `wir-mittendrin-0.10.0.zip` › Jetzt installieren › **Aktivieren**. **Aktualisieren von 0.4.1 bis 0.7.0:** Theme und Plugin hochladen und „Aktuelle Version durch hochgeladene Version ersetzen“ wählen; Einstellungen bleiben erhalten. **Umstieg von „Vereinswerk“ (0.4.0 und älter):** Das Produkt heißt seit 0.4.1 „Wir-mittendrin“ und wird von WordPress als neues Theme und neues Plugin erkannt. Aktiviere zuerst das neue Theme, deaktiviere und lösche dann das Plugin „Vereinswerk Core“ und das Theme „Vereinswerk“ (sowie gegebenenfalls „Vereinswerk Beispielinhalte“). Frühere Einstellungen werden nicht übernommen; der Startzustand „Beispielverein“ (Schritt 4) stellt die Testdaten wieder her.
2. **Plugin:** Plugins › Plugin hinzufügen › Plugin hochladen › `wir-mittendrin-core-0.10.0.zip` › Jetzt installieren › **Aktivieren** (bei Aktualisierung ebenfalls ersetzen).
3. **Sprache:** Einstellungen › Allgemein › Sprache der Website: **Deutsch** (die Verwaltung spricht dich mit „du“ an). Unter Benutzer › Profil sollte die Sprache „Website-Sprache“ oder „Deutsch“ sein.

Danach findest du links im WordPress-Menü den Eintrag **„Wir-mittendrin“**.

## 4. Beispielinhalte (optional)

Damit die Designs nicht leer aussehen, gibt es ein kleines Hilfs-Plugin mit Beispielinhalten des fiktiven „Beispielverein Sonnenseite e. V.“ (6 Seiten, 3 Beiträge, 9 Bilder, Menü, Vereinsdaten; keine echten Daten).

1. Plugins › Plugin hinzufügen › Plugin hochladen › `wir-mittendrin-beispielinhalte-0.10.0.zip` › Jetzt installieren › **Aktivieren**.
2. Einmal auf „Wir-mittendrin“ klicken: Die Inhalte werden angelegt, ein Hinweis bestätigt es.
3. Für Nutzertests das Hilfs-Plugin aktiv lassen: Unter **Werkzeuge › Wir-mittendrin-Startzustand** stellst du vor jeder Testperson den Zustand „Leer“ (für den Einrichtungsassistenten) oder „Beispielverein“ her. Gelöscht werden dabei nur Beispielinhalte und Inhalte, die der Assistent oder der Schnellstart angelegt hat. Ohne Nutzertests kannst du das Plugin deaktivieren und löschen.

> **Achtung:** Das Hilfs-Plugin überschreibt Titel, Untertitel, Logo und Vereinsdaten der Seite und entfernt die WordPress-Beispielseiten („Hallo Welt“, „Beispiel-Seite“). Deshalb nur auf einer Testseite verwenden.

## 4a. Demo-Webseiten (optional, neu in 0.9.0)

Das Plugin „Wir-mittendrin Core“ bringt vier vollständige Demo-Webseiten mit, eine je Design. Jede gehört zu einem erfundenen Verein und enthält 15 bis 16 Seiten, 3 Beiträge, Termine, Projekte, Team, Partner, 2 Formulare und Fotos. Die Fotos stehen unter CC0 bzw. sind gemeinfrei (WordPress-Fotoverzeichnis); die Quellen stehen in `demo/<set>/medien/LIZENZEN.md` im Plugin.

| Demo | Verein (erfunden) |
|---|---|
| Gemeinschaft | Nachbarschaftsverein Beispielstadt-Süd e. V. |
| Lebensfreude | Kinderkultur Beispielstadt e. V. |
| Klarheit | Förderverein Bürgerstiftung Beispielstadt e. V. |
| Tradition | Miteinander im Haus Beispielhof e. V. (Aufbau wie www.wir-mittendrin.de) |

1. **Importieren:** Wir-mittendrin › **Webseite verwalten › Werkzeuge › Demo-Webseiten** › „Importieren …“. Vorher erklärt ein Dialog, was angelegt wird. Wahlweise wechselt die Seite zum passenden Design; dein bisheriges Design wird gesichert und kommt beim Entfernen zurück. Eigene Inhalte werden nicht überschrieben: Seiten mit einer schon vorhandenen Adresse werden übersprungen, Vereinsdaten nur ergänzt, wo sie leer sind. Den Import gibt es auch im Einrichtungsassistenten (Schritt „Zusammenfassung“).
2. **Ansehen und ändern:** Alles ist als Demo-Inhalt markiert. Du kannst es wie eigene Inhalte bearbeiten. Was du änderst, bleibt beim Entfernen stehen.
3. **Entfernen:** Am selben Ort › „Entfernen …“. Vorher zeigt eine Liste, was in den Papierkorb kommt und was stehen bleibt (von dir geändert oder noch verwendet). Stehen gebliebene Einträge kannst du mit „Als eigene Inhalte übernehmen“ übernehmen. Bilder werden erst nach ausdrücklicher Bestätigung gelöscht („Ungenutzte Bilder löschen …“) und nur, wenn kein anderer Inhalt sie nutzt.

> **Hinweis:** Dieselbe Demo lässt sich erst wieder importieren, wenn sie entfernt ist (Papierkorb geleert). Verschiedene Demos nacheinander auszuprobieren geht am saubersten so: importieren, ansehen, entfernen, dann die nächste.

**Einstellungen übertragen:** Unter **Webseite verwalten › Import und Export** speicherst du Einstellungen, ein Design oder eigene Muster als Datei und spielst sie auf einer anderen Seite wieder ein. Vor dem Einspielen siehst du eine Vorschau der Änderungen; vorher wird gesichert.

## 4b. Die Seite „Wir mittendrin e. V.“ importieren (optional)

Damit du die echte Vereinsseite mit dem Theme sehen und ausprobieren kannst, gibt es das Paket `wir-mittendrin-import-wir-mittendrin-0.10.0.zip`. Es enthält die Texte, Bilder und PDFs von www.wir-mittendrin.de (Stand 29.11.2026).

1. **Theme und Core aktivieren:** Theme „Wir-mittendrin“ und Plugin „Wir-mittendrin Core“ (ab 0.9.0) müssen aktiv sein. Das Beispielinhalte-Plugin brauchst du dafür nicht.
2. **Plugin installieren:** Plugins › Plugin hinzufügen › Plugin hochladen › `wir-mittendrin-import-wir-mittendrin-0.10.0.zip` › Jetzt installieren › **Aktivieren**.
3. **Importieren:** **Werkzeuge › Wir mittendrin importieren** › „Jetzt importieren“. Das dauert etwa eine halbe Minute; danach führt „Webseite ansehen“ zur neuen Startseite.
4. **Bitte prüfen:** Unten auf derselben Seite steht die Liste „Bitte prüfen“, z. B. zu Alternativtexten, Rechtstexten und Projektstatus.
5. **Weiterleitungen (neu in 0.9.0):** Auf derselben Seite › „Weiterleitungen als CSV herunterladen“. Die Datei passt zum Plugin „Redirection“ (Werkzeuge › Redirection › Import/Export) und leitet alte Adressen weiter, z. B. die PDF-Dokumente unter `/fileadmin/…` und `/sitemap.xml`. Mehr dazu in [docs/migration/migration.md](../migration/migration.md) Abschnitt 4.
6. **Entfernen:** „Importierte Inhalte entfernen“ löscht alles, was du nicht geändert hast. Geänderte Seiten bleiben und werden bei einem erneuten Import übernommen.

> **Achtung:**
> - Der Import überschreibt Titel, Logo, Startseite, Vereinsdaten, Spendeneinstellungen und das Design (→ „Tradition“).
> - Nachrichten aus dem Kontaktformular gehen an die Admin-Adresse der Testinstallation, nicht an den Verein.
> - Nur auf einer Testseite verwenden.

## 5. Was du ausprobieren kannst

| Aufgabe | Wo |
|---|---|
| Die Übersicht ansehen, Hinweise ausblenden und wieder zeigen | Wir-mittendrin › Übersicht |
| Zwischen den vier Designs wechseln und zurück | Webseite gestalten › Designs |
| Ein Farbset wählen, Vorschau ansehen, veröffentlichen oder verwerfen | Webseite gestalten › Farben und Schriften |
| Logo und Logo-Größe ändern | Webseite gestalten › Kopfbereich |
| Menüpunkte hinzufügen und sortieren | Webseite gestalten › Navigation |
| Vereinsdaten eintragen | Webseite verwalten › Vereinsdaten |
| Zwischen Einsteiger und Experte wechseln | Schalter oben rechts |
| Eine Einstellung suchen, z. B. „Logo größer“ | Suchfeld oben |
| Die Webseite mit dem Assistenten einrichten (am besten im Zustand „Leer“) | Übersicht › „Einrichtung starten“ |
| Eine Seite oder einen Beitrag über den Schnellstart anlegen | Übersicht › „Schnellstart“ |
| Einen Abschnitt aus der Vorlagenbibliothek einfügen, verschieben, ausblenden | Übersicht › „Startseite bearbeiten“ › Seitenaufbau rechts |
| Hinweise vor dem Veröffentlichen ansehen (z. B. Bild ohne Beschreibung) | im Editor › „Veröffentlichen“ |
| Eine frühere Version einer Seite zurückholen | Seitenaufbau › „Eine frühere Version wiederherstellen“ |
| Hero, Boxen, Galerien und Slider aus der Bibliothek einfügen (Kategorien „Hero und Banner“, „Boxen“, „Medien“) | im Editor › „Abschnitt hinzufügen“ |
| Slides sortieren, duplizieren, ausblenden | Slider auswählen › rechts „Slides“ |
| Bildausschnitt für Smartphones wählen | Bild oder Titelbild auswählen › rechts „Bild auf Smartphones“ |
| Eine Bildergalerie in drei Schritten anlegen | Übersicht › „Schnellstart“ › „Meine erste Bildergalerie“ |
| Name, Infoleiste, Suche und Brotkrumen im Kopfbereich | Webseite gestalten › Kopfbereich |
| Schriftgröße, Breiten, Buttons, Bewegung (Expertenmodus für Details) | Webseite gestalten › Schrift und Layout, Bewegung und Slider, Mobile Darstellung, Barrierefreiheit |
| Eine ganze Seite mit Vorlage anlegen, z. B. „Mitglied werden“ oder „Impressum“ (Platzhalter in eckigen Klammern ersetzen) | Übersicht › „Schnellstart“ › „Unterseite“ |
| Eine andere Startseite ausprobieren (acht Aufbauten) | Übersicht › „Schnellstart“ › „Startseite“ |
| Beiträge als Karten, Liste oder Magazin zeigen; Autor, ähnliche Beiträge | Webseite gestalten › Beiträge |
| Dateien zum Herunterladen anbieten (Format und Größe kommen aus der Mediathek) | im Editor › Block „Downloads“ oder Kategorie „FAQ & Downloads“ |
| Menü auf dem Smartphone: vollflächig oder seitlich, Untermenüs aufklappen | Webseite gestalten › Kopfbereich › „Menü auf Smartphones“ |
| Öffnungszeiten, Social Media, Spendeninfo im Fußbereich zeigen | Vereinsdaten › Öffnungszeiten; Webseite gestalten › Fußbereich › „Elemente im Fußbereich“ |
| Beispielinhalte für Projekte, Termine, Team und Partner anlegen und später wieder entfernen | Webseite verwalten › Module › „Beispielinhalte“ |
| Ein Förderprojekt, eine Veranstaltung oder ein Vorstandsmitglied anlegen | Übersicht › „Schnellstart“ |
| Eine Veranstaltung jede Woche wiederholen, einen Termin ausfallen lassen | Veranstaltungen › Veranstaltung öffnen › rechts „Wiederholung“ |
| Einen Termin in den eigenen Kalender übernehmen | Veranstaltung auf der Webseite › „In den Kalender übernehmen (ICS)“ |
| Seiten „Förderprojekte“, „Veranstaltungskalender“, „Team“, „Vorstand“, „Partner und Sponsoren“ anlegen | Übersicht › „Schnellstart“ › „Unterseite“ oder Vorlagenbibliothek › „Seiten“ |
| E-Mail-Adresse einer Person zeigen (nur mit ihrem Einverständnis) | Team › Person öffnen › „E-Mail-Adresse auf der Webseite zeigen“ |
| Reihenfolge der Partner ändern | Partner › Alle Partner › „Nach oben“/„Nach unten“ |
| Ein Modul ausschalten und wieder einschalten (Inhalte bleiben) | Webseite verwalten › Module |
| Eine Kontaktseite mit Formular anlegen und eine Nachricht schicken (kommt per E-Mail an; Testversand im Formular) | Übersicht › „Schnellstart“ › „Meine Kontaktseite“ |
| Ein Formular ändern: Felder hinzufügen, verschieben, Pflicht setzen; Empfänger und Bestätigung | Formulare › Formular öffnen; rechts „Versand und Speicherung“ |
| Ohne JavaScript absenden, absichtlich Fehler machen (Eingaben bleiben erhalten) | Browser-Einstellungen bzw. Entwicklerwerkzeuge |
| Nachrichten verschlüsselt speichern, ansehen, löschen; Wiederherstellungsschlüssel erzeugen | Formular: „Nachrichten auch auf der Webseite speichern“; Webseite verwalten › Formulare |
| Eine Spendenseite anlegen: Bankverbindung mit QR-Code (mit der Banking-App scannen, nicht überweisen), „IBAN kopieren“ | Vereinsdaten › Bankverbindung; Übersicht › „Schnellstart“ › „Meine Spendenseite“ |
| PayPal-Link, Spendenplattformen, Hinweise zur Spendenbescheinigung | Webseite verwalten › Spenden |
| Mitgliedschaftsanfrage und Beitrittsantrag | Vorlagenbibliothek › „Mitgliedschaftsanfrage“, „Beitrittsantrag“ |
| Ein YouTube-Video einbetten und prüfen, dass es erst nach dem Klick lädt | im Editor › Block „YouTube“; Webseite verwalten › Datenschutz |
| Datenschutz-Checkliste ansehen (keine Rechtsberatung) | Webseite verwalten › Datenschutz |
| Eine Demo-Webseite importieren, ansehen und wieder entfernen | Webseite verwalten › Werkzeuge › Demo-Webseiten |
| Einstellungen oder ein Design als Datei sichern und wieder einspielen | Webseite verwalten › Import und Export |
| Beschreibung für Suchmaschinen eintragen | im Editor › rechts „Suchmaschinen“ |
| Barrierefreiheits-Werkzeugleiste für Besucher einschalten (Standard: aus), Darstellung wählen, in der Vorschau ausprobieren | Webseite gestalten › Barrierefreiheits-Werkzeugleiste |
| Als Besucher: Schrift bis 200 %, Hoher Kontrast hell/dunkel/gelb, mehr Abstand, Links hervorheben, Leselinie, Bewegung aus, „Einstellungen auf diesem Gerät merken“, „Alle Einstellungen zurücksetzen“ | Webseite › Leiste „Bedienungshilfen“ (Smartphone: im Menü) |
| Vorlesen ausprobieren (hängt von den Stimmen deines Browsers ab; ohne Stimme auf dem Gerät erscheint ein Hinweis) | Webseite › „Vorlesen“ |
| Eine Seite in Einfacher oder Leichter Sprache anlegen und der Ausgangsseite zuordnen | Vorlagenbibliothek › „Seite in Einfacher Sprache“ bzw. „Seite in Leichter Sprache“; im Editor der Ausgangsseite › rechts „Fassungen in anderer Sprachform“. Schritt für Schritt: [Anleitung](../anleitungen/seiten-in-einfacher-und-leichter-sprache.md) |

Wenn du eine Person ohne Vorkenntnisse zuschauen lässt, nimm den [Testleitfaden](../ux/testleitfaden.md) (Runde 1 und 2) mit dem [Protokollbogen](../tests/nutzertests/protokoll-vorlage.md).

## 6. Wieder entfernen

1. Design › Themes: ein anderes Theme aktivieren, dann „Wir-mittendrin“ löschen.
2. Plugins: „Wir-mittendrin Core“ deaktivieren und löschen. Daten bleiben gespeichert, solange unter „Webseite verwalten“ nichts anderes eingestellt ist (Löschfunktion mit ausdrücklicher Wahl folgt in der Verwaltung).

## 7. Rückmeldung

Schreib mir einfach, was dir auffällt – am besten mit Bildschirmfoto und kurz, was du tun wolltest. Fehler mit Datenverlust bitte sofort melden.
