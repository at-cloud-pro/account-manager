Feature:
    As an admin user
    I want to remove service

    Scenario: As an admin user I can remove service
        Given I will follow redirects
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove"
        Then I should be on "/dashboard/services"
        Then I do not see "ExternalService" with ID "942374d2-57d5-4deb-80c6-68713b3dbcd9" in the database
        Then I do not see "ExternalServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database
        Then I do not see "ExternalServiceEnvironment" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database
        Then I do not see "Profile" with ID "a0c2c599-6f8c-481c-8f7b-1c4a2c64da24" in the database

    Scenario: As an admin user I remove non-existing service
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/environment/20bfd18a-c211-4956-aec1-d06a4ec336eb/edit"
        Then I want to be redirected to "/dashboard/services"

    Scenario: As a normal user I remove service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove_environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I want the response status code to be 403

    Scenario: As a normal` user I remove non-existing service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove_environment/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I remove service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove_environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I want to be redirected to "/authorize"

    Scenario: As an unauthorized user I remove non-existing service
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove_environment/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I want to be redirected to "/authorize"
