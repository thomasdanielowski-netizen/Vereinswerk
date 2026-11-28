# Testinstallation (Phase 4b-2)

Mit dieser Anleitung probierst du Vereinswerk auf einer **eigenen Test-WordPress-Seite** aus. Die Live-Webseite deines Vereins bleibt dabei unberührt.

> **Wichtig:** Bitte nicht auf der echten Vereinswebseite installieren. Vereinswerk ist noch in Entwicklung (Version 0.4.0). Verwaltung, Einrichtungsassistent, Schnellstart, Vorlagenbibliothek und Editor-Hilfen sind bereit für den Test. Projekte, Veranstaltungen, Formulare und weitere Module folgen in späteren Phasen.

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
| `vereinswerk-0.4.0.zip` | Theme „Vereinswerk“ (Designs, Verwaltung, Assistent, Vorlagen, Editor-Hilfen) |
| `vereinswerk-core-0.4.0.zip` | Begleitplugin „Vereinswerk Core“ (Module; in dieser Phase nur der Schalter „Module“) |
| `vereinswerk-beispielinhalte-0.4.0.zip` | optional: Hilfs-Plugin mit Beispielinhalten und Startzustand für Nutzertests (siehe Schritt 4) |

So kommst du an die Dateien:
- Ich schicke sie dir mit dem Phasenbericht.
- Alternativ: GitHub › Actions › letzter grüner Lauf des Branches › Artefakt **„pakete“** (Theme und Plugin); das Hilfs-Plugin erzeugt `python3 tools/testinstallation/build-demo-plugin.py`.

## 3. Installieren

1. **Theme:** In der Testseite: Design › Themes › Theme hinzufügen › Theme hochladen › `vereinswerk-0.4.0.zip` › Jetzt installieren › **Aktivieren**. Bei einer Aktualisierung von 0.3.0 bietet WordPress „Aktuelle Version durch hochgeladene ersetzen“ an.
2. **Plugin:** Plugins › Plugin hinzufügen › Plugin hochladen › `vereinswerk-core-0.4.0.zip` › Jetzt installieren › **Aktivieren** (bei Aktualisierung ebenfalls ersetzen).
3. **Sprache:** Einstellungen › Allgemein › Sprache der Website: **Deutsch** (die Verwaltung spricht dich mit „du“ an). Unter Benutzer › Profil sollte die Sprache „Website-Sprache“ oder „Deutsch“ sein.

Danach findest du links im WordPress-Menü den Eintrag **„Vereinswerk“**.

## 4. Beispielinhalte (optional)

Damit die Designs nicht leer aussehen, gibt es ein kleines Hilfs-Plugin mit Beispielinhalten des fiktiven „Beispielverein Sonnenseite e. V.“ (6 Seiten, 3 Beiträge, 9 Bilder, Menü, Vereinsdaten; keine echten Daten).

1. Plugins › Plugin hinzufügen › Plugin hochladen › `vereinswerk-beispielinhalte-0.4.0.zip` › Jetzt installieren › **Aktivieren**.
2. Einmal auf „Vereinswerk“ klicken: Die Inhalte werden angelegt, ein Hinweis bestätigt es.
3. Für Nutzertests das Hilfs-Plugin aktiv lassen: Unter **Werkzeuge › Vereinswerk-Startzustand** stellst du vor jeder Testperson den Zustand „Leer“ (für den Einrichtungsassistenten) oder „Beispielverein“ her. Gelöscht werden dabei nur Beispielinhalte und Inhalte, die der Assistent oder der Schnellstart angelegt hat. Ohne Nutzertests kannst du das Plugin deaktivieren und löschen.

> **Achtung:** Das Hilfs-Plugin überschreibt Titel, Untertitel, Logo und Vereinsdaten der Seite und entfernt die WordPress-Beispielseiten („Hallo Welt“, „Beispiel-Seite“). Deshalb nur auf einer Testseite verwenden.

## 5. Was du ausprobieren kannst

| Aufgabe | Wo |
|---|---|
| Die Übersicht ansehen, Hinweise ausblenden und wieder zeigen | Vereinswerk › Übersicht |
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

Wenn du eine Person ohne Vorkenntnisse zuschauen lässt, nimm den [Testleitfaden der Nutzertest-Runde 1](../ux/testleitfaden.md) mit dem [Protokollbogen](../tests/nutzertests/protokoll-vorlage.md).

## 6. Wieder entfernen

1. Design › Themes: ein anderes Theme aktivieren, dann „Vereinswerk“ löschen.
2. Plugins: „Vereinswerk Core“ deaktivieren und löschen. Daten bleiben gespeichert, solange unter „Webseite verwalten“ nichts anderes eingestellt ist (Löschfunktion folgt in Phase 6).

## 7. Rückmeldung

Schreib mir einfach, was dir auffällt – am besten mit Bildschirmfoto und kurz, was du tun wolltest. Fehler mit Datenverlust bitte sofort melden.
