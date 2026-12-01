# Lighthouse-Messung in der CI nach P-5 und P-6 (Lauf 46650719521, 01.12.2026, emuliert)

Erzeugt vom CI-Job „Performance“ (`node tools/perf/lighthouse.mjs`, GitHub-Runner ubuntu-26.04, wp-env mit WordPress 7.1, gzip) auf Stand e7fb866: P-5 und P-6 in der korrigierten Fassung (b7d496b). Messbedingungen wie in `lighthouse-messung-8-1.md`. Vergleich: Kontrolllauf 46620129845 vor P-5/P-6, siehe Performance-Bericht §7.

| Design | Seite | Form | Score | LCP (ms) | CLS | TBT (ms) | JS | CSS | Schriften (Dateien) | gesamt | Budget |
|---|---|---|---|---|---|---|---|---|---|---|---|
| gemeinschaft | start | mobil | 97 | 2557 | 0 | 0 | 25.3 kB | 24.8 kB | 56.7 kB (2) | 519.8 kB | LCP 2557 ms ≥ 2500 ms |
| gemeinschaft | start | desktop | 100 | 687 | 0 | 0 | 25.3 kB | 24.8 kB | 56.7 kB (2) | 393.2 kB | ok |
| gemeinschaft | projekte | mobil | 93 | 3159 | 0 | 0 | 22.4 kB | 18.6 kB | 56.7 kB (2) | 365.6 kB | LCP 3159 ms ≥ 2500 ms |
| gemeinschaft | projekte | desktop | 99 | 1007 | 0 | 0 | 22.4 kB | 18.6 kB | 56.7 kB (2) | 777.2 kB | ok |
| gemeinschaft | beitrag | mobil | 99 | 2257 | 0 | 0 | 22.4 kB | 16.0 kB | 56.7 kB (2) | 213.7 kB | ok |
| gemeinschaft | beitrag | desktop | 100 | 649 | 0 | 0 | 22.4 kB | 16.0 kB | 56.7 kB (2) | 372.0 kB | ok |
| gemeinschaft | kontakt | mobil | 100 | 1204 | 0 | 0 | 23.5 kB | 18.1 kB | 56.7 kB (2) | 129.9 kB | ok |
| gemeinschaft | kontakt | desktop | 100 | 288 | 0.014 | 0 | 23.5 kB | 18.1 kB | 56.7 kB (2) | 129.9 kB | ok |
| lebensfreude | start | mobil | 93 | 3157 | 0 | 0 | 27.7 kB | 24.8 kB | 135.5 kB (2) | 432.6 kB | LCP 3157 ms ≥ 2500 ms |
| lebensfreude | start | desktop | 100 | 770 | 0 | 0 | 27.7 kB | 24.8 kB | 135.5 kB (2) | 592.1 kB | ok |
| lebensfreude | projekte | mobil | 95 | 2856 | 0 | 1 | 24.9 kB | 18.6 kB | 135.5 kB (2) | 310.9 kB | LCP 2856 ms ≥ 2500 ms |
| lebensfreude | projekte | desktop | 100 | 725 | 0 | 0 | 24.9 kB | 18.6 kB | 135.5 kB (2) | 437.0 kB | ok |
| lebensfreude | beitrag | mobil | 97 | 2629 | 0 | 0 | 24.9 kB | 16.0 kB | 135.5 kB (2) | 270.9 kB | LCP 2629 ms ≥ 2500 ms |
| lebensfreude | beitrag | desktop | 100 | 574 | 0 | 0 | 24.9 kB | 16.0 kB | 135.5 kB (2) | 301.6 kB | ok |
| lebensfreude | kontakt | mobil | 100 | 1203 | 0 | 0 | 25.9 kB | 18.1 kB | 135.5 kB (2) | 211.1 kB | ok |
| lebensfreude | kontakt | desktop | 100 | 286 | 0 | 0 | 25.9 kB | 18.1 kB | 135.5 kB (2) | 211.1 kB | ok |
| klarheit | start | mobil | 100 | 1206 | 0 | 0 | 24.3 kB | 18.6 kB | 31.8 kB (1) | 283.2 kB | ok |
| klarheit | start | desktop | 100 | 284 | 0 | 0 | 24.3 kB | 18.6 kB | 31.8 kB (1) | 504.0 kB | ok |
| klarheit | projekte | mobil | 93 | 3231 | 0 | 0 | 22.4 kB | 18.6 kB | 31.8 kB (1) | 380.0 kB | LCP 3231 ms ≥ 2500 ms |
| klarheit | projekte | desktop | 98 | 1048 | 0 | 0 | 22.4 kB | 18.6 kB | 31.8 kB (1) | 821.9 kB | ok |
| klarheit | beitrag | mobil | 99 | 2254 | 0 | 0 | 22.4 kB | 16.0 kB | 31.8 kB (1) | 203.6 kB | ok |
| klarheit | beitrag | desktop | 100 | 564 | 0.001 | 0 | 22.4 kB | 16.0 kB | 31.8 kB (1) | 281.8 kB | ok |
| klarheit | kontakt | mobil | 100 | 1205 | 0 | 0 | 23.5 kB | 18.1 kB | 31.8 kB (1) | 104.1 kB | ok |
| klarheit | kontakt | desktop | 100 | 292 | 0 | 0 | 23.5 kB | 18.1 kB | 31.8 kB (1) | 104.1 kB | ok |
| tradition | start | mobil | 99 | 2106 | 0 | 0 | 24.9 kB | 22.7 kB | 75.4 kB (2) | 178.3 kB | ok |
| tradition | start | desktop | 100 | 492 | 0 | 0 | 24.9 kB | 22.7 kB | 75.4 kB (2) | 171.4 kB | ok |
| tradition | projekte | mobil | 99 | 1805 | 0 | 0 | 24.9 kB | 18.6 kB | 35.4 kB (1) | 126.8 kB | ok |
| tradition | projekte | desktop | 100 | 282 | 0 | 0 | 24.9 kB | 18.6 kB | 35.4 kB (1) | 142.8 kB | ok |
| tradition | beitrag | mobil | 100 | 1807 | 0 | 0 | 24.9 kB | 16.0 kB | 35.4 kB (1) | 115.3 kB | ok |
| tradition | beitrag | desktop | 100 | 424 | 0 | 0 | 24.9 kB | 16.0 kB | 35.4 kB (1) | 124.0 kB | ok |
| tradition | kontakt | mobil | 100 | 1205 | 0 | 0 | 25.9 kB | 20.7 kB | 35.4 kB (1) | 117.0 kB | ok |
| tradition | kontakt | desktop | 100 | 293 | 0 | 0 | 25.9 kB | 20.7 kB | 35.4 kB (1) | 121.6 kB | ok |
