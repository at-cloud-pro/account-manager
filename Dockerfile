FROM ghcr.io/archi-tektur/caddy-php:2.2.0 AS app

ENV APP_VERSION="3.10.0"

COPY ./app /app
COPY ./docs /app/docs

RUN composer install

RUN chmod --recursive a+r /app \
&& chmod --recursive a+x /app/bin/* \
&& chown --recursive www-data:www-data /app/var/log \
&& chmod --recursive a+w /app/var/log

ENV APP_ENV="prod"

USER www-data:www-data

HEALTHCHECK CMD curl --fail http://localhost || exit 1
