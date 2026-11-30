# Kontrastbericht der Designs

Erzeugt von `tools/check-contrast.mjs` (WCAG 2.2 AA). 4 Designs, 240 Paare im Standard geprüft; 0 Fehler, 4 Warnungen (nur bewusst wählbare Optionen).

Regeln: Text 4,5 : 1; große Schrift (≥ 24 px oder ≥ 18,66 px fett) 3 : 1; Fokus, Rahmen von Formularfeldern und andere Bedienelemente 3 : 1. Größen sind jeweils der kleinste Wert flüssiger Schriftgrößen. Halbtransparente Bildschleier werden über einem hellen und einem dunklen Bild geprüft. Optionen zeigen nur Paare, die sich gegenüber dem Standard verschlechtern.

| Design | Variante | Paar | Vordergrund | Hintergrund | Verhältnis | Mindestwert | Ergebnis |
|---|---|---|---|---|---|---|---|
| Gemeinschaft | Standard | Text auf base | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Überschrift (H6) auf base | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Link auf base | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Text auf base-alt | `#1E2A35` | `#F7F3ED` | 13,21 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Überschrift (H6) auf base-alt | `#254B6D` | `#F7F3ED` | 8,23 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Link auf base-alt | `#254B6D` | `#F7F3ED` | 8,23 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Text auf surface | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Überschrift (H6) auf surface | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Link auf surface | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Markenfarbe als Text (primary-strong) auf base | `#1C3A55` | `#FFFFFF` | 11,75 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Akzent als Text (accent-strong) auf base | `#A0560F` | `#FFFFFF` | 5,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Akzent als Text (accent-strong) auf base-alt | `#A0560F` | `#F7F3ED` | 4,95 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Markenwort im Text auf base | `#A0560F` | `#FFFFFF` | 5,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Markenwort im Text auf base-alt | `#A0560F` | `#F7F3ED` | 4,95 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Markenwort in Überschrift (H2) auf base | `#A0560F` | `#FFFFFF` | 5,47 : 1 | 3 : 1 (große Schrift (26 px/700)) | ✓ |
| Gemeinschaft | Standard | Statusfarbe success als Text auf base | `#2E7D32` | `#FFFFFF` | 5,12 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Statusfarbe warning als Text auf base | `#8A5A00` | `#FFFFFF` | 5,92 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Statusfarbe danger als Text auf base | `#B3261E` | `#FFFFFF` | 6,53 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Button: Text auf Fläche | `#1B2A3A` | `#E99438` | 6,08 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Button „Kontur“/„Text“: Linkfarbe auf base | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Kopfbereich: Text | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Kopfbereich: Fokus | `#1B2A3A` | `#FFFFFF` | 14,59 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Fußbereich: Text und Links | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Fußbereich: Fokus | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Fokus auf base | `#1B2A3A` | `#FFFFFF` | 14,59 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Fokus auf base-alt | `#1B2A3A` | `#F7F3ED` | 13,20 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Fokus auf surface | `#1B2A3A` | `#FFFFFF` | 14,59 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Formularfeld: Rahmen | `#6E6A64` | `#FFFFFF` | 5,37 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Formularfeld: Text | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt hell: Text | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt hell: Überschrift (H6) | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt hell: Link | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt hell: Button | `#1B2A3A` | `#E99438` | 6,08 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt hell: Fokus | `#1B2A3A` | `#FFFFFF` | 14,59 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt alternativ: Text | `#1E2A35` | `#F7F3ED` | 13,21 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt alternativ: Überschrift (H6) | `#254B6D` | `#F7F3ED` | 8,23 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt alternativ: Link | `#254B6D` | `#F7F3ED` | 8,23 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt alternativ: Button | `#1B2A3A` | `#E99438` | 6,08 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt alternativ: Fokus | `#1B2A3A` | `#F7F3ED` | 13,20 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt dunkel: Text | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt dunkel: Überschrift (H6) | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt dunkel: Link | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt dunkel: Button | `#1B2A3A` | `#E99438` | 6,08 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt dunkel: Fokus | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt akzent: Text | `#1B2A3A` | `#F4C58F` | 9,19 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt akzent: Überschrift (H6) | `#1B2A3A` | `#F4C58F` | 9,19 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt akzent: Link | `#1B2A3A` | `#F4C58F` | 9,19 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Abschnitt akzent: Button | `#FFFFFF` | `#254B6D` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Abschnitt akzent: Fokus | `#1B2A3A` | `#F4C58F` | 9,19 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Gemeinschaft | Standard | Karte: Text | `#1E2A35` | `#FFFFFF` | 14,60 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Karte: Überschrift (H6) | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Gemeinschaft | Standard | Karte: Link | `#254B6D` | `#FFFFFF` | 9,10 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Hinweis info: Text | `#1E2A35` | `#E5EDF2` | 12,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Hinweis warning: Text | `#1E2A35` | `#FCEBD5` | 12,50 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Hinweis success: Text | `#1E2A35` | `#E6F2E7` | 12,67 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Text auf Bildschleier (Bild hell) | `#1E2A35` | `rgb(247 243 237 / 0.88)` | 13,37 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Text auf Bildschleier (Bild dunkel) | `#1E2A35` | `rgb(247 243 237 / 0.88)` | 10,07 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Gemeinschaft | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild mittel) | `#A0560F` | `rgb(247 243 237 / 0.88)` | 4,37 : 1 | 3 : 1 (große Schrift (34 px/700)) | ✓ |
| Gemeinschaft | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild hell) | `#A0560F` | `rgb(247 243 237 / 0.88)` | 5,01 : 1 | 3 : 1 (große Schrift (34 px/700)) | ✓ |
| Gemeinschaft | Standard | Banner: Kontur-Button auf Bildschleier (Bild mittel) | `#1E2A35` | `rgb(247 243 237 / 0.88)` | 11,65 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Text auf base | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Überschrift (H6) auf base | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Link auf base | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Text auf base-alt | `#111418` | `#F5F6F7` | 17,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Überschrift (H6) auf base-alt | `#111418` | `#F5F6F7` | 17,06 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Link auf base-alt | `#0B4F8A` | `#F5F6F7` | 7,76 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Text auf surface | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Überschrift (H6) auf surface | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Link auf surface | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Markenfarbe als Text (primary-strong) auf base | `#083B68` | `#FFFFFF` | 11,43 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Akzent als Text (accent-strong) auf base | `#6E4A00` | `#FFFFFF` | 7,94 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Akzent als Text (accent-strong) auf base-alt | `#6E4A00` | `#F5F6F7` | 7,34 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Markenwort im Text auf base | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Markenwort im Text auf base-alt | `#0B4F8A` | `#F5F6F7` | 7,76 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Markenwort in Überschrift (H2) auf base | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 3 : 1 (große Schrift (26 px/700)) | ✓ |
| Klarheit | Standard | Statusfarbe success als Text auf base | `#1E6B30` | `#FFFFFF` | 6,56 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Statusfarbe warning als Text auf base | `#7A4D00` | `#FFFFFF` | 7,26 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Statusfarbe danger als Text auf base | `#A4161A` | `#FFFFFF` | 7,75 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Button: Text auf Fläche | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Klarheit | Standard | Button „Kontur“/„Text“: Linkfarbe auf base | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Kopfbereich: Text | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Kopfbereich: Fokus | `#111418` | `#FFFFFF` | 18,46 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Fußbereich: Text und Links | `#111418` | `#F5F6F7` | 17,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Fußbereich: Fokus | `#111418` | `#F5F6F7` | 17,06 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Fokus auf base | `#111418` | `#FFFFFF` | 18,46 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Fokus auf base-alt | `#111418` | `#F5F6F7` | 17,06 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Fokus auf surface | `#111418` | `#FFFFFF` | 18,46 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Formularfeld: Rahmen | `#4F5862` | `#FFFFFF` | 7,22 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Formularfeld: Text | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt hell: Text | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt hell: Überschrift (H6) | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt hell: Link | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt hell: Button | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt hell: Fokus | `#111418` | `#FFFFFF` | 18,46 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Abschnitt alternativ: Text | `#111418` | `#F5F6F7` | 17,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt alternativ: Überschrift (H6) | `#111418` | `#F5F6F7` | 17,06 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt alternativ: Link | `#0B4F8A` | `#F5F6F7` | 7,76 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt alternativ: Button | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt alternativ: Fokus | `#111418` | `#F5F6F7` | 17,06 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Abschnitt dunkel: Text | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt dunkel: Überschrift (H6) | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt dunkel: Link | `#FFFFFF` | `#0B4F8A` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt dunkel: Button | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt dunkel: Fokus | `#FFBF47` | `#0B4F8A` | 5,11 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Abschnitt akzent: Text | `#111418` | `#FFBF47` | 11,25 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt akzent: Überschrift (H6) | `#111418` | `#FFBF47` | 11,25 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt akzent: Link | `#111418` | `#FFBF47` | 11,25 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Abschnitt akzent: Button | `#FFFFFF` | `#111418` | 18,46 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Klarheit | Standard | Abschnitt akzent: Fokus | `#111418` | `#FFBF47` | 11,25 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Klarheit | Standard | Karte: Text | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Karte: Überschrift (H6) | `#111418` | `#FFFFFF` | 18,46 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Klarheit | Standard | Karte: Link | `#0B4F8A` | `#FFFFFF` | 8,40 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Hinweis info: Text | `#111418` | `#E8F0F8` | 16,05 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Hinweis warning: Text | `#111418` | `#FFF3D6` | 16,74 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Hinweis success: Text | `#111418` | `#E6F2E8` | 16,03 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Text auf Bildschleier (Bild hell) | `#111418` | `rgb(255 255 255 / 0.9)` | 18,46 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Text auf Bildschleier (Bild dunkel) | `#111418` | `rgb(255 255 255 / 0.9)` | 14,72 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Klarheit | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild mittel) | `#0B4F8A` | `rgb(255 255 255 / 0.9)` | 7,52 : 1 | 3 : 1 (große Schrift (32 px/700)) | ✓ |
| Klarheit | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild hell) | `#0B4F8A` | `rgb(255 255 255 / 0.9)` | 8,40 : 1 | 3 : 1 (große Schrift (32 px/700)) | ✓ |
| Klarheit | Standard | Banner: Kontur-Button auf Bildschleier (Bild mittel) | `#111418` | `rgb(255 255 255 / 0.9)` | 16,54 : 1 | 4,5 : 1 (Text (18 px/700)) | ✓ |
| Lebensfreude | Standard | Text auf base | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Überschrift (H6) auf base | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Link auf base | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Text auf base-alt | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Überschrift (H6) auf base-alt | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Link auf base-alt | `#B23A2C` | `#F1E8DC` | 4,89 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Text auf surface | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Überschrift (H6) auf surface | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Link auf surface | `#B23A2C` | `#FFFFFF` | 5,94 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Markenfarbe als Text (primary-strong) auf base | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Akzent als Text (accent-strong) auf base | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Akzent als Text (accent-strong) auf base-alt | `#B23A2C` | `#F1E8DC` | 4,89 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Markenwort im Text auf base | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Markenwort im Text auf base-alt | `#B23A2C` | `#F1E8DC` | 4,89 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Markenwort in Überschrift (H2) auf base | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 3 : 1 (große Schrift (28 px/600)) | ✓ |
| Lebensfreude | Standard | Statusfarbe success als Text auf base | `#2C7A3F` | `#FBF8F4` | 5,00 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Statusfarbe warning als Text auf base | `#8A5300` | `#FBF8F4` | 5,97 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Statusfarbe danger als Text auf base | `#B3261E` | `#FBF8F4` | 6,17 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Button: Text auf Fläche | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Lebensfreude | Standard | Button „Kontur“/„Text“: Linkfarbe auf base | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Kopfbereich: Text | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Kopfbereich: Fokus | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Fußbereich: Text und Links | `#F1E8DC` | `#1F2326` | 13,05 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Fußbereich: Fokus | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Fokus auf base | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Fokus auf base-alt | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Fokus auf surface | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Formularfeld: Rahmen | `#6F655A` | `#FFFFFF` | 5,69 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Formularfeld: Text | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt hell: Text | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt hell: Überschrift (H6) | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Abschnitt hell: Link | `#B23A2C` | `#FBF8F4` | 5,61 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt hell: Button | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Lebensfreude | Standard | Abschnitt hell: Fokus | `#1F2326` | `#FBF8F4` | 14,95 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt alternativ: Text | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt alternativ: Überschrift (H6) | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Abschnitt alternativ: Link | `#9E3326` | `#F1E8DC` | 5,85 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt alternativ: Button | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Lebensfreude | Standard | Abschnitt alternativ: Fokus | `#1F2326` | `#F1E8DC` | 13,05 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt dunkel: Text | `#F1E8DC` | `#1F2326` | 13,05 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt dunkel: Überschrift (H6) | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Abschnitt dunkel: Link | `#F7A79D` | `#1F2326` | 8,26 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt dunkel: Button | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Lebensfreude | Standard | Abschnitt dunkel: Fokus | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt akzent: Text | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt akzent: Überschrift (H6) | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Abschnitt akzent: Link | `#1F2326` | `#F26B5B` | 5,29 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Abschnitt akzent: Button | `#FFFFFF` | `#1F2326` | 15,82 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Lebensfreude | Standard | Abschnitt akzent: Fokus | `#1F2326` | `#F26B5B` | 5,29 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Lebensfreude | Standard | Karte: Text | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Karte: Überschrift (H6) | `#1F2326` | `#FFFFFF` | 15,82 : 1 | 4,5 : 1 (Text (17 px/600)) | ✓ |
| Lebensfreude | Standard | Karte: Link | `#B23A2C` | `#FFFFFF` | 5,94 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Hinweis info: Text | `#1F2326` | `#EAF0F2` | 13,75 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Hinweis warning: Text | `#1F2326` | `#FBE7D3` | 13,17 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Hinweis success: Text | `#1F2326` | `#E4F1E6` | 13,58 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Text auf Bildschleier (Bild hell) | `#FFFFFF` | `rgb(20 22 24 / 0.6)` | 4,73 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Text auf Bildschleier (Bild dunkel) | `#FFFFFF` | `rgb(20 22 24 / 0.6)` | 19,43 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Lebensfreude | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild mittel) | `#F7A79D` | `rgb(20 22 24 / 0.6)` | 5,39 : 1 | 3 : 1 (große Schrift (38 px/600)) | ✓ |
| Lebensfreude | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild dunkel) | `#F7A79D` | `rgb(20 22 24 / 0.6)` | 10,14 : 1 | 3 : 1 (große Schrift (38 px/600)) | ✓ |
| Lebensfreude | Standard | Banner: Kontur-Button auf Bildschleier (Bild mittel) | `#FFFFFF` | `rgb(20 22 24 / 0.6)` | 10,33 : 1 | 4,5 : 1 (Text (17 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Text auf base | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Überschrift (H6) auf base | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Link auf base | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Text auf base-alt | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Überschrift (H6) auf base-alt | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Link auf base-alt | `#A34709` | `#F0F0F0` | 5,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Text auf surface | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Überschrift (H6) auf surface | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Link auf surface | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Markenfarbe als Text (primary-strong) auf base | `#B9520A` | `#FFFFFF` | 4,91 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Akzent als Text (accent-strong) auf base | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Akzent als Text (accent-strong) auf base-alt | `#A34709` | `#F0F0F0` | 5,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Markenwort im Text auf base | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Markenwort im Text auf base-alt | `#A34709` | `#F0F0F0` | 5,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Markenwort in Überschrift (H2) auf base | `#EA670C` | `#FFFFFF` | 3,25 : 1 | 3 : 1 (große Schrift (33 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Statusfarbe success als Text auf base | `#2E7D32` | `#FFFFFF` | 5,12 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Statusfarbe warning als Text auf base | `#8A5A00` | `#FFFFFF` | 5,92 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Statusfarbe danger als Text auf base | `#B10000` | `#FFFFFF` | 7,31 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Button: Text auf Fläche | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Button „Kontur“/„Text“: Linkfarbe auf base | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Kopfbereich: Text | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Kopfbereich: Fokus | `#110A35` | `#FFFFFF` | 18,77 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Fußbereich: Text und Links | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Fußbereich: Fokus | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Fokus auf base | `#110A35` | `#FFFFFF` | 18,77 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Fokus auf base-alt | `#110A35` | `#F0F0F0` | 16,47 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Fokus auf surface | `#110A35` | `#FFFFFF` | 18,77 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Formularfeld: Rahmen | `#7A7A7A` | `#FFFFFF` | 4,29 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Formularfeld: Text | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt hell: Text | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt hell: Überschrift (H6) | `#110A35` | `#FFFFFF` | 18,77 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt hell: Link | `#A34709` | `#FFFFFF` | 6,06 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt hell: Button | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt hell: Fokus | `#110A35` | `#FFFFFF` | 18,77 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt alternativ: Text | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt alternativ: Überschrift (H6) | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt alternativ: Link | `#A34709` | `#F0F0F0` | 5,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt alternativ: Button | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt alternativ: Fokus | `#110A35` | `#F0F0F0` | 16,47 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt dunkel: Text | `#FFFFFF` | `#110A35` | 18,77 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt dunkel: Überschrift (H6) | `#FFFFFF` | `#110A35` | 18,77 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt dunkel: Link | `#F7C6A6` | `#110A35` | 12,14 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt dunkel: Button | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt dunkel: Fokus | `#FFFFFF` | `#110A35` | 18,77 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt akzent: Text | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt akzent: Überschrift (H6) | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt akzent: Link | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt akzent: Button | `#110A35` | `#FFFFFF` | 18,77 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Standard | Abschnitt akzent: Fokus | `#FFFFFF` | `#B9520A` | 4,91 : 1 | 3 : 1 (Nicht-Text 3 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Karte: Text | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Karte: Überschrift (H6) | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text (20 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Karte: Link | `#A34709` | `#F0F0F0` | 5,32 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Hinweis info: Text | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Hinweis warning: Text | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Hinweis success: Text | `#110A35` | `#F0F0F0` | 16,47 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Text auf Bildschleier (Bild hell) | `#323232` | `rgb(255 255 255 / 0.6)` | 12,82 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Text auf Bildschleier (Bild dunkel) | `#323232` | `rgb(255 255 255 / 0.6)` | 4,50 : 1 | 4,5 : 1 (Text 4,5 : 1) | ✓ |
| Tradition – Wir mittendrin | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild mittel) | `#A34709` | `rgb(255 255 255 / 0.6)` | 3,78 : 1 | 3 : 1 (große Schrift (36 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Banner: Markenwort in Überschrift auf Bildschleier (Bild hell) | `#A34709` | `rgb(255 255 255 / 0.6)` | 6,06 : 1 | 3 : 1 (große Schrift (36 px/400)) | ✓ |
| Tradition – Wir mittendrin | Standard | Banner: Kontur-Button auf Bildschleier (Bild mittel) | `#A34709` | `rgb(255 255 255 / 0.6)` | 3,78 : 1 | 3 : 1 (große, fette Beschriftung (20 px/700)) | ✓ |
| Tradition – Wir mittendrin | Option „Original colour“ | Fußbereich: Text und Links | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 4,5 : 1 (Text 4,5 : 1) | ⚠ Warnung |
| Tradition – Wir mittendrin | Option „Original colour“ | Abschnitt akzent: Text | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 4,5 : 1 (Text 4,5 : 1) | ⚠ Warnung |
| Tradition – Wir mittendrin | Option „Original colour“ | Abschnitt akzent: Überschrift (H6) | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 4,5 : 1 (Text (20 px/400)) | ⚠ Warnung |
| Tradition – Wir mittendrin | Option „Original colour“ | Abschnitt akzent: Link | `#FFFFFF` | `#EA670C` | 3,25 : 1 | 4,5 : 1 (Text 4,5 : 1) | ⚠ Warnung |
