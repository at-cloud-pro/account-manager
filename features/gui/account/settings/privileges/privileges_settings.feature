Feature:
    As an user
    I want to see account privileges settings page

    Scenario: As an admin user I see my account privileges settings page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/privileges"
        Then I expect response status code to be 200

    Scenario: As an admin user I see other account privileges settings page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/privileges"
        Then I expect response status code to be 200

    Scenario: As a normal user I see my account privileges settings page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/privileges"
        Then I expect response status code to be 200

    Scenario: As a normal user I cannot see other account privileges settings page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/privileges"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot see account privileges settings page
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/general"
        Then I expect redirect to "/en/authorize"
