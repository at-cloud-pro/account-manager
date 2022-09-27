#!/usr/bin/env bash

./bin/console doctrine:migrations:migrate --no-interaction

exec "$@"