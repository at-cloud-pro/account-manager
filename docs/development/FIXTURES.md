# Fixtures

## What is a fixture

Fixtures is a group of data that is used for development and testing purposes. It's previously prepared set of database
object, with relations and all other behaviors just like real production data.

## How to load fixture

This app is using Doctrine Fixtures bundle, hence loading fixtures is fairly easy. Run in your container this command:

```sh
bin/console doctrine:fixtures:load
```

Dialog will show up asking if you want to purge the database. Be cautious: __loading fixtures will purge all the
database content without possibility to revert__.

## Fixtures reference

In this application the fixtures are stored with reference for further reuse. Check out the entities below.

### Test actors (User)

Fixtures are configured in this class: `App\AccountManager\Infrastructure\Doctrine\Fixture\TestActorsFixture`

| User name        | User identifier (uuid v4)              | email                     | password       | roles                                         | 2FA |
|------------------|----------------------------------------|---------------------------|----------------|-----------------------------------------------|-----|
| John Doe         | `44ac01e2-25bd-4ca4-b709-cd09ff584d73` | john.doe@example.com      | awesomejoe     | `ROLE_USER`, `ROLE_ADMIN`                     | yes |
| Alice Doe        | `c8200823-04a2-4bb7-b0e1-563e02bb9dda` | alice.doe@example.com     | awesomealice   | `ROLE_USER`                                   | yes |
| Rick Doe         | `44a556d0-64fb-45dd-b320-082fc02ab8af` | rick.doe@example.com      | awesomerick    | `ROLE_USER`                                   | no  |
| Susan Doe        | `d18634c0-30ad-4f0a-904d-ba9347617b08` | susan.doe@example.com     | awesomesusan   | `ROLE_USER`                                   | yes |
| Carl Doe         | `b2f9fde9-4628-44de-aad1-de5bbd906107` | carl.doe@example.com      | awesomecarl    | `ROLE_USER`, `ROLE_SERVICE_CREATOR`           | no  |
| Lisa Doe         | `21fc8b47-30b3-4671-b979-5905247ca199` | lisa.doe@example.com      | awesomelisa    | `ROLE_USER`, `ROLE_LIMITLESS_SERVICE_CREATOR` | no  |
| Thomas Doe       | `ca4eec95-1816-48a6-8714-805e289240cf` | thomas.doe@example.com    | awesomethomas  | `ROLE_USER`, `ROLE_ADMIN`                     | yes |
| Albert Doe       | `a127c443-f049-4c56-9935-035f755146a5` | albert.doe@example.com    | awesomealbert  | `ROLE_USER`                                   | no  |
| Stephen Doe      | `5d0173be-b2e1-4699-b29b-f17b96bc8898` | stephen.doe@example.com   | awesomestephen | `ROLE_USER`                                   | no  |
| Karen AnotherDoe | `cb684816-3a1f-4e27-b25a-2c19da58442f` | karen@another-example.com | awesomekaren   | `ROLE_USER`                                   | no  |

For users with enabled 2FA, the 2FA authentication code is always `123456` in dev and test environments. The production
accounts must use authenticator app.

### Services, environments and board

Fixtures are configured in this class: 'App\ServiceManager\Infrastructure\Doctrine\Fixture\ServiceFixture`

| Service name   | Canonical name | Service identifier (uuid v4)           | environments     | status     |
|----------------|----------------|----------------------------------------|------------------|------------|
| Mock Service 1 | mock_service_1 | `942374d2-57d5-4deb-80c6-68713b3dbcd9` | dev, prod        | turned on  |
| Mock Service 2 | mock_service_2 | `e01ab6f5-782d-4af2-a188-56d14958d986` | prod, stage, dev | turned off |
| Mock Service 3 | mock_service_3 | `f855f0dc-cca5-41b6-abe7-3510acbca887` | prod             | turned on  |
| Mock Service 4 | mock_service_4 | `1fb2619a-8aa5-4928-9f98-953fac7b283c` | prod             | turned on  |
| Mock Service 5 | mock_service_5 | `b1e007d5-f401-484d-b733-8a7a24d326cf` | prod             | turned on  |
| Mock Service 6 | mock_service_6 | `2cd114f0-9b94-40d3-a18c-01ab2ce93f53` | prod             | turned on  |
| Mock Service 7 | mock_service_7 | `2c84e721-653e-491c-aefb-25ad91dd2946` | prod             | turned on  |
| Mock Service 8 | mock_service_8 | `ba47ebe7-7b17-4259-8867-929d5797ed0f` | prod             | turned on  |

#### Board members information

Service board members at this moment are either owners or managers. The default owner of each service in fixtures is
__Susan Doe__.

Below are listed services with the different board members configuration:

| Service name   | board members and their role                                                |
|----------------|-----------------------------------------------------------------------------|
| Mock Service 1 | __Susan Doe__ (owner)<br/>__Albert Doe__ (member)<br/>__Rita Doe__ (member) |
| Mock Service 2 | __Susan Doe__ (owner)                                                       |
| Mock Service 3 | __Susan Doe__ (owner)                                                       |
| Mock Service 4 | __Susan Doe__ (owner)                                                       |
| Mock Service 5 | __Susan Doe__ (owner)                                                       |
| Mock Service 6 | __Susan Doe__ (owner)                                                       |

#### Custom authorization settings

These services have custom authorization settings:

| Service name   | authorization                                                                            |
|----------------|------------------------------------------------------------------------------------------|
| Mock Service 4 | allow all<br/>except `albert.doe@example.com` email <br/>and `anotherexample.com` domain |
| Mock Service 5 | deny all <br/>except `albert.doe@example.com` email and<br/>`anotherexample.com` domain  |
| Mock Service 6 | deny all                                                                                 |
| Mock Service 7 | deny all                                                                                 |

#### Role management

By default, roles management is __turned off__ for all services in these fixtures, except for the one listed below:

| Service name   | roles                                                            |
|----------------|------------------------------------------------------------------|
| Mock Service 8 | __Regular user__ (`ROLE_USER`)<br/>__Admin user__ (`ROLE_ADMIN`) |

## Additional information

Current local environment works in a manner of using one database for dev and testing. Any changes made to the data
(especially users) may lead to tests failing. __Load fixtures always before running and writing tests locally.__
