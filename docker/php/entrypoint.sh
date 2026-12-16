#!/bin/sh
# Bind mount dari Windows: pastikan storage & cache writable oleh www-data
chmod -R 777 storage bootstrap/cache 2>/dev/null

exec "$@"
