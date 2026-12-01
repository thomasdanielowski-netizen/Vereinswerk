# Sprachfassungen für das Importpaket „Wir mittendrin e. V.“

In diesem Ordner liegen die Seiten in **Einfacher Sprache** (`*.einfach.txt`) und in **Leichter Sprache** (`*.leicht.txt`). Die Dateien gehören zum Importpaket ab Version 0.10.3.1. `build.py` setzt sie in Blöcke um.

**Stand:**

- Alle Texte sind **redaktionelle Entwürfe**. Sie wurden ohne KI-Anbindung und ohne automatische Übersetzung von Hand geschrieben, nach den Inhalten der bisherigen Webseite (`.local/migration/wir-mittendrin/inhalt.json`).
- Die Texte sind nicht von Menschen geprüft.
  - Leichte Sprache: vor der Veröffentlichung von einer Prüfgruppe prüfen lassen.
  - Impressum und Datenschutz: zusätzlich rechtlich prüfen lassen.
- Die Texte liegen im Repository, als Ausnahme von der Regel „keine Vereinstexte im Repository“. Das hat der Auftraggeber am 30.11.2026 entschieden.

## Dateien

Der Dateiname setzt sich so zusammen: `<adresse der Ausgangsseite>.<einfach|leicht>.txt`.

| Teil | Bedeutung |
|---|---|
| `<adresse>` | Adresse der Ausgangsseite, z. B. `ueber-uns`. Bei Förderprojekten `projekt-<adresse>`, z. B. `projekt-snoezelraum` |
| `einfach`, `leicht` | Sprachform |

Aus dem Dateinamen entstehen Titel und Adresse der neuen Seite:

| Datei | Titel | Adresse |
|---|---|---|
| `ueber-uns.einfach.txt` | Über uns – Einfache Sprache | `/ueber-uns-einfache-sprache/` |
| `projekt-huehner.leicht.txt` | Hühner – Leichte Sprache | `/huehner-leichte-sprache/` |

`build.py` prüft drei Dinge:

- Zu jeder Seite und jedem Projekt gibt es beide Dateien.
- Jedes Linkziel existiert.
- Jedes Bild stammt aus der Mediathek des Imports.

## Aufbau einer Datei

**Abschnitte:**

- Eine Zeile mit `==` beginnt einen Abschnitt.
- Der erste Abschnitt ist immer das Banner mit der Überschrift der Seite (H1).
- Unter das Banner setzt `build.py` den Hinweis „Entwurf“ für den Verein. Der Verein löscht ihn nach der Prüfung.
- Zeilen mit `//` am Anfang sind Kommentare. Sie erscheinen nicht auf der Seite.

| Abschnitt | Ergebnis |
|---|---|
| `== banner <bild> \| <alternativtext>` | Banner mit Bild. Optional als dritter Wert die Höhe in Pixeln, z. B. `\| 360` |
| `== abschnitt [<stil>]` | Abschnitt. Mögliche Stile: `abschnitt-hell` (Standard), `abschnitt-alternativ` |
| `== spalten [<stil>]` | Spalten. Eine Zeile `--` trennt die Spalten. Inhalt vor einer Zeile `\|\|\|` steht über den Spalten |
| `== spalten-oben [<stil>]` | wie `spalten`, aber oben bündig |
| `== hintergrund <bild> \| <alternativtext>` | Text auf einem Bild, z. B. „Geben, fördern und erhalten!“ |
| `== kasten [<bild> \| <alternativtext>]` | farbiger Kasten, optional mit Bild daneben, z. B. Kontaktbox |
| `== hinweis [warnung\|info]` | Hinweiskasten |
| `== karte` | Kartenbild (Platzhalter) und daneben der Inhalt |

**Inhalt eines Abschnitts:**

| Zeile | Ergebnis |
|---|---|
| `# Text` bis `#### Text` | Überschrift der Ebene 1 bis 4 |
| Text in einer oder mehreren Zeilen | Absatz. Jede Zeile beginnt eine neue Zeile im Absatz; in Leichter Sprache steht so jeder Satz in einer eigenen Zeile. Eine Leerzeile beginnt einen neuen Absatz |
| `- Text` | Listenpunkt |
| `**Text**` | fett |
| `[Linktext](/adresse/)` | Link auf eine Seite. Auf Projekte: `[Linktext](projekt:huehner)`. E-Mail: `[info@…](mailto:info@…)` |
| `[Knopf: Text -> /adresse/]` | Knopf. `Knopf2` ergibt einen Knopf mit Rahmen |
| `[bild: <datei> \| <alternativtext>]` | Bild, quadratisch zugeschnitten. Optional ein anderes Seitenverhältnis als dritter Wert, z. B. `\| 4/3` |
| `[foto: <datei> \| <alternativtext>]` | Bild ohne Zuschnitt |
| `[slider: <name> \| <alternativtext> \| <datei>, <datei> …]` | Slider. Optional ein Seitenverhältnis als vierter Wert |
| `[spendenbox]` | Spendenbox (Bankverbindung, QR-Code, PayPal) |
| `[formular: contact]`, `[formular: membership]` | Kontaktformular oder Mitgliedschaftsanfrage |
| `[downloads: <datei> = <titel>; <datei> = <titel>]` | Dateien zum Herunterladen |
| `[vorstand]` | Liste des Vorstands aus „Personen“ |
| `[adresse]` | Anschrift aus den Vereinsdaten |
| `[osm: <Knopftext>]` | Knopf zur Karte bei OpenStreetMap |

## Regeln für die Texte

**Für beide Sprachformen:**

- Nichts erfinden.
  - Namen, Jahreszahlen, Beträge, Anschrift, Bankdaten und Kontakte stehen genau wie auf der Ausgangsseite.
  - Wo die Ausgangsseite unklar ist, wird der Punkt weggelassen und in „Bitte prüfen“ genannt.
- Links gehen auf die Seite in derselben Sprachform, z. B. von `kontakt-leichte-sprache` auf `spenden-leichte-sprache`.
- Impressum und Datenschutz erklären nur. Sie verlinken deutlich auf die vollständige Fassung, denn rechtlich gilt nur diese.

**Einfache Sprache:**

- kurze Sätze, bekannte Wörter;
- Fachwörter erklärt;
- aktiv statt passiv;
- Zwischenüberschriften und Listen;
- freundlich, nicht kindlich;
- möglichst vollständig.

**Leichte Sprache** (nach DIN SPEC 33429):

- ein Satz pro Zeile, eine Aussage pro Satz;
- lange Wörter mit Mediopunkt gegliedert („Förder·verein“) oder erklärt;
- keine Abkürzungen ohne Erklärung, keine Redewendungen;
- konkret und respektvoll, Anrede mit „Sie“.
