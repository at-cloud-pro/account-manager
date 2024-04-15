Feature:
    As an user
    I want to forget trusted devices

    Scenario: As an admin user I can forget my trusted devices
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/forget-trusted-devices"
        Then I expect redirect to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/settings/two-factor-authentication"
        And I expect response status code to be 302
        And I have "success" flash message "flashes.account_manager.trusted_device_forgotten"
        And I see entity "User" in the database:
        """
        {
            "id": "44ac01e2-25bd-4ca4-b709-cd09ff584d73",
            "trustedVersion": 1
        }
        """

    Scenario: As an admin user I can forget someone other trusted devices
        Given I am signed in as "john.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/forget-trusted-devices"
        Then I expect redirect to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication"
        And I expect response status code to be 302
        And I have "success" flash message "flashes.account_manager.trusted_device_forgotten"
        And I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "trustedVersion": 1
        }
        """

    Scenario: As a regular user I can forget my trusted devices
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/forget-trusted-devices"
        Then I expect redirect to "/en/account/c8200823-04a2-4bb7-b0e1-563e02bb9dda/settings/two-factor-authentication"
        And I expect response status code to be 302
        And I have "success" flash message "flashes.account_manager.trusted_device_forgotten"
        And I see entity "User" in the database:
        """
        {
            "id": "c8200823-04a2-4bb7-b0e1-563e02bb9dda",
            "trustedVersion": 1
        }
        """

    Scenario: As a regular user I cannot forget someone other trusted devices
        Given I am signed in as "alice.doe@example.com"
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/forget-trusted-devices"
        And I expect response status code to be 403

    Scenario: As an unauthorized user I cannot revoke other user 2FA
        When I go to "/en/account/44ac01e2-25bd-4ca4-b709-cd09ff584d73/forget-trusted-devices"
        Then I expect redirect to "/en/authorize"
