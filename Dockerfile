FROM ghcr.io/at-cloud-pro/caddy-php:4.0.0 AS app

ENV APP_VERSION="3.25.0"

RUN apk update \
&& apk add --no-cache msmtp libpng-dev \
&& docker-php-ext-configure gd \
&& docker-php-ext-install gd

COPY . /app
COPY docker/app/.env.prod /app/.env

RUN composer install

RUN chmod -R a+r /app \
&& chmod -R a+x /app/bin/* \
&& chown -R www-data:www-data /app/var \
&& chmod -R a+w /app/var \
&& chmod -R a+w /app/vendor \
&& chmod -R a+w /app/public

ENV APP_ENV="prod"

USER www-data:www-data

HEALTHCHECK CMD curl --fail http://localhost || exit 1
