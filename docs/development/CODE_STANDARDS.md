# Code standards

## PHP & PSR
Project is maintained and aligned fully with PSR 12 PHP code syntax standard.

## Tools
Project has PHP CS Fixer installed to handle automatically all necessary changes in all files. You can run it simply
with composer:
```shell
vendor/bin/php-cs-fixer fix --allow-risky=yes
```
which is simple alias for command below:
```shell
vendor/bin/php-cs-fixer fix --allow-risky=yes
```

Separate command is used in CI environment for testing if each file contains correct code. The below command is ran to
check syntax:
```shell
vendor/bin/php-cs-fixer fix --dry-run --using-cache no --allow-risky=yes
```

## Naming conventions

### Action route name
Controller route name should follow this pattern: __x.y.z__, where:

- __x__ is equal to `app` or `api`, depending on purpose. HTML views should always be equal `app`, JSON views should be
always equal to `api`;
- __y__ is equal to domain the code serves, it should be one of below: `service`, `health`, `user`, `profile` - or
something new in case new domain is created;
- __z__ has lighter rules. It should say in the few words possible what does this endpoint do. Avoid repeating
keywords from __x__ and __y__ unless it's absolutely necessary. Good example: `app.service.create`. Bad example:
`app.service.create_new_service_in_app`.

In case you have questions - feel free to ask code owners - maybe you have unique case, and we want to name things
differently.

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
