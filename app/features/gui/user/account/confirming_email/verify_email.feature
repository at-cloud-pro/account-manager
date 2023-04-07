Feature:
    As a user
    I want to confirm the email address

    Scenario: As a user I can verify my email by entering the code I received in an email
        Given I am logged as "alice.doe@example.com"
        Given I have in a database the verification code "123456" for user "alice.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/accounts/verify_email"
        Then I want the response status code to be 200
        Then I want to submit the "verify_user_email" form with data:
            | code | 123456 |
        Then I should be on "/dashboard"

    Scenario: As a user I can postpone email verification
        Given I am logged as "alice.doe@example.com"
        Given I will follow redirects
        When I go to "/dashboard/accounts/verify_email"
        Then I want the response status code to be 200
        And I click link named "Pomiń weryfikację adresu email"
        And I should be on "/dashboard"


    Scenario: As an unauthorized user I want to confirm email
        When I go to "/dashboard/accounts/verify_email"
        Then I want to be redirected to "/authorize"
