Feature:
    As a user
    I want to see the service profiles

    Scenario: As an admin user I see the service profiles list
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect response status code to be 200

    Scenario: As an admin user I see the service profile
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the service profiles list
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the service profile
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect response status code to be 200

    Scenario: As a service manager I see the service profiles list
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect response status code to be 200

    Scenario: As a service manager I see the service profile
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the my service profiles list
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect response status code to be 200

    Scenario: As a service owner I see the my service profile
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see the service profiles list
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect response status code to be 403

    Scenario: As a normal user I cannot see the service profile
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I am redirected to sign in page
        Given I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unauthorized user I am redirected to sign in page
        Given I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"
        Then I expect redirect to "/en/authorize"
