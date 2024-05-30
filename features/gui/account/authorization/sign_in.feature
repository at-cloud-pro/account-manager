Feature:
    As a user
    I want to sign in

    Scenario: User tries to login without callback url
        When I go to "/en/authorize"
        Then I expect response status code to be 302
        Then I expect redirect to "/en/error/no-callback-params"

    Scenario: User login with correct data and remember me feature
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email                  | john.doe@example.com |
            | password               | awesomejoe           |
            | shouldUserBeRemembered | 1                    |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="
        And I expect cookie "remembered_users" is sent with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """

    Scenario: User login with correct data without remember me feature
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | john.doe@example.com |
            | password | awesomejoe           |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="
        And I expect not having any cookies

    Scenario: User login once with wrong data than with correct data
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_1"
        Then I submit the "sign_in_form" form with:
            | email    | john.doe@example.com |
            | password | wrongPassword        |
        Then I expect to be on "/en/authorize"
        Then I submit the "sign_in_form" form with:
            | email    | john.doe@example.com |
            | password | awesomejoe           |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on url starting with "https://mock-domain-2.com/mock-url-2?token="

    Scenario: User login to sso and is redirected to confirm email
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        Then I submit the "sign_in_form" form with:
            | email    | stephen.doe@example.com |
            | password | awesomestephen          |
        Then I expect to be on "/en/account/me/confirm-email"

    Scenario: User login to sso and is redirected to dashboard
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on "/en/account"

    Scenario: User can skip login to sso form once logged in
        Given I follow redirects
        Given I am signed in as "alice.doe@example.com"
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=sso"
        And I click "Alice Doe"
        Then I expect to be on "/en/account"

    Scenario: User can skip login form once logged in and will be redirected
        Given I follow redirects
        Given I am signed in as "alice.doe@example.com"
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=sso"
        And I click "Alice Doe"
        Then I expect to be on "/en/account"

    Scenario: User is logged out but remembered from cookie in sso service
        Given I follow redirects
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=sso"
        And I click "John Doe"
        Then I expect to be on "/en/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1"

    Scenario: User is logged out but remembered from cookie in external service
        Given I follow redirects
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"John Doe",
                "email":"john.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=mock_service_1"
        And I click "John Doe"
        Then I expect to be on "/en/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1"

    Scenario: User can force login with form
        Given I follow redirects
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=mock_service_1&show_sign_in_form=1"
        Then I expect "[data-phpunit-hook=sign-in-form]" selector is present

    Scenario: User can force login with form and have email field filled
        Given I follow redirects
        Given I set "remembered_users" cookie with content:
        """
        [
            {
                "name":"Alice Doe",
                "email":"alice.doe@example.com"
            }
        ]
        """
        When I go to "/en/authorize?service=mock_service_1&fill_with_email=alice.doe@example.com&show_sign_in_form=1"
        Then I expect "#sign_in_form_email" input to be "alice.doe@example.com"

    Scenario: User tries to sign in to disabled service
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_3"
        Then I expect to be on "/en/error/service-disabled"

    Scenario: User tries to log in to the service that disallows it basing on email
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_4"
        Then I submit the "sign_in_form" form with:
            | email    | albert.doe@example.com |
            | password | awesomealbert          |
        Then I expect to be on "/en/error/not-authorized"

    Scenario: User tries to log in to the service that disallows it basing on email domain
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_4"
        Then I submit the "sign_in_form" form with:
            | email    | karen@another-example.com |
            | password | awesomekaren              |
        Then I expect to be on "/en/error/not-authorized"

    Scenario: User tries to log in to the service that allows it basing on email
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_5"
        Then I submit the "sign_in_form" form with:
            | email    | albert.doe@example.com |
            | password | awesomealbert          |
        Then I expect to be on "/en/profile/create"

    Scenario: User tries to log in to the service that allows it basing on email domain
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_5"
        Then I submit the "sign_in_form" form with:
            | email    | karen@another-example.com |
            | password | awesomekaren              |
        Then I expect to be on "/en/profile/create"

    Scenario: User tries to log in to the service that disallows it for everyone
        Given I follow redirects
        When I go to "/en/authorize?service=mock_service_6"
        Then I submit the "sign_in_form" form with:
            | email    | albert.doe@example.com |
            | password | awesomealbert          |
        Then I expect to be on "/en/error/not-authorized"

    Scenario: User signs in and if mistaken on 2FA page can repeat correct code
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "654321"
        }
        """
        Then I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on "/en/account"

    Scenario: User can abandon 2FA and go back to landing
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I click "Cancel"
        Then I expect to be on "/"

    Scenario: User can mark his browser as trusted and skip 2FA on second attempt
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        Then I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        And I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456",
            "_trusted": "on"
        }
        """
        Then I expect to be on "/en/account"
        And I go to "/en/sign-out"
        And I expect to be on "/"
        When I go to "/en/authorize?service=sso"
        And I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        Then I expect to be on "/en/account"

    Scenario: User will see 2FA form again if browser is not trusted
        Given I follow redirects
        When I go to "/en/authorize?service=sso"
        When I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        Then I expect to be on "/en/authorize/two-factor-authentication"
        When I submit two-factor authentication form with:
        """
        {
            "_auth_code": "123456"
        }
        """
        Then I expect to be on "/en/account"
        And I go to "/en/sign-out"
        And I expect to be on "/"
        When I go to "/en/authorize?service=sso"
        And I submit the "sign_in_form" form with:
            | email    | alice.doe@example.com |
            | password | awesomealice          |
        Then I expect to be on "/en/authorize/two-factor-authentication"

    Scenario: User signs in and is redirected to set up new password
        When I go to "/en/authorize?service=sso"
        When I submit the "sign_in_form" form with:
            | email                  | peter.doe@example.com |
            | password               | awesomepeter          |
        Then I expect to be on "/en/account/me/forced-password-change"
