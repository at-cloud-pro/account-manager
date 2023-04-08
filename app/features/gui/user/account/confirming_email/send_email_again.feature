Feature:
    As a user that wants to confirm email
    I want the email to be resent
    If I request it

    Scenario: Email is sent on link visit
        Given I am signed in as "john.doe@example.com"
        Given I collect request profile
        When I go to "/dashboard/accounts/resend_verification_email"
        Then I expect redirect to "/dashboard/accounts/verify_email"
        Then I expect 1 email is sent

    Scenario: Email is not sent twice on visit
        Given I am signed in as "john.doe@example.com"
        Given I collect request profile
        When I go to "/dashboard/accounts/resend_verification_email"
        Then I expect redirect to "/dashboard/accounts/verify_email"
        Then I expect 1 email is sent
        Given I follow redirect
        Given I collect request profile
        Then I expect to be on "/dashboard/accounts/verify_email"
        When I go to "/dashboard/accounts/resend_verification_email"
        Then I expect redirect to "/dashboard/accounts/verify_email?error=wait_15_minutes"
        Then I expect 0 email is sent

    Scenario: I am unlogged
        When I go to "/dashboard/accounts/resend_verification_email"
        Then I expect redirect to "/authorize"
