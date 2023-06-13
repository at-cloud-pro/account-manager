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
Fixtures are configured in this file: `./app/src/User/Infrastructure/Doctrine/Fixture/TestActorsFixture.php`

| User name   | User identifier (uuid v4)              | email                                   | password       | roles                                         |
|-------------|----------------------------------------|-----------------------------------------|----------------|-----------------------------------------------|
| John Doe    | `44ac01e2-25bd-4ca4-b709-cd09ff584d73` | john.doe@example.com                    | awesomejoe     | `ROLE_USER`, `ROLE_ADMIN`                     |
| Alice Doe   | `c8200823-04a2-4bb7-b0e1-563e02bb9dda` | alice.doe@example.com                   | awesomealice   | `ROLE_USER`                                   |
| Rick Doe    | `44a556d0-64fb-45dd-b320-082fc02ab8af` | rick.doe@example.com                    | awesomerick    | `ROLE_USER`                                   |
| Susan Doe   | `d18634c0-30ad-4f0a-904d-ba9347617b08` | susan.doe@example.com                   | awesomesusan   | `ROLE_USER`                                   |
| Carl Doe    | `b2f9fde9-4628-44de-aad1-de5bbd906107` | carl.doe@example.com                    | awesomecarl    | `ROLE_USER`, `ROLE_SERVICE_CREATOR`           |
| Lisa Doe    | `21fc8b47-30b3-4671-b979-5905247ca199` | lisa.doe@example.com                    | awesomelisa    | `ROLE_USER`, `ROLE_LIMITLESS_SERVICE_CREATOR` |
| Thomas Doe  | `ca4eec95-1816-48a6-8714-805e289240cf` | thomas.doe@example.com                  | awesomethomas  | `ROLE_USER`, `ROLE_ADMIN`                     |
| Albert Doe  | `a127c443-f049-4c56-9935-035f755146a5` | albert.doe@example.com                  | awesomealbert  | `ROLE_USER`                                   |
| Stephen Doe | `5d0173be-b2e1-4699-b29b-f17b96bc8898` | stephen.doe@example.com (not verified!) | awesomestephen | `ROLE_USER`                                   |

### Services, environments and board
Fixtures are configured in this file: `./app/src/ExternalService/Infrastructure/Doctrine/Fixture/ExternalServiceFixture.php`

| Service name       | Canonical name | Service identifier (uuid v4)           | board members and their role                   | environments     | status     |
|--------------------|----------------|----------------------------------------|------------------------------------------------|------------------|------------|
| Mock MockService 1 | mock_service_1 | `942374d2-57d5-4deb-80c6-68713b3dbcd9` | __Susan Doe__ (owner), __Albert Doe__ (member) | dev, prod        | turned on  |
| Mock MockService 2 | mock_service_2 | `e01ab6f5-782d-4af2-a188-56d14958d986` | __Susan Doe__ (owner)                          | prod, stage, dev | turned off |
| Mock MockService 3 | mock_service_3 | `f855f0dc-cca5-41b6-abe7-3510acbca887` | __Susan Doe__ (owner)                          | prod             | turned on  |


## Additional information
Current local environment works in a manner of using one database for dev and testing. Any changes made to the data
(especially users) may lead to tests failing. __Load fixtures always before running and writing tests locally.__
