# Testinstallation (Phase 4b-1)

Mit dieser Anleitung probierst du Vereinswerk auf einer **eigenen Test-WordPress-Seite** aus. Die Live-Webseite deines Vereins bleibt dabei unberührt.

> **Wichtig:** Bitte nicht auf der echten Vereinswebseite installieren. Vereinswerk ist noch in Entwicklung (Version 0.3.0); die Verwaltung ist fertig für den Test, Projekte, Veranstaltungen, Formulare und weitere Module folgen in späteren Phasen.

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

Du brauchst zwei ZIP-Dateien:

| Datei | Inhalt |
|---|---|
| `vereinswerk-0.3.0.zip` | Theme „Vereinswerk“ (Designs, Verwaltung) |
| `vereinswerk-core-0.3.0.zip` | Begleitplugin „Vereinswerk Core“ (Module; in dieser Phase nur der Schalter „Module“) |

So kommst du an die Dateien:
- Ich schicke sie dir mit dem Phasenbericht.
- Alternativ: GitHub › Actions › letzter grüner Lauf des Branches › Artefakt **„pakete“**.

## 3. Installieren

1. **Theme:** In der Testseite: Design › Themes › Theme hinzufügen › Theme hochladen › `vereinswerk-0.3.0.zip` › Jetzt installieren › **Aktivieren**.
2. **Plugin:** Plugins › Plugin hinzufügen › Plugin hochladen › `vereinswerk-core-0.3.0.zip` › Jetzt installieren › **Aktivieren**.
3. **Sprache:** Einstellungen › Allgemein › Sprache der Website: **Deutsch** (die Verwaltung spricht dich mit „du“ an). Unter Benutzer › Profil sollte die Sprache „Website-Sprache“ oder „Deutsch“ sein.

Danach findest du links im WordPress-Menü den Eintrag **„Vereinswerk“**.

## 4. Beispielinhalte (optional)

Damit die Designs nicht leer aussehen, kannst du Beispielinhalte laden:

1. Werkzeuge › Daten importieren › WordPress › „Jetzt installieren“ und dann „Importer ausführen“.
2. Datei `beispielinhalte.xml` (liegt in diesem Ordner) auswählen und hochladen.
3. Autoren zuordnen (z. B. dir selbst) und **„Dateianhänge herunterladen und importieren“ nicht anhaken**: Die Beispielbilder sind Platzhalter auf der Testseite des Projekts und werden nicht benötigt.
4. Einstellungen › Lesen › „Eine statische Seite“ › Startseite: **„Startseite“**.

Die Beispielinhalte stammen vom fiktiven „Beispielverein Sonnenseite e. V.“ und enthalten keine echten Daten.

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

Wenn du eine Person ohne Vorkenntnisse zuschauen lässt: Der Leitfaden für den Nutzertest folgt mit Phase 4b-2 (`docs/ux/testleitfaden.md` wird dann auf das Produkt angepasst).

## 6. Wieder entfernen

1. Design › Themes: ein anderes Theme aktivieren, dann „Vereinswerk“ löschen.
2. Plugins: „Vereinswerk Core“ deaktivieren und löschen. Daten bleiben gespeichert, solange unter „Webseite verwalten“ nichts anderes eingestellt ist (Löschfunktion folgt in Phase 6).

## 7. Rückmeldung

Schreib mir einfach, was dir auffällt – am besten mit Bildschirmfoto und kurz, was du tun wolltest. Fehler mit Datenverlust bitte sofort melden.
