# syntax=docker/dockerfile:1

# Laravel on Nitromethane (https://github.com/symfony-swoole/laravel-nitromethane): OpenSwoole workers that serve
# many requests at once with coroutines, each request with a PDO connection from the worker's pool. The application
# is laravel-php/, as for the Octane runners. PHP 8.5 on Debian, OpenSwoole compiled in.
ARG PHP_TAG="8.5-cli-bookworm"

FROM php:${PHP_TAG} AS extensions
RUN apt-get update && apt-get install -y --no-install-recommends git libssl-dev libcurl4-openssl-dev \
        zlib1g-dev libbrotli-dev && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql pcntl && \
    if ! php -m | grep -qi '^zend opcache$'; then docker-php-ext-install opcache; fi
ARG SWOOLE_VERSION="v26.11.1"
RUN set -eux; \
    git clone --depth 1 --branch "${SWOOLE_VERSION}" https://github.com/openswoole/ext-openswoole.git /tmp/swoole; \
    cd /tmp/swoole && phpize && ./configure --enable-openssl --enable-hook-curl && make -j"$(nproc)" && make install; \
    docker-php-ext-enable openswoole; rm -rf /tmp/swoole

FROM php:${PHP_TAG}
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libcurl4 libbrotli1 \
    && rm -rf /var/lib/apt/lists/*
COPY --from=extensions /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=extensions /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN printf 'opcache.enable_cli=1\nopcache.validate_timestamps=0\ndate.timezone=UTC\n' > /usr/local/etc/php/conf.d/benchmark.ini
# With coroutines the tracing JIT needs more side exits than its default 8192 counters hold: once they are used up,
# new traces abort and their code stays in the interpreter.
RUN printf 'opcache.jit_max_exit_counters=65536\nopcache.jit_max_root_traces=4096\n' > /usr/local/etc/php/conf.d/jit.ini
WORKDIR /app
COPY laravel-php/ ./
COPY laravel-nitromethane/start.sh /app/nitro-start.sh
ARG NITROMETHANE_VERSION="dev-master"
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer config repositories.nitromethane vcs https://github.com/symfony-swoole/laravel-nitromethane \
    && composer require --no-interaction --no-update "swoole-bundle/laravel-nitromethane:${NITROMETHANE_VERSION}" \
    && composer update --no-dev --prefer-dist --optimize-autoloader --no-interaction swoole-bundle/laravel-nitromethane \
    && php artisan nitro:install
CMD ["sh", "/app/nitro-start.sh"]
