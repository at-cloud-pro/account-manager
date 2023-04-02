Feature:
    As a user
    I can change my password

    Scenario: I am changing the password
        Given I am logged as "john.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/account/change-password"
        Then I want the response status code to be 200
        When I want to submit the "change_account_password" form with data:
            | field              | value         |
            | currentPassword    | awesomealice  |
            | newPassword.first  | AwesomeAlice2 |
            | newPassword.second | AwesomeAlice2 |
        And I should be on "/dashboard"

    Scenario: I can easily withdraw from the form
        Given I am logged as "john.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/account/change-password"
        Then I want the response status code to be 200
        Then I click link named "Wróć do swojego konta"
        Then I should be on "/dashboard/accounts"
