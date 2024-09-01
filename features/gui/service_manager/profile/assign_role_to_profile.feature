Feature:
    As a service owner
    I want to assign a role to a profile

    Scenario: As an admin user I assign a role to a profile
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005/assign-role"
        Then I submit the "assign_role" form with:
            | role | 884b25be-817c-4e72-9a7f-2197c45c43c2 |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005"

    Scenario: As a service owner I assign a role to a profile
        Given I am signed in as "susan.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005/assign-role"
        Then I submit the "assign_role" form with:
            | role | 884b25be-817c-4e72-9a7f-2197c45c43c2 |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005"

    Scenario: As a service manager I assign a role to a profile
        Given I am signed in as "albert.doe@example.com"
        Given I follow redirects
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005/assign-role"
        Then I submit the "assign_role" form with:
            | role | 884b25be-817c-4e72-9a7f-2197c45c43c2 |
        Then I expect to be on "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005"

    Scenario: As an user I cannot assign a role to a profile
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005/assign-role"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I am redirected to the sign in page
        When I go to "/en/service/ba47ebe7-7b17-4259-8867-929d5797ed0f/profile/49a82c31-7bc9-4871-92ca-f2f465d2c005/assign-role"
        Then I expect redirect to "/en/authorize"
