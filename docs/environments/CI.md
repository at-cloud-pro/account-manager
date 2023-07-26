# Continuous Integration environment
Continuous integration is a vital part of this project, as it provides a guarantee that decent quality is kept in all
stages of development.

## Process
We decided to use GitHub Actions as a CI runner. Main advantages we saw is being built-in, extremely customizable and
well-known for both DevOps and developers. All the CI configuration files are stored under the directory below:
```shell
./.github
```

We have separate compose file for setting up application in CI mode. Check out `./etc/docker-compose.ci.yml` file
there, it's as empty as possible configuration for CI version of an application. Think twice before adding a new
variable there - is it really necessary? If CI process can pass without it, most likely it's not really required to be
there.

## Workflow
Workflow file is defined under default directory (`./github/workflows/deploy.yaml`).

*This section is going to be expanded soon.*

## Commands
For specific environment like CI we prepared separate commands you can use. Below we listed the most important ones. For
the most features we use Composer Scripts, defined in `scripts` tag in `./app/composer.json`.

> You can omit the 'run' keyword if script name is unambiguous, and that's what we did below. Instead of using
> `composer run script-name` we call `composer script-name`.

> Remember that CI environment is read-only, your scripts have no privileges to write anything to the files, hence we
> use all tools in read-only mode, often with cache turned off. It's not as optimal, however we're strict that this
> image should not be modified in CI by anyone.

Our process starts with extensive lint check - meaning we're checking if all white characters are exactly where they
should be.
```shell
vendor/bin/php-cs-fixer fix --dry-run --using-cache no --allow-risky=yes
```

Then we're running static analysis with **PhpStan** tool.
```shell
vendor/bin/phpstan analyse
```
> Commands above are designed to fail the CI pipeline if any violation of code syntax or violation of a commonly-knew
> good practice is found. You should run these commands before pushing a code into your branch, the checks in CI are
> only to make it integration-wide.

Now, when we are sure that our code meets the standards, we can proceed to run application tests.

```shell
php bin/phpunit --do-not-cache-result --testsuite unit
```
As self-described - runs application unit tests.

```shell
APP_ENV=test composer php bin/phpunit --do-not-cache-result --testsuite functional
```
Runs functional test suite.

> Remember that functional test suite depends on Kernel class and asserts coming along - you need to have `APP_ENV` set
> with `test` value, otherwise no test services will be injected properly and most likely all the tests will fail.

> Soon CI will be running with `APP_ENV=test` by default, however we need some time to make this improvement.
