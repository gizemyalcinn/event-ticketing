#!/bin/sh
# Start-up for the Render web service: prepare Laravel, then serve.
set -e

# Render gives the public https address; use it unless APP_URL is set by hand.
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

# Fill an empty database with the demo data once; later restarts keep what is there.
php artisan demo:seed-if-empty

# No scheduler runs on the free plan, so old audit records are removed at start-up.
php artisan audit:prune

# PHP's built-in server with several workers is enough for a demo; the router sends
# built assets with long cache headers.
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
exec php -S "0.0.0.0:${PORT:-10000}" -t public docker/router.php
