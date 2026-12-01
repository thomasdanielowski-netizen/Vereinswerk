# Lighthouse-Messung der Demo-Webseiten (30.11.2026, lokal, emuliert)

Erzeugt mit `node tools/perf/lighthouse.mjs` gegen die lokale Testumgebung (WordPress 7.1.5, PHP 8.3, SQLite, eingebauter PHP-Server mit gzip). Mobil: Lighthouse-Standard (emuliertes Smartphone, simulierte Drosselung: 150 ms RTT, 1,6 Mbit/s, 4-fache CPU-Verlangsamung). Größen: übertragen (gzip).

| Design | Seite | Form | Score | LCP (ms) | CLS | TBT (ms) | JS | CSS | Schriften (Dateien) | gesamt | Budget |
|---|---|---|---|---|---|---|---|---|---|---|---|
| gemeinschaft | start | mobil | 93 | 3154 | 0 | 0 | 25.3 kB | 24.7 kB | 56.7 kB (2) | 783.3 kB | LCP 3154 ms ≥ 2500 ms |
| gemeinschaft | start | desktop | 100 | 686 | 0 | 0 | 25.3 kB | 24.7 kB | 56.7 kB (2) | 483.8 kB | ok |
| gemeinschaft | projekte | mobil | 87 | 3977 | 0 | 0 | 22.4 kB | 18.5 kB | 56.7 kB (2) | 527.0 kB | Performance 87 < 90; LCP 3977 ms ≥ 2500 ms |
| gemeinschaft | projekte | desktop | 99 | 1004 | 0 | 0 | 22.4 kB | 18.5 kB | 56.7 kB (2) | 776.2 kB | ok |
| gemeinschaft | beitrag | mobil | 97 | 2554 | 0 | 0 | 22.4 kB | 15.9 kB | 56.7 kB (2) | 273.6 kB | LCP 2554 ms ≥ 2500 ms |
| gemeinschaft | beitrag | desktop | 100 | 642 | 0 | 0 | 22.4 kB | 15.9 kB | 56.7 kB (2) | 371.1 kB | ok |
| gemeinschaft | kontakt | mobil | 100 | 1201 | 0 | 0 | 23.5 kB | 18.0 kB | 56.7 kB (2) | 128.9 kB | ok |
| gemeinschaft | kontakt | desktop | 100 | 291 | 0 | 0 | 23.5 kB | 18.0 kB | 56.7 kB (2) | 128.9 kB | ok |
| lebensfreude | start | mobil | 95 | 2931 | 0 | 1 | 27.7 kB | 22.1 kB | 135.5 kB (2) | 382.3 kB | LCP 2931 ms ≥ 2500 ms |
| lebensfreude | start | desktop | 99 | 922 | 0 | 0 | 27.7 kB | 22.1 kB | 135.5 kB (2) | 833.2 kB | ok |
| lebensfreude | projekte | mobil | 93 | 3230 | 0 | 7 | 24.9 kB | 18.5 kB | 135.5 kB (2) | 379.7 kB | LCP 3230 ms ≥ 2500 ms |
| lebensfreude | projekte | desktop | 100 | 723 | 0 | 0 | 24.9 kB | 18.5 kB | 135.5 kB (2) | 436.0 kB | ok |
| lebensfreude | beitrag | mobil | 96 | 2851 | 0 | 0 | 24.9 kB | 15.9 kB | 135.5 kB (2) | 310.4 kB | LCP 2851 ms ≥ 2500 ms |
| lebensfreude | beitrag | desktop | 100 | 568 | 0 | 0 | 24.9 kB | 15.9 kB | 135.5 kB (2) | 300.6 kB | ok |
| lebensfreude | kontakt | mobil | 100 | 1203 | 0 | 0 | 25.9 kB | 18.0 kB | 135.5 kB (2) | 210.1 kB | ok |
| lebensfreude | kontakt | desktop | 100 | 291 | 0 | 0 | 25.9 kB | 18.0 kB | 135.5 kB (2) | 210.1 kB | ok |
| klarheit | start | mobil | 91 | 3453 | 0 | 0 | 24.3 kB | 18.5 kB | 31.8 kB (1) | 426.5 kB | LCP 3453 ms ≥ 2500 ms |
| klarheit | start | desktop | 99 | 823 | 0.001 | 0 | 24.3 kB | 18.5 kB | 31.8 kB (1) | 572.0 kB | ok |
| klarheit | projekte | mobil | 88 | 3907 | 0 | 0 | 22.4 kB | 15.9 kB | 31.8 kB (1) | 530.2 kB | Performance 88 < 90; LCP 3907 ms ≥ 2500 ms |
| klarheit | projekte | desktop | 98 | 1045 | 0.001 | 0 | 22.4 kB | 15.9 kB | 31.8 kB (1) | 820.2 kB | ok |
| klarheit | beitrag | mobil | 96 | 2700 | 0 | 0 | 22.4 kB | 15.9 kB | 31.8 kB (1) | 285.0 kB | LCP 2700 ms ≥ 2500 ms |
| klarheit | beitrag | desktop | 100 | 566 | 0 | 0 | 22.4 kB | 15.9 kB | 31.8 kB (1) | 281.0 kB | ok |
| klarheit | kontakt | mobil | 100 | 1202 | 0 | 0 | 23.5 kB | 18.0 kB | 31.8 kB (1) | 103.1 kB | ok |
| klarheit | kontakt | desktop | 100 | 294 | 0 | 0 | 23.5 kB | 18.0 kB | 31.8 kB (1) | 103.1 kB | ok |
| tradition | start | mobil | 99 | 2178 | 0 | 0 | 24.9 kB | 22.6 kB | 75.4 kB (2) | 185.9 kB | ok |
| tradition | start | desktop | 100 | 482 | 0 | 0 | 24.9 kB | 22.6 kB | 75.4 kB (2) | 176.9 kB | ok |
| tradition | projekte | mobil | 99 | 1952 | 0 | 0 | 24.9 kB | 18.5 kB | 35.4 kB (1) | 130.8 kB | ok |
| tradition | projekte | desktop | 100 | 293 | 0 | 0 | 24.9 kB | 18.5 kB | 35.4 kB (1) | 141.1 kB | ok |
| tradition | beitrag | mobil | 100 | 1801 | 0 | 0 | 24.9 kB | 15.9 kB | 35.4 kB (1) | 116.2 kB | ok |
| tradition | beitrag | desktop | 100 | 421 | 0 | 0 | 24.9 kB | 15.9 kB | 35.4 kB (1) | 122.4 kB | ok |
| tradition | kontakt | mobil | 100 | 1200 | 0 | 0 | 25.9 kB | 20.6 kB | 35.4 kB (1) | 115.9 kB | ok |
| tradition | kontakt | desktop | 100 | 461 | 0 | 0 | 25.9 kB | 20.6 kB | 35.4 kB (1) | 119.8 kB | ok |
