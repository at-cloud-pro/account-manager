Feature:
    As a user
    I want the profile details of other user

    Scenario: As an admin I want to see the other account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect response status code to be 200

    Scenario: As an admin I want to see my account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/me"
        Then I expect response status code to be 200

    Scenario: As an admin user I want to see the non-existing account details
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect response status code to be 403

    Scenario: As an user with unverified email address I want to be redirected to confirm password form
        Given I am signed in as "stephen.doe@example.com"
        When I go to "/en/account/me"
        Then I expect redirect to "/en/account/me/confirm-email"

    Scenario: As a normal user I want to see my account details
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/me"
        Then I expect response status code to be 200

    Scenario: As a normal user I want to see the other account details
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect response status code to be 403

    Scenario: As a normal user I want to see the non-existing account details
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect response status code to be 403

    Scenario: As an unlogged user I want to see the other account details
        When I go to "/en/account/b2f9fde9-4628-44de-aad1-de5bbd906107"
        Then I expect redirect to "/en/authorize"

    Scenario: As an unlogged user I want to see the non-existing account details
        When I go to "/en/account/6f0107f7-607c-4c03-b84e-2960389fc67e"
        Then I expect redirect to "/en/authorize"
