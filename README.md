# Project Geneva - SSO

Single sign-on server and account manager for internal projects.

## Required tools

Project created with given programs versions:

```shell
docker --version
> Docker version 20.10.17, build 100c701

docker compose version
> Docker Compose version v2.6.1
```

## Building environment for development

First things first you have to copy the development environment template. It' located in `.devcontainer`, I'd reccomend
to leave it there and create a symbolic link.

```shell
ln -s ./.devcontainer/docker-compose.override.yml .
```

Now we'll use `docker` to build our image locally, with local architecture:

```shell
docker compose build
```

It may take few seconds, when it's completed proceed with running the container:

```shell
docker-compose up --detach
```

Remember that you have installed the vendors in an image, however while creating container you've replaced built app
folder with empty one (repository has no `vendor` folder intentionally). So, we have to proceed once again with app
configuration:

```shell
docker-compose exec app bash -ce "
    composer install
    composer build
    chown -R $(id -u):$(id -g) .
  "
```

Now you're all set, you can visit the [localhost with port 38080](http://localhost:38080), you should
see the Symfony default application web page.

Also, a GET endpoint [/api/hello-world](http://localhost:38080/api/hello-world) was added to configure and show the functional
test environment. It will always return static data:
```json
{
  "message": "Hello, world"
}
```

If for some reason you'd like to enter the container, use the command below.

```shell
docker-compose exec app bash
```

## Removing local environment

You can remove local environment using the command below:

```shell
docker-compose down --remove-orphans
```

## Running service for production use

This section will be expanded soon.

### Application logs

You will find all the logs stored in `./app/var/log` folder, including Caddy, php-fpm
access and error logs and xdebug outputs. Also files like `dev.log`, `prod.log` will be stored with all the messages
logged with PSR `LoggerInterface` and `monolog` package.

### Testing

Modern web applications must be well tested. To keep things simple I prepared ready to use suite for unit and functional
tests.

#### Unit
Use the command below to run unit tests. Initially this project contains
[one test](https://github.com/archi-tektur/at-cloud-sso/app/tests/NullTest.php) with one assertion
(NullTest pattern).

```
docker compose run -e APP_ENV=test --rm app composer run-unit-tests
```

#### Functional

Use the command below to run functional tests:

```
docker compose run -e APP_ENV=test -it --rm app composer run-functional-tests
```

Functional test is testing here the hello-world endpoint.

## Troubleshooting

This section will be expanded as first problem will come.

## Inspiration
