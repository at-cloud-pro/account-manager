Feature:
    As a user
    I can change my password

    Scenario: I want to change my password
        Given I am logged as "john.doe@example.com"
        When I go to "/dashboard/account/change-password"
        Then I want the response status code to be 200
        And I want to submit the form "change_account_password" with data:
            | field              | value         |
            | currentPassword    | awesomealice  |
            | newPassword.first  | awesomealice2 |
            | newPassword.second | awesomealice2 |
