# Was macht das Plugin „wir-mittendrin-import-wir-mittendrin“?

| Feld | Wert |
|---|---|
| Paket | `wir-mittendrin-import-wir-mittendrin-<version>.zip` (zuletzt 0.10.3) |
| Name in WordPress | „Wir-mittendrin – Import ‚Wir mittendrin e. V.‘ (nur Testinstallation)“ |
| Wo in WordPress | **Werkzeuge › Wir mittendrin importieren** |
| Zweck | baut die bisherige Vereinsseite www.wir-mittendrin.de mit den Bausteinen von Wir-mittendrin auf einer **Testinstallation** nach |
| Stand der Inhalte | so, wie sie am 27.–29.11.2026 öffentlich auf www.wir-mittendrin.de standen |

## 1. Kurz gesagt

Das Plugin ist ein **Umzugshelfer zum Ausprobieren**. Es enthält die Texte, Bilder und Dokumente der bisherigen Vereinswebseite (TYPO3) und legt daraus mit einem Klick eine fertige WordPress-Webseite an. Sie nutzt das Theme „Wir-mittendrin“ im Design „Tradition“ und die Module des Plugins „Wir-mittendrin Core“.

So sieht der Verein, wie seine eigene Webseite mit dem neuen System aussehen würde. Er kann sie bearbeiten, prüfen und Rückmeldungen geben.

**Wichtig:**

- Das Plugin ist **nur für eine Testinstallation** gedacht, nicht für eine echte, laufende Webseite.
- Die bisherige Live-Webseite www.wir-mittendrin.de wird dabei **nicht** verändert. Das Plugin ruft sie nicht einmal auf: Alle Inhalte stecken schon im Paket.
- Alles, was das Plugin anlegt, kann es auch wieder entfernen.

## 2. Was es braucht

Vor dem Import müssen aktiv sein:

1. das Theme **„Wir-mittendrin“**;
2. das Plugin **„Wir-mittendrin Core“** mit den Modulen Förderprojekte, Personen, Spenden und Formulare.

Fehlt etwas, zeigt die Seite „Wir mittendrin importieren“ einen roten Hinweis, was noch aktiviert werden muss. Ist die Installation in WordPress als **Produktivseite** gekennzeichnet, warnt das Plugin zusätzlich.

## 3. Was angelegt wird

Vor dem Import listet die Seite genau auf, was angelegt und was geändert wird. Erst mit „Jetzt importieren“ passiert etwas.

### 3.1 Seiten (10)

| Seite | Hinweis |
|---|---|
| Startseite | wird als Startseite der Webseite eingestellt |
| Anna-Roles-Haus | im Hauptmenü |
| Über uns | im Hauptmenü, mit dem Vorstand aus dem Personen-Modul |
| Förderprojekte | im Hauptmenü, zeigt die Projekte als Karten |
| Freunde & Förderer | im Hauptmenü |
| Kontakt | im Hauptmenü, mit funktionierendem Kontaktformular und zwei Dokumenten zum Herunterladen |
| Spenden | erreichbar über den Knopf „Jetzt spenden“ im Kopfbereich |
| Mitglied werden | **neu** (gab es bisher nicht): Mitgliedsantrag zum Herunterladen und eine unverbindliche Mitgliedschaftsanfrage |
| Impressum | wird im Fußbereich verlinkt |
| Datenschutzerklärung | wird als Datenschutzseite von WordPress eingestellt |

Die **Adressen der Seiten bleiben gleich** wie auf der bisherigen Webseite (z. B. `/ueber-uns/`, `/kontakt/`). Alte Links funktionieren dadurch weiter.

### 3.2 Inhalte als strukturierte Einträge

- **3 Förderprojekte:** Snoezelraum, Hühner, Fußgruppe im Wahner Karnevalszug. Jedes hat eine eigene Seite mit Bildern, Kurztext und Bilder-Slider.
- **5 Personen** (Vorstand): nur Name und Funktion, **ohne** Kontaktdaten und ohne Fotos.
- **2 Formulare:**
  - Kontaktformular;
  - Mitgliedschaftsanfrage.

  Nachrichten gehen zunächst an die **Admin-E-Mail-Adresse der Testinstallation**, nicht an den Verein.
- **Spendenbox:**
  - Bankverbindung, IBAN in Vierergruppen mit Knopf „IBAN kopieren“;
  - QR-Code für Banking-Apps (GiroCode), aus den Bankdaten erzeugt;
  - PayPal-Link.
- **2 synchronisierte Vorlagen:** „Kontaktbox“ und „Geben, fördern und erhalten!“. Sie stehen auf mehreren Seiten. Ändert man sie einmal, ändern sie sich überall.
- **48 Bilder und Dokumente** in der Mediathek: Fotos, Logo, Bildzeichen, Mitgliedsantrag (PDF), Einverständniserklärung zu Fotoaufnahmen (PDF).

### 3.3 Was eingestellt wird

- Titel und Untertitel der Webseite.
- Logo; das Bildzeichen für den dunklen Fußbereich.
- Design „Tradition“; es ist dem bisherigen Erscheinungsbild nachempfunden.
- Hauptmenü wie auf der bisherigen Seite und Knopf „Jetzt spenden“ im Kopfbereich.
- Vereinsdaten: Anschrift, E-Mail, Bankverbindung, Impressum-Seite.
- Spendeneinstellungen: PayPal, Hinweis zur Spendenbescheinigung.

Das Plugin merkt sich vorher, wie diese Einstellungen waren. Beim Entfernen stellt es sie zurück.

## 4. Was vom bisherigen Aufbau übernommen und was verändert wird

| Bisher (TYPO3) | Jetzt (Wir-mittendrin) |
|---|---|
| Banner mit Bild, Überschrift und Knöpfen | Banner-Baustein mit Welle und Schleier des Designs |
| Bilder-Slider (jQuery) | Slider-Baustein von Wir-mittendrin, ohne fremde Bibliotheken |
| Förderprojekte als lange Abschnitte auf einer Seite | eigene Projektseiten, auf der Übersicht als Karten |
| Vorstandsliste als Text | Personen-Einträge in der Gruppe „Vorstand“ |
| Kontaktformular ohne Felder (Powermail) | funktionierendes Kontaktformular mit Spamschutz |
| Karte von Mapbox (lädt Daten von fremden Servern) | Anschrift mit Link zu OpenStreetMap; beim Laden der Seite gehen keine Anfragen an Kartendienste |
| QR-Code als Bild, PayPal-Knopf | Spendenbox mit automatisch erzeugtem QR-Code und Kopier-Knopf |
| orange hervorgehobene Wörter | Textstil „Markenwort“ |
| Sitemap-Seite | entfällt; WordPress erzeugt eine Sitemap für Suchmaschinen selbst |

**Bewusst anders:**

- Das Orange ist etwas dunkler, damit Texte gut lesbar sind (Kontrastregeln).
- Neue Seite „Mitglied werden“.
- Kein Agentur-Link und keine Besucherstatistik (Matomo).

**Nicht übernommen** wurden wegen unklarer Bildrechte das Hintergrundbild „Jede Spende …“ (laut Impressum von AdobeStock) und das Kartenbild von Google Maps.

## 5. Nach dem Import: die Seite „Wir mittendrin importieren“

Nach dem Import zeigt dieselbe Seite:

1. **„Webseite ansehen“**: Link zur neuen Startseite.
2. **Entfernen**: Vorschau, welche importierten Inhalte unverändert sind; diese kommen mit „In den Papierkorb legen“ in den Papierkorb.
3. **Bleibt stehen**: Inhalte, die du seit dem Import **geändert** hast. Das Plugin rührt sie beim Entfernen nicht an. Mit „Als eigene Inhalte übernehmen“ gehören sie dir und werden nie mehr vom Entfernen erfasst.
4. **Ungenutzte Bilder und Dokumente**: Dateien, die nirgends mehr verwendet werden. Sie werden erst gelöscht, wenn du ein Häkchen setzt und bestätigst.
5. **Weiterleitungen**: Knopf „Weiterleitungen als CSV herunterladen“ (siehe Abschnitt 6).
6. **Bitte prüfen**: eine Liste mit Punkten, die der Verein klären muss (siehe Abschnitt 7).

**Erneuter Import:** Wer das Plugin ein zweites Mal ausführt, bekommt keine doppelten Seiten. Was du geändert hast, wird übernommen statt neu angelegt.

## 6. Weiterleitungen für den späteren Umzug

Die Seiten behalten ihre Adressen, für sie braucht es keine Weiterleitungen. Nur einige Dateien und Adressen der alten Seite liegen künftig woanders:

- die beiden PDF-Dokumente (bisher unter `/fileadmin/…`);
- der Logo-Download;
- `/sitemap.xml` → `/wp-sitemap.xml`;
- `/sitemap/` → Startseite.

Das Plugin erzeugt dafür eine CSV-Datei (5 Einträge, alle „dauerhaft umgezogen“, 301). Die Datei passt zum bekannten Plugin **„Redirection“**: dort unter Werkzeuge › Redirection › Import/Export einlesen. Sie entsteht erst nach dem Import, weil die neuen Dateiadressen (mit Jahr und Monat) vorher nicht feststehen.

## 7. „Bitte prüfen“: was der Verein klären muss

Das Plugin übernimmt die Inhalte so, wie sie öffentlich standen. Einiges muss der Verein vor einer echten Veröffentlichung prüfen:

- **Bildrechte:**
  - Die Bilder sind die verkleinerten Fassungen der Live-Seite.
  - Originale, Nutzungsrechte und das Einverständnis abgebildeter Personen klärt der Verein.
- **Alternativtexte:** 24 Bilder hatten keine Beschreibung für blinde Menschen. Dort steht ein Vorschlag mit „(Alternativtext bitte prüfen)“.
- **Förderprojekte:**
  - Der Status „laufend“ ist nur ein Vorschlag.
  - Beginn, Ende und Finanzierungsziel fehlen.
- **Freunde & Förderer:** Ist die Liste aktuell? Sind alle mit der Nennung einverstanden?
- **Spenden:**
  - Hinweis zur 300-€-Grenze prüfen.
  - Den QR-Code einmal mit einer Banking-App testen.
- **Mitgliedsantrag:** Das PDF ist vom 03.11.2025 und hat einen Tippfehler im Dateinamen.
- **Impressum und Datenschutzerklärung:** vor der Veröffentlichung aktualisieren lassen, z. B. TMG → DDG und die neue Technik. Das ist keine Rechtsberatung.
- **Mitglied werden:** Text, Beitragshöhen und Mitgliedsarten ergänzen.
- **Formulare:** Den Empfänger vor dem echten Betrieb auf die Adresse des Vereins umstellen.

## 8. Was das Plugin nicht tut

- Es ändert die **Live-Webseite nicht** und schickt keine Daten dorthin.
- Es ersetzt **keinen echten Umzug**. Den Umzug (Hoster, Domain, Staging) und die Abnahme der Inhalte macht der Verein, wenn er sich entschieden hat.
- Es übernimmt **keine nicht öffentlichen Inhalte** (z. B. Bereiche mit Login).
- Es ist **nicht Teil** des Themes oder des Plugins „Wir-mittendrin Core“. Es ist ein eigenes Zusatzpaket nur für Tests und kann nach dem Ausprobieren deaktiviert und gelöscht werden. Vorher am besten „Entfernen“ nutzen, wenn die importierten Inhalte wieder weg sollen.

## 9. So probierst du es aus

1. Testinstallation einrichten, wie in `docs/testinstallation/README.md` beschrieben.
2. Theme „Wir-mittendrin“ und Plugin „Wir-mittendrin Core“ hochladen und aktivieren.
3. Plugin `wir-mittendrin-import-wir-mittendrin-<version>.zip` hochladen und aktivieren.
4. **Werkzeuge › Wir mittendrin importieren** öffnen und lesen, was angelegt und geändert wird.
5. **„Jetzt importieren“** klicken. Nach kurzer Zeit erscheint „Import abgeschlossen“.
6. Mit **„Webseite ansehen“** die neue Seite anschauen, dann einzelne Seiten im Editor öffnen und ändern.
7. Zum Aufräumen: auf derselben Seite **Entfernen**, danach bei Bedarf die ungenutzten Bilder löschen.

> **Teststatus:** Der Import ist automatisch auf frischen Testinstallationen geprüft (emuliert, Chromium):
>
> - alle Seiten erreichbar;
> - eine Hauptüberschrift je Seite;
> - keine Barrierefreiheits-Fehler laut axe;
> - keine Anfragen an fremde Server;
> - alle internen Links und Downloads funktionieren;
> - alle Inhalte im Editor gültig;
> - Formular und QR-Code geprüft;
> - Entfernen getestet.
>
> Die inhaltliche Abnahme durch den Verein steht noch aus. Einzelheiten: `docs/migration/import-bericht.md`.
