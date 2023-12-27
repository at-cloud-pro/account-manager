# Development

In this particular document tree you'll find all the information regarding development of
AT Cloud SSO/IAM and corresponding services.

See the topics:
* [Build local environment](./development/BUILD_LOCAL_ENVIRONMENT.md)
* [Code standards](./development/CODE_STANDARDS.md)
* [External QA tools](./development/EXTERNAL_QA_TOOLS.md)
* [Fixtures](./development/FIXTURES.md)
* [Testing](./development/TESTING.md)
* [Logging](./development/LOGGING.md)

The app contains these ports:
* `80` - HTTP port for the app
* `1025` - MailHog SMTP (only on dev and test environment)
* `8025` - MailHog web interface (only on dev and test environment)
* `3306` - MySQL port (public only on dev and test environment)
