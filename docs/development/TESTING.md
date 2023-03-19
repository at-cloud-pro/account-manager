# Testing

Modern web applications must be well tested. To keep things simple I prepared ready to use suite for unit and functional
tests.

## Unit tests
Use the command below to run unit tests:

```
docker compose run -e APP_ENV=test --rm app composer run-unit-tests
```

## Functional tests

Use the command below to run functional tests:

```
docker compose run -e APP_ENV=test -it --rm app composer run-functional-tests
```

Functional test is testing here the hello-world endpoint.
