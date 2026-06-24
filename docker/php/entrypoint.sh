#!/bin/sh
set -e

# Laravel needs these writable by the php-fpm worker user (www-data).
# On bind-mounted volumes the files are often created by root (CLI/queue),
# so we normalise permissions on every container start.
mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chmod -R 777 storage bootstrap/cache 2>/dev/null || true

exec "$@"
