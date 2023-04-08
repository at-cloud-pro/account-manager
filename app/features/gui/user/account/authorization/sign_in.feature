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
        Then I should be on url starting with "https://mock-domain-1.com/mock-url-2?token="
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
        Then I should be on url starting with "https://mock-domain-1.com/mock-url-2?token="
        And I do not want to have cookies

    Scenario: User login once with wrong data than with correct data
        Given I will follow redirects
        When I go to "/authorize?service=mock_service_1"
        Then I want to submit the "sign_in_form" form with data:
            | email                  | john.doe@example.com |
            | password               | wrongPassword           |
        Then I should be on "/authorize"
        Then I want to submit the "sign_in_form" form with data:
            | email                  | john.doe@example.com |
            | password               | awesomejoe           |
        Then I should be on url starting with "https://mock-domain-1.com/mock-url-2?token="


    Scenario: User login to sso and is redirected to verify email
        Given I will follow redirects
        When I go to "/authorize?service=sso"
        Then I want to submit the "sign_in_form" form with data:
            | email                  | john.doe@example.com |
            | password               | awesomejoe           |
        Then I should be on "/dashboard/accounts/verify_email"

    Scenario: User login to soo and is redirected to dashboard
        Given I will follow redirects
        When I go to "/authorize?service=sso"
        Then I want to submit the "sign_in_form" form with data:
            | email                  | alice.doe@example.com |
            | password               | awesomealice          |
        Then I should be on "/dashboard"

    Scenario: User can skip login to sso form once logged in
        Given I will follow redirects
        Given I am logged as "alice.doe@example.com"
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=sso"
        And I click link named "Alice Doe"
        Then I should be on "/dashboard"

    Scenario: User can skip login form once logged in and will be redirected
        Given I will follow redirects
        Given I am logged as "alice.doe@example.com"
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=sso"
        And I click link named "Alice Doe"
        Then I should be on "/dashboard"

    Scenario: User is logged out but remembered from cookie in sso service
        Given I will follow redirects
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=sso"
        And I click link named "John Doe"
        Then I should be on "/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1"

    Scenario: User is logged out but remembered from cookie in external service
        Given I will follow redirects
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=mock_service_1"
        And I click link named "John Doe"
        Then I should be on "/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1"

    Scenario: User can force login with form
        Given I will follow redirects
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=mock_service_1&show_sign_in_form=1"
        Then "[data-phpunit-hook=sign-in-form]" selector exists

    Scenario: User can force login with form and have email field filled
        Given I will follow redirects
        Given I have "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/authorize?service=mock_service_1&fill_with_email=alice.doe@example.com&show_sign_in_form=1"
        Then I want "#sign_in_form_email" input to be "alice.doe@example.com"

    Scenario: User can force login with form and have email field filled udpa
        Given I will follow redirects
        When I go to "/authorize?service=mock_service_3"
        Then I should be on "/error/external-service-disabled"
