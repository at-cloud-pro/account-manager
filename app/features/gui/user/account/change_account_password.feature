Feature:
    As a user
    I can change my password

    Scenario: I am changing the password
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/account/change-password"
        Then I expect response status code to be 200
        When I submit the "change_account_password" form with:
            | currentPassword    | awesomealice  |
            | newPassword.first  | AwesomeAlice2 |
            | newPassword.second | AwesomeAlice2 |
        Then I expect to be on "/dashboard/account/change-password"

    Scenario: I can easily withdraw from the form
        Given I am signed in as "john.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/account/change-password"
        Then I expect response status code to be 200
        When I click "Wróć do swojego konta"
        Then I expect to be on "/dashboard/accounts"
