# Abnahme der Designs an ganzen Webseiten (ADR-023, Phase 7)

Jedes Design wird an seiner **vollständigen Demo-Webseite** bewertet, nicht an Einzelbausteinen (Q6).

| Design | Demo-Verein | Bewertungsbogen |
|---|---|---|
| Gemeinschaft | Nachbarschaftsverein Beispielstadt-Süd e. V. | [gemeinschaft.md](gemeinschaft.md) |
| Lebensfreude | Kinderkultur Beispielstadt e. V. | [lebensfreude.md](lebensfreude.md) |
| Klarheit | Förderverein Bürgerstiftung Beispielstadt e. V. | [klarheit.md](klarheit.md) |
| Tradition | Miteinander im Haus Beispielhof e. V. | [tradition.md](tradition.md); dazu der Vergleich mit der Referenz in [tradition-vergleich/](tradition-vergleich/) und `docs/designs/tradition.md` §13a |

## So entstehen die Unterlagen

- **Automatisch** (`tests/visual/demo-sites.visual.js`, CI-Job „Demo-Webseiten“):
  - je Design 19 Seitentypen in 1440, 1024, 768 und 390 px;
  - geprüft: Status, kein Überlauf, keine fremden Hosts, keine kaputten Bilder; bei 1440 und 390 px zusätzlich axe, genau eine H1 und der Pixelvergleich des ersten Bildschirms;
  - danach Entfernen ohne Reste.
- **Ganzseiten-Bilder:** CI-Artefakt „demo-ganzseiten“ (76 Bilder je Design); lokal unter `test-results/visual/demo/`.
  - **Achtung:** In der CI heißt die Testumgebung „Wir-mittendrin Entwicklung“. Der Import überschreibt einen schon gesetzten Seitentitel nicht, deshalb steht dieser Name dort im Kopf statt des Vereinsnamens. Grundlage der Bögen sind die lokalen Bilder einer frischen Installation, dort steht der Vereinsname. Die Testumgebung der CI wird in Phase 8 angeglichen.
- **Begehbar:** Jede Demo lässt sich auf einer Testinstallation unter „Webseite verwalten › Werkzeuge › Demo-Webseite“ importieren und wieder entfernen.

## Wer bewertet

Die Bögen sind von Claude **vorausgefüllt** (Beobachtungen und ein Vorschlag je Kriterium). Grundlage sind die Ganzseiten-Bilder in emulierten Breiten (Chromium). Die **Bewertung triffst du** (Freigabe 14): Spalte „Bewertung Auftraggeber“. Keine echten Geräte, keine Screenreader, keine Tests mit Menschen.

Skala: ++ sehr gut · + gut · o ausreichend · – nachbessern.
