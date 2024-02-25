Feature:
    As a user
    I want to see the services list page

    Scenario: As an admin user I see the services list page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the services list page
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 200

    Scenario: As a service manager I see the services list page
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 200

    Scenario: As a user with one-time service creation privileges I see the services list page
        Given I am signed in as "carl.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 200

    Scenario: As a user with limitless service creation privileges I see the services list page
        Given I am signed in as "carl.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 200

    Scenario: As a normal user I see the services list page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I see the services list page
        Given I go to "/en/service"
        Then I expect redirect to "/en/authorize"
