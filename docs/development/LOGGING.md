# Logging

You will find all the logs stored in `./app/var/log` folder, including Caddy, php-fpm
access and error logs and xdebug outputs. Also files like `dev.log`, `prod.log` will be stored with all the messages
logged with PSR `LoggerInterface` and `monolog` package.
