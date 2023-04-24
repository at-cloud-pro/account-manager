Feature:
    As a user
    I want the profile details of other user

    Scenario: As an admin I want to see the other account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect response status code to be 200

    Scenario: As an admin I want to see my account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73"
        Then I expect redirect to "/dashboard"

    Scenario: As an admin user I want to see the non-existing account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/dashboard/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect redirect to "/dashboard"

    Scenario: As a normal user I want to see the other account details
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect response status code to be 403

    Scenario: As a normal user I want to see the non-existing account details
        Given I am signed in as "alice.doe@example.com"
        When I go to "/dashboard/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect response status code to be 403

    Scenario: As an unlogged user I want to see the other account details
        When I go to "/dashboard/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect redirect to "/authorize"

    Scenario: As an unlogged user I want to see the non-existing account details
        When I go to "/dashboard/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect redirect to "/authorize"
