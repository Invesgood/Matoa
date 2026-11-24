#!/bin/sh
set -e

# The settings come from the environment at run time (env_file), so caches are built here,
# not in the image. Re-run on every start, so changing .env and restarting is enough.
# "optimize" overwrites old caches and does not touch the database, so the container still
# starts when the database is briefly unavailable.
php artisan optimize

# Optional: RUN_MIGRATIONS=true applies new database migrations on start.
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

exec "$@"
