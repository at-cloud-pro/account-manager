FROM ghcr.io/archi-tektur/caddy-php:2.2.0 AS app

ENV APP_VERSION="2.11.0"

COPY ./app /app
RUN composer install

RUN chmod --recursive a+r /app
RUN chmod --recursive a+x /app/bin/*
RUN chown --recursive www-data:www-data /app/var/log
RUN chmod --recursive a+w /app/var/log

ENV APP_ENV="prod"

USER www-data:www-data

HEALTHCHECK CMD curl --fail http://localhost || exit 1
