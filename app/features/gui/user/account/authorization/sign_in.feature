Feature:
    As a user
    I want to sign in

    Scenario: User tries to login without callback url
        When I go to "/authorize"
        Then I want the response status code to be 302
        Then I want to be redirected to "/error/no-callback-params"

    Scenario: User login with correct data and remember me feature
        Given I will follow redirects
        When I go to "/authorize?service=mock_service_1"
        Then I want to submit the "sign_in_form" form with data:
        | email                  | john.doe@example.com |
        | password               | awesomejoe           |
        | shouldUserBeRemembered | 1                    |
        Then I should be on "/redirect_to_external_service"
        And I want to have "remembered_users" cookie with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """

    Scenario: User login with correct data without remember me feature
        Given I will follow redirects
        When I go to "/authorize?service=mock_service_1"
        Then I want to submit the "sign_in_form" form with data:
            | email                  | john.doe@example.com |
            | password               | awesomejoe           |
        Then I should be on "/redirect_to_external_service"
        And I do not want to have cookies

