# Lighthouse-Messung in der CI nach Freigabe 21 (Teil) (Lauf 46704790442, 01.12.2026, emuliert)

CI-Job „Performance“ auf Stand 44976ca: Kartenbilder auf Listen ab dem zweiten bei Bedarf, Schriften in Latin und Latin-Ext. Messbedingungen wie in `lighthouse-messung-8-1.md`. Vergleich mit `lighthouse-ci-8-1.md` im Performance-Bericht §8.

| Design | Seite | Form | Score | LCP (ms) | CLS | TBT (ms) | JS | CSS | Schriften (Dateien) | gesamt | Budget |
|---|---|---|---|---|---|---|---|---|---|---|---|
| gemeinschaft | start | mobil | 97 | 2484 | 0 | 0 | 25.3 kB | 24.8 kB | 41.0 kB (2) | 504.3 kB | ok |
| gemeinschaft | start | desktop | 100 | 647 | 0 | 0 | 25.3 kB | 24.8 kB | 41.0 kB (2) | 377.6 kB | ok |
| gemeinschaft | projekte | mobil | 96 | 2710 | 0 | 0 | 22.4 kB | 18.6 kB | 41.0 kB (2) | 350.1 kB | LCP 2710 ms ≥ 2500 ms |
| gemeinschaft | projekte | desktop | 99 | 869 | 0.014 | 0 | 22.4 kB | 18.6 kB | 41.0 kB (2) | 663.2 kB | ok |
| gemeinschaft | beitrag | mobil | 99 | 2257 | 0 | 0 | 22.4 kB | 16.0 kB | 41.0 kB (2) | 198.1 kB | ok |
| gemeinschaft | beitrag | desktop | 100 | 609 | 0 | 0 | 22.4 kB | 16.0 kB | 41.0 kB (2) | 356.5 kB | ok |
| gemeinschaft | kontakt | mobil | 100 | 1207 | 0 | 0 | 23.5 kB | 18.1 kB | 41.0 kB (2) | 114.4 kB | ok |
| gemeinschaft | kontakt | desktop | 100 | 286 | 0 | 0 | 23.5 kB | 18.1 kB | 41.0 kB (2) | 114.3 kB | ok |
| lebensfreude | start | mobil | 97 | 2634 | 0 | 0 | 27.7 kB | 24.8 kB | 82.5 kB (2) | 379.7 kB | LCP 2634 ms ≥ 2500 ms |
| lebensfreude | start | desktop | 100 | 732 | 0 | 0 | 27.7 kB | 24.8 kB | 82.5 kB (2) | 539.2 kB | ok |
| lebensfreude | projekte | mobil | 98 | 2404 | 0 | 0 | 24.9 kB | 18.6 kB | 82.5 kB (2) | 258.1 kB | ok |
| lebensfreude | projekte | desktop | 100 | 568 | 0 | 0 | 24.9 kB | 18.6 kB | 82.5 kB (2) | 313.6 kB | ok |
| lebensfreude | beitrag | mobil | 98 | 2412 | 0 | 0 | 24.9 kB | 16.0 kB | 82.5 kB (2) | 218.0 kB | ok |
| lebensfreude | beitrag | desktop | 100 | 528 | 0 | 0 | 24.9 kB | 16.0 kB | 82.5 kB (2) | 248.7 kB | ok |
| lebensfreude | kontakt | mobil | 100 | 1206 | 0 | 0 | 25.9 kB | 18.1 kB | 82.5 kB (2) | 158.3 kB | ok |
| lebensfreude | kontakt | desktop | 100 | 286 | 0 | 0 | 25.9 kB | 18.1 kB | 82.5 kB (2) | 158.3 kB | ok |
| klarheit | start | mobil | 100 | 1205 | 0 | 0 | 24.3 kB | 18.6 kB | 25.9 kB (1) | 277.5 kB | ok |
| klarheit | start | desktop | 100 | 604 | 0.001 | 0 | 24.3 kB | 18.6 kB | 25.9 kB (1) | 355.7 kB | ok |
| klarheit | projekte | mobil | 97 | 2632 | 0 | 0 | 22.4 kB | 18.6 kB | 25.9 kB (1) | 374.3 kB | LCP 2632 ms ≥ 2500 ms |
| klarheit | projekte | desktop | 100 | 748 | 0.001 | 0 | 22.4 kB | 18.6 kB | 25.9 kB (1) | 548.8 kB | ok |
| klarheit | beitrag | mobil | 99 | 2180 | 0 | 0 | 22.4 kB | 16.0 kB | 25.9 kB (1) | 197.8 kB | ok |
| klarheit | beitrag | desktop | 100 | 545 | 0 | 0 | 22.4 kB | 16.0 kB | 25.9 kB (1) | 276.0 kB | ok |
| klarheit | kontakt | mobil | 100 | 1208 | 0 | 0 | 23.5 kB | 18.1 kB | 25.9 kB (1) | 98.3 kB | ok |
| klarheit | kontakt | desktop | 100 | 283 | 0 | 0 | 23.5 kB | 18.1 kB | 25.9 kB (1) | 98.3 kB | ok |
| tradition | start | mobil | 99 | 1878 | 0 | 0 | 24.9 kB | 22.7 kB | 53.1 kB (2) | 156.1 kB | ok |
| tradition | start | desktop | 100 | 483 | 0 | 0 | 24.9 kB | 22.7 kB | 53.1 kB (2) | 149.2 kB | ok |
| tradition | projekte | mobil | 100 | 1690 | 0 | 0 | 24.9 kB | 18.6 kB | 25.3 kB (1) | 116.9 kB | ok |
| tradition | projekte | desktop | 100 | 454 | 0 | 0 | 24.9 kB | 18.6 kB | 25.3 kB (1) | 129.1 kB | ok |
| tradition | beitrag | mobil | 100 | 1669 | 0 | 0 | 24.9 kB | 16.0 kB | 25.3 kB (1) | 105.4 kB | ok |
| tradition | beitrag | desktop | 100 | 406 | 0 | 0 | 24.9 kB | 16.0 kB | 25.3 kB (1) | 114.1 kB | ok |
| tradition | kontakt | mobil | 100 | 1207 | 0 | 0 | 25.9 kB | 20.7 kB | 25.3 kB (1) | 107.1 kB | ok |
| tradition | kontakt | desktop | 100 | 453 | 0 | 0 | 25.9 kB | 20.7 kB | 25.3 kB (1) | 111.6 kB | ok |
