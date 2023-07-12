Feature:
    As a user
    I want to see the account profiles

    Scenario: As an admin I see my profiles
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/profiles"
        Then I expect response status code to be 200

    Scenario: As an admin I see profiles of other account
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profiles"
        Then I expect response status code to be 200

    Scenario: As a normal user I see my profiles
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profiles"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see profiles of other account
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/profiles"
        Then I expect response status code to be 403

    Scenario: As an unlogged user I am redirected to sign in page
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/profiles"
        Then I expect redirect to "/en/authorize"
