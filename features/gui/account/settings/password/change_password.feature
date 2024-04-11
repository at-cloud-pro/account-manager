Feature:
    As a user
    I can change my password

    Scenario: I am changing the password
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/me/change-password"
        Then I expect response status code to be 200
        When I submit the "change_password" form with:
            | currentPassword    | awesomealice  |
            | newPassword.first  | AwesomeAlice2 |
            | newPassword.second | AwesomeAlice2 |
        Then I expect to be on "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/general"

    Scenario: I can easily withdraw from the form
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/en/account/me/change-password"
        Then I expect response status code to be 200
        When I click "Cancel"
        Then I expect to be on "/en/account/me/confirm-email"
