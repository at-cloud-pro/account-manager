Feature:
    As a user that wants to confirm email
    I want the email to be resent
    If I request it

    Scenario: Email is sent on link visit
        Given I am signed in as "john.doe@example.com"
        Given I collect request profile
        When I go to "/en/account/me/resend-confirmation-email"
        Then I expect redirect to "/en/account/me/confirm-email"
        Then I expect 1 email is sent

    Scenario: Email is not sent twice on visit
        Given I am signed in as "john.doe@example.com"
        Given I collect request profile
        When I go to "/en/account/me/resend-confirmation-email"
        Then I expect redirect to "/en/account/me/confirm-email"
        Then I expect 1 email is sent
        Given I follow redirect
        Given I collect request profile
        Then I expect to be on "/en/account/me/confirm-email"
        When I go to "/en/account/me/resend-confirmation-email"
        Then I expect redirect to "/en/account/me/confirm-email?error=wait_15_minutes"
        Then I expect 0 email is sent

    Scenario: I am not logged in
        When I go to "/en/account/me/resend-confirmation-email"
        Then I expect redirect to "/en/authorize"
