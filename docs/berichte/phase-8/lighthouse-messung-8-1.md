# Lighthouse-Messung nach P-5 und P-6 (01.12.2026, lokal, emuliert)

Erzeugt mit `node tools/perf/lighthouse.mjs` (Stand nach Commit 2613b73) gegen die lokale Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite, eingebauter PHP-Server mit gzip). Mobil: Lighthouse-Standard (emuliertes Smartphone, simulierte Drosselung: 150 ms RTT, 1,6 Mbit/s, 4-fache CPU-Verlangsamung). Größen: übertragen (gzip). Budget je Messung (mobil und Computer): Score ≥ 90 mit 2 Punkten Toleranz, LCP < 2,5 s, CLS < 0,1, JS < 30 kB (ohne interaktive Blöcke), CSS < 35 kB, keine fremden Hosts. Vergleich mit der Messung vom 30.11.2026: `lighthouse-messung.md`.

| Design | Seite | Form | Score | LCP (ms) | CLS | TBT (ms) | JS | CSS | Schriften (Dateien) | gesamt | Budget |
|---|---|---|---|---|---|---|---|---|---|---|---|
| gemeinschaft | start | mobil | 97 | 2630 | 0 | 45 | 25.3 kB | 24.8 kB | 56.7 kB (2) | 544.0 kB | LCP 2630 ms ≥ 2500 ms |
| gemeinschaft | start | desktop | 100 | 685 | 0 | 0 | 25.3 kB | 24.8 kB | 56.7 kB (2) | 402.2 kB | ok |
| gemeinschaft | projekte | mobil | 92 | 3300 | 0 | 0 | 22.4 kB | 18.6 kB | 56.7 kB (2) | 386.3 kB | LCP 3300 ms ≥ 2500 ms |
| gemeinschaft | projekte | desktop | 99 | 1002 | 0 | 0 | 22.4 kB | 18.6 kB | 56.7 kB (2) | 777.1 kB | ok |
| gemeinschaft | beitrag | mobil | 99 | 2253 | 0 | 0 | 22.4 kB | 16.0 kB | 56.7 kB (2) | 221.4 kB | ok |
| gemeinschaft | beitrag | desktop | 100 | 643 | 0 | 0 | 22.4 kB | 16.0 kB | 56.7 kB (2) | 371.3 kB | ok |
| gemeinschaft | kontakt | mobil | 99 | 1880 | 0 | 0 | 23.5 kB | 18.1 kB | 56.7 kB (2) | 129.2 kB | ok |
| gemeinschaft | kontakt | desktop | 100 | 441 | 0 | 0 | 23.5 kB | 18.1 kB | 56.7 kB (2) | 129.2 kB | ok |
| lebensfreude | start | mobil | 93 | 3154 | 0 | 0 | 27.7 kB | 24.8 kB | 135.5 kB (2) | 443.2 kB | LCP 3154 ms ≥ 2500 ms |
| lebensfreude | start | desktop | 100 | 762 | 0 | 0 | 27.7 kB | 24.8 kB | 135.5 kB (2) | 603.0 kB | ok |
| lebensfreude | projekte | mobil | 94 | 3002 | 0 | 19 | 24.9 kB | 18.6 kB | 135.5 kB (2) | 315.5 kB | LCP 3002 ms ≥ 2500 ms |
| lebensfreude | projekte | desktop | 100 | 724 | 0 | 0 | 24.9 kB | 18.6 kB | 135.5 kB (2) | 436.6 kB | ok |
| lebensfreude | beitrag | mobil | 97 | 2552 | 0 | 0 | 24.9 kB | 16.0 kB | 135.5 kB (2) | 271.3 kB | LCP 2552 ms ≥ 2500 ms |
| lebensfreude | beitrag | desktop | 100 | 563 | 0 | 0 | 24.9 kB | 16.0 kB | 135.5 kB (2) | 300.8 kB | ok |
| lebensfreude | kontakt | mobil | 100 | 1203 | 0 | 0 | 25.9 kB | 18.1 kB | 135.5 kB (2) | 210.4 kB | ok |
| lebensfreude | kontakt | desktop | 100 | 293 | 0 | 0 | 25.9 kB | 18.1 kB | 135.5 kB (2) | 210.4 kB | ok |
| klarheit | start | mobil | 100 | 1202 | 0 | 0 | 24.3 kB | 18.6 kB | 31.8 kB (1) | 296.9 kB | ok |
| klarheit | start | desktop | 100 | 288 | 0 | 0 | 24.3 kB | 18.6 kB | 31.8 kB (1) | 504.0 kB | ok |
| klarheit | projekte | mobil | 92 | 3303 | 0 | 0 | 22.4 kB | 18.6 kB | 31.8 kB (1) | 398.0 kB | LCP 3303 ms ≥ 2500 ms |
| klarheit | projekte | desktop | 99 | 1042 | 0 | 0 | 22.4 kB | 18.6 kB | 31.8 kB (1) | 821.9 kB | ok |
| klarheit | beitrag | mobil | 99 | 2252 | 0 | 0 | 22.4 kB | 16.0 kB | 31.8 kB (1) | 209.7 kB | ok |
| klarheit | beitrag | desktop | 100 | 561 | 0 | 0 | 22.4 kB | 16.0 kB | 31.8 kB (1) | 281.1 kB | ok |
| klarheit | kontakt | mobil | 100 | 1201 | 0 | 0 | 23.5 kB | 18.1 kB | 31.8 kB (1) | 103.4 kB | ok |
| klarheit | kontakt | desktop | 100 | 293 | 0 | 0 | 23.5 kB | 18.1 kB | 31.8 kB (1) | 103.4 kB | ok |
| tradition | start | mobil | 99 | 2104 | 0 | 0 | 24.9 kB | 22.7 kB | 75.4 kB (2) | 177.6 kB | ok |
| tradition | start | desktop | 100 | 482 | 0 | 0 | 24.9 kB | 22.7 kB | 75.4 kB (2) | 170.8 kB | ok |
| tradition | projekte | mobil | 99 | 1802 | 0 | 23 | 24.9 kB | 18.6 kB | 35.4 kB (1) | 126.6 kB | ok |
| tradition | projekte | desktop | 100 | 287 | 0 | 0 | 24.9 kB | 18.6 kB | 35.4 kB (1) | 142.0 kB | ok |
| tradition | beitrag | mobil | 100 | 1726 | 0 | 0 | 24.9 kB | 16.0 kB | 35.4 kB (1) | 114.4 kB | ok |
| tradition | beitrag | desktop | 100 | 421 | 0 | 0 | 24.9 kB | 16.0 kB | 35.4 kB (1) | 122.5 kB | ok |
| tradition | kontakt | mobil | 99 | 1805 | 0 | 0 | 25.9 kB | 20.7 kB | 35.4 kB (1) | 116.2 kB | ok |
| tradition | kontakt | desktop | 100 | 459 | 0 | 0 | 25.9 kB | 20.7 kB | 35.4 kB (1) | 120.1 kB | ok |
