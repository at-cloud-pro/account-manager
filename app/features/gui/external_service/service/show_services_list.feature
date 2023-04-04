Feature:
    As a user
    I want to see the services list page

    Scenario: As an admin user I see the services list page
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/services"
        Then I want the response status code to be 200

    Scenario: As a normal user I see the services list page
        Given I am logged as "alice.doe@example.com"
        When I go to "/dashboard/services"
        Then I want the response status code to be 403

    Scenario: As an unauthorized user I see the services list page
        Given I go to "/dashboard/services"
        Then I want to be redirected to "/authorize"
