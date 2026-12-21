# Framework Benchmarks

An open, community-driven benchmark project comparing web frameworks, runtimes, and programming languages under identical workloads and resource constraints.

[Explore the interactive benchmark tables](https://rastusik.github.io/framework-benchmarks/).

[![Benchmarks](https://github.com/Rastusik/framework-benchmarks/actions/workflows/multicpu.yml/badge.svg)](https://github.com/Rastusik/framework-benchmarks/actions/workflows/multicpu.yml)

## Results

<!-- BENCHMARK_RESULTS_START -->

Latest complete benchmark: [GitHub Actions #50719302124](https://github.com/Rastusik/framework-benchmarks/actions/runs/50719302124).

All paired values are **1 vCPU / 2 vCPU**. Ranked by 1 vCPU throughput.

### Full ORM (entities / models)

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Laravel Rust | 2496.3 / 3967.2 | 20.90 / 14.19 | 23.40 / 17.59 | 0.401 / 0.480 | 35.0 / 77.3 | 1.63 / 1.69 | 7.3 / 10.0 | 47.1 / 65.5 |
| Laravel Go | 1851.4 / 2962.1 | 34.00 / 22.44 | 41.20 / 28.04 | 0.540 / 0.630 | 37.9 / 65.3 | 1.97 / 2.23 | 5.9 / 8.2 | 56.3 / 71.1 |
| Symfony + Swoole (objects) | 1202.5 / 2260.1 | 65.82 / 43.25 | 122.27 / 52.40 | 0.819 / 0.821 | 57.3 / 58.2 | 1.78 / 1.98 | 4.0 / 7.1 | 27.6 / 38.6 |
| Symfony + swoole-bundle (no coroutines, entities) | 1172.8 / 2064.1 | 62.51 / 38.42 | 79.58 / 65.39 | 0.812 / 0.826 | 72.9 / 72.1 | 2.24 / 1.89 | 4.0 / 6.2 | 26.2 / 38.4 |
| Symfony + swoole-bundle (coroutines, entities) | 1100.7 / 2229.8 | 44.37 / 29.54 | 45.20 / 33.52 | 0.909 / 0.895 | 78.6 / 90.9 | 2.14 / 1.84 | 3.9 / 6.2 | 27.6 / 36.6 |
| Symfony + FrankenPHP (objects) | 1031.1 / 1778.3 | 45.68 / 25.96 | 49.36 / 29.46 | 0.967 / 1.100 | 94.4 / 84.2 | 2.00 / 2.64 | 3.2 / 5.6 | 20.0 / 33.1 |
| Webman + Swoole | 890.4 / 1198.5 | 65.63 / 66.02 | 74.91 / 78.37 | 1.124 / 1.667 | 89.2 / 94.8 | 3.07 / 3.82 | 2.5 / 4.1 | 21.3 / 29.3 |
| Webman + Fiber | 820.7 / 1344.0 | 89.25 / 53.33 | 98.40 / 72.48 | 1.218 / 1.474 | 79.4 / 86.7 | 2.43 / 3.92 | 2.7 / 4.4 | 20.6 / 28.4 |
| Webman + Swow | 812.0 / 1165.4 | 76.13 / 57.87 | 90.02 / 71.71 | 1.232 / 1.716 | 84.6 / 91.5 | 3.60 / 4.11 | 2.4 / 3.9 | 20.0 / 27.1 |
| [FastLara](https://github.com/FastLara/laravel) | 654.3 / 1113.0 | 68.13 / 41.90 | 74.85 / 45.62 | 1.512 / 1.731 | 109.0 / 103.4 | 2.40 / 3.35 | 2.2 / 4.0 | 24.3 / 30.3 |
| Symfony PHP (objects) | 525.5 / 957.0 | 84.38 / 46.51 | 89.18 / 52.24 | 1.897 / 2.029 | 89.9 / 105.4 | 3.46 / 3.79 | 1.8 / 3.0 | 14.3 / 19.6 |
| Hypervel + Swoole | 513.0 / 1023.9 | 150.46 / 54.26 | 158.02 / 59.95 | 1.949 / 1.951 | 93.3 / 93.9 | 2.89 / 3.21 | 1.9 / 3.1 | 17.4 / 25.5 |
| Yii3 + FrankenPHP | 437.4 / 765.2 | 101.22 / 58.26 | 106.66 / 62.64 | 2.275 / 2.573 | 63.4 / 64.7 | 3.23 / 4.60 | 1.8 / 3.0 | 12.1 / 18.1 |
| FastLara (classic) | 263.4 / 425.8 | 163.01 / 109.98 | 170.05 / 124.58 | 3.757 / 4.585 | 77.4 / 81.4 | 4.65 / 6.22 | 1.0 / 1.8 | 10.8 / 16.2 |
| Tempest + FrankenPHP | 258.3 / 442.5 | 163.39 / 96.86 | 168.77 / 103.33 | 3.853 / 4.339 | 80.9 / 93.9 | 4.81 / 5.34 | 1.1 / 1.7 | 8.7 / 12.1 |
| Laravel PHP | 208.9 / 347.1 | 205.25 / 128.42 | 213.44 / 137.15 | 4.783 / 5.713 | 147.1 / 157.1 | 7.17 / 6.73 | 0.9 / 1.4 | 10.6 / 10.9 |
| Laravel PHP (classic) | 157.4 / 233.9 | 270.46 / 193.34 | 278.91 / 207.17 | 6.338 / 8.457 | 72.3 / 79.6 | 7.75 / 8.71 | 0.7 / 1.1 | 7.9 / 10.5 |

### ORM (projections)

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Symfony + Swoole | 1976.6 / 3421.8 | 38.90 / 21.56 | 56.08 / 38.10 | 0.489 / 0.500 | 57.1 / 58.0 | 1.67 / 1.60 | 7.1 / 10.0 | 45.3 / 68.0 |
| Symfony + swoole-bundle (no coroutines) | 1860.1 / 3300.6 | 32.88 / 25.82 | 60.05 / 44.98 | 0.520 / 0.522 | 70.4 / 70.7 | 1.33 / 1.52 | 6.4 / 9.7 | 40.3 / 66.4 |
| Symfony + swoole-bundle (coroutines) | 1740.1 / 3521.5 | 28.07 / 14.52 | 28.68 / 16.04 | 0.575 / 0.566 | 74.9 / 85.3 | 1.58 / 1.54 | 5.9 / 10.3 | 43.9 / 73.7 |
| Symfony + TrueAsync (Spawn) | 1678.1 / 1810.7 | 30.46 / 29.05 | 31.85 / 31.37 | 0.596 / 0.552 | 58.1 / 58.0 | 1.71 / 2.03 | 6.1 / 5.2 | 42.3 / 37.8 |
| Symfony + FrankenPHP | 1553.3 / 2694.9 | 31.83 / 17.06 | 40.24 / 21.06 | 0.640 / 0.693 | 96.9 / 86.9 | 2.26 / 2.14 | 5.1 / 7.9 | 37.4 / 52.9 |
| Symfony PHP | 575.2 / 1047.8 | 77.79 / 41.65 | 82.53 / 46.70 | 1.733 / 1.842 | 95.4 / 90.7 | 3.98 / 4.09 | 1.8 / 3.3 | 19.0 / 22.7 |

### Raw SQL / Query Builder

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Webman + Fiber ⚠ | 3104.8 / 4744.0 | 23.90 / 15.03 | 31.96 / 18.28 | 0.320 / 0.366 | 64.7 / 68.6 | 1.60 / 1.55 | 9.0 / 12.5 | 56.1 / 82.7 |
| Webman + Swoole ⚠ | 3088.1 / 5034.8 | 22.60 / 15.72 | 27.40 / 28.38 | 0.324 / 0.358 | 99.2 / 114.9 | 1.49 / 1.38 | 7.7 / 11.9 | 55.4 / 91.4 |
| Webman + Swow ⚠ | 3051.8 / 4969.9 | 22.74 / 15.86 | 27.64 / 26.57 | 0.328 / 0.370 | 92.1 / 107.7 | 1.72 / 1.44 | 7.2 / 11.4 | 51.7 / 88.1 |
| Symfony + Swoole (DBAL) | 2483.2 / 4013.7 | 27.18 / 16.57 | 50.38 / 27.29 | 0.374 / 0.383 | 51.3 / 51.4 | 1.08 / 1.37 | 8.5 / 11.9 | 51.5 / 77.3 |
| Symfony + swoole-bundle (no coroutines, DBAL) | 2311.2 / 3777.0 | 37.87 / 22.57 | 69.47 / 39.89 | 0.404 / 0.415 | 63.9 / 63.7 | 1.17 / 1.37 | 7.8 / 11.4 | 48.1 / 74.8 |
| Symfony + swoole-bundle (coroutines, DBAL) ⚠ | 2285.1 / 4506.8 | 21.42 / 13.79 | 22.01 / 17.13 | 0.438 / 0.439 | 67.2 / 77.1 | 1.21 / 1.45 | 7.9 / 12.6 | 56.5 / 94.9 |
| Symfony + TrueAsync (Spawn, DBAL) | 2234.8 / 2433.7 | 22.97 / 22.04 | 24.18 / 23.96 | 0.447 / 0.411 | 51.6 / 52.3 | 1.59 / 2.08 | 7.8 / 7.1 | 52.6 / 48.5 |
| Laravel Go (Query Builder) | 1938.2 / 3144.9 | 32.38 / 21.11 | 39.22 / 26.30 | 0.516 / 0.569 | 38.1 / 57.5 | 1.60 / 1.84 | 6.4 / 8.2 | 57.0 / 73.1 |
| Symfony + FrankenPHP (DBAL) | 1761.5 / 3249.2 | 32.63 / 14.46 | 36.78 / 18.23 | 0.467 / 0.551 | 90.4 / 78.3 | 1.25 / 1.58 | 4.6 / 9.5 | 41.6 / 66.0 |
| Symfony PHP (DBAL) | 998.9 / 1749.2 | 46.10 / 25.27 | 49.97 / 29.91 | 0.986 / 1.050 | 92.2 / 83.4 | 1.66 / 2.48 | 3.3 / 5.6 | 24.2 / 37.8 |
| FastLara (projection) | 849.8 / 1493.9 | 53.04 / 29.26 | 57.07 / 34.90 | 1.162 / 1.227 | 102.0 / 100.3 | 1.98 / 2.67 | 3.0 / 4.8 | 26.4 / 39.7 |
| Laravel PHP (projection) | 726.4 / 1292.5 | 61.42 / 33.81 | 65.89 / 39.34 | 1.362 / 1.439 | 160.5 / 149.9 | 2.89 / 2.30 | 2.8 / 3.9 | 27.6 / 35.0 |
| Tempest + FrankenPHP | 453.8 / 760.6 | 98.72 / 55.54 | 132.16 / 66.08 | 2.191 / 2.420 | 78.2 / 90.9 | 3.98 / 3.48 | 2.3 / 2.5 | 15.0 / 15.8 |

Every database reply held 250 µs, as a network round trip between servers in one data center or availability zone.

### Full ORM (entities / models), 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Laravel Rust | 1655.3 / 1959.1 | 31.64 / 28.97 | 36.08 / 42.45 | 0.604 / 0.948 | 34.7 / 65.0 | 2.75 / 2.79 | 9.7 / 10.8 | 54.8 / 67.7 |
| Laravel Go | 1231.0 / 1367.2 | 52.91 / 48.53 | 65.33 / 60.75 | 0.805 / 1.312 | 36.9 / 46.3 | 4.23 / 4.51 | 7.4 / 7.5 | 57.3 / 63.4 |
| Symfony + swoole-bundle (coroutines, entities) | 886.5 / 1263.7 | 55.06 / 39.41 | 56.82 / 43.60 | 1.128 / 1.137 | 78.1 / 86.4 | 3.07 / 3.10 | 4.3 / 6.5 | 30.2 / 43.8 |
| Symfony + Swoole (objects) | 854.6 / 988.0 | 96.10 / 80.54 | 118.82 / 153.79 | 1.041 / 1.264 | 58.3 / 58.5 | 3.02 / 3.15 | 4.0 / 4.4 | 24.7 / 26.2 |
| Symfony + swoole-bundle (no coroutines, entities) | 851.0 / 986.2 | 79.71 / 59.38 | 147.78 / 102.37 | 1.045 / 1.033 | 72.8 / 72.5 | 3.27 / 3.14 | 3.4 / 5.0 | 24.2 / 25.3 |
| Symfony + FrankenPHP (objects) | 799.7 / 962.6 | 56.37 / 44.88 | 60.82 / 48.66 | 1.238 / 1.932 | 77.5 / 72.8 | 3.40 / 3.56 | 4.1 / 4.9 | 27.2 / 33.8 |
| Webman + Swoole | 626.6 / 813.4 | 103.07 / 81.57 | 111.97 / 93.54 | 1.597 / 2.456 | 90.8 / 94.4 | 4.92 / 4.97 | 3.0 / 4.3 | 25.0 / 34.1 |
| Webman + Fiber | 623.9 / 789.6 | 116.00 / 91.42 | 128.67 / 99.74 | 1.589 / 2.386 | 79.3 / 83.3 | 4.77 / 4.77 | 3.1 / 4.2 | 23.4 / 31.5 |
| Webman + Swow | 594.3 / 728.7 | 140.74 / 92.32 | 192.70 / 116.13 | 1.683 / 2.739 | 86.5 / 92.2 | 5.05 / 5.07 | 2.9 / 4.0 | 24.3 / 31.7 |
| [FastLara](https://github.com/FastLara/laravel) | 512.0 / 622.0 | 85.28 / 69.15 | 93.15 / 75.17 | 1.834 / 2.653 | 93.8 / 107.6 | 5.65 / 5.67 | 2.9 / 3.3 | 25.9 / 31.9 |
| Symfony PHP (objects) | 437.2 / 529.0 | 99.10 / 81.63 | 106.14 / 85.98 | 2.271 / 3.586 | 88.1 / 88.8 | 5.51 / 6.39 | 2.3 / 3.1 | 17.1 / 21.6 |
| Hypervel + Swoole | 350.3 / 402.6 | 130.72 / 159.04 | 135.36 / 168.51 | 2.835 / 4.928 | 93.8 / 94.1 | 6.63 / 6.63 | 2.2 / 2.5 | 19.4 / 23.6 |
| Yii3 + FrankenPHP | 307.9 / 391.5 | 142.78 / 109.47 | 150.59 / 114.02 | 3.186 / 4.903 | 60.3 / 66.9 | 6.40 / 6.89 | 2.2 / 2.9 | 13.3 / 16.1 |
| FastLara (classic) | 188.6 / 247.6 | 230.72 / 169.66 | 241.98 / 176.06 | 4.907 / 7.485 | 71.7 / 79.4 | 10.42 / 10.14 | 1.3 / 1.6 | 13.3 / 17.2 |
| Tempest + FrankenPHP | 168.0 / 178.4 | 250.69 / 232.00 | 264.58 / 238.91 | 5.690 / 9.730 | 81.8 / 84.8 | 9.00 / 9.26 | 1.3 / 1.4 | 9.0 / 8.8 |
| Laravel PHP | 134.0 / 154.3 | 317.82 / 273.28 | 332.42 / 280.70 | 7.435 / 12.836 | 146.8 / 151.7 | 11.52 / 11.67 | 1.0 / 1.1 | 8.9 / 9.8 |
| Laravel PHP (classic) | 100.3 / 118.3 | 423.55 / 352.90 | 448.13 / 362.62 | 9.827 / 16.627 | 72.9 / 74.7 | 16.12 / 16.70 | 0.8 / 0.9 | 8.4 / 9.7 |

### ORM (projections), 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Symfony + swoole-bundle (coroutines) | 1483.0 / 1826.6 | 32.94 / 53.42 | 34.10 / 97.12 | 0.674 / 0.834 | 73.2 / 84.4 | 2.66 / 2.94 | 7.4 / 10.0 | 49.2 / 70.1 |
| Symfony + TrueAsync (Spawn) | 1386.6 / 1405.1 | 36.72 / 36.18 | 38.93 / 38.35 | 0.719 / 0.710 | 58.2 / 59.8 | 3.19 / 3.15 | 7.4 / 7.0 | 46.4 / 46.1 |
| Symfony + Swoole | 1253.8 / 1630.9 | 62.77 / 45.58 | 116.00 / 78.56 | 0.606 / 0.668 | 56.7 / 57.9 | 2.61 / 2.85 | 6.3 / 7.1 | 39.8 / 45.4 |
| Symfony + FrankenPHP | 1253.0 / 1488.3 | 36.88 / 30.47 | 40.82 / 36.14 | 0.777 / 1.082 | 78.4 / 72.4 | 3.17 / 3.13 | 6.6 / 7.8 | 41.3 / 51.5 |
| Symfony + swoole-bundle (no coroutines) | 1227.6 / 1344.5 | 61.01 / 67.94 | 101.66 / 129.70 | 0.629 / 0.701 | 71.9 / 71.9 | 2.89 / 2.61 | 5.8 / 7.2 | 38.7 / 44.5 |
| Symfony PHP | 483.9 / 668.9 | 90.34 / 66.08 | 96.67 / 70.18 | 2.055 / 2.799 | 86.6 / 81.8 | 5.23 / 5.42 | 2.7 / 3.4 | 18.9 / 25.0 |

### Raw SQL / Query Builder, 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Symfony + swoole-bundle (coroutines, DBAL) | 1880.5 / 1825.2 | 28.50 / 67.23 | 46.13 / 106.59 | 0.528 / 0.618 | 68.4 / 75.0 | 2.45 / 2.54 | 10.7 / 10.0 | 67.3 / 69.9 |
| Webman + Swoole | 1857.3 / 1786.4 | 41.04 / 69.60 | 69.28 / 108.51 | 0.523 / 0.806 | 81.6 / 95.8 | 2.59 / 2.73 | 10.4 / 9.7 | 67.0 / 69.1 |
| Webman + Swow | 1818.1 / 1841.5 | 37.87 / 63.06 | 55.82 / 104.74 | 0.546 / 0.838 | 82.6 / 89.9 | 2.52 / 2.66 | 10.1 / 9.7 | 64.1 / 68.8 |
| Symfony + TrueAsync (Spawn, DBAL) | 1734.3 / 1758.8 | 29.42 / 28.97 | 32.82 / 31.85 | 0.562 / 0.556 | 54.0 / 52.4 | 2.77 / 2.89 | 9.5 / 9.2 | 59.9 / 59.1 |
| Webman + Fiber | 1570.0 / 1771.3 | 40.46 / 40.11 | 54.29 / 44.14 | 0.527 / 0.715 | 55.2 / 59.2 | 2.66 / 2.56 | 8.4 / 9.3 | 51.5 / 61.3 |
| Symfony + FrankenPHP (DBAL) | 1459.0 / 1607.7 | 32.38 / 28.81 | 35.95 / 33.68 | 0.643 / 0.882 | 68.9 / 66.2 | 2.77 / 2.96 | 8.1 / 8.3 | 49.6 / 55.5 |
| Symfony + Swoole (DBAL) | 1340.8 / 1456.4 | 64.88 / 50.54 | 119.71 / 96.93 | 0.481 / 0.517 | 51.6 / 51.7 | 2.37 / 2.44 | 5.3 / 7.6 | 34.8 / 48.5 |
| Symfony + swoole-bundle (no coroutines, DBAL) | 1332.0 / 1435.5 | 48.11 / 49.23 | 84.06 / 94.37 | 0.494 / 0.546 | 64.2 / 64.6 | 2.44 / 2.53 | 6.2 / 7.6 | 41.7 / 47.3 |
| Laravel Go (Query Builder) | 1287.5 / 1389.4 | 50.67 / 47.70 | 62.13 / 59.79 | 0.769 / 1.286 | 36.5 / 62.6 | 4.23 / 4.48 | 7.7 / 7.7 | 58.0 / 63.2 |
| Symfony PHP (DBAL) | 762.4 / 950.1 | 57.65 / 45.87 | 62.54 / 51.25 | 1.235 / 1.746 | 79.0 / 75.1 | 4.30 / 4.03 | 4.2 / 4.9 | 28.2 / 35.5 |
| FastLara (projection) | 634.5 / 739.2 | 69.86 / 60.05 | 76.38 / 66.66 | 1.427 / 2.028 | 89.5 / 99.4 | 5.08 / 5.19 | 3.7 / 4.1 | 33.1 / 39.3 |
| Laravel PHP (projection) | 550.7 / 660.0 | 80.03 / 65.57 | 88.03 / 72.42 | 1.681 / 2.440 | 142.2 / 150.2 | 5.52 / 5.25 | 3.1 / 3.5 | 28.9 / 34.9 |
| Tempest + FrankenPHP | 298.2 / 314.4 | 143.68 / 134.98 | 149.70 / 140.86 | 3.018 / 4.888 | 75.8 / 90.1 | 6.17 / 6.11 | 1.7 / 1.9 | 13.0 / 13.7 |

⚠ Generator or database reached 85% average CPU in at least one capacity trial; scaling may be limited.

Median of three 60-second measurements per CPU profile.

<!-- BENCHMARK_RESULTS_END -->

## Methodology

| Resource | Allocation |
| --- | --- |
| Application | 1 or 2 vCPU / 4 GiB |
| Database | 2 vCPU / 4 GiB |
| Load generator | 1 vCPU (zrk 3.0.5), shared with the database |

- Identical datasets and API contracts.
- Every request runs several statements, and one request in ten writes. The mix is 50% latest feed page, 20% next page, 10% previous page, 10% chirp detail and 10% likes:
  - `GET /api/v1/chirps`: the count, the page of 50 chirps and that page's authors (3 SELECTs).
  - `GET /api/v1/chirps/{id}`: the chirp, its author and how many chirps the author has (3 SELECTs).
  - `POST /api/v1/chirps/{id}/likes`: one more like, counted in the database (1 UPDATE), then the chirp as above (3 SELECTs). The reads that follow return it.
- The contract check reads MySQL's statement counters around each endpoint, so a runner that joins, caches or skips a statement fails, and it checks that a like given by one request is read by the next.
- MySQL commits without waiting for the disk (`innodb_flush_log_at_trx_commit=2`, `sync_binlog=0`), so the likes measure the runners and not the host's storage.
- 15-second warmup, 60-second measurements, three repetitions on parallel runners.
- Closed-loop throughput with 40 concurrent clients and no RPS cap; fixed-rate latency at 50 RPS.
- Median RPS, p95/p99 latency, CPU per request and peak memory.

Symfony + TrueAsync uses Symfony 8.2, Spawn 0.2.3 and TrueAsync 1.1.0 (PHP 8.6 development build), with one native server worker, function JIT and Spawn’s PDO pool. Both ORM scalar projections and DBAL reuse the existing Symfony application.

Symfony + swoole-bundle uses the same application on [swoole-bundle](https://github.com/symfony-swoole/swoole-bundle) 0.38.0 with coroutines enabled, on PHP 8.6 (Debian): one OpenSwoole 26.11.1 worker per application CPU in reactor mode, each serving up to 50 requests at once from up to 50 pooled Doctrine connections that it keeps between requests. Its resetter bundle checks a connection at most once in 20 seconds rather than with a ping before every request.

Symfony + swoole-bundle (no coroutines) is the same image built with coroutines off: four blocking workers, like Symfony + Swoole, each with one Doctrine connection. The two swoole-bundle runners differ only in coroutines.

Laravel + Octane (Swoole) runs the Laravel application on Octane's Swoole server (Swoole 6.2.6, PHP 8.5): four blocking workers, one request each, tracing JIT.

Laravel + Nitromethane runs the same application on [Nitromethane](https://github.com/symfony-swoole/laravel-nitromethane) (its master branch) with coroutines: one OpenSwoole 26.11.1 worker per application CPU, each serving up to 50 requests at once from up to 50 pooled connections, PHP 8.5 on Debian, tracing JIT.

## Multi-CPU profile

The [multi-CPU workflow](.github/workflows/multicpu.yml) compares 1 and 2 application vCPUs on the same free four-vCPU runner, keeping MySQL pinned to CPUs 2 and 3 and zrk 3.0.5 to CPU 3. MySQL has two CPUs because every request runs several statements: on one, the database and not the runner would set the pace of the fastest runners. zrk needs about a tenth of a CPU and shares the second one. Both profiles use the same 40 concurrent connections and 50 RPS fixed-rate latency test. Full response contract validation runs before each measurement; during load zrk checks status, gzip and content type. Vary is checked in the full contract because zrk’s Lua API collapses repeated header fields. Generator and database utilization are reported, and trials with either reaching 85% of what it may use are flagged as potentially limited. Three repetitions run in parallel, each comparing all selected variants sequentially on the same runner: first the complete 1-vCPU pass, then the complete 2-vCPU pass. In both passes zrk stays on one CPU with one load thread; the unused CPU in the single-core pass remains outside the application, database and generator allocations. The combined report has separate ORM and Raw SQL tables, with every value shown as `1 vCPU / 2 vCPU`. Previous single-core k6 results are available in the [historical benchmark run](https://github.com/ihxnnxs/framework-benchmarks/actions/runs/48231214173).

## Database latency

On one host, an application reaches its MySQL in a few microseconds, so a query costs only the CPU it takes. In
production the database is another server: in one data center, or one availability zone of a cloud, a round trip is
about 100–500 µs. A runtime that blocks a worker on every query loses that time on each request; one that serves
other requests while a query is in flight, with coroutines or an event loop, does not.

[`compose.latency.yaml`](compose.latency.yaml) puts [`delayproxy`](delayproxy/delayproxy.c) in front of every
database. It holds each reply for `DELAY_US` microseconds (250 by default), and no application's settings change:

```bash
python3 k6/run-multicpu.py --variants all --db-latency-us 250
DELAY_US=250 docker compose -f compose.yaml -f compose.latency.yaml up -d symfony
```

Both workflows measure every runner twice, each on runners of its own: as it is, and with a 250 µs round trip
(their `db_latency_us` input; 0 skips it). Each summary, and the published results, then have a second set of
table with the latency. GitHub's runners differ in CPU, so the two halves of a shard can land on different machines:
compare rankings within a table, or dispatch the multi-CPU workflow with `same_runner`, which measures both latencies
back to back on each runner (`--db-latency-us 0,250`) and takes twice as long. The proxy shares the database's CPU and logs every ten seconds how late its replies went out. It sleeps on a timer until a reply is due;
on a virtual machine whose timers wake up late, `SPIN=1` makes it busy-poll instead, which uses a CPU.

## Rules

- Production-grade implementations must use normal HTTP routing, request handling and JSON serialization.
- Each request must query the database. Hardcoded responses and caching query results or HTTP responses are prohibited.
- Every implementation must pass response validation, including JSON, gzip, all 200 seeded records and live database updates.
- **Full ORM:** the ORM hydrates its entities or models (Doctrine entities, Eloquent models, ...) and the response is made from them. **ORM (projections):** the ORM's query API, read as scalar projections or arrays without hydrating objects. **Raw SQL / Query Builder:** direct SQL, DBAL and query builders. Results are ranked separately.
- Prepared statements, connection pools, JIT, eager loading and production-safe framework optimizations are allowed.
- Within each repetition, all implementations run sequentially on the same runner.
- Failed requests, checks or dropped iterations invalidate a trial.

## Contributing

All languages, frameworks and runtimes are welcome. Submit a [pull request](https://github.com/ihxnnxs/framework-benchmarks/pulls) with your implementation, Docker configuration and an entry in [`benchmarks.json`](benchmarks.json) declaring `orm` or `raw`. GitHub Actions automatically validates and benchmarks new or changed implementations.

## Run locally

```bash
python3 k6/run-multicpu.py --variants all
```

Requirements: Linux, Docker, cgroup v2, four available CPU cores and zrk 3.0.5.

Based on [Laravel's original benchmark](https://github.com/laravel/laravel-framework-benchmarking-2026). [Historical results](https://github.com/ihxnnxs/framework-benchmarks/blob/9207832/README.md#reproduce-the-http-benchmarks).
