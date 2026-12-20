# syntax=docker/dockerfile:1

# Symfony on swoole-bundle (released, from Packagist), with coroutines: PHP 8.5 on Alpine, OpenSwoole compiled in.
ARG PHP_TAG="8.5-cli-alpine3.21"

FROM php:${PHP_TAG} AS extensions
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS linux-headers git openssl-dev curl-dev libffi-dev
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql pcntl ffi && \
    if ! php -m | grep -qi '^zend opcache$'; then docker-php-ext-install opcache; fi
ARG SWOOLE_EXTENSION="openswoole"
ARG SWOOLE_VERSION="v26.11.1"
RUN set -eux; \
    if [ "${SWOOLE_EXTENSION}" = "openswoole" ]; then repository="openswoole/ext-openswoole"; flags="--enable-openssl --enable-hook-curl"; \
    else repository="swoole/swoole-src"; flags="--enable-openssl --enable-swoole-curl"; fi; \
    git clone --depth 1 --branch "${SWOOLE_VERSION}" "https://github.com/${repository}.git" /tmp/swoole; \
    cd /tmp/swoole && phpize && ./configure ${flags} && make -j"$(nproc)" && make install; \
    docker-php-ext-enable "${SWOOLE_EXTENSION}"; rm -rf /tmp/swoole

FROM php:${PHP_TAG}
RUN apk add --no-cache libstdc++ libcurl libffi git unzip
COPY --from=extensions /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=extensions /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN printf 'opcache.enable_cli=1\nopcache.validate_timestamps=0\ndate.timezone=UTC\nffi.enable=1\n' > /usr/local/etc/php/conf.d/benchmark.ini
# With coroutines on, the tracing JIT needs more side exits than its default 8192 counters (one pool for all
# traces) hold: once they are used up, every new trace aborts with "too many side exits", is blacklisted, and its
# code stays in the interpreter. These limits keep the hot code compiled.
RUN printf 'opcache.jit_max_exit_counters=65536\nopcache.jit_max_root_traces=4096\n' > /usr/local/etc/php/conf.d/jit.ini
# swoole-bundle refuses to boot without it
ENV APP_RUNTIME_MODE="web=1&worker=1"
WORKDIR /app
COPY . .
ARG SWOOLE_BUNDLE_VERSION="0.37.1"
RUN composer require --no-interaction --no-scripts --update-no-dev --with-all-dependencies \
        "swoole-bundle/swoole-bundle:${SWOOLE_BUNDLE_VERSION}" 'swoole-bundle/resetter-bundle:^2.3' \
        'lisachenko/z-engine:8.5.x-dev' 'openswoole/core:^26.11' 'symfony/http-client:^8.0' \
    && composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && APP_ENV=prod APP_DEBUG=0 DATABASE_URL=mysql://benchmark:benchmark@localhost:3306/benchmark php bin/console cache:warmup
CMD ["sh", "bin/start.sh"]
