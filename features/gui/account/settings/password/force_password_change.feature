Feature:
    As an admin
    I can force user to change his password

    Scenario: As an admin I can force user to change his password
        Given I am signed in as "john.doe@example.com"
        And I follow redirects
        When I go to "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/force-password-change"
        Then I expect response status code to be 200
        And I expect to be on "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/settings/general"
        Given I am signed in as "rick.doe@example.com"
        Then I expect user to have role "ROLE_USER_MUST_CHANGE_PASSWORD"

    Scenario: As an other user I cannot force user to change his password
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/44a556d0-64fb-45dd-b320-082fc02ab8af/force-password-change"
        Then I expect response status code to be 403
