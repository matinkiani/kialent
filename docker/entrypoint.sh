#!/bin/sh
set -e

if [ ! -f vendor/autoload.php ] && [ -f /opt/vendor/autoload.php ]; then
    mkdir -p vendor
    cp -a /opt/vendor/. vendor/
    composer dump-autoload --no-interaction
fi

# The public directory is a shared volume (app + nginx). Docker only seeds it
# once, so without this sync every deploy keeps serving the assets that were
# present when the volume was first created.
if [ -d /opt/public ] && [ -d public ]; then
    rm -rf public/build
    cp -a /opt/public/. public/
fi

if [ "${RUN_MIGRATIONS:-1}" = "1" ]; then
    php artisan migrate --force
fi

exec "$@"
