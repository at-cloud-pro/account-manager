Feature:
    As a service owner
    I want to unassign a role from a profile

    Scenario: As an admin user I unassign a role from a profile
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420/unassign-role/5bd1cdb8-e023-4f49-85da-ba53e0816ec8"
        Then I expect redirect to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"

    Scenario: As a service owner I unassign a role from a profile
        Given I am signed in as "susan.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420/unassign-role/5bd1cdb8-e023-4f49-85da-ba53e0816ec8"
        Then I expect redirect to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"

    Scenario: As a service manager I unassign a role from a profile
        Given I am signed in as "albert.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420/unassign-role/5bd1cdb8-e023-4f49-85da-ba53e0816ec8"
        Then I expect redirect to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420"

    Scenario: As an user I cannot unassign a role from a profile
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420/unassign-role/5bd1cdb8-e023-4f49-85da-ba53e0816ec8"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I am redirected to the sign in page
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/bd6a6bc3-ca82-4772-89ac-cd6def8c8420/unassign-role/5bd1cdb8-e023-4f49-85da-ba53e0816ec8"
        Then I expect redirect to "/en/authorize"
