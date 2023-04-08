Feature:
    As an admin user
    I want to be able to create new account

    Scenario: I am reaching form as an admin
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/accounts/create"
        Then I expect response status code to be 200

    Scenario: I am reaching form as a normal user
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/accounts/create"
        Then I expect response status code to be 403

    Scenario: I am reaching form as an unauthorized
        When I go to "/dashboard/accounts/create"
        Then I expect redirect to "/authorize"
