# Benutzerflüsse (Phase 4a)

Jeder Ablauf ist im [klickbaren Entwurf](entwurf/index.html) nachvollziehbar. Gezählt werden Klicks ab der Übersicht bis zum sichtbaren Ergebnis (ohne Texteingaben). Die mit ✓ markierten Abläufe prüft `tests/ux/entwurf.spec.js` automatisch, auch per Tastatur.

## Szenario 01 – Webseite erstmals einrichten ✓

```mermaid
flowchart LR
  A[Übersicht: Einrichtung fortsetzen] --> B[Euer Verein] --> C[Logo] --> D[Design: 4 Bildkacheln]
  D --> E[Farben und Schrift] --> F[Kontakt] --> G[Seiten: vorhandene werden erkannt]
  G --> H[Navigation] --> I[Startseite: behalten oder neu als Entwurf] --> J[Zusammenfassung]
  J --> K[Einrichtung abschließen] --> L[Geschafft: Webseite ansehen]
```

- **Klicks:** 1 Einstieg + 8 × „Weiter“ + 1 „Abschließen“; jeder Schritt lässt sich überspringen.
- **„Später fortsetzen“:** speichert den Stand; die Übersicht zeigt den Fortschritt.
- **Schutz:** Nichts wird überschrieben. Vorhandene Seiten werden erkannt, eine neue Startseite entsteht nur als Entwurf.

## Szenario 02 – Logo ändern

```mermaid
flowchart LR
  A[Suche: „Logo größer“ oder Webseite gestalten] --> B[Kopfbereich] --> C[Logo ersetzen: Mediathek]
  C --> D[Logo-Größe: Klein/Mittel/Groß] --> E[Vorschau Computer + Smartphone] --> F[Veröffentlichen]
```

- **Klicks:** 4–5. Das alte Logo bleibt in der Mediathek.

## Szenario 03 – Farben verändern ✓ · Szenario 21 – Änderung nur in der Vorschau

```mermaid
flowchart LR
  A[Webseite gestalten] --> B[Farben und Schriften] --> C[Farbset-Kachel]
  C --> D[Entwurfsband + Vorschau rechts] --> E{Gefällt?}
  E -- ja --> F[Veröffentlichen]
  E -- nein --> G[Änderungen verwerfen]
```

- **Klicks:** 3 bis zur Vorschau, 4 bis zur Veröffentlichung. Die Webseite ändert sich erst beim Veröffentlichen.

## Szenario 10 – Zwischen den vier Designs wechseln ✓

```mermaid
flowchart LR
  A[Designs] --> B[Vorschau: Computer/Smartphone] --> C[Verwenden]
  C --> D[Übersicht: Bleibt gleich / Ändert sich / frühere Anpassungen] --> E[Design wechseln]
  E --> F[Meldung mit Rückgängig]
```

- **Klicks:** 4. Anpassungen jedes Designs bleiben gespeichert (ADR-005).

## Szenarien 13, 14, 15 – Abschnitte hinzufügen, verschieben, ausblenden ✓

```mermaid
flowchart LR
  A[Seite im Editor] --> B[Panel Seitenaufbau]
  B --> C[Pfeil hoch/runter] --> D[Meldung: Position n]
  B --> E[Auge: ausblenden] --> F[Meldung mit Rückgängig]
  B --> G[Abschnitt hinzufügen] --> H[Vorlagenbibliothek] --> I[Vorschau groß] --> J[Einfügen unter Auswahl]
```

- **Klicks:** 1 Klick je Verschieben oder Ausblenden. Hinzufügen braucht 3–4 Klicks (Bibliothek, Kategorie, Vorschau, Einfügen).

## Szenarien 16, 17 – Box individuell gestalten / global zurücksetzen

- **Individuell gestalten:** im Editor die Box auswählen und Werte ändern; das Abzeichen „Individuell“ erscheint (Editor-Prototyp aus Phase 2, ADR-019).
- **Global zurücksetzen:** „Boxen und Abschnitte“ › Liste „Abschnitte mit eigener Gestaltung“ › „Globale Einstellung verwenden“ (1 Klick, mit Rückgängig) oder „Alle zurücksetzen“ (mit Rückfrage).

## Szenario 18 – Vorlage anhand einer Vorschau auswählen ✓

- **Ablauf:** Bibliothek › Kategorie › Vorschaubild öffnen › „Diese Vorlage einfügen“.
- **Vorschau:** Die Vorlagen werden im aktiven Design gezeigt.

## Szenarien 05, 20, 22 – Slideshow und Galerie

```mermaid
flowchart LR
  A[Block Slideshow] --> B[Bilder hinzufügen: Mediathek mit Auswahl] --> C[Reihenfolge: Pfeile]
  C --> D[Hinweis: Beschreibung fehlt] --> E[Bearbeiten: Bildtext + Bildbeschreibung] --> F[Darstellung: 4 Optionen] --> G[Speichern]
```

- **Optionen:** Einsteiger sehen vier Optionen; „Automatisch weiterblättern“ ist aus und mit Begründung versehen.
- **Galerie (Szenario 22):** folgt demselben Muster mit dem Galerie-Block (Phase 5).

## Szenario 08 – Navigation verändern

- **Ablauf:** Navigation › Seite hinzufügen (Auswahlliste) › Pfeile für die Reihenfolge › „Als Unterpunkt“ › Veröffentlichen.
- **Vorschau:** zeigt das Menü sofort.

## Szenarien 11, 19 – Wiederherstellen

- **Inhalte:** Einstieg „Frühere Version wiederherstellen“ im Editor (native Revisionen, Phase 4b).
- **Gestaltung:** „Gestaltungsversionen“ › „Wiederherstellen“ lädt die Version als Entwurf; sie wird erst nach „Veröffentlichen“ wirksam.
- **Seitenaufbau:** Rückgängig im Editor oder in der Meldung.
