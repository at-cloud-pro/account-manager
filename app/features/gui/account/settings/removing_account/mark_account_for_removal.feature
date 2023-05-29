Feature:
    As a user
    I want to mark another account for removal

    Scenario: As a user I mark my account for removal
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/me/mark-for-removal"
        Then I expect redirect to "/en/account"

    Scenario: As an unauthorized user I mark my account for removal
        When I go to "/en/account/me/mark-for-removal"
        Then I expect redirect to "/en/authorize"
