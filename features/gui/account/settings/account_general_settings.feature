Feature:
    As an user
    I want to see account settings page with general tab

    Scenario: As an admin user I see service settings general page
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/me/settings/general"
        Then I expect response status code to be 200

    Scenario: As a normal user I see service settings general page
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/me/settings/general"
        Then I expect response status code to be 200

    Scenario: As an unauthorized user I cannot see service settings general page
        When I go to "/en/account/me/settings/general"
        Then I expect redirect to "/en/authorize"
