# Code standards

## PHP & PSR
Project is maintained and aligned fully with PSR 12 PHP code syntax standard.

## Tools
Project has PHP CS Fixer installed to handle automatically all necessary changes in all files. You can run it simply
with composer:
```shell
composer run-lint-fix
```
which is simple alias for command below:
```shell
./vendor/bin/php-cs-fixer fix --allow-risky=yes
```

Separate command is used in CI environment for testing if each file contains correct code. The below command is ran to
check syntax:
```shell
composer run-lint-check
```

## Exceptions
In this project I'm intentionally __not__ using PHP 8.1's constructor properties promotion syntax. please use full
constructors in all classes.

__Don't:__
```php
class Foo
{
    public function __construct(private readonly Bar $bar) {}
}
```

__Do instead:__
```php
class Foo
{
    private readonly Bar $bar;

    public function __construct(Bar $bar)
    {
        $this->bar = $bar;
    }
}
```
