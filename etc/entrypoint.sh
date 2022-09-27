#!/bin/bash

# Run database migrations on each startup
bin/console doctrine:migrations:migrate --no-interaction

# Run server daemon
bash -c "php-fpm --daemonize && caddy run --config=/etc/caddy/Caddyfile"