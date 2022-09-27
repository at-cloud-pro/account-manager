#!/bin/bash

# Run database migrations on each startup
bin/console doctrine:migrations:migrate --no-interaction

exec (@$)