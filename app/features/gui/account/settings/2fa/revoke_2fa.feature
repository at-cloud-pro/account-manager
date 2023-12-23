
Feature:
    As an user
    I want to revoke 2fa for an account

    Scenario: As an admin user I can revoke my 2FA
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication/token/revoke"
        Then I expect response status code to be 302
        And I see entity "User" in the database:
        """
        {
            "id": "44ac01e2-25bd-4ca4-b709-cd09ff584d73",
            "totpSecret": null,
            "totpSecretSetAt": null,
            "totpSuccessfullyConfiguredAt": null
        }
        """
        And I have "warning" flash message "flashes.account_manager.2fa_disabled"

    Scenario: As an admin user I can revoke other user 2FA
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication/token/revoke"
        Then I expect response status code to be 302
        And I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "totpSecret": null,
            "totpSecretSetAt": null,
            "totpSuccessfullyConfiguredAt": null
        }
        """
        And I have "warning" flash message "flashes.account_manager.2fa_disabled"

    Scenario: As a normal user I can revoke my 2FA
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication/token/revoke"
        Then I expect response status code to be 302
        And I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "totpSecret": null,
            "totpSecretSetAt": null,
            "totpSuccessfullyConfiguredAt": null
        }
        """
        And I have "warning" flash message "flashes.account_manager.2fa_disabled"

    Scenario: As a normal user I cannot revoke other user 2FA
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication/token/revoke"
        Then I expect response status code to be 403

    Scenario: As an unauthorized user I cannot revoke other user 2FA
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication/token/revoke"
        Then I expect redirect to "/en/authorize"
