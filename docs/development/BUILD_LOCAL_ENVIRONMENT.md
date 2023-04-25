# Building environment for development

## Required tools
Project is being created with given tools:

```shell
docker --version
> Docker version 20.10.17, build 100c701

docker compose version
> Docker Compose version v2.6.1
```

## Using docker compose

First things first you have to copy the development environment template. It' located in `./etc`, I'd reccomend
to leave it there and create a symbolic link.

```shell
ln -s ./etc/envs/compose.dev.yaml .
mv compose.dev.yaml compose.override.yaml
```

> __Note for macOS (Apple Silicon CPUs) users__
>
> By default `linux/amd64` image is built. Use `.compose.override.yaml` file and add there information below to build more
> optimized image version:
> ```yaml
> services:
>  app:
>    platform: linux/arm64
>  #rest of the file
> ```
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

## Entering the app's container

If for some reason you'd like to enter the container, use the command below.

```shell
docker-compose exec app bash
```

## Removing local environment

You can remove local environment using the command below:

```shell
docker-compose down --remove-orphans
```
