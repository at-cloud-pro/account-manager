Feature:
    As a user
    I want to mark another account for removal

    Scenario: As a user I mark my account for removal
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/account/mark-for-removal"
        Then I want to be redirected to "/dashboard"

    Scenario: As an unauthorized user I mark my account for removal
        When I go to "/dashboard/account/mark-for-removal"
        Then I want to be redirected to "/authorize"
