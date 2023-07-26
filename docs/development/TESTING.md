# Testing

Modern web applications must be well tested. To keep things simple I prepared ready to use suite for unit and functional
tests.

## Unit tests
Use the command below to run unit tests:

```
docker compose run -e APP_ENV=test --rm app php bin/phpunit --do-not-cache-result --testsuite unit
```

## CLI functional tests

Use the command below to run CLI functional tests:

```
docker compose run -e APP_ENV=test -it --rm app php bin/phpunit --do-not-cache-result --testsuite functional
```

## API functional tests

Use the command below to run API functional tests:

```
docker compose run -e APP_ENV=test -it --rm app vendor/bin/behat --suite api
```

Functional API tests are using Behat with gherkin feature syntax. Check out `./app/features/api` directory to find out
more.

## GUI functional tests

Use the command below to run GUI functional tests:

```
docker compose run -e APP_ENV=test -it --rm app vendor/bin/behat --suite gui
```

Functional GUI tests are using Behat with gherkin feature syntax. Check out `./app/features/gui` directory to find out
more.
