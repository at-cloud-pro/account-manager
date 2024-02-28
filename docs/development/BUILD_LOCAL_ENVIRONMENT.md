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
ln -s ./docker/app/.env.dev .env
ln -s ./docker/compose.dev.yaml .
mv compose.dev.yaml compose.override.yaml
```

> __Note for macOS (Apple Silicon CPUs) users__
>
> By default, in the Docker `linux/amd64` image is built. It may have lower performance, so you may want to build
> the image for Apple Silicon architecture. To do so, you have to set the `DOCKER_DEFAULT_PLATFORM` environment each
> time before build, or set it in your shell configuration file (e.g. `~/.bashrc` or `~/.zshrc`).
> ```sh
>  # previous entries
>
>  export DOCKER_DEFAULT_PLATFORM=linux/arm64
> ```
Now we'll use `docker` to build our image locally, with local architecture:

```shell
docker compose build
```

It may take few seconds, when it's completed proceed with running the container:

```shell
docker compose up --detach
```

Remember that you have installed the vendors in an image, however while creating container you've replaced built app
folder with empty one (repository has no `vendor` folder intentionally). So, we have to proceed once again with app
configuration:

```shell
docker compose exec app bash -ce "
    composer install
    chown -R $(id -u):$(id -g) .
  "
```

Now you're all set, you can visit the [localhost](http://localhost), you should see the project landing page.

## Entering the app's container

If for some reason you'd like to enter the container, use the command below.

```shell
docker compose exec app bash
```

## Removing local environment

You can remove local environment using the command below:

```shell
docker compose down
```
