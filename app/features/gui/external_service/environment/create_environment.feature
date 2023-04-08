Feature:
    As an admin user
    I want to create new environment for my service

    Scenario: As an admin user I try to create new environment for existing service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/create_environment"
        Then I expect response status code to be 200
        When I submit the "create_new_environment" form with:
            | host | http://www.test.example.com |
            | url  | /after_login_test           |
            | name | new_test_env                |
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"
        Then I see entity "ExternalServiceEnvironment" in the database:
        """
        {
            "host": "http://www.test.example.com",
            "url": "/after_login_test",
            "name": "new_test_env"
        }
        """

    Scenario: As an admin user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/create_environment"
        Then I expect response status code to be 200
        Then I click "Wróć do zarządzania usługą"
        Then I expect to be on "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9"

    Scenario: As an admin user I try to create new environment for non-existing service
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/create_environment"
        Then I expect redirect to "/dashboard/services"

    Scenario: As a normal user I try to create new environment for existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/create_environment"
        Then I expect response status code to be 403

    Scenario: As a normal` user I try to create new environment for non-existing service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/create_environment"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I try to create new environment for existing service
        Given I go to "/dashboard/services/942374d2-57d5-4deb-80c6-68713b3dbcd9/create_environment"
        Then I expect redirect to "/authorize"

    Scenario: As an unauthorized user I try to create new environment for non-existing service
        Given I go to "/dashboard/services/20bfd18a-c211-4956-aec1-d06a4ec336eb/create_environment"
        Then I expect redirect to "/authorize"
