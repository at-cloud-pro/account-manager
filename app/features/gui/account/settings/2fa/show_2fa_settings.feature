Feature:
    As an user
    I want to see account settings page with 2FA

    Scenario: As an admin user I see my account 2FA settings
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication"
        Then I expect response status code to be 200

    Scenario: As an admin user I can see other account 2FA settings
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication"
        Then I expect response status code to be 200

    Scenario: As a normal user I see my account count 2FA settings
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see other account count 2FA settings
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot see someone account 2FA settings
        When I go to "/en/account/a127c443-f049-4c56-9935-035f755146a5/settings/two-factor-authentication"
        Then I expect redirect to "/en/authorize"
