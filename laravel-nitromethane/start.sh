#!/bin/sh
# With coroutines one worker serves many requests at once, so the server runs one worker per CPU the container may
# use (its CPU quota, and the CPUs it is pinned to): more workers on the same CPUs only switch between them.
set -eu
if [ -z "${NITRO_WORKERS:-}" ]; then
    NITRO_WORKERS=$(nproc)
    if [ -r /sys/fs/cgroup/cpu.max ]; then
        read -r quota period < /sys/fs/cgroup/cpu.max
        if [ "$quota" != max ] && [ $(((quota + period - 1) / period)) -lt "$NITRO_WORKERS" ]; then
            NITRO_WORKERS=$(((quota + period - 1) / period))
        fi
    fi
    export NITRO_WORKERS
fi
printf 'opcache.jit=%s\nopcache.jit_buffer_size=%s\n' "${LARAVEL_JIT:-tracing}" "${LARAVEL_JIT_BUFFER_SIZE:-64M}" \
    > /usr/local/etc/php/conf.d/benchmark-jit.ini
php artisan config:cache
php artisan route:cache
php artisan migrate --force
exec php artisan nitro:start --host=0.0.0.0 --port="${PORT:-8080}" --workers="$NITRO_WORKERS" --max-requests=0
