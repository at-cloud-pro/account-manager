Feature:
    As a user
    I want to confirm the email address

    Scenario: As a user I can verify my email by entering the code I received in an email
        Given I am signed in as "alice.doe@example.com"
        Given I have in a database the verification code "123456" for user "alice.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/accounts/verify_email"
        Then I expect response status code to be 200
        Then I submit the "verify_user_email" form with:
            | code | 123456 |
        Then I expect to be on "/dashboard"

    Scenario: As a user I can postpone email verification
        Given I am signed in as "alice.doe@example.com"
        Given I follow redirects
        When I go to "/dashboard/accounts/verify_email"
        Then I expect response status code to be 200
        And I click "Pomiń weryfikację adresu email"
        And I expect to be on "/dashboard"


    Scenario: As an unauthorized user I want to confirm email
        When I go to "/dashboard/accounts/verify_email"
        Then I expect redirect to "/authorize"
