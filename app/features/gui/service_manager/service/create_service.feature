Feature:
    As a user
    I want to create new service

    Scenario: As an admin user I create new service
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I submit the "create_service" form with:
            | friendlyName  | New Test Service   |
            | canonicalName | new_test_service   |
            | description   | lorem ipsum        |
            | tags          | test-tag, test-tag |
            | url           | https://test.com   |
        Then I expect to be on "/en/service"
        And I see entity "Service" in the database:
        """
        {
            "friendlyName": "New Test Service",
            "canonicalName": "new_test_service",
            "status": true,
            "description": "lorem ipsum",
            "url": "https://test.com"
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "44ac01e2-25bd-4ca4-b709-cd09ff584d73",
            "boardMemberType": "owner"
        }
        """

    Scenario: As an admin user I create new service without metadata
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I submit the "create_service" form with:
            | friendlyName  | New Test Service   |
            | canonicalName | new_test_service   |
        Then I expect to be on "/en/service"
        And I see entity "Service" in the database:
        """
        {
            "friendlyName": "New Test Service",
            "canonicalName": "new_test_service",
            "status": true,
            "description": null,
            "url": null
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "44ac01e2-25bd-4ca4-b709-cd09ff584d73",
            "boardMemberType": "owner"
        }
        """

    Scenario: As a user with limitless service creation privileges I create service
        Given I am signed in as "lisa.doe@example.com"
        And I follow redirects
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I submit the "create_service" form with:
            | friendlyName  | New Test Service 1 |
            | canonicalName | new_test_service_1 |
            | description   | lorem ipsum        |
            | tags          | test-tag, test-tag |
            | url           | https://test.com   |
        Then I expect to be on "/en/service"
        And I see entity "Service" in the database:
        """
        {
            "friendlyName": "New Test Service 1",
            "canonicalName": "new_test_service_1",
            "status": true,
            "description": "lorem ipsum",
            "url": "https://test.com"
        }
        """
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I submit the "create_service" form with:
            | friendlyName  | New Test Service 2 |
            | canonicalName | new_test_service_2 |
            | description   | lorem ipsum        |
            | tags          | test-tag, test-tag |
            | url           | https://test.com   |
        Then I expect to be on "/en/service"
        And I see entity "Service" in the database:
        """
        {
            "friendlyName": "New Test Service 2",
            "canonicalName": "new_test_service_2",
            "status": true,
            "description": "lorem ipsum",
            "url": "https://test.com"
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "21fc8b47-30b3-4671-b979-5905247ca199",
            "boardMemberType": "owner"
        }
        """
        And I expect user to have role "ROLE_LIMITLESS_SERVICE_CREATOR"

    Scenario: As a user with one-time service creation privileges I create service
        Given I am signed in as "carl.doe@example.com"
        And I follow redirects
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I submit the "create_service" form with:
            | friendlyName  | New Test Service           |
            | canonicalName | new_test_service           |
            | description   | lorem ipsum                |
            | tags          | test-tag, another-test-tag |
            | url           | https://test.com           |
        Then I expect to be on "/en/service"
        Then I see entity "Service" in the database:
        """
        {
            "friendlyName": "New Test Service",
            "canonicalName": "new_test_service",
            "status": true,
            "description": "lorem ipsum",
            "url": "https://test.com"
        }
        """
        And I see entity "ServiceBoard" in the database:
        """
        {
            "user": "b2f9fde9-4628-44de-aad1-de5bbd906107",
            "boardMemberType": "owner"
        }
        """
        And I expect user to not have role "ROLE_SERVICE_CREATOR"
        When I go to "/en/service/create"
        Then I expect response status code to be 403

    Scenario: As an admin user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/service/create"
        Then I expect response status code to be 200
        When I click "Cancel"
        And I expect to be on "/en/service"

    Scenario: As an service owner without right to create service I create new service
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/create"
        Then I expect response status code to be 403

    Scenario: As a normal user I create new service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/create"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I create new service
        Given I go to "/en/service/create"
        Then I expect redirect to "/en/authorize"
