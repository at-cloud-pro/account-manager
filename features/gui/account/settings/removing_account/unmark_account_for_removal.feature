Feature:
    As a user
    I want to mark another account for removal

    Scenario: As an admin user I unmark account for removal
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/unmark/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I expect redirect to "/en/accounts"

    Scenario: As a user I unmark my account for removal
        Given I am signed in as "rick.doe@example.com"
        When I go to "/en/account/unmark/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I unmark my account for removal
        When I go to "/en/account/unmark/44a556d0-64fb-45dd-b320-082fc02ab8af"
        Then I expect redirect to "/en/authorize"
