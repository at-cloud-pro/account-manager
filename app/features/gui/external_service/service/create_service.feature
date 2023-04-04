Feature:
    As an admin user
    I want to create new service

    Scenario: As an admin user I create new service
        Given I am logged as "john.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/services/create_new_service"
        Then I want the response status code to be 200
        When I want to submit the "create_new_service" form with data:
            | friendlyName   | New Test Service |
            | canonicalName  | new_test_service |
        Then I should be on "/dashboard/services"
        Then I see entity "ExternalService" in the database:
        """
        {
            "friendlyName": "New Test Service",
            "canonicalName": "new_test_service",
            "status": true
        }
        """

    Scenario: As an admin user I can easily withdraw from the form
        Given I am logged as "john.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/services/create_new_service"
        Then I want the response status code to be 200
        Then I click link named "Wróć do listy usług"
        Then I should be on "/dashboard/services"

    Scenario: As a normal user I create new service
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services/create_new_service"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I create new service
        Given I go to "/dashboard/services/create_new_service"
        Then I want to be redirected to "/authorize"
