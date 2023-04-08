Feature:
    As an admin user
    I want to create new service

    Scenario: As an admin user I create new service
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/create_new_service"
        Then I expect response status code to be 200
        When I submit the "create_new_service" form with:
            | friendlyName   | New Test Service |
            | canonicalName  | new_test_service |
        Then I expect to be on "/dashboard/services"
        Then I see entity "ExternalService" in the database:
        """
        {
            "friendlyName": "New Test Service",
            "canonicalName": "new_test_service",
            "status": true
        }
        """

    Scenario: As an admin user I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/services/create_new_service"
        Then I expect response status code to be 200
        Then I click "Wróć do listy usług"
        Then I expect to be on "/dashboard/services"

    Scenario: As a normal user I create new service
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/services/create_new_service"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I create new service
        Given I go to "/dashboard/services/create_new_service"
        Then I expect redirect to "/authorize"
