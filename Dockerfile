FROM ghcr.io/at-cloud-pro/caddy-php:4.0.0 AS app

ENV APP_VERSION="3.28.0"

RUN apk update \
&& apk add --no-cache msmtp libpng-dev \
&& docker-php-ext-configure gd \
&& docker-php-ext-install gd

COPY . /app

RUN composer install --no-dev --no-interaction --no-progress --no-suggest

USER www-data:www-data

FROM app AS development

ENV APP_ENV="dev"
ENTRYPOINT ["./docker/dev/entrypoint"]
HEALTHCHECK CMD curl --fail http://localhost || exit 1

FROM app AS ci

ENV APP_ENV="test"

ENTRYPOINT ["./docker/ci/entrypoint"]
HEALTHCHECK CMD curl --fail http://localhost || exit 1

FROM app AS production

ENV APP_ENV="prod"
RUN composer install --no-dev --no-interaction
ENTRYPOINT ["./docker/prod/entrypoint"]
HEALTHCHECK CMD curl --fail http://localhost || exit 1
