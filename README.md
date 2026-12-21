# Framework Benchmarks

An open, community-driven benchmark project comparing web frameworks, runtimes, and programming languages under identical workloads and resource constraints.

[Explore the interactive benchmark tables](https://rastusik.github.io/framework-benchmarks/).

[![Benchmarks](https://github.com/Rastusik/framework-benchmarks/actions/workflows/multicpu.yml/badge.svg)](https://github.com/Rastusik/framework-benchmarks/actions/workflows/multicpu.yml)

## Results

<!-- BENCHMARK_RESULTS_START -->

Latest complete benchmark: [GitHub Actions #50835959123](https://github.com/Rastusik/framework-benchmarks/actions/runs/50835959123).

All paired values are **1 vCPU / 2 vCPU**. Ranked by 1 vCPU throughput.

### Full ORM (entities / models)

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Laravel Rust | 1670.0 / 2195.9 | 30.65 / 25.19 | 34.54 / 30.28 | 0.599 / 0.898 | 35.0 / 73.3 | 1.55 / 1.99 | 7.3 / 11.7 | 58.3 / 80.6 |
| Laravel Go | 1328.0 / 1666.4 | 47.34 / 37.55 | 57.17 / 45.52 | 0.753 / 1.172 | 37.5 / 56.8 | 2.47 / 2.59 | 6.0 / 8.8 | 69.2 / 89.9 |
| Symfony + Swoole (objects) | 933.4 / 1236.5 | 79.39 / 61.07 | 103.52 / 115.17 | 1.042 / 1.427 | 58.1 / 58.3 | 2.06 / 2.37 | 4.4 / 6.6 | 36.5 / 48.4 |
| Symfony + swoole-bundle (no coroutines, entities) | 928.7 / 1241.7 | 61.97 / 64.02 | 108.90 / 118.18 | 1.040 / 1.478 | 72.8 / 72.6 | 2.15 / 2.28 | 4.4 / 6.8 | 37.2 / 49.1 |
| Symfony + swoole-bundle (coroutines, entities) | 877.7 / 1228.5 | 55.54 / 46.35 | 57.90 / 52.75 | 1.140 / 1.625 | 78.7 / 87.8 | 2.13 / 2.23 | 4.3 / 7.0 | 34.9 / 49.9 |
| Symfony + FrankenPHP (objects) | 816.6 / 1007.1 | 56.72 / 43.25 | 61.23 / 45.62 | 1.221 / 1.968 | 84.6 / 85.9 | 2.41 / 2.98 | 3.7 / 5.6 | 31.8 / 40.7 |
| Webman + Fiber | 609.7 / 820.8 | 120.10 / 87.39 | 133.31 / 98.78 | 1.641 / 2.425 | 79.3 / 84.5 | 3.19 / 3.28 | 2.9 / 4.6 | 27.1 / 36.6 |
| Webman + Swow | 586.6 / 754.2 | 123.17 / 81.12 | 138.94 / 95.52 | 1.706 / 2.649 | 86.3 / 100.9 | 3.29 / 3.69 | 2.7 / 4.2 | 27.6 / 34.6 |
| Webman + Swoole | 583.4 / 789.7 | 133.82 / 77.98 | 150.98 / 92.19 | 1.715 / 2.530 | 89.0 / 93.7 | 3.37 / 3.53 | 2.7 / 4.4 | 27.4 / 36.9 |
| [FastLara](https://github.com/FastLara/laravel) | 535.6 / 708.1 | 82.66 / 60.46 | 89.70 / 63.15 | 1.854 / 2.774 | 113.6 / 105.1 | 3.27 / 3.49 | 2.7 / 4.1 | 35.9 / 45.4 |
| Symfony PHP (objects) | 434.2 / 554.8 | 101.60 / 76.90 | 109.66 / 80.16 | 2.300 / 3.580 | 92.3 / 88.4 | 3.88 / 4.77 | 2.1 / 3.2 | 20.2 / 25.4 |
| Hypervel + Swoole | 348.7 / 411.3 | 222.66 / 176.58 | 234.94 / 186.43 | 2.869 / 4.859 | 93.7 / 94.1 | 4.31 / 4.61 | 2.1 / 2.5 | 23.1 / 27.1 |
| Yii3 + FrankenPHP | 313.8 / 389.3 | 138.69 / 109.79 | 146.50 / 114.08 | 3.183 / 5.112 | 63.6 / 66.0 | 5.18 / 5.43 | 2.1 / 3.1 | 15.3 / 18.7 |
| FastLara (classic) | 194.0 / 256.6 | 226.24 / 165.06 | 240.45 / 170.56 | 5.136 / 7.736 | 76.7 / 80.1 | 7.82 / 8.02 | 1.3 / 1.7 | 17.8 / 22.1 |
| Tempest + FrankenPHP | 179.2 / 186.1 | 233.02 / 223.04 | 247.87 / 228.29 | 5.571 / 10.390 | 82.1 / 86.2 | 7.23 / 7.69 | 1.1 / 1.4 | 9.8 / 10.3 |
| Laravel + Nitromethane (coroutines) | 158.1 / 155.2 | 312.45 / 321.92 | 326.02 / 335.23 | 6.332 / 6.527 | 133.7 / 155.1 | 8.46 / 8.56 | 1.1 / 1.1 | 13.2 / 12.9 |
| Laravel PHP | 136.3 / 154.4 | 312.19 / 274.56 | 327.81 / 282.50 | 7.334 / 12.934 | 146.9 / 151.0 | 9.55 / 10.76 | 0.9 / 1.1 | 11.0 / 11.4 |
| Laravel PHP (classic) | 105.6 / 120.1 | 400.00 / 352.90 | 416.64 / 363.39 | 9.465 / 16.623 | 71.6 / 74.5 | 12.82 / 13.76 | 0.7 / 0.9 | 10.5 / 11.2 |
| Laravel + Octane (Swoole) | 104.1 / 105.4 | 392.06 / 391.55 | 466.82 / 403.58 | 9.175 / 9.269 | 179.1 / 179.8 | 12.08 / 11.88 | 0.8 / 0.8 | 8.0 / 8.0 |

### ORM (projections)

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Symfony + Swoole | 1633.1 / 2405.1 | 53.58 / 48.27 | 99.49 / 59.18 | 0.599 / 0.742 | 57.6 / 58.3 | 1.52 / 1.59 | 7.5 / 12.0 | 60.0 / 95.7 |
| Symfony + swoole-bundle (no coroutines) | 1557.9 / 2113.8 | 40.56 / 41.42 | 75.74 / 61.58 | 0.628 / 0.769 | 71.3 / 71.5 | 1.80 / 1.69 | 7.4 / 11.1 | 58.0 / 84.2 |
| Symfony + swoole-bundle (coroutines) | 1452.1 / 2339.9 | 33.49 / 23.88 | 34.93 / 26.38 | 0.689 / 0.851 | 74.6 / 84.5 | 2.15 / 1.64 | 7.1 / 11.6 | 53.9 / 92.4 |
| Symfony + TrueAsync (Spawn) | 1412.8 / 1411.3 | 35.98 / 36.08 | 37.58 / 37.58 | 0.708 / 0.709 | 58.6 / 58.0 | 1.76 / 1.82 | 6.4 / 6.5 | 54.7 / 55.7 |
| Symfony + FrankenPHP | 1368.1 / 1799.3 | 36.11 / 24.90 | 39.63 / 27.02 | 0.729 / 1.086 | 96.3 / 85.6 | 1.74 / 1.99 | 5.9 / 9.2 | 50.5 / 70.0 |
| Symfony PHP | 494.6 / 690.3 | 88.99 / 62.26 | 94.43 / 64.78 | 2.019 / 2.872 | 87.6 / 83.4 | 3.54 / 3.94 | 2.3 / 3.8 | 22.0 / 30.5 |

### Raw SQL / Query Builder

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Webman + Fiber | 2071.6 / 2708.3 | 35.50 / 26.02 | 39.89 / 29.80 | 0.482 / 0.688 | 61.3 / 72.9 | 1.50 / 1.50 | 9.2 / 13.8 | 78.2 / 109.4 |
| Symfony + Swoole (DBAL) | 1992.6 / 2739.6 | 43.25 / 43.76 | 61.81 / 55.95 | 0.479 / 0.568 | 51.4 / 51.8 | 1.49 / 1.37 | 9.3 / 13.8 | 75.4 / 111.2 |
| Webman + Swoole | 1894.3 / 2847.6 | 36.78 / 24.90 | 39.82 / 31.19 | 0.528 / 0.666 | 81.3 / 111.5 | 1.58 / 1.53 | 8.2 / 13.9 | 73.3 / 122.4 |
| Symfony + TrueAsync (Spawn, DBAL) | 1856.5 / 1809.0 | 27.42 / 28.17 | 28.92 / 29.64 | 0.538 / 0.553 | 52.4 / 52.2 | 1.53 / 1.92 | 8.5 / 8.3 | 71.7 / 70.0 |
| Symfony + swoole-bundle (coroutines, DBAL) | 1825.1 / 2964.8 | 26.62 / 23.43 | 27.54 / 28.04 | 0.548 / 0.660 | 67.2 / 75.9 | 1.53 / 1.41 | 9.1 / 14.8 | 71.6 / 127.0 |
| Webman + Swow | 1822.1 / 2775.8 | 37.55 / 25.24 | 40.37 / 31.40 | 0.549 / 0.689 | 75.5 / 109.8 | 1.62 / 1.66 | 7.9 / 13.4 | 70.7 / 118.4 |
| Symfony + swoole-bundle (no coroutines, DBAL) | 1805.0 / 2636.6 | 41.84 / 29.88 | 65.30 / 53.26 | 0.503 / 0.605 | 64.4 / 64.7 | 1.68 / 1.57 | 8.5 / 13.2 | 71.0 / 105.9 |
| Symfony + FrankenPHP (DBAL) | 1586.2 / 2127.8 | 31.05 / 21.50 | 34.51 / 23.70 | 0.622 / 0.886 | 87.2 / 78.1 | 1.58 / 1.72 | 7.2 / 10.8 | 61.0 / 84.4 |
| Laravel Go (Query Builder) | 1352.5 / 1707.2 | 46.29 / 36.59 | 55.79 / 44.05 | 0.739 / 1.147 | 38.1 / 52.4 | 2.37 / 2.56 | 6.1 / 9.3 | 70.3 / 92.2 |
| Symfony PHP (DBAL) | 806.8 / 1116.7 | 55.98 / 39.09 | 60.24 / 41.39 | 1.229 / 1.744 | 88.9 / 81.9 | 2.39 / 2.83 | 3.9 / 6.0 | 36.1 / 49.5 |
| Laravel + Nitromethane (coroutines, projection) | 746.5 / 1131.2 | 66.85 / 57.01 | 68.96 / 61.65 | 1.340 / 1.764 | 168.3 / 185.1 | 2.35 / 2.58 | 3.9 / 6.4 | 50.5 / 74.6 |
| FastLara (projection) | 701.8 / 936.7 | 63.76 / 46.42 | 68.51 / 49.36 | 1.412 / 2.068 | 106.7 / 99.0 | 2.67 / 2.84 | 3.6 / 5.3 | 47.2 / 61.2 |
| Laravel PHP (projection) | 600.8 / 793.3 | 75.17 / 54.42 | 80.35 / 57.52 | 1.654 / 2.462 | 153.2 / 150.9 | 2.98 / 3.10 | 3.0 / 4.5 | 40.6 / 52.1 |
| Laravel + Octane (Swoole, projection) | 457.6 / 775.7 | 93.66 / 111.33 | 100.19 / 116.51 | 1.745 / 2.305 | 173.8 / 174.0 | 3.00 / 2.97 | 2.3 / 4.4 | 27.1 / 50.1 |
| Tempest + FrankenPHP | 329.7 / 351.0 | 128.29 / 117.79 | 133.44 / 120.99 | 3.013 / 5.384 | 77.6 / 88.8 | 4.49 / 4.74 | 1.7 / 2.4 | 15.6 / 16.9 |

Every database reply held 250 µs, as a network round trip between servers in one data center or availability zone.

### Full ORM (entities / models), 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Laravel Rust | 1942.0 / 2323.5 | 27.10 / 23.59 | 30.60 / 28.52 | 0.515 / 0.836 | 34.6 / 71.4 | 2.86 / 3.12 | 6.5 / 10.9 | 61.3 / 82.8 |
| Laravel Go | 1493.2 / 1748.1 | 42.58 / 36.08 | 52.21 / 44.62 | 0.669 / 1.082 | 37.4 / 52.3 | 4.37 / 4.66 | 5.8 / 7.7 | 69.9 / 87.4 |
| Symfony + swoole-bundle (coroutines, entities) | 878.6 / 1241.5 | 55.41 / 59.38 | 57.87 / 65.63 | 1.138 / 1.407 | 78.3 / 85.8 | 3.40 / 3.10 | 3.4 / 6.6 | 34.4 / 51.9 |
| Symfony + FrankenPHP (objects) | 838.8 / 1050.2 | 53.52 / 41.20 | 57.23 / 43.70 | 1.179 / 1.754 | 77.7 / 74.6 | 3.47 / 3.35 | 3.3 / 5.0 | 28.9 / 38.6 |
| Symfony + Swoole (objects) | 760.0 / 1066.6 | 77.66 / 82.02 | 144.83 / 154.94 | 0.982 / 1.223 | 57.8 / 58.9 | 3.23 / 2.95 | 3.0 / 5.2 | 27.3 / 38.7 |
| Symfony + swoole-bundle (no coroutines, entities) | 747.4 / 1076.0 | 89.76 / 66.66 | 168.26 / 126.24 | 1.009 / 1.218 | 72.7 / 72.4 | 3.21 / 2.98 | 3.0 / 4.7 | 27.1 / 37.2 |
| Webman + Fiber | 629.3 / 804.7 | 114.85 / 89.76 | 126.30 / 99.04 | 1.574 / 2.345 | 79.4 / 83.2 | 4.20 / 4.57 | 2.5 / 4.4 | 24.5 / 36.1 |
| Webman + Swoole | 608.4 / 815.9 | 99.68 / 83.68 | 110.18 / 98.40 | 1.645 / 2.449 | 88.8 / 93.9 | 4.35 / 4.53 | 2.2 / 4.4 | 28.2 / 39.2 |
| Webman + Swow | 596.4 / 767.0 | 133.82 / 86.94 | 158.91 / 106.34 | 1.678 / 2.605 | 85.5 / 91.2 | 4.45 / 4.65 | 2.2 / 4.1 | 27.2 / 37.0 |
| [FastLara](https://github.com/FastLara/laravel) | 511.9 / 623.7 | 84.83 / 68.70 | 89.76 / 72.99 | 1.840 / 2.690 | 104.2 / 105.3 | 5.47 / 5.48 | 2.4 / 3.4 | 28.0 / 38.8 |
| Symfony PHP (objects) | 433.4 / 593.3 | 100.13 / 71.71 | 106.21 / 74.46 | 2.289 / 3.187 | 86.7 / 95.9 | 5.25 / 5.23 | 1.8 / 3.0 | 17.6 / 24.7 |
| Hypervel + Swoole | 418.0 / 529.1 | 119.90 / 126.11 | 125.73 / 134.59 | 2.377 / 3.772 | 93.6 / 93.2 | 5.99 / 6.17 | 1.8 / 2.4 | 22.9 / 32.1 |
| Yii3 + FrankenPHP | 314.6 / 427.4 | 137.79 / 100.96 | 145.98 / 105.18 | 3.104 / 4.414 | 61.6 / 64.6 | 5.76 / 6.61 | 1.8 / 3.0 | 14.4 / 18.5 |
| FastLara (classic) | 189.3 / 248.6 | 226.75 / 170.18 | 237.89 / 177.34 | 4.896 / 7.406 | 75.2 / 77.3 | 10.08 / 10.26 | 1.0 / 1.5 | 14.1 / 21.3 |
| Tempest + FrankenPHP | 187.2 / 208.8 | 223.55 / 199.23 | 238.66 / 204.74 | 5.079 / 8.074 | 77.3 / 84.2 | 8.31 / 8.54 | 1.0 / 1.3 | 9.5 / 10.4 |
| Laravel + Nitromethane (coroutines) | 176.4 / 184.0 | 283.01 / 270.72 | 292.22 / 283.78 | 5.674 / 5.459 | 134.0 / 153.3 | 9.68 / 9.46 | 1.0 / 1.1 | 13.7 / 13.6 |
| Laravel PHP | 150.9 / 178.2 | 280.19 / 236.35 | 291.20 / 243.26 | 6.592 / 11.037 | 147.6 / 154.2 | 11.24 / 11.56 | 0.9 / 1.3 | 10.3 / 12.2 |
| Laravel PHP (classic) | 111.4 / 133.8 | 379.78 / 326.78 | 395.65 / 337.54 | 8.833 / 14.559 | 71.4 / 76.2 | 14.23 / 15.74 | 0.7 / 1.0 | 9.6 / 11.5 |
| Laravel + Octane (Swoole) | 105.0 / 93.5 | 478.34 / 436.10 | 534.78 / 440.45 | 8.849 / 8.553 | 179.4 / 179.1 | 12.80 / 12.80 | 0.7 / 0.7 | 7.3 / 7.1 |

### ORM (projections), 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Symfony + swoole-bundle (coroutines) | 1550.0 / 2417.7 | 31.40 / 30.25 | 32.98 / 33.42 | 0.645 / 0.803 | 74.8 / 82.5 | 3.03 / 3.01 | 6.1 / 10.4 | 55.5 / 92.8 |
| Symfony + TrueAsync (Spawn) | 1430.4 / 1396.3 | 35.66 / 36.53 | 37.52 / 38.13 | 0.699 / 0.715 | 58.1 / 58.2 | 2.80 / 2.84 | 5.5 / 5.2 | 51.2 / 51.7 |
| Symfony + FrankenPHP | 1360.1 / 1615.0 | 33.36 / 27.50 | 36.40 / 30.94 | 0.713 / 1.021 | 76.4 / 72.7 | 2.85 / 2.98 | 5.3 / 6.8 | 45.3 / 57.3 |
| Symfony + Swoole | 1353.6 / 1725.5 | 43.06 / 43.47 | 74.59 / 82.14 | 0.553 / 0.646 | 57.4 / 58.4 | 2.63 / 2.67 | 5.2 / 5.8 | 44.0 / 44.0 |
| Symfony + swoole-bundle (no coroutines) | 1288.9 / 1470.4 | 61.46 / 46.83 | 111.97 / 84.58 | 0.591 / 0.665 | 71.2 / 71.8 | 2.75 / 2.75 | 5.0 / 6.0 | 42.6 / 48.3 |
| Symfony PHP | 506.4 / 662.4 | 86.50 / 64.66 | 91.30 / 68.51 | 1.963 / 2.818 | 86.6 / 94.8 | 4.70 / 5.14 | 2.0 / 3.6 | 19.6 / 29.5 |

### Raw SQL / Query Builder, 250 µs database round trip

| Framework/runtime | RPS | p95 (ms) | p99 (ms) | CPU/request (ms) | Peak RAM (MiB) | p95 at 50 RPS (ms) | zrk CPU % | DB CPU % |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Webman + Swoole | 2202.3 / 2959.5 | 29.62 / 23.74 | 34.80 / 30.58 | 0.454 / 0.623 | 86.9 / 117.4 | 2.59 / 2.62 | 7.6 / 12.0 | 79.4 / 119.7 |
| Webman + Swow | 2142.0 / 2811.9 | 30.68 / 24.15 | 35.38 / 30.46 | 0.467 / 0.663 | 82.4 / 107.3 | 2.73 / 2.62 | 7.1 / 11.3 | 73.6 / 114.7 |
| Symfony + swoole-bundle (coroutines, DBAL) | 2000.1 / 2940.0 | 24.34 / 23.93 | 25.80 / 28.78 | 0.500 / 0.613 | 68.5 / 78.8 | 2.72 / 2.57 | 8.2 / 11.8 | 74.2 / 119.2 |
| Symfony + TrueAsync (Spawn, DBAL) | 1909.6 / 1771.8 | 26.71 / 28.86 | 28.17 / 30.44 | 0.519 / 0.554 | 52.1 / 52.3 | 2.56 / 2.64 | 7.3 / 7.0 | 66.2 / 66.4 |
| Webman + Fiber | 1824.3 / 2156.5 | 38.80 / 33.10 | 51.89 / 35.70 | 0.458 / 0.612 | 56.3 / 58.9 | 2.57 / 2.66 | 7.4 / 8.9 | 59.4 / 72.9 |
| Symfony + FrankenPHP (DBAL) | 1614.6 / 1817.1 | 28.36 / 24.62 | 30.87 / 31.13 | 0.584 / 0.812 | 69.6 / 93.7 | 3.03 / 2.79 | 6.4 / 7.7 | 52.9 / 62.2 |
| Laravel Go (Query Builder) | 1552.2 / 1883.6 | 40.78 / 33.30 | 49.62 / 40.50 | 0.643 / 1.011 | 36.5 / 61.1 | 4.30 / 4.56 | 6.0 / 8.2 | 70.6 / 87.0 |
| Symfony + Swoole (DBAL) | 1484.1 / 1629.7 | 40.82 / 49.01 | 76.00 / 93.47 | 0.419 / 0.474 | 51.3 / 52.6 | 2.68 / 2.52 | 5.8 / 7.4 | 48.7 / 56.6 |
| Symfony + swoole-bundle (no coroutines, DBAL) | 1384.0 / 1598.7 | 56.62 / 49.42 | 105.70 / 95.07 | 0.474 / 0.502 | 65.1 / 64.8 | 2.82 / 2.56 | 5.7 / 6.6 | 47.5 / 53.4 |
| Symfony PHP (DBAL) | 798.4 / 1013.5 | 55.34 / 42.58 | 59.22 / 46.22 | 1.176 / 1.627 | 75.7 / 75.9 | 4.01 / 4.09 | 3.4 / 5.1 | 31.1 / 41.9 |
| Laravel + Nitromethane (coroutines, projection) | 769.3 / 1230.2 | 65.52 / 50.19 | 67.62 / 55.18 | 1.300 / 1.617 | 169.7 / 203.3 | 4.73 / 4.83 | 3.3 / 6.2 | 47.3 / 74.5 |
| FastLara (projection) | 640.1 / 764.1 | 68.13 / 57.20 | 74.27 / 61.74 | 1.419 / 2.033 | 90.2 / 103.1 | 5.35 / 5.11 | 3.1 / 4.1 | 35.5 / 43.8 |
| Laravel PHP (projection) | 569.8 / 666.0 | 76.06 / 64.78 | 80.29 / 72.16 | 1.623 / 2.453 | 140.1 / 151.3 | 5.22 / 5.45 | 2.6 / 3.7 | 31.7 / 41.6 |
| Laravel + Octane (Swoole, projection) | 364.6 / 562.4 | 187.84 / 149.06 | 195.90 / 155.71 | 1.786 / 2.188 | 174.1 / 173.9 | 5.08 / 5.10 | 1.8 / 2.6 | 21.2 / 31.0 |
| Tempest + FrankenPHP | 319.2 / 345.8 | 132.42 / 122.21 | 138.82 / 127.71 | 2.785 / 4.290 | 75.3 / 88.1 | 5.59 / 5.77 | 1.5 / 1.9 | 13.7 / 15.3 |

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
