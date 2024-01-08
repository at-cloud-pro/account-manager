FROM ghcr.io/at-cloud-pro/caddy-php:3.0.0 AS app

ENV APP_VERSION="3.19.0"

RUN apt-get update -y  \
&& apt-get install -y sendmail libpng-dev \
&& docker-php-ext-install gd

COPY ./app /app
COPY ./docs /app/docs

RUN composer install

RUN chmod --recursive a+r /app \
&& chmod --recursive a+x /app/bin/* \
&& chown --recursive www-data:www-data /app/var \
&& chmod --recursive a+w /app/var

ENV APP_ENV="prod"

USER www-data:www-data

HEALTHCHECK CMD curl --fail http://localhost || exit 1
