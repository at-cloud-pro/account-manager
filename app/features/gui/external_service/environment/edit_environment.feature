Feature:
    As an admin user
    I want to edit environment for my service

    Scenario: As an admin user I can edit environment for existing service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        When I submit the "edit_environment" form with:
            | host | http://www.changed-for-test.example.com |
            | url  | /after_login_test_changed |
            | name | new_test_env_changed |
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I see entity "ExternalServiceEnvironment" in the database:
        """
        {
            "id": "4958ec02-a358-415a-b423-8ec6bc13fa33",
            "host": "http://www.changed-for-test.example.com",
            "url": "/after_login_test_changed",
            "name": "new_test_env_changed"
        }
        """

    Scenario: As an admin user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 200
        Then I click "Wróć do zarządzania usługą"
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"

    Scenario: As an admin user I edit environment for non-existing service and non-existing environment
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/environment/20bfd18a-c211-4956-aec1-d06a4ec336eb/edit"
        Then I expect redirect to "/dashboard/services"

    Scenario: As a normal user I edit environment for existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect response status code to be 403

    Scenario: As a normal` user I edit environment for non-existing service and non-existing environment
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/environment/20bfd18a-c211-4956-aec1-d06a4ec336eb/edit"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I try to edit environment for existing service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/environment/4958ec02-a358-415a-b423-8ec6bc13fa33/edit"
        Then I expect redirect to "/authorize"

    Scenario: As an unauthorized user I edit environment for non-existing service and non-existing environment
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/environment/20bfd18a-c211-4956-aec1-d06a4ec336eb/edit"
        Then I expect redirect to "/authorize"
