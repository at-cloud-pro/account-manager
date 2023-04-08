Feature:
    As an admin user
    I want to remove environment for my service

    Scenario: As an admin user I can remove environment for existing service
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove_environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I expect redirect to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I do not see "ExternalServiceEnvironment" with ID "4958ec02-a358-415a-b423-8ec6bc13fa33" in the database

    Scenario: As an admin user I remove environment for non-existing service and non-existing environment
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/environment/20bfd18a-c211-4956-aec1-d06a4ec336eb/edit"
        Then I expect redirect to "/dashboard/services"

    Scenario: As a normal user I remove environment for existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove_environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I expect response status code to be 403

    Scenario: As a normal` user I remove environment for non-existing service and non-existing environment
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove_environment/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I remove edit environment for existing service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/remove_environment/4958ec02-a358-415a-b423-8ec6bc13fa33"
        Then I expect redirect to "/authorize"

    Scenario: As an unauthorized user I remove environment for non-existing service and non-existing environment
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/remove_environment/20bfd18a-c211-4956-aec1-d06a4ec336eb"
        Then I expect redirect to "/authorize"
